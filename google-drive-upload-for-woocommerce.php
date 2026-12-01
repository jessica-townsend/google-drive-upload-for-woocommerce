<?php
/**
 * Plugin Name:          Google Drive Upload for WooCommerce
 * Description:          Adds a field on checkout for customers to upload a file directly to Google Drive.
 * Version:              0.1.0
 * Requires at least:    7.0
 * Requires PHP:         8.1
 * Requires Plugins:     woocommerce
 * WC requires at least: 11.0
 * WC tested up to:      11.3
 * Author:               Jessica Townsend
 * Author URI:           https://jessicatownsend.net
 * License:              GPL v3 or later
 * License URI:          https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:          google-drive-upload-for-woocommerce
 */

namespace GoogleDriveUploadForWooCommerce;

defined( 'ABSPATH' ) || exit;

if ( ! is_readable( __DIR__ . '/vendor/autoload.php' ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}

			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				esc_html__( 'Google Drive Upload for WooCommerce is missing its dependencies. Run composer install in the plugin folder.', 'google-drive-upload-for-woocommerce' )
			);
		}
	);

	return;
}

require_once __DIR__ . '/vendor/autoload.php';

add_action(
    'plugins_loaded',
    static function (): void {
        ( new Plugin( __FILE__ ) )->boot();
    }
);
