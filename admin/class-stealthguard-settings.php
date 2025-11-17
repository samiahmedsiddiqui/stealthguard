<?php
/**
 * Settings for the StealthGuard plugin.
 *
 * @package StealthGuard
 */

/**
 * StealthGuard Settings page.
 */
class StealthGuard_Settings {
	/**
	 * Add a success message.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public static function display_notice() {
		echo '<div class="updated"><p>' . esc_html__( 'Settings saved successfully!', 'stealthguard' ) . '</p></div>';
	}

	/**
	 * Save settings when the form is submitted.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public static function save_settings() {
		$nonce = filter_input( INPUT_POST, 'stealthguard_nonce', FILTER_SANITIZE_STRING );
		if ( ! isset( $nonce )
			|| ! wp_verify_nonce( $nonce, 'stealthguard_save_settings' )
		) {
			return;
		}

		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		$posted_settings = array();
		if ( isset( $_POST['stealthguard_settings'] ) && is_array( $_POST['stealthguard_settings'] ) ) {
			$posted_settings = sanitize_text_field( wp_unslash( $_POST['stealthguard_settings'] ) );
		}

		$settings = array();
		if ( ! empty( $posted_settings ) ) {
			foreach ( $posted_settings as $key => $value ) {
				$settings[ sanitize_text_field( $key ) ] = sanitize_text_field( $value );
			}
		}

		if ( isset( $settings['auto_logout_time'] ) && isset( $settings['auto_logout_unit'] ) ) {
			$logout_time = (int) $settings['auto_logout_time'];
			$logout_unit = $settings['auto_logout_unit'];

			// Convert time to seconds.
			if ( 'hours' === $logout_unit ) {
				$logout_time = $logout_time * 3600;
			} elseif ( 'minutes' === $logout_unit ) {
				$logout_time = $logout_time * 60;
			}

			// Save the converted time in seconds.
			$settings['logout_idle_users'] = $logout_time;
		}

		update_option( 'stealthguard_settings', $settings, true );

		add_action( 'admin_notices', array( 'StealthGuard_Settings', 'display_notice' ) );
	}

	/**
	 * Shows the main Settings Page where the user can choose from different options.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public static function output() {
		add_filter( 'admin_footer_text', array( 'StealthGuard_Admin', 'admin_footer_text' ), 1 );

		$metadata_fields = array(
			'remove_feed_links'             => __( 'Remove Feed Links', 'stealthguard' ),
			'remove_wlwmanifest'            => __( 'Remove Windows Live Writer Manifest', 'stealthguard' ),
			'remove_wp_generator'           => __( 'Reduces WP footprint', 'stealthguard' ),
			'remove_shortlinks'             => __( 'Remove WordPress short link', 'stealthguard' ),
			'remove_rsd_link'               => __( 'Remove RSD Link', 'stealthguard' ),
			'remove_oembed_discovery'       => __( 'Remove oEmbed Discovery Tags', 'stealthguard' ),
			'wp_oembed_add_discovery_links' => __( 'Removes REST API discovery link', 'stealthguard' ),
			'remove_dns_prefetch'           => __( 'Remove DNS Prefetch', 'stealthguard' ),
			'remove_site_icon'              => __( 'Remove Site Icon', 'stealthguard' ),
		);
		$settings        = get_option( 'stealthguard_settings', array() );
		?>

		<div class="wrap">
			<h1><?php esc_html_e( 'StealthGuard Settings', 'stealthguard' ); ?></h1>

			<form method="post" action="" id="stealthguard-settings">
				<?php wp_nonce_field( 'stealthguard_save_settings', 'stealthguard_nonce' ); ?>

				<div class="stealthguard-section">
					<h2><?php esc_html_e( 'Security Settings', 'stealthguard' ); ?></h2>

					<div class="stealthguard-field">
						<input type="checkbox" name="stealthguard_settings[hide_wp_version]" value="1" <?php checked( $settings['hide_wp_version'], 1 ); ?> id="hide_wp_version" />
						<label for="hide_wp_version"><?php esc_html_e( 'Hide WordPress Version', 'stealthguard' ); ?></label>
						<p class="stealthguard-description"><?php esc_html_e( 'Hides the WordPress version from the site source code and RSS feeds for added security.', 'stealthguard' ); ?></p>
					</div>

					<div class="stealthguard-field">
						<input type="checkbox" name="stealthguard_settings[custom_login_error_messages]" value="1" <?php checked( $settings['custom_login_error_messages'], 1 ); ?> id="custom_login_error_messages" />
						<label for="custom_login_error_messages"><?php esc_html_e( 'Custom Login Error Messages', 'stealthguard' ); ?></label>
						<p class="stealthguard-description"><?php esc_html_e( 'Replaces standard login error messages with generic ones to prevent username enumeration.', 'stealthguard' ); ?></p>
					</div>

					<div class="stealthguard-section">
						<div class="stealthguard-field-inline">
							<label for="logout_idle_users"><?php esc_html_e( 'Logout Idle Users', 'stealthguard' ); ?></label>
							<div class="stealthguard-input-inline">
								<input type="number" name="stealthguard_settings[auto_logout_time]" value="<?php echo esc_attr( $settings['auto_logout_time'] ); ?>" min="0" id="logout_idle_users_value" />
								<select name="stealthguard_settings[auto_logout_unit]" id="logout_idle_users_unit">
									<option value="minutes" <?php selected( $settings['auto_logout_unit'], 'minutes' ); ?>><?php esc_html_e( 'Minutes', 'stealthguard' ); ?></option>
									<option value="hours" <?php selected( $settings['auto_logout_unit'], 'hours' ); ?>><?php esc_html_e( 'Hours', 'stealthguard' ); ?></option>
								</select>
							</div>
							<p class="stealthguard-description"><?php esc_html_e( 'Automatically logs out users who have been inactive for the specified duration. Set to 0 to disable this feature.', 'stealthguard' ); ?></p>
						</div>
					</div>

					<div class="stealthguard-section">
						<div class="stealthguard-field-inline">
							<label for="custom_login_url"><?php esc_html_e( 'Custom Login URL', 'stealthguard' ); ?></label>
							<div class="stealthguard-input-inline">
								<input type="text" name="stealthguard_settings[custom_login_url]" value="<?php echo esc_attr( $settings['custom_login_url'] ); ?>" id="custom_login_url" size="50"/>
							</div>
							<p class="stealthguard-description"><?php esc_html_e( 'Set a custom URL for logging in to your WordPress site.', 'stealthguard' ); ?></p>
						</div>
					</div>

					<div class="stealthguard-field">
						<input type="checkbox" name="stealthguard_settings[disable_editors]" value="1" <?php checked( $settings['disable_editors'], 1 ); ?> id="disable_editors" />
						<label for="disable_editors"><?php esc_html_e( 'Disable Theme & Plugin Editors', 'stealthguard' ); ?></label>
						<p class="stealthguard-description"><?php esc_html_e( 'Disables the built-in theme and plugin editors in WordPress for added security.', 'stealthguard' ); ?></p>
					</div>
				</div>

				<div class="stealthguard-section">
					<h2><?php esc_html_e( 'REST API Settings', 'stealthguard' ); ?></h2>

					<div class="stealthguard-field">
						<input type="checkbox" name="stealthguard_settings[disable_rest_api]" value="1" <?php checked( $settings['disable_rest_api'], 1 ); ?> id="disable_rest_api" />
						<label for="disable_rest_api"><?php esc_html_e( 'Disable REST API', 'stealthguard' ); ?></label>
						<p class="stealthguard-description"><?php esc_html_e( 'Completely disables access to the WordPress REST API.', 'stealthguard' ); ?></p>
					</div>

					<div class="stealthguard-field">
						<input type="checkbox" name="stealthguard_settings[remove_rest_api_discovery_link]" value="1" <?php checked( $settings['remove_rest_api_discovery_link'], 1 ); ?> id="remove_rest_api_discovery_link" />
						<label for="remove_rest_api_discovery_link"><?php esc_html_e( 'Remove REST API Discovery Link', 'stealthguard' ); ?></label>
						<p class="stealthguard-description"><?php esc_html_e( 'Removes the `X-WP-API` link from the headers to hide the REST API endpoint from the front end.', 'stealthguard' ); ?></p>
					</div>
				</div>

				<div class="stealthguard-section">
					<h2><?php esc_html_e( 'Metadata Cleanup', 'stealthguard' ); ?></h2>

					<p class="stealthguard-description"><?php esc_html_e( 'Removes unnecessary metadata for improved security and performance.', 'stealthguard' ); ?></p>

					<?php foreach ( $metadata_fields as $key => $label ) : ?>
						<div class="stealthguard-field">
							<input type="checkbox" name="stealthguard_settings[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $settings[ $key ], 1 ); ?> id="<?php echo esc_attr( $key ); ?>" />
							<label for="<?php echo esc_attr( $key ); ?>"><?php esc_html( $label ); ?></label>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="stealthguard-submit">
					<?php submit_button( 'Save Changes', 'primary', 'save_changes' ); ?>
				</div>
			</form>
		</div>

		<?php
	}
}
