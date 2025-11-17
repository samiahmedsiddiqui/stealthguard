<?php
/**
 * StealthGuard Uninstall.
 *
 * This file will remove all saved options when the plugin is deleted.
 *
 * @package StealthGuard
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete plugin options.
delete_option( 'stealthguard_settings' );

// Get all users ID with last active time and delete it.
$users = get_users(
	array(
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_key' => 'stealthguard_last_active',
		'fields'   => 'ID',
	)
);

foreach ( $users as $user_id ) {
	delete_user_meta( $user_id, 'stealthguard_last_active' );
}
