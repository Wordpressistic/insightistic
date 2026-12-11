#!/bin/sh
set -eu
wp --path=/var/www/html --allow-root option update insightistic_addons '{"woocommerce_pro":1}' --format=json
wp --path=/var/www/html --allow-root plugin deactivate woocommerce
wp --path=/var/www/html --allow-root eval '$woo = new Insightistic_Woocommerce(); echo $woo->is_active() ? "Woo path unexpectedly active" : "PASS: Woo path reports inactive without WooCommerce"; if ($woo->is_active()) { exit(1); }'