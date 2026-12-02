<?php
/**
 * Plugin Name:       Simple URL Detail for CF7
 * Description:       Contact Form 7 special mail-tag [_url_detail]: the submission URL split into site, page and one line per query parameter (UTM, gclid…), so long tracking links no longer break the mail layout.
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Requires Plugins:  contact-form-7
 * Version:           0.3.2
 * Author:            Jensen SIU
 * Author URI:        https://www.jensen-siu.net
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Update URI:        https://github.com/seangoogoo/simple-url-detail-cf7
 * Text Domain:       simple-url-detail-cf7
 *
 * @package           SimpleUrlDetailCf7
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

//* Updates from GitHub releases; disabled in git working copies so a dashboard update never overwrites a clone
if ( ! file_exists( __DIR__ . '/.git' ) ) {
	require_once __DIR__ . '/includes/class-simple-url-detail-cf7-updater.php';
	new Simple_Url_Detail_Cf7_Updater( __FILE__ );
}

define( 'SIMPLE_URL_DETAIL_CF7_VERSION', '0.3.2' );

add_filter( 'wpcf7_special_mail_tags', 'simple_url_detail_cf7_mail_tag', 10, 4 );
add_filter( 'wpcf7_collect_mail_tags', 'simple_url_detail_cf7_list_tag' );

/**
 * Lists [_url_detail] among the mail-tags shown in the "Mail" tab of the form editor
 * (this CF7 list only feeds that hint: it has no effect on sending or validation).
 *
 * @param string[] $mailtags Mail-tag names.
 * @return string[]
 */
function simple_url_detail_cf7_list_tag( $mailtags ) {
	$mailtags[] = '_url_detail';
	return $mailtags;
}

//* Help notice in the form editor, shown to each user until they dismiss it
const SIMPLE_URL_DETAIL_CF7_DISMISSED = 'simple_url_detail_cf7_notice_dismissed';

add_action( 'wpcf7_admin_notices', 'simple_url_detail_cf7_notice', 10, 3 );
add_action( 'wp_ajax_simple_url_detail_cf7_dismiss', 'simple_url_detail_cf7_dismiss' );

/**
 * Whether the help notice is due on this CF7 screen for the current user.
 *
 * @param string $page CF7 admin page ("wpcf7", "wpcf7-new"…).
 * @return bool
 */
function simple_url_detail_cf7_notice_due( $page ) {
	return in_array( $page, array( 'wpcf7', 'wpcf7-new' ), true )
		&& ! get_user_meta( get_current_user_id(), SIMPLE_URL_DETAIL_CF7_DISMISSED, true );
}

/**
 * Prints the help notice at the top of the form editor (not on the form list).
 *
 * @param string                  $page   CF7 admin page.
 * @param string                  $action Current CF7 action.
 * @param WPCF7_ContactForm|mixed $object Edited form.
 */
function simple_url_detail_cf7_notice( $page, $action = '', $object = null ) {
	if ( ! $object instanceof WPCF7_ContactForm || ! simple_url_detail_cf7_notice_due( $page ) ) {
		return;
	}
	echo '<div class="notice notice-info is-dismissible" id="simple-url-detail-cf7-notice"><p><strong>[_url_detail] (Simple URL Detail for CF7)</strong><br>'
		. 'Dans l\'onglet E-mail, cette balise affiche l\'adresse de la page d\'où le formulaire a été envoyé, détaillée : le site, la page, puis une ligne par paramètre (utm_source, gclid…), et un lien « Lien complet ». À utiliser à la place de <code>[_url]</code> quand les adresses contiennent des paramètres de suivi.'
		. '</p></div>';
	add_action( 'admin_footer', 'simple_url_detail_cf7_notice_script' );
}

//* WordPress adds the close button to .is-dismissible; this only remembers the choice
function simple_url_detail_cf7_notice_script() {
	$data = array(
		'action' => 'simple_url_detail_cf7_dismiss',
		'nonce'  => wp_create_nonce( 'simple_url_detail_cf7_dismiss' ),
	);
	wp_print_inline_script_tag(
		'document.addEventListener( "click", function ( event ) {'
		. ' if ( event.target.closest( "#simple-url-detail-cf7-notice .notice-dismiss" ) ) {'
		. ' fetch( ' . wp_json_encode( admin_url( 'admin-ajax.php' ) ) . ', { method: "POST", credentials: "same-origin", body: new URLSearchParams( ' . wp_json_encode( $data ) . ' ) } );'
		. ' } } );'
	);
}

//* AJAX: remembers that the current user dismissed the notice
function simple_url_detail_cf7_dismiss() {
	check_ajax_referer( 'simple_url_detail_cf7_dismiss', 'nonce' );
	update_user_meta( get_current_user_id(), SIMPLE_URL_DETAIL_CF7_DISMISSED, 1 );
	wp_send_json_success();
}

/**
 * Replaces the [_url_detail] special mail-tag with the detail of the submission URL.
 *
 * @param string|null        $output   Output of the previous filters.
 * @param string             $name     Tag name.
 * @param bool               $html     Whether the mail is sent as HTML.
 * @param WPCF7_MailTag|null $mail_tag Mail-tag object.
 * @return string|null
 */
function simple_url_detail_cf7_mail_tag( $output, $name, $html, $mail_tag = null ) {
	if ( '_url_detail' !== $name ) {
		return $output;
	}
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	if ( ! $submission ) {
		return $output;
	}
	return simple_url_detail_cf7_render( (string) $submission->get_meta( 'url' ), (bool) $html );
}

/**
 * Splits a URL into site, page and query parameters (raw names, decoded values, URL order).
 *
 * @param string $url URL.
 * @return array<int, array{0: string, 1: string}> Label / value pairs, empty when the URL has no host.
 */
function simple_url_detail_cf7_parse( $url ) {
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return array();
	}
	$site = $parts['host'] . ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' );
	$rows = array(
		array( 'Site', $site ),
		array( 'Page', rawurldecode( isset( $parts['path'] ) ? $parts['path'] : '/' ) ),
	);
	//* Split by hand rather than parse_str(): keeps duplicates, "a[]" names and dots as they are
	if ( isset( $parts['query'] ) ) {
		foreach ( explode( '&', $parts['query'] ) as $pair ) {
			if ( '' === $pair || '=' === $pair[0] ) { //* empty pair, or a value without a name
				continue;
			}
			$pair   = explode( '=', $pair, 2 );
			$rows[] = array( urldecode( $pair[0] ), isset( $pair[1] ) ? urldecode( $pair[1] ) : '' );
		}
	}
	return $rows;
}

/**
 * Renders the URL detail for an HTML or a plain-text mail.
 *
 * HTML output stays on one line: CF7 runs wpautop on HTML bodies, which would turn line breaks into paragraphs.
 *
 * @param string $url  Submission URL.
 * @param bool   $html Whether the mail is sent as HTML.
 * @return string
 */
function simple_url_detail_cf7_render( $url, $html ) {
	if ( '' === $url ) {
		return '';
	}
	$rows = simple_url_detail_cf7_parse( $url );

	if ( ! $html ) {
		$lines = array();
		foreach ( $rows as $row ) {
			$lines[] = $row[0] . ' : ' . $row[1];
		}
		$lines[] = 'Lien complet : ' . $url;
		return implode( "\n", $lines );
	}

	//* Values may be long tokens without spaces (gclid, paths): let them wrap instead of widening the table
	$out = '';
	foreach ( $rows as $row ) {
		$out .= '<b>' . esc_html( $row[0] ) . '</b> : <span style="word-break:break-all;">' . esc_html( $row[1] ) . '</span><br>';
	}
	return $out . '<a href="' . esc_url( $url ) . '">Lien complet</a>';
}
