<?php
/**
 * Frontend functionality for StealthGuard.
 *
 * @package StealthGuard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initiate hooks to apply the selective settings.
 */
class StealthGuard_Frontend {
	/**
	 * Holds plugin settings
	 *
	 * @var array
	 */
	private $settings;

	/**
	 * Class Constructor.
	 */
	public function __construct() {
		$this->settings = get_option( 'stealthguard_settings', array() );

		// Disable theme/plugin editor if enabled.
		if ( ! empty( $this->settings['disable_editors'] ) ) {
			if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
				define( 'DISALLOW_FILE_EDIT', true );
			}

			add_filter( 'user_has_cap', array( $this, 'disable_file_edit_caps' ), 10, 1 );
		}

		add_action( 'init', array( $this, 'init_hooks' ) );
		if ( ! is_admin() ) {
			add_action( 'wp_head', array( $this, 'remove_metadata' ), 1 );
			add_filter( 'rest_authentication_errors', array( $this, 'disable_rest_api' ) );
		}
	}

	/**
	 * Disable theme/plugin editor capabilities.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $allcaps All capabilities for the user.
	 *
	 * @return array Modified capabilities.
	 */
	public function disable_file_edit_caps( $allcaps ) {
		$allcaps['edit_files'] = false;

		return $allcaps;
	}

	/**
	 * Disable REST API if selected.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param WP_Error|bool|null $result Current authentication result.
	 *
	 * @return WP_Error|bool|null
	 */
	public function disable_rest_api( $result ) {
		if ( ! empty( $this->settings['disable_rest_api'] ) ) {
			if ( ! is_user_logged_in() ) {
				return new WP_Error( 'rest_disabled', __( 'REST API restricted.', 'stealthguard' ), array( 'status' => 403 ) );
			}
		}

		return $result;
	}

	/**
	 * Enqueue JS for frontend idle logout
	 */
	public function enqueue_scripts() {
		$settings = wp_parse_args( get_option( 'stealthguard_settings', array() ), $this->settings );

		if ( is_user_logged_in() ) {
			wp_enqueue_script(
				'stealthguard-logout-user',
				plugins_url(
					'/assets/js/idle-logout-' . STEALTHGUARD_VERSION . '.min.js',
					STEALTHGUARD_FILE
				),
				array(),
				STEALTHGUARD_VERSION,
				array(
					'strategy'  => 'async',
					'in_footer' => true,
				)
			);
			wp_localize_script(
				'stealthguard-logout-user',
				'StealthGuardSettings',
				array(
					'logout_idle_users' => intval( $settings['logout_idle_users'] ),
					'logout_url'        => wp_login_url(),
				)
			);
		}
	}

	/**
	 * Redirect failed login attempts back to custom login URL.
	 */
	public function handle_failed_login( $username ) {
		$slug = trim( sanitize_text_field( $this->settings['custom_login_url'] ), '/' );
		$url  = home_url( "/{$slug}/?login=failed" );

		wp_safe_redirect( $url );
		exit;
	}


	/**
	 * Trigger hooks to redirect /wp-admin and wp-login. Also, trigger hooks to
	 * logout idle users.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function init_hooks() {
		// Protect login and admin.
		$this->redirect_admin_login();

		add_filter( 'login_errors', array( $this, 'login_error_message' ) );
		add_action( 'template_redirect', array( $this, 'redirect_admin_login' ) );
		add_action( 'wp_login_failed', array( $this, 'handle_failed_login' ) );

		if ( is_user_logged_in() ) {
			// Auto-logout users.
			if ( isset( $this->settings['logout_idle_users'] )
				&& 0 < (int) $this->settings['logout_idle_users']
			) {
				$this->timeout_idle_user();
				add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
			}
		}
	}

	/**
	 * Show generic login error message.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function login_error_message() {
		if ( ! empty( $this->settings['custom_login_error_messages'] ) ) {
			return 'The User or Password you entered is incorrect.';
		}
	}

	/**
	 * Force /wp-login.php to homepage if custom login URL is defined.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function redirect_admin_login() {
		$slug = trim( sanitize_text_field( $this->settings['custom_login_url'] ), '/' );

		// Exit if no slug defined.
		if ( empty( $slug ) || ! isset( $_SERVER, $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$request = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		$request = trim( $request, '/' );

		/* Load login form if accessing custom slug (with or without ?params) */
		if ( 0 === strpos( $request, $slug ) ) {
			global $errors;

			if ( ! is_wp_error( $errors ) ) {
				$errors = new WP_Error();
			}

			// Show error if /custom-login/?login=failed
			if ( isset( $_GET['login'] ) && $_GET['login'] === 'failed' ) {
				$errors->add( 'login_failed', __( 'The User or Password you entered is incorrect.' ) );
			}

			require_once ABSPATH . 'wp-login.php';
			exit;
		}

		if ( false !== strpos( $request, 'wp-login.php' ) ) {
			if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
				return; // allow login to process
			}

			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		if ( false !== strpos( $request, 'wp-admin' ) && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	}

	/**
	 * Remove metadata based on settings.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function remove_metadata() {
		// Remove REST API Links in HTTP Headers.
		if ( ! empty( $this->settings['remove_rest_api_discovery_link'] ) ) {
			remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		}

		/**
		 * Remove metadata from the <head>.
		 */
		if ( ! empty( $this->settings['remove_wp_generator'] ) ) {
			remove_action( 'wp_head', 'wp_generator' );
		}

		if ( ! empty( $this->settings['remove_shortlinks'] ) ) {
			remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
		}

		if ( ! empty( $this->settings['remove_oembed_discovery'] ) ) {
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		}

		if ( ! empty( $this->settings['remove_rest_output_links'] ) ) {
			remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
		}

		if ( ! empty( $this->settings['remove_rsd_link'] ) ) {
			remove_action( 'wp_head', 'rsd_link' );
		}

		if ( ! empty( $this->settings['remove_wlwmanifest'] ) ) {
			remove_action( 'wp_head', 'wlwmanifest_link' );
		}

		if ( ! empty( $this->settings['remove_feed_links'] ) ) {
			remove_action( 'wp_head', 'feed_links', 2 );
			remove_action( 'wp_head', 'feed_links_extra', 3 );
		}

		if ( ! empty( $this->settings['remove_site_icon'] ) ) {
			remove_action( 'wp_head', 'wp_site_icon' );
		}

		/*
		 * Remove DNS prefetch tags.
		 */
		if ( ! empty( $this->settings['remove_dns_prefetch'] ) ) {
			remove_action( 'wp_head', 'wp_resource_hints', 2 );
		}
	}

	/**
	 * Initialize PHP automatic idle logout.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function timeout_idle_user() {
		$last_active = get_user_meta( $user_id, 'stealthguard_last_active', true );
		if ( $last_active ) {
			$timeout = (int) $this->settings['logout_idle_users'];
			$user_id = get_current_user_id();
			if ( time() - intval( $last_active ) > $timeout ) {
					wp_logout();
					wp_safe_redirect( wp_login_url() );
					exit;
			}
		}

		update_user_meta( $user_id, 'stealthguard_last_active', time() );
	}
}

new StealthGuard_Frontend();
