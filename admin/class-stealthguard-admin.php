<?php
/**
 * StealthGuard Admin.
 *
 * @package StealthGuard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create admin menu, add privacy policy etc.
 */
class StealthGuard_Admin {
	/**
	 * Initializes WordPress hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );

		add_filter(
			'plugin_action_links_' . STEALTHGUARD_BASENAME,
			array( $this, 'settings_link' )
		);
	}

	/**
	 * Added Pages in Menu for Settings.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function admin_menu() {
		add_menu_page(
			__( 'StealthGuard', 'stealthguard' ),
			__( 'StealthGuards', 'stealthguard' ),
			'install_plugins',
			'stealthguard-settings',
			array( 'StealthGuard_Settings', 'output' ),
			'dashicons-admin-links'
		);
		$settings_page = add_submenu_page(
			'stealthguard',
			__( 'StealthGuard', 'stealthguard' ),
			__( 'StealthGuard', 'stealthguard' ),
			'install_plugins',
			'stealthguard-settings',
			array( 'StealthGuard_Settings', 'output' )
		);
		$about_page    = add_submenu_page(
			'stealthguard',
			__( 'About StealthGuard', 'stealthguard' ),
			__( 'About', 'stealthguard' ),
			'install_plugins',
			'stealthguard-about',
			array( 'StealthGuard_About', 'output' )
		);

		add_action(
			'admin_print_styles-' . $about_page,
			array( $this, 'add_about_style' )
		);

		add_action(
			'admin_print_styles-' . $settings_page,
			array( $this, 'add_settings_style' )
		);
	}

	/**
	 * Add about page style.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function add_about_style() {
		wp_enqueue_style(
			'stealthguard-about-style',
			plugins_url(
				'/assets/css/about-plugins.min.css',
				STEALTHGUARD_FILE
			),
			array(),
			STEALTHGUARD_VERSION
		);
	}

	/**
	 * Add settings page style.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public function add_settings_style() {
		wp_enqueue_style(
			'stealthguard-settings',
			plugins_url(
				'/assets/css/plugin-settings.min.css',
				STEALTHGUARD_FILE
			),
			array(),
			STEALTHGUARD_VERSION
		);
	}

	/**
	 * Add Plugin Support and Follow Message in the footer of Admin Pages.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Shows version, website link and twitter.
	 */
	public static function admin_footer_text() {
		$stealthguard_footer_text = __( 'StealthGuard version', 'stealthguard' ) .
		' ' . STEALTHGUARD_VERSION . ' ' .
		__( 'by', 'stealthguard' ) .
		' <a href="https://www.linkedin.com/in/sami-ahmed-siddiqui/" target="_blank">' .
			__( 'Sami Ahmed Siddiqui', 'stealthguard' ) .
		'</a>' .
		' - ' .
		'<a href="https://wordpress.org/support/plugin/stealthguard" target="_blank">' .
			__( 'Support forums', 'stealthguard' ) .
		'</a>';

		return $stealthguard_footer_text;
	}

	/**
	 * Add About and Contact Link on the Plugin Page under the plugin name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $links Contains the Plugin Basic Link (Activate/Deactivate/Delete).
	 *
	 * @return array Plugin Basic Links and added some customer link for Settings,
	 * Contact, and About.
	 */
	public function settings_link( $links ) {
		$contact_link  = '<a href="https://www.linkedin.com/in/sami-ahmed-siddiqui/" target="_blank">' .
			__( 'Contact', 'stealthguard' ) .
		'</a>';
		$settings_link = '<a href="admin.php?page=stealthguard-settings" target="_blank">' .
			__( 'Settings', 'stealthguard' ) .
		'</a>';

		array_unshift( $links, $contact_link );
		array_unshift( $links, $settings_link );

		return $links;
	}
}

new StealthGuard_Admin();
