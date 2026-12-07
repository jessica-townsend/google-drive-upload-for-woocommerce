<?php
/**
 * Plugin
 */

namespace GoogleDriveUploadForWooCommerce;

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined( 'ABSPATH' ) || exit;

/**
 * Starts the plugin
 */
final class Plugin {

	public const VERSION = '0.1.0';
	
	/**
	 * Construct
	 * 
	 * @param string $file Full path to main plugin file
	 */
	public function __construct( private readonly string $file ) {}

	/**
	 * Registers the plugin's hooks
	 */
	public function boot(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		add_action( 'before_woocommerce_init', array( $this, 'declare_compatibility' ) );
		add_filter( 'woocommerce_get_settings_pages', array( $this, 'register_settings_page' ) );
	}

	/**
	 * Declares compatibility with optional WooCommerce features
	 */
	public function declare_compatibility(): void {
		FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->file );
	}

	/**
	 * Adds the File uploads tab to WooCommerce settings.
	 *
	 * @param array $pages Settings pages WooCommerce will show.
	 * @return array
	 */
	public function register_settings_page( $pages ) {
		$pages[] = new Admin\SettingsPage();

		return $pages;
	}
}
