<?php

namespace GoogleDriveUploadForWooCommerce;

use Automattic\WooCommerce\Utilities\FeaturesUtil;

defined( 'ABSPATH' ) || exit;

/**
 * Starts the plugin
 */
final class Plugin {
	
	public const VERSION = '0.1.0';

	public const MIN_WC_VERSION = '11.0';
	
	/**
	 * Construct
	 * 
	 * @param string $file
	 */
	public function __construct( private readonly string $file ) {}

	/**
	 * Boot
	 */
	public function boot(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		add_action( 'before_woocommerce_init', array( $this, 'declare_compatibility' ) );
	}

	/**
	 * Declare Compatibility
	 */
	public function declare_compatibility(): void {
		FeaturesUtil::declare_compatibility( 'custom_order_tables', $this->file );
	}
}