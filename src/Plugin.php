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
	}

	/**
	 * Declares compatibility with optional WooCommerce features
	 */
	public function declare_compatibility(): void {
		FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->file );
	}
}
