=== Simple URL Detail for CF7 ===
Contributors: seangoogoo
Tags: contact form 7, mail-tag, utm, tracking, url
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Contact Form 7 special mail-tag [_url_detail]: the submission URL split into site, page and query parameters.

== Description ==

The `[_url]` special mail-tag of Contact Form 7 prints the page URL of the submission on one line. With tracking parameters (UTM, gclid…) this URL easily runs over 300 characters without a single space, and it widens the table layout of an HTML mail beyond the screen.

`[_url_detail]` prints the same URL split into lines:

    Site : www.example.com
    Page : /landing-page
    utm_source : google
    utm_medium : cpc
    gclid : Cj0KCQiA…
    Lien complet

* "Site" is the host (with its port, if any), "Page" the decoded path.
* Every query parameter gets its own line, with its raw name and its decoded value, in URL order. Duplicates are kept.
* In HTML mails, the values wrap when they are too long, and "Lien complet" links to the whole URL.
* In plain-text mails, the last line is the whole URL.

The labels are in French for now.

== Installation ==

1. Install and activate Contact Form 7.
2. Upload the plugin folder to `/wp-content/plugins/`, or install `simple-url-detail-cf7.zip` from [GitHub Releases](https://github.com/seangoogoo/simple-url-detail-cf7/releases).
3. Activate the plugin through the "Plugins" screen.
4. In the "Mail" tab of a contact form, write `[_url_detail]` where the URL detail should appear.

Installing the plugin via the downloaded zip enables updates and "View details" on the Plugins page, through the native Update URI mechanism.

== Changelog ==
