<?php
/**
 * Settings
 */

namespace GoogleDriveUploadForWooCommerce;

defined( 'ABSPATH' ) || exit;

/**
 * Names and defaults for plugin settings
 */
final class Settings {

	/**
	 * Row in wp_options that will hold every setting
	 */
	public const OPTION_NAME = 'gduwc_settings';

	/**
	 * ID of file uploads tab in WooCommerce settings
	 */
	public const TAB_ID = 'gduwc';

	/**
	 * File type options by extension
	 */
	public const FILE_TYPES = array(
		'mp4' => 'MP4',
		'mov' => 'MOV',
		'pdf' => 'PDF',
		'jpg' => 'JPEG',
		'png' => 'PNG',
	);

	/**
	 * Default values until admin changes settings
	 *
	 * @return array
	 */
	public static function defaults(): array {
		return array(
			'allowed_types' => array_keys( self::FILE_TYPES ),
			'max_file_size' => 1024,
			'client_id'     => '',
			'client_secret' => '',
		);
	}

	/**
	 * Returns a saved setting or its default value
	 *
	 * @param string $key Setting key
	 * @return mixed
	 */
	public static function get( string $key ): mixed {
		$saved = get_option( self::OPTION_NAME, array() );

		if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
			return $saved[ $key ];
		}

		return self::defaults()[ $key ] ?? null;
	}

	/**
	 * Returns the address of one of the plugin's settings pages
	 *
	 * @param string $section Section key (optional), leave empty for general section
	 * @return string
	 */
	public static function settings_url( string $section = '' ): string {
		$admin_url = admin_url( 'admin.php?page=wc-settings&tab=' . self::TAB_ID );
		return '' === $section ? $admin_url : $admin_url . '&section=' . $section;
	}

}
