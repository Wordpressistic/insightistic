# WordPress.org existing-queue package notes — Insightistic 4.8.2

**Status: uploaded to the existing `insightistic` review queue on December 10, 2026.** WordPress.org confirmed the 4.8.2 upload and saved additional information. Do not create a duplicate listing. The original reviewer checklist remains unknown, the optional reply remains unsent, and Dot re-review is not verified. Upload is not approval or release clearance.

## Candidate artifact

- ZIP: `dist/insightistic.4.8.2.zip` (1,242,393 bytes; 40 entries)
- SHA-256: `a4ce21ff795854add731c4a65a13da7e3191585d7fce3b74931e9c63406ba075`
- Checksum sidecar matches. The exact package passed local ZIP validation and JOLLEY's package-integrity review; this does not clear Dot's audit or the WordPress.org review checklist.
- Public 4.8.1 is immutable. Its previously verified ZIP SHA-256 is `1a55bb591ab38523384dcd2b7c8c13c1ed2d13e66ffff52db756cc46d12702fd`; do not replace those bytes.

## Candidate changes to disclose

- Engagement tracking now requires both the administrator's module switch and a visitor's positive `statistics` grant through a CMP integrated with WP Consent API in opt-in mode. The API does not show a consent prompt. Missing consent integration/grant, denial or withdrawal blocks tracking; the collector rechecks the live consent cookie to reject stale cached-page requests. The tracker sends only the site origin and allowlisted event values, uses no cookies/browser storage, and drops raw paths, queries, form data and text.
- IndexNow is separate from visitor analytics consent. The Settings switch is the explicit administrator authorization for both routes. Connected sites send to `https://api.insightistic.com/api/connector/v1/indexnow/submit`; unconnected sites send to `https://api.indexnow.org/indexnow`. With WordPress “Discourage search engines from indexing this site” enabled, neither route enqueues nor forwards URLs. Turning off the switch or discouraging indexing clears pending URLs so they cannot be submitted later.
- Credential documentation distinguishes the optional external `INSIGHTISTIC_ENCRYPTION_KEY` from the default site-specific key stored in the same WordPress database as ciphertext. Existing encrypted settings and legacy decrypt/migration behavior are preserved.

## Verification receipt

- `npm run release:check`: PASS; 9 suites, 46 PHP files linted, assets/JS and exact ZIP validation passed.
- Strict WordPress Plugin Check on this exact ZIP: 0 errors, 0 warnings.
- WordPress.org Readme Validator on the packaged final `readme.txt`: no errors or warnings; one optional note says no donate link was found.
- WordPress 7.2 runtime checks with all IndexNow HTTP intercepted: paired opt-out and legacy `auto_submit_enabled=yes` sent nothing; fresh publish was blocked; changes to the feature switch or WordPress visibility setting immediately cleared queued URLs; off/hidden flush paths sent nothing; positive paired and direct opt-ins each made one intercepted request to the documented destination.
- WP Consent API browser fixture on the installed final package: normal and minified trackers each passed fresh, denied, granted, late opt-in, missing API, opt-out and disabled cases (14/14). Browser beacons were intercepted; no analytics request left the browser.
- 4.7.1-to-4.8.2 in-place update on the exact ZIP: PASS; synthetic property ID, measurement ID, connector key ID and decrypted pairing secret survived.
- JOLLEY independently verified this exact final hash, all 40 ZIP/source entries, explicit paired/direct gates, immediate queue clearing, and absence of test artifacts. JOLLEY ran no tests or network calls.
- Disposable project `insightistic-plugin-4-8-2-qa`, its network and synthetic database volume were removed after checks.

## Review items still open

The existing queue now has this package, but the WordPress.org portal still shows owner action is required on its November 2 email. The original checklist has not been located; do not invent its requested changes or send the separate reply draft. Dot's re-review of this ZIP is unverified. Do not claim approval or public release. No tag, merge, GitHub release, or production deployment has occurred. The exact uploaded package hash remains unchanged.