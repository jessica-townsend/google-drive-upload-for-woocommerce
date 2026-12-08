<?php
/**
 * Settings Page
 */

namespace GoogleDriveUploadForWooCommerce\Admin;

use GoogleDriveUploadForWooCommerce\Settings;
use GoogleDriveUploadForWooCommerce\Drive\OAuth;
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

		add_filter(
			'woocommerce_admin_settings_sanitize_option_' . Settings::OPTION_NAME,
			array( $this, 'sanitize_option' ),
			10,
			2
		);
	}

	/**
	 * Returns sections under the plugin's settings tab
	 *
	 * @return array
	 */
	protected function get_own_sections() {
		return array(
			''      => __( 'General', 'google-drive-upload-for-woocommerce' ),
			'drive' => __( 'Google Drive', 'google-drive-upload-for-woocommerce' ),
		);
	}

	/**
	 * Returns the fields for the Google Drive settings section
	 *
	 * @return array[]
	 */
	protected function get_settings_for_drive_section() {
		$desc = sprintf(
			/* translators: %s: redirect URI. */
			__( 'Add this redirect URI as an authorized redirect URI in Google Cloud. %s' ),
			'<code>' . esc_html( OAuth::redirect_uri() . '</code>' )
		);

		return array(
			array(
				'type'  => 'title',
				'title' => __( 'Google Drive', 'google-drive-upload-for-woocommerce' ),
				'desc'  => __( $uri_desc, 'google-drive-upload-for-woocommerce' ),
			),
			array(
				'id'    => Settings::OPTION_NAME . '[client_id]',
				'title' => __( 'Client ID', 'google-drive-upload-for-woocommerce' ),
				'type'  => 'text',
			),
			array(
				'id'    => Settings::OPTION_NAME . '[client_secret]',
				'title' => __( 'Client Secret', 'google-drive-upload-for-woocommerce' ),
				'type'  => 'password',
			),
			array(
				'type' => 'sectionend',
			),
		);
	}

	/**
	 * Returns the fields for the default settings section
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
				'default'  => Settings::defaults()['allowed_types'],
			),
			array(
				'id'                => Settings::OPTION_NAME . '[max_file_size]',
				'title'             => __( 'Maximum file size (MB)', 'google-drive-upload-for-woocommerce' ),
				'desc_tip'          => __( 'Uploads larger than this are rejected.', 'google-drive-upload-for-woocommerce' ),
				'type'              => 'number',
				'default'           => Settings::defaults()['max_file_size'],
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

	/**
	 * Checks submitted values before saving
	 *
	 * @param mixed $value  Submitted value
	 * @param array $option Field definition from get_settings_for_default_section()
	 * @return mixed
	 */
	public function sanitize_option( $value, array $option ) {
		return match ( $option['id'] ) {
			Settings::OPTION_NAME . '[allowed_types]' => $this->sanitize_allowed_types( $value ),
			Settings::OPTION_NAME . '[max_file_size]' => $this->sanitize_max_file_size( $value ),
			default                                   => $value,
		};
	}

	/**
	 * Keeps only known file types and requires at least one
	 *
	 * @param mixed $value Submitted file types.
	 * @return string[]|null
	 */
	private function sanitize_allowed_types( $value ): ?array {
		$types = array_values( array_intersect( (array) $value, array_keys( Settings::FILE_TYPES ) ) );

		if ( ! $types ) {
			WC_Admin_Settings::add_error( __( 'Choose at least one allowed file type.', 'google-drive-upload-for-woocommerce' ) );
			return null;
		}

		return $types;
	}

	/**
	 * Requires a file size of at least 1 MB
	 *
	 * @param mixed $value Submitted size in MB
	 */
	private function sanitize_max_file_size( $value ): ?int {
		$size = absint( $value );

		if ( $size < 1 ) {
			WC_Admin_Settings::add_error( __( 'Maximum file size must be at least 1 MB.', 'google-drive-upload-for-woocommerce' ) );
			return null;
		}

		return $size;
	}
}
