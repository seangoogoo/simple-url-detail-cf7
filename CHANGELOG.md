# Changelog

All notable changes to this project are documented in this file.

## [Unreleased]

## [0.3.2] - 2026-12-02

### Fixed

- Author URI: https://www.jensen-siu.net (the previous domain was wrong).

## [0.3.1] - 2026-12-02

### Fixed

- A query parameter without a name (`?=x`) no longer prints a line with an empty label.

### Changed

- The help notice script is printed with `wp_print_inline_script_tag()`, so it gets the inline script attributes of the site (CSP nonce).
- `.gitignore`: `dist/` (local zip builds) instead of npm entries; the plugin has no npm dependency.

## [0.3.0] - 2026-12-02

### Added

- Help notice about `[_url_detail]` at the top of the form editor, shown to each user until they dismiss it (remembered in their user meta).

## [0.2.0] - 2026-12-02

### Added

- `[_url_detail]` is listed with the other mail-tags in the "Mail" tab of the form editor (highlighted when the template uses it).

## [0.1.2] - 2026-12-02

### Changed

- Plugin author back to Jensen SIU (reverts 0.1.1). A site can still show another author name in its plugin list through the `all_plugins` filter.

## [0.1.1] - 2026-12-02

### Changed

- Plugin author shown as SeanGooGoo, linked to the GitHub repository.

## [0.1.0] - 2026-12-02

### Added

- Special mail-tag `[_url_detail]`: the submission URL as "Site" (host), "Page" (decoded path), then one line per query parameter, with its raw name (`utm_source`, `gclid`…) and decoded value, in URL order, and a short "Lien complet" link to the whole URL.
- HTML mails: long values wrap (`word-break: break-all` on the value only), so a long tracking link no longer widens the mail layout. Plain-text mails: one `name : value` line each, the full URL last.
- Updates from GitHub releases through the native Update URI mechanism, with the changelog in "View details".
