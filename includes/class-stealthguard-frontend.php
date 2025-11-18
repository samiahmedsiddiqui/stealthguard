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
	 * Holds plugin settings.
	 *
	 * @var array
	 * @access private
	 */
	private $settings;

	/**
	 * Flag to indicate if wp-login.php was requested directly.
	 *
	 * @var bool
	 * @access private
	 */
	private $wp_login_php = false;

	/**
	 * Class Constructor.
	 *
	 * Initializes settings and registers core hooks.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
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

		if ( ! empty( $this->settings['custom_login_url'] ) ) {
			// Core hooks for redirect and environment manipulation.
			add_action( 'plugins_loaded', array( $this, 'plugins_loaded' ), 9999 );
			add_action( 'wp_loaded', array( $this, 'wp_loaded' ) );

			// Filter login/logout URLs to use the custom slug.
			add_filter( 'login_url', array( $this, 'custom_login_url' ), 10, 3 );
			add_filter( 'logout_url', array( $this, 'custom_login_url' ), 10, 2 );
			add_filter( 'site_url', array( $this, 'site_url' ), 10, 3 );
			add_filter( 'network_site_url', array( $this, 'network_site_url' ), 10, 3 );
			add_filter( 'wp_redirect', array( $this, 'wp_redirect' ), 10, 1 );

			// Remove default admin redirect functionality when custom login is active.
			remove_action( 'template_redirect', 'wp_redirect_admin_locations', 1000 );
		}

		// Hook to change the displayed login error message (high priority).
		add_filter( 'login_errors', array( $this, 'change_login_error_message' ), 9999 );

		// General WordPress security/utility hooks.
		add_action( 'init', array( $this, 'init_hooks' ) );
		if ( ! is_admin() ) {
			add_action( 'wp_head', array( $this, 'remove_metadata' ), 1 );
			add_filter( 'rest_authentication_errors', array( $this, 'disable_rest_api' ) );
		}
	}

	/**
	 * Trigger hooks that rely on being loaded after setup.
	 *
	 * Handles admin/login redirects and idle user logout features.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function init_hooks() {
		// Only call redirect logic if the custom login URL is set in settings.
		if ( ! empty( $this->settings['custom_login_url'] ) ) {
			$this->redirect_admin_login();
		}

		if ( is_user_logged_in() ) {
			if ( isset( $this->settings['logout_idle_users'] ) && 0 < (int) $this->settings['logout_idle_users'] ) {
				$this->timeout_idle_user();
				add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
				add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
			}
		}
	}

	/**
	 * Determine if trailing slashes should be used based on permalink structure.
	 *
	 * @since 1.0.0
	 * @access private
	 *
	 * @return bool True if trailing slashes should be used, false otherwise.
	 */
	private function use_trailing_slashes() {
		return ( '/' === substr( get_option( 'permalink_structure' ), - 1, 1 ) );
	}

	/**
	 * Add or remove trailing slash based on permalink settings.
	 *
	 * @since 1.0.0
	 * @access private
	 *
	 * @param string $new_string The URL string.
	 *
	 * @return string The modified URL string.
	 */
	private function user_trailingslashit( $new_string ) {
		if ( $this->use_trailing_slashes() ) {
			return trailingslashit( $new_string );
		} else {
			return untrailingslashit( $new_string );
		}
	}

	/**
	 * Get the custom login slug set in settings.
	 *
	 * @since 1.0.0
	 * @access private
	 *
	 * @return string The custom login slug (e.g., 'secret-login').
	 */
	private function new_login_slug() {
		return trim( sanitize_title_with_dashes( $this->settings['custom_login_url'] ), '/' );
	}

	/**
	 * Get the full new login URL.
	 *
	 * Constructs the complete URL using the custom slug and permalink structure.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string $scheme The URL scheme (e.g., 'http', 'https'). Default null.
	 *
	 * @return string The new login URL.
	 */
	public function get_new_login_url( $scheme = null ) {
		$url = apply_filters( 'stealthguard_home_url', home_url( '/', $scheme ) );

		if ( get_option( 'permalink_structure' ) ) {
			return $this->user_trailingslashit( $url . $this->new_login_slug() );
		} else {
			return $url . '?' . $this->new_login_slug();
		}
	}

	/**
	 * Filter the site URL to rewrite wp-login.php references.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string $url The complete URL.
	 * @param string $path Path relative to the site url.
	 * @param string $scheme The scheme to use.
	 *
	 * @return string The modified URL.
	 */
	public function site_url( $url, $path, $scheme ) {
		return $this->filter_wp_login_php( $url, $scheme );
	}

	/**
	 * Filter the network site URL to rewrite wp-login.php references.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string $url The complete URL.
	 * @param string $path Path relative to the site url.
	 * @param string $scheme The scheme to use.
	 *
	 * @return string The modified URL.
	 */
	public function network_site_url( $url, $path, $scheme ) {
		return $this->filter_wp_login_php( $url, $scheme );
	}

	/**
	 * Filter the WP redirect location to rewrite wp-login.php references.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string $location The redirect URL.
	 *
	 * @return string The modified redirect URL.
	 */
	public function wp_redirect( $location ) {
		return $this->filter_wp_login_php( $location );
	}

	/**
	 * Main URL filtering function to replace wp-login.php with custom slug.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string      $url The URL string to filter.
	 * @param string|null $scheme The scheme to use for the new URL.
	 *
	 * @return string The modified URL string.
	 */
	public function filter_wp_login_php( $url, $scheme = null ) {
		if ( false !== strpos( $url, 'wp-login.php' ) ) {
			if ( is_ssl() ) {
				$scheme = 'https';
			}

			$args = explode( '?', $url );

			if ( isset( $args[1] ) ) {
				parse_str( $args[1], $args );

				// Preserve query arguments.
				$url = add_query_arg( $args, $this->get_new_login_url( $scheme ) );
			} else {
				$url = $this->get_new_login_url( $scheme );
			}
		}

		return $url;
	}

	/**
	 * Filter the standard login_url and logout_url to use the custom slug.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param string $url The original URL.
	 * @param string $redirect The redirect destination after login/logout.
	 * @param bool   $force_reauth Whether to force reauthorization.
	 *
	 * @return string The new custom login/logout URL.
	 */
	public function custom_login_url( $url, $redirect = '', $force_reauth = false ) {
		$new_url = $this->get_new_login_url();

		if ( 'logout_url' === current_filter() ) {
			$new_url = add_query_arg( 'action', 'logout', $new_url );
		}

		if ( ! empty( $redirect ) ) {
			$new_url = add_query_arg( 'redirect_to', rawurlencode( $redirect ), $new_url );
		}

		if ( $force_reauth ) {
			$new_url = add_query_arg( 'reauth', '1', $new_url );
		}

		return $new_url;
	}

	/**
	 * Intercept direct wp-login.php requests and set $pagenow environment for the custom slug request.
	 *
	 * Runs early on the 'plugins_loaded' hook.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @global string $pagenow
	 *
	 * @return void
	 */
	public function plugins_loaded() {
		global $pagenow;

		if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$request_uri    = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		$request        = wp_parse_url( rawurldecode( $request_uri ) );
		$new_login_slug = $this->new_login_slug();

		// 1. Intercept direct request to wp-login.php.
		if ( ! is_admin()
			&& (
				false !== strpos( rawurldecode( $request_uri ), 'wp-login.php' )
				|| (
					isset( $request['path'] )
					&& untrailingslashit( $request['path'] ) === site_url( 'wp-login', 'relative' )
				)
			)
		) {
			$this->wp_login_php = true;

			// Set a fake request URI to prevent WP from loading the template.
			$_SERVER['REQUEST_URI'] = $this->user_trailingslashit( '/' . str_repeat( '-/', 10 ) );

			// Set pagenow to index.php to prevent template loading.
			// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			$pagenow = 'index.php';
		} elseif (
			(
				isset( $request['path'] )
				&& untrailingslashit( $request['path'] ) === home_url( $new_login_slug, 'relative' )
			)
			|| (
				! get_option( 'permalink_structure' )
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				&& isset( $_GET[ $new_login_slug ] )
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				&& empty( $_GET[ $new_login_slug ] )
			)
		) {
			// 2. Intercept request to the custom login slug (This is the real request).

			// Trick WordPress into thinking it's the login page.
			$_SERVER['SCRIPT_NAME'] = $new_login_slug;

			// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			$pagenow = 'wp-login.php';
		}
	}

	/**
	 * Executes redirects and includes wp-login.php for custom URL request.
	 *
	 * Runs on the 'wp_loaded' hook.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @global string $pagenow
	 * @global string $error
	 * @global bool   $interim_login
	 * @global string $action
	 * @global string $user_login
	 *
	 * @return void
	 */
	public function wp_loaded() {
		global $pagenow;

		// 1. Handle non-logged in admin access (redirects to the configured redirect URL).
		if ( is_admin()
			&& ! is_user_logged_in()
			&& ! defined( 'WP_CLI' )
			&& ! defined( 'DOING_AJAX' )
			&& ! defined( 'DOING_CRON' )
			&& 'admin-post.php' !== $pagenow
		) {
			wp_safe_redirect( home_url( '/' ) );
			die();
		}

		// 2. Handle direct access to wp-login.php (redirects to the configured redirect URL).
		if ( $this->wp_login_php ) {
			wp_safe_redirect( home_url( '/' ) );
			die();
		} elseif ( 'wp-login.php' === $pagenow ) {
			// 3. Serve the login page on the custom slug.
			global $error, $interim_login, $action, $user_login;

			// If user is already logged in and not trying to log out, redirect them away.
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( is_user_logged_in() && ! isset( $_REQUEST['action'] ) ) {
				$redirect_to = admin_url();
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( isset( $_REQUEST['redirect_to'] ) ) {
					// phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$redirect_to = sanitize_text_field( wp_unslash( $_REQUEST['redirect_to'] ) );
				}
				wp_safe_redirect( $redirect_to );
				die();
			}

			// This is the core logic: includes the login page which handles form display and errors.
			require_once ABSPATH . 'wp-login.php';

			die;
		}
	}

	/**
	 * Fully replace wp-login.php — redirect all login access to custom URL.
	 *
	 * Redirects direct access to wp-login.php and wp-admin (when not logged in) to the home URL.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function redirect_admin_login() {
		$slug = $this->new_login_slug();

		if ( empty( $slug ) || ! isset( $_SERVER, $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$request = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		$request = trim( $request, '/' );

		// 1. Block direct access to wp-login.php (if it wasn't intercepted by plugins_loaded).
		if ( false !== strpos( $request, 'wp-login.php' ) ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}

		// 2. Block direct access to wp-admin when not logged in.
		if ( false !== strpos( $request, 'wp-admin' ) && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	}

	/**
	 * Changes the default WordPress login error message to a generic one.
	 *
	 * This is a security feature to prevent user enumeration.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @global \WP_Error $errors
	 *
	 * @param string $error The original login error message.
	 *
	 * @return string The modified error message.
	 */
	public function change_login_error_message( $error ) {
		global $errors;

		$custom_message = '<strong>ERROR</strong>: The login details you entered are incorrect.';
		if ( ! is_wp_error( $errors ) ) {
			$error = $custom_message;
		} else {
			$err_codes = $errors->get_error_codes();

			// Check for common error codes related to failed login attempts.
			if ( in_array( 'incorrect_password', $err_codes, true )
			|| in_array( 'invalid_username', $err_codes, true )
			|| in_array( 'invalidkey', $err_codes, true ) // Used for reset password failures.
			|| in_array( 'retrievepasswordemail', $err_codes, true )
			) {
				$error = $custom_message;
			}
		}

		return $error;
	}

	/**
	 * Disable theme/plugin editor capabilities.
	 *
	 * Filters 'user_has_cap' to remove the 'edit_files' capability.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $allcaps Array of all capabilities for the user.
	 *
	 * @return array Modified array of capabilities.
	 */
	public function disable_file_edit_caps( $allcaps ) {
		$allcaps['edit_files'] = false;

		return $allcaps;
	}

	/**
	 * Disable REST API if selected.
	 *
	 * If REST API is disabled in settings and the user is not logged in, returns a 403 error.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param mixed $result The result of the authentication check.
	 *
	 * @return mixed|\WP_Error The original result or a WP_Error object if access is denied.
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
	 * Enqueue JS for frontend idle logout.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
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
	 * Initialize PHP automatic idle logout.
	 *
	 * Checks the user's last active time meta and logs them out if the idle timeout is exceeded.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function timeout_idle_user() {
		$user_id = get_current_user_id();
		if ( 0 === $user_id ) {
			return;
		}

		$last_active = get_user_meta( $user_id, 'stealthguard_last_active', true );
		if ( $last_active ) {
			$timeout = (int) $this->settings['logout_idle_users'];
			if ( time() - intval( $last_active ) > $timeout ) {
				delete_user_meta( $user_id, 'stealthguard_last_active' );
				wp_logout();
				wp_safe_redirect( wp_login_url() );
				exit;
			}
		}

		update_user_meta( $user_id, 'stealthguard_last_active', time() );
	}

	/**
	 * Remove metadata based on settings.
	 *
	 * Removes various links and tags from the <head> section based on plugin settings.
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

		// Remove metadata from the <head>.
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

		// Remove DNS prefetch tags.
		if ( ! empty( $this->settings['remove_dns_prefetch'] ) ) {
			remove_action( 'wp_head', 'wp_resource_hints', 2 );
		}
	}
}

new StealthGuard_Frontend();
