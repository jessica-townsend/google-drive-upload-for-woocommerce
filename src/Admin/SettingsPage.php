<?php
/**
 * Settings Page
 */

namespace GoogleDriveUploadForWooCommerce\Admin;

use GoogleDriveUploadForWooCommerce\Settings;
use WC_Admin_Settings;
use WC_Settings_Page;

defined( 'ABSPATH' ) || exit;

/**
 * Adds a file uploads tab to WooCommerce settings
 */
final class SettingsPage extends WC_Settings_Page {

	/**
	 * Construct
	 */
	public function __construct() {
		$this->id = Settings::TAB_ID;
		$this->label = __( 'File uploads', 'google-drive-upload-for-woocommerce' );

		parent::__construct();
	}
}
