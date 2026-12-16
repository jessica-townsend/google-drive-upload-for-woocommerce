<?php
/**
 * Tokens
 */

namespace GoogleDriveUploadForWooCommerce\Drive;

defined( 'ABSPATH' ) || exit;

/**
 * Stores the Google tokens for the connected account
 */
final class Tokens {

	/**
	 * Row in wp_options to hold the tokens
	 */
	private const OPTION_NAME = 'gduwc_drive_tokens';

	/**
	 * Saves the tokens from Google's response
	 *
	 * @param array $response Decoded JSON from Google's token endpoint
	 */
	public static function save( array $response ): void {
		update_option(
			self::OPTION_NAME,
			array(
				'refresh_token' => (string) $response['refresh_token'],
				'access_token'  => (string) ( $response['access_token'] ?? '' ),
				'expires_at'    => time() + (int) ( $response['expires_in'] ?? 0 ),
			),
			false
		);
	}

	/**
	 * Checks if the saved option has token set
	 *
	 * @return bool
	 */
	public static function is_connected(): bool {
		$tokens = get_option( self::OPTION_NAME, array() );
		return ! empty( $tokens['refresh_token'] );
	}

	/**
	 * Removes connection
	 */
	public static function delete(): void {
		delete_option( self::OPTION_NAME );
	}
}
