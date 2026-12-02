=== Simple URL Detail for CF7 ===
Contributors: seangoogoo
Tags: contact form 7, mail-tag, utm, tracking, url
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.3.2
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

= 0.3.2 =
* Fixed: Author URI: https://www.jensen-siu.net (the previous domain was wrong).

= 0.3.1 =
* Fixed: A query parameter without a name (`?=x`) no longer prints a line with an empty label.
* Changed: The help notice script is printed with `wp_print_inline_script_tag()`, so it gets the inline script attributes of the site (CSP nonce).
* Changed: `.gitignore`: `dist/` (local zip builds) instead of npm entries; the plugin has no npm dependency.

= 0.3.0 =
* Added: Help notice about `[_url_detail]` at the top of the form editor, shown to each user until they dismiss it (remembered in their user meta).

= 0.2.0 =
* Added: `[_url_detail]` is listed with the other mail-tags in the "Mail" tab of the form editor (highlighted when the template uses it).

= 0.1.2 =
* Changed: Plugin author back to Jensen SIU (reverts 0.1.1). A site can still show another author name in its plugin list through the `all_plugins` filter.

= 0.1.1 =
* Changed: Plugin author shown as SeanGooGoo, linked to the GitHub repository.

= 0.1.0 =
* Added: Special mail-tag `[_url_detail]`: the submission URL as "Site" (host), "Page" (decoded path), then one line per query parameter, with its raw name (`utm_source`, `gclid`…) and decoded value, in URL order, and a short "Lien complet" link to the whole URL.
* Added: HTML mails: long values wrap (`word-break: break-all` on the value only), so a long tracking link no longer widens the mail layout. Plain-text mails: one `name : value` line each, the full URL last.
* Added: Updates from GitHub releases through the native Update URI mechanism, with the changelog in "View details".
