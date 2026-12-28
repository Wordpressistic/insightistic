# Insightistic 4.8.4 candidate — 404 monitor compatibility

## Exact public baseline
- WordPress.org package 4.8.3 SHA-256: `560a12f1b3bfc445cac170fe9df71c096be40243efcf567d10b29e70215a8291`.
- All 40 runtime files from the public archive matched repository main `208be6b12092916bb1a5f9b67c95d49f596e4ec9` byte-for-byte.
- Native PHP 8.4.29 without mbstring: direct standalone 404 fixture using that archive failed at the unguarded mb_substr call, exit 255.
- In a disposable actual WordPress 7.2 installation using the SQLite Database Integration drop-in and WP_DEBUG, core provides an mb_substr compatibility function even without mbstring. The public 4.8.3 archive activated silently and a real missing URL returned 404 and logged its sanitized path. No plugin-originated WordPress HTTP attempts were recorded. This does not reproduce the fatal in ordinary WordPress 7.2 and does not establish behavior in every host.

## Candidate results
- Guard the optional function and use a UTF-8-safe bounded PCRE fallback; preserve the 300-character cap, query exclusion, distinct referrer host, and no outbound requests.
- Standalone new regression: 8/8 with native mbstring disabled, 8/8 with it enabled; 11 total source test suites, 362 passing assertions; PHP lint 48 files; JS check four files; version contract and assets passed.
- Local candidate ZIP SHA-256: `2700872dde49d906a1ef46a1ca910dd551e1524ba4c5a82e9f8d45e3f163887b`. Archive validator passed, 40 runtime files, only engagement class and version/readme/POT metadata changed.
- Exact candidate archive over the previous disposable installation preserved the 404 history and active plugin; version 4.8.4, silent reactivation, real HTTP 404 and correct recorded path, zero WP debug log bytes and zero plugin-originated HTTP attempts. No external WordPress HTTP calls were allowed during this check.

## Remaining release gate
This is a candidate, not a published build. The full prescribed MariaDB/MySQL, PHP minimum/version matrix, 4.7.1 upgrade, WooCommerce, Plugin Check and release process remain separate acceptance steps. Rebuild from the reviewed tagged commit and verify the exact public ZIP before publishing. Do not delete the plugin during upgrades or change the live WordPress.org listing before approval.
