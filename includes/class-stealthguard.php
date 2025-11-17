<?php
/**
 * StealthGuard setup.
 *
 * @package StealthGuard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main StealthGuard class.
 */
class StealthGuard {
	/**
	 * StealthGuard version.
	 *
	 * @var string
	 */
	public $version = '1.0.0';

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->define_constants();
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Define StealthGuard Constants.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function define_constants() {
		$this->define( 'STEALTHGUARD_BASENAME', plugin_basename( STEALTHGUARD_FILE ) );
		$this->define( 'STEALTHGUARD_PATH', plugin_dir_path( STEALTHGUARD_FILE ) );
		$this->define( 'STEALTHGUARD_VERSION', $this->version );
	}

	/**
	 * Define constant if not set already.
	 *
	 * @since 1.0.0
	 * @access private
	 *
	 * @param string      $name  Constant name.
	 * @param string|bool $value Constant value.
	 */
	private function define( $name, $value ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	/**
	 * Include required core files.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function includes() {
		include_once STEALTHGUARD_PATH . 'admin/class-stealthguard-about.php';
		include_once STEALTHGUARD_PATH . 'admin/class-stealthguard-admin.php';
		include_once STEALTHGUARD_PATH . 'admin/class-stealthguard-settings.php';

		include_once STEALTHGUARD_PATH . 'includes/class-stealthguard-frontend.php';
	}

	/**
	 * Hook into actions and filters.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function init_hooks() {
		register_activation_hook( STEALTHGUARD_FILE, array( $this, 'activate' ) );

		add_action( 'plugins_loaded', array( $this, 'init_textdomain' ), 10 );
	}

	/**
	 * Set default values on first time activation.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public static function activate() {
		$check_settings = get_option( 'stealthguard_settings', array() );
		if ( empty( $check_settings ) ) {
			$default_settings = array(
				'hide_wp_version'                => 1,
				'custom_login_error_messages'    => 1,
				'auto_logout_time'               => 15,
				'auto_logout_unit'               => 'minutes',
				'logout_idle_users'              => 900,
				'custom_login_url'               => '',
				'disable_editors'                => 1,
				'disable_rest_api'               => 0,
				'remove_rest_api_discovery_link' => 1,
				'remove_feed_links'              => 1,
				'remove_wlwmanifest'             => 1,
				'remove_wp_generator'            => 1,
				'remove_shortlinks'              => 1,
				'remove_rsd_link'                => 1,
				'remove_oembed_discovery'        => 1,
				'remove_rest_output_links'       => 1,
				'remove_dns_prefetch'            => 1,
				'remove_site_icon'               => 0,
			);

			update_option( 'stealthguard_settings', $default_settings, true );
		}
	}

	/**
	 * Loads the plugin language files to support different languages.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function init_textdomain() {
		load_plugin_textdomain(
			'stealthguard',
			false,
			basename( dirname( STEALTHGUARD_FILE ) ) . '/languages/'
		);
	}
}

new StealthGuard();
