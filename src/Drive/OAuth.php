<?php
/**
 * OAuth
 */

namespace GoogleDriveUploadForWooCommerce\Drive;

use GoogleDriveUploadForWooCommerce\Settings;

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
	 * The action that starts the sign in
	 */
	public const CONNECT_ACTION = 'gduwc_drive_connect';

	/**
	 * Google's sign in page
	 */
	private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

	/**
	 * Access to files this plugin creates and nothing else
	 */
	private const SCOPE = 'https://www.googleapis.com/auth/drive.file';

	/**
	 * Returns the address Google redirects to after sign in
	 *
	 * @return string
	 */
	public static function redirect_uri(): string {
		return admin_url( 'admin-post.php?action=' . self::CALLBACK_ACTION );
	}

	/**
	 * Returns the link for the connect button
	 *
	 * @return string
	 */
	public static function connect_url(): string {
		return wp_nonce_url(
			admin_url( 'admin-post.php?action=' . self::CONNECT_ACTION ),
			self::CONNECT_ACTION
		);
	}

	/**
	 * Registers the sign in handlers
	 */
	public function register(): void {
		add_action( 'admin_post_' . self::CONNECT_ACTION, array( $this, 'start' ) );
	}

	/**
	 * Redirects to Google to approve access
	 */
	public function start(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to connect to Google Drive.', 'google-drive-upload-for-woocommerce' ), 403 );
		}

		check_admin_referer( self::CONNECT_ACTION );

		$client_id = (string) Settings::get( 'client_id' );

		if ( '' === $client_id ) {
			wp_die( esc_html__( 'Save a client ID before attempting to connect to Google Drive', 'google-drive-upload-for-woocommerce' ) );
		}

		$state = wp_generate_password( 32, false );
		set_transient( $this->state_key(), $state, 10 * MINUTE_IN_SECONDS );

		$query = http_build_query(
			array(
				'client_id'     => $client_id,
				'redirect_uri'  => self::redirect_uri(),
				'response_type' => 'code',
				'scope'         => self::SCOPE,
				'access_type'   => 'offline',
				'prompt'        => 'consent',
				'state'         => $state,
			),
			'',
			'&',
			PHP_QUERY_RFC3986
		);

		wp_redirect( self::AUTH_URL . '?' . $query );
		exit;
	}

	/**
	 * Returns the transient name for the user's sign in state
	 *
	 * @return string
	 */
	private function state_key(): string {
		return 'gduwc_oauth_state_' . get_current_user_id();
	}
}
