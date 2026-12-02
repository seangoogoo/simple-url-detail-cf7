# Simple URL Detail for CF7

Contact Form 7 special mail-tag `[_url_detail]`: the submission URL split into site, page and one line per query parameter (UTM, gclid…), so long tracking links no longer break the layout of HTML mails.

```
Site : www.example.com
Page : /landing-page
utm_source : google
utm_medium : cpc
utm_campaign : 1234567890
gclid : Cj0KCQiA…
Lien complet
```

- Raw parameter names, decoded values, URL order, duplicates kept.
- HTML mails: long values wrap; "Lien complet" links to the whole URL.
- Plain-text mails: `name : value` lines, the whole URL last.
- Labels in French for now (see `docs/DEFERRED-WORK.md`).

## Usage

In the "Mail" tab of a Contact Form 7 form, write `[_url_detail]` where you want the detail, for example in place of `[_url]`. The tag reads the same submission URL as `[_url]`.

## Requirements

WordPress 6.6+, PHP 7.4+, Contact Form 7.

## Releases

Every change goes in `CHANGELOG.md` under `## [Unreleased]`, in the same commit as the code. Then `npm version patch|minor` checks the changelog, syncs the version numbers, tags and pushes; the GitHub workflow publishes the release with the plugin zip.

## License

MIT
