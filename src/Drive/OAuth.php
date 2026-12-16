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
	 * The action that disconnects the Google account
	 */
	public const DISCONNECT_ACTION = 'gduwc_drive_disconnect';

	/**
	 * Google's sign in page
	 */
	private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

	/**
	 * Access to files this plugin creates and nothing else
	 */
	private const SCOPE = 'https://www.googleapis.com/auth/drive.file';

	/**
	 * Google's token endpoint
	 */
	private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

	/**
	 * Registers the sign in handlers
	 */
	public function register(): void {
		add_action( 'admin_post_' . self::CONNECT_ACTION, array( $this, 'start' ) );
		add_action( 'admin_post_' . self::CALLBACK_ACTION, array( $this, 'finish' ) );
		add_action( 'admin_post_' . self::DISCONNECT_ACTION, array( $this, 'disconnect' ) );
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
	 * Handles Google's redirect after approval or denial of access
	 */
	public function finish(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to connect Google Drive.', 'google-drive-upload-for-woocommerce' ), 403 );
		}

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Google redirect can't provide nonce, state checks protect instead.
		$state = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
		$code  = isset( $_GET['code'] ) ? sanitize_text_field( wp_unslash( $_GET['code'] ) ) : '';
		$error = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : '';
		// phpcs:enable

		$saved_state = get_transient( $this->state_key() );
		delete_transient( $this->state_key() );

		if ( ! is_string( $saved_state ) || '' === $state || ! hash_equals( $saved_state, $state ) ) {
			$this->fail( __( 'This sign-in link is expired or was started externally. Try connecting again.', 'google-drive-upload-for-woocommerce' ) );
		}

		if ( '' !== $error || '' === $code ) {
			$this->fail( __( 'Google did not grant access. Try connecting again.', 'google-drive-upload-for-woocommerce' ) );
		}

		Tokens::save( $this->request_tokens( $code ) );
		wp_safe_redirect( Settings::settings_url( 'drive' ) );
		exit;
	}

	/**
	 * Disconnects Google account
	 */
	public function disconnect(): void {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to disconnect from Google Drive.', 'google-drive-upload-for-woocommerce' ), 403 );
		}

		check_admin_referer( self::DISCONNECT_ACTION );

		Tokens::delete();

		wp_safe_redirect( Settings::settings_url( 'drive' ) );

		exit;
	}

	/**
	 * Requests tokens in exchange with a one-time code
	 *
	 * @param string $code Code from Google's redirect
	 * @return array Decoded token response
	 */
	private function request_tokens( string $code ): array {
		$response = wp_remote_post(
			self::TOKEN_URL,
			array(
				'timeout' => 15,
				'body'    => array(
					'code'          => $code,
					'client_id'     => (string) Settings::get( 'client_id' ),
					'client_secret' => (string) Settings::get( 'client_secret' ),
					'redirect_uri'  => self::redirect_uri(),
					'grant_type'    => 'authorization_code',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			$this->fail( $response->get_error_message() );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( 200 !== wp_remote_retrieve_response_code( $response ) || ! is_array( $body ) ) {
			$reason = is_array( $body ) && isset( $body['error'] ) ? (string) $body['error'] : '';

			/* translators: %s: error code from Google */
			$this->fail( sprintf( __( 'Google rejected the sign-in. %s', 'google-drive-upload-for-woocommerce' ), $reason ) );
		}

		if ( empty( $body['refresh_token'] ) || ! str_contains( (string) ( $body['scope'] ?? '' ), self::SCOPE ) ) {
			$this->fail( __( 'Google Drive access was not granted. Connect again and allow access to Drive files.', 'google-drive-upload-for-woocommerce' ) );
		}

		return $body;
	}

	/**
	 * Stops the request and shows an error
	 *
	 * @param string $message Plain text explaining what's wrong
	 */
	private function fail( string $message ): never {
		wp_die(
			esc_html( $message ),
			esc_html__( 'Google Drive connection failed.', 'google-drive-upload-for-woocommerce' ),
			array(
				'response' => 400,
				'link_url' => Settings::settings_url( 'drive' ),
				'link_text' => esc_html__( 'Back to Google Drive settings', 'google-drive-upload-for-woocommerce' ),
			)
		);
	}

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
	 * Returns the link for the disconnect button
	 *
	 * @return string
	 */
	public static function disconnect_url(): string {
		return wp_nonce_url(
			admin_url( 'admin-post.php?action=' . self::DISCONNECT_ACTION ),
			self::DISCONNECT_ACTION
		);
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
