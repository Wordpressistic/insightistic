# Updating Insightistic 4.7.1 to 4.8.2

## Before updating

1. Make a restorable backup of the WordPress database and files.
2. Record the current Insightistic version and confirm the existing site connection/pairing status.
3. Keep the existing plugin installed.

## Update in place

Use the WordPress Plugins screen to upload/replace Insightistic with the reviewed 4.8.2 package, or install the package as an update through the site's normal deployment process. Do not delete Insightistic first and do not use the uninstall flow. Deleting the plugin may run its uninstall cleanup and remove saved settings and pairing.

After the update, confirm that Insightistic remains active and the saved settings and site connection are still present. If the update fails, restore the backup and investigate before retrying.

## Engagement tracking

Version 4.8.2 removes persistent browser cookies and sends a page-scoped in-memory client ID. It no longer transmits full URLs, query strings or fragments, raw search terms, form data, visible text, file names or media URLs. The page location sent to GA4 is the site origin only.

Engagement tracking is controlled by the administrator setting. This plugin does not display a visitor-consent prompt. Configure your site's consent platform before enabling tracking when visitor permission is required by your policy. Turning the setting off prevents future events; it does not delete events already stored in GA4.

## IndexNow

IndexNow now requires its explicit Settings switch for both the connected Insightistic route and the direct account-free route. If WordPress Settings > Reading has “Discourage search engines from indexing this site” enabled, new URLs are not queued and previously queued URLs are discarded at flush. Turning the IndexNow switch off also prevents forwarding and discards pending URLs.
