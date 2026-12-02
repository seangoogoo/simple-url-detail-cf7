# Deferred work

Wished-for changes, not planned yet.

- **Translatable labels.** "Site", "Page" and "Lien complet" are hard-coded in French. Make them translatable (English source strings, text domain `simple-url-detail-cf7`, bundled `fr_FR` and `es_ES` translations), or pick the language of the form (Polylang, WPML) rather than the site.
- **Friendly parameter labels.** Optional label next to the raw name (`utm_medium` → "Medium"), through a filter or a setting.
- **Parameter filter.** Option to hide some parameters (click identifiers such as `gclid`, `fbclid`, `msclkid`) or to show only a list, through a filter or a mail-tag option.
- **Tag options.** CF7 mail-tag options, e.g. `[_url_detail no_link]` or a custom link text.
- **Mail panel hint.** List `[_url_detail]` among the special mail-tags in the CF7 "Mail" tab.
- **Fragment.** Show the `#fragment` of the URL when there is one (today it is only kept in the full link).
- **Unit tests** for the parser (encoded values, duplicates, `a[]` names, empty values, ports, IDN hosts).
