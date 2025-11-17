=== StealthGuard ===
Contributors: sasiddiqui
Tags: security, login, brute-force protection, WordPress security, hide login, hardening, clean head, privacy
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.0
Stable tag: 1.0.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

StealthGuard balances clarity, keyword relevance, and readability while emphasizing key benefits like *WordPress security*, *hide login URL*, *brute-force protection*, *metadata cleanup*, and *privacy hardening*.

== Description ==

**StealthGuard** is a lightweight and powerful WordPress security plugin that protects your website by hiding login URLs, blocking brute-force attacks, cleaning up unnecessary metadata, and reducing information leaks.

It focuses on stealth, performance, and simplicity to make your site safer without adding extra load or complex configurations. **StealthGuard** is ideal for anyone who wants better protection against automated bots, user enumeration, and data exposure.


== Core Security Features ==

=== Hide Default Login URLs ===

Rename the default `/wp-login.php` and `/wp-admin` paths to a secret custom login address. Prevent automated bots from locating your login page and launching brute-force attacks.

=== Auto Logout Idle Users ===

Automatically log out inactive users after a set period of inactivity. This reduces the risk of session hijacking and unauthorized access on unattended devices.

=== Disable /wp-json/wp/v2/users/ ===

Block access to the REST API user endpoint to stop username harvesting and targeted login attempts.

=== Remove WordPress Version and Meta Data ===

Hide your WordPress version number and unnecessary meta tags to prevent attackers from identifying known vulnerabilities.

=== Clean the `<head>` Section ===

Improve security and performance by removing unnecessary elements from the `<head>` such as:

* Feed links
* RSD and WLW manifest links
* Shortlinks
* REST discovery links
* Site icons and DNS prefetch
* oEmbed discovery tags
* WordPress generator tag
* Contain-intrinsic-size CSS fix

=== Generic Login Error Messages ===

Replace detailed login error messages with generic ones to prevent attackers from confirming valid usernames.

=== Lightweight and Developer Friendly ===

Built with clean, efficient code and zero bloat. **StealthGuard** runs smoothly and works alongside existing security plugins and firewalls.

== Why Choose StealthGuard ==

* Strengthens WordPress security in minutes without complicated setup
* Keeps your site stealthy by hiding key entry points and information
* Improves performance by removing unnecessary code and meta output
* Compatible with most caching and firewall plugins
* Ideal for developers, site owners, and agencies who value speed and privacy

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/stealthguard` directory, or install the plugin directly through the WordPress Plugin screen.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Open **Settings → StealthGuard** to configure your options.
4. Set your custom login URL and enable the protection features you want.

== Frequently Asked Questions ==

= Q: Will this conflict with other security plugins? =

A: No. **StealthGuard** complements existing tools by focusing on stealth, login protection, and cleanup rather than malware scanning or firewall management.

= Q: What if I forget my new login URL? =

A: You can easily regain access by renaming or deactivating the plugin folder using FTP or your hosting file manager.

= Q: Does StealthGuard affect performance? =

A: It actually improves performance by removing unnecessary metadata and frontend bloat.

== Changelog ==

= 1.0.0 - Sep 24, 2025 =

  * Initial release
  * Added: Custom login URL
  * Added: Auto logout idle users
  * Added: Disable `/wp-json/wp/v2/users/` endpoint
  * Added: Remove WordPress meta data and version info
  * Added: Generic login error messages
  * Added: Head cleanup and optimization
