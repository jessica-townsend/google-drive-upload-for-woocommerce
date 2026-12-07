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

	/**
	 * Returns the fields shown on the tab.
	 *
	 * @return array[]
	 */
	protected function get_settings_for_default_section() {
		return array(
			array(
				'type'  => 'title',
				'title' => __( 'Upload restrictions', 'google-drive-upload-for-woocommerce' ),
			),
			array(
				'id'       => Settings::OPTION_NAME . '[allowed_types]',
				'title'    => __( 'Allowed file types', 'google-drive-upload-for-woocommerce' ),
				'desc_tip' => __( 'Customers can only upload files of these types.', 'google-drive-upload-for-woocommerce' ),
				'type'     => 'multiselect',
				'class'    => 'wc-enhanced-select',
				'options'  => Settings::FILE_TYPES,
				'default'  => Settings::DEFAULTS['allowed_types'],
			),
			array(
				'id'                => Settings::OPTION_NAME . '[max_file_size]',
				'title'             => __( 'Maximum file size (MB)', 'google-drive-upload-for-woocommerce' ),
				'desc_tip'          => __( 'Uploads larger than this are rejected.', 'google-drive-upload-for-woocommerce' ),
				'type'              => 'number',
				'default'           => Settings::DEFAULTS['max_file_size'],
				'custom_attributes' => array(
					'min'  => 1,
					'step' => 1,
				),
			),
			array(
				'type' => 'sectionend',
			),
		);
	}
}
