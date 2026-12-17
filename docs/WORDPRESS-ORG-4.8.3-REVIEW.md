# Insightistic 4.8.3 review candidate

Prepared 17 December 2026 from plugin main cd83714. No release, upload or email sent.

## Reproduction

1. Install the release ZIP on a fresh WordPress site with debugging enabled. Also test an upgrade from 4.8.2. Run the PHP suites, asset checks and ZIP validator per RELEASING.md.
2. With Cloud AI disconnected, load analytics, then choose Print / Save PDF. Verify the popup contains the loaded metrics and no report charge request occurs. Optional hosted analysis remains separate.
3. On an isolated test site with pretty permalinks, enable direct IndexNow and provision a local key using Insightistic_IndexNow::ensure_key(). Request its home-relative verification URL before and after refreshing permalinks. Expect only the key as plain text, no filesystem write. A different key and the disabled route must return 404. The host must forward missing .txt requests to WordPress. Legacy physical files are not deleted.
4. In System Status, submit malformed JSON, then an export with unknown nested add-on and email keys, invalid addresses and times. Verify rejection of malformed JSON and inspect stored options for known fields only. Consent switches require local opt-in. Run tests/test-review-input.php for additional cases.

## Local verification

WordPress 7.0.2 with SQLite, PHP 8.4.28, WP_DEBUG on. The archived 4.8.2 upload was activated before testing the upgrade. A separate empty table prefix was used for clean activation. Edge exercised the overview with a simulated analytics response, print popup, settings, account and system status pages and import form. HTTP checks covered direct IndexNow and opt-out. WordPress core update checks warned because external HTTP was blocked. No plugin PHP diagnostics observed. Live provider calls, full WooCommerce integration, external key verification, multisite and other server configurations remain unverified.
