#!/bin/sh
set -eu
expected_471_sha='38f04d0e5ddd1e625101cec555fdf7ce4242d93712c625321b166854e2569b6d'
actual_471_sha=$(sha256sum /olders/insightistic.4.7.1.zip | awk '{print $1}')
if [ "$actual_471_sha" != "$expected_471_sha" ]; then
	echo "4.7.1 fixture SHA-256 mismatch: $actual_471_sha" >&2
	exit 1
fi
echo "Verified official 4.7.1 fixture SHA-256: $actual_471_sha"
wp --path=/var/www/html --allow-root plugin install /olders/insightistic.4.7.1.zip --force --activate
wp --path=/var/www/html --allow-root plugin get insightistic --field=version
wp --path=/var/www/html --allow-root option update insightistic_property_id 123456789
wp --path=/var/www/html --allow-root option update insightistic_measurement_id G-TESTMEAS
wp --path=/var/www/html --allow-root option update insightistic_connector_key_id synthetic-qa-key
wp --path=/var/www/html --allow-root eval 'require_once WP_PLUGIN_DIR . "/insightistic/includes/class-insightistic-encryption.php"; update_option("insightistic_connector_secret", Insightistic_Encryption::encrypt("synthetic-pairing-secret"), false); echo "seeded\n";'
wp --path=/var/www/html --allow-root plugin install /dist/insightistic.4.8.2.zip --force --activate
wp --path=/var/www/html --allow-root plugin get insightistic --field=version
wp --path=/var/www/html --allow-root option get insightistic_property_id
wp --path=/var/www/html --allow-root option get insightistic_measurement_id
wp --path=/var/www/html --allow-root option get insightistic_connector_key_id
wp --path=/var/www/html --allow-root eval 'require_once WP_PLUGIN_DIR . "/insightistic/includes/class-insightistic-encryption.php"; echo Insightistic_Encryption::decrypt_stored("insightistic_connector_secret");'
wp --path=/var/www/html --allow-root plugin get insightistic --field=status
