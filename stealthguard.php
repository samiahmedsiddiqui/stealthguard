<?php
/**
 * Plugin Name: StealthGuard
 * Description: StealthGuard is a lightweight WordPress security plugin designed to protect your website by hiding default login URLs, blocking brute-force attacks, and cleaning up sensitive metadata. It hardens your site against automated bots, user enumeration, and data exposure while keeping your WordPress installation fast, stealthy, and easy to manage.
 * Version: 1.0.0
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Author: Sami Ahmed Siddiqui
 * Author URI: https://www.linkedin.com/in/sami-ahmed-siddiqui/
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * Text Domain: stealthguard
 * Domain Path: /languages/
 *
 * @package StealthGuard
 */

/**
 *  StealthGuard - Protect website by hiding default login URLs, blocking brute-force attacks, and cleaning up sensitive metadata.
 *  Copyright 2025 Sami Ahmed Siddiqui <sami.siddiqui@yasglobal.com>
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.

 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.

 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'STEALTHGUARD_FILE' ) ) {
	define( 'STEALTHGUARD_FILE', __FILE__ );
}

// Include the main StealthGuard class.
require_once plugin_dir_path( STEALTHGUARD_FILE ) . 'includes/class-stealthguard.php';
