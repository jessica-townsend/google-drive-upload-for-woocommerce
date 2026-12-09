<?php
/**
 * Plugin
 */

namespace GoogleDriveUploadForWooCommerce;

use GoogleDriveUploadForWooCommerce\Drive\OAuth;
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
		add_filter( 'plugin_action_links_' . plugin_basename( $this->file ), array( $this, 'add_action_links' ) );

		( new OAuth() )->register();
	}

	/**
	 * Declares compatibility with optional WooCommerce features
	 */
	public function declare_compatibility(): void {
		FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->file );
	}

	/**
	 * Adds the File Uploads tab to WooCommerce settings
	 *
	 * @param array $pages Settings pages WooCommerce will show
	 * @return array
	 */
	public function register_settings_page( $pages ): array {
		$pages[] = new Admin\SettingsPage();

		return $pages;
	}

	/**
	 * Adds a settings link to the plugin row
	 *
	 * @param array $links Action links for the plugin
	 * @return array
	 */
	public function add_action_links( $links ): array {
		$settings_url = admin_url( 'admin.php?page=wc-settings&tab=' . Settings::TAB_ID );
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( $settings_url ),
			esc_html__( 'Settings', 'google-drive-upload-for-woocommerce' )
		);

		return array( 'settings' => $settings_link ) + $links;
	}
}
