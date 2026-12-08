<?php
/**
 * OAuth
 */

namespace GoogleDriveUploadForWooCommerce\Drive;

defined( 'ABSPATH' ) || exit;

/**
 * Connects the plugin to a Google account
 */
final class OAuth {

	/**
	 * The action Google redirects back to
	 */
	public const CALLBACK_ACTION = 'gduwc_drive_callback';

	/**
	 * Returns the address Google redirects to after sign in
	 *
	 * @return string
	 */
	public static function redirect_uri(): string {
		return admin_url( 'admin-post.php?action=' . self::CALLBACK_ACTION );
	}
}
