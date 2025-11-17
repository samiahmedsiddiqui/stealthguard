<?php
/**
 * StealthGuard About.
 *
 * @package StealthGuard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate about page HTML.
 */
class StealthGuard_About {
	/**
	 * Print HTML for StealthGuard About Page.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return void
	 */
	public static function output() {
		add_filter( 'admin_footer_text', array( 'StealthGuard_Admin', 'admin_footer_text' ), 1 );

		$img_src = plugins_url( '/assets/images', STEALTHGUARD_FILE )
		?>

		<div class="wrap">
			<div class="float" style="width: 100%;">
				<h1>
					<?php
						esc_html_e(
							// translators: After `v` there will be a Plugin version.
							// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
							'StealthGuard v' . STEALTHGUARD_VERSION,
							'stealthguard'
						);
					?>
				</h1>
				<div class="tagline">
					<p>
						<?php
						esc_html_e(
							'Thank you for choosing StealthGuard! I hope StealthGuard enhances your WordPress security and protecting user privacy.',
							'stealthguard'
						);
						?>
					</p>
					<p>
						<?php
						echo wp_kses(
							__(
								'To support future development and to help make it even better please leave a <a href="https://wordpress.org/support/plugin/stealthguard/reviews/?rate=5#new-post" title="StealthGuard Rating" target="_blank">5-star</a> rating with a nice message to me :)',
								'stealthguard'
							),
							array(
								'a' => array(
									'href'   => array(),
									'title'  => array(),
									'target' => array(),
								),
							)
						);
						?>
						</p>
					</div>
				</div>

				<div class="product">
				<h2>
					<?php esc_html_e( 'More from Sami Ahmed Siddiqui', 'stealthguard' ); ?>
				</h2>
				<span>
				<?php
				esc_html_e(
					'Our List of Plugins provides the services which help you to prevent your site from XSS Attacks, Brute force attack, change absolute paths to relative, increase your site visitors by adding Structured JSON Markup and so on.',
					'stealthguard'
				);
				?>
				</span>

				<div class="box recommended">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/prevent-xss-vulnerability.png' ); ?>" alt="<?php esc_html_e( 'Prevent XSS Vulnerability', 'stealthguard' ); ?>" title="<?php esc_html_e( 'Prevent XSS Vulnerability', 'stealthguard' ); ?>" style="transform:scale(1.5)" />
					</div>

					<h3>
						<?php
						esc_html_e( 'Prevent XSS Vulnerability', 'stealthguard' );
						?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'Secure your site from the XSS Attacks so, your users won\'t lose any kind of information or not redirected to any other site by visiting your site with the malicious code in the URL or so. In this way, users can open their site URLs without any hesitation.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/prevent-xss-vulnerability/" class="checkout-button" title="<?php esc_html_e( 'Prevent XSS Vulnerability', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box recommended">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/http-auth.svg' ); ?>" alt="<?php esc_html_e( 'HTTP Auth', 'stealthguard' ); ?>" title="<?php esc_html_e( 'HTTP Auth', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'HTTP Auth', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'Allows you apply HTTP Auth on your site. You can apply Http Authentication all over the site or only the admin pages. It helps to stop crawling on your site while on development or persist the Brute Attacks by locking the Admin Pages.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/http-auth/" class="checkout-button" title="<?php esc_html_e( 'HTTP Auth', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box recommended">
					<div class="img">
						<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<img src="<?php echo $img_src . '/custom-permalinks.svg'; ?>" alt="<?php esc_html_e( 'Custom Permalinks', 'prevent-xss-vulnerability' ); ?>" title="<?php esc_html_e( 'Custom Permalinks', 'stealthguard' ); ?>"/>
					</div>

					<h3>
						<?php esc_html_e( 'Custom Permalinks', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php esc_html_e( 'Custom Permalinks helps you to make your permalinks customized for <em>individual</em> posts, pages, tags or categories. It will <strong>NOT</strong> apply whole permalink structures, or automatically apply a category\'s custom permalink to the posts within that category.', 'stealthguard' ); ?>
					</p>
					<a href="https://www.custompermalinks.com/" class="checkout-button" title="<?php esc_html_e( 'Custom Permalinks', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/make-paths-relative.svg' ); ?>" alt="<?php esc_html_e( 'Make Paths Relative', 'stealthguard' ); ?>" title="<?php esc_html_e( 'Make Paths Relative', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'Make Paths Relative', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'Convert the paths(URLs) to relative instead of absolute. You can make Post, Category, Archive, Image URLs and Script and Style src as per your requirement. You can choose which you want to be relative from the settings Page.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/make-paths-relative/" class="checkout-button" title="<?php esc_html_e( 'Make Paths Relative', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/schema-for-article.svg' ); ?>" alt="<?php esc_html_e( 'SCHEMA for Article', 'stealthguard' ); ?>" title="<?php esc_html_e( 'SCHEMA for Article', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'SCHEMA for Article', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'Simply the easiest solution to add valid schema.org as a JSON script in the head of blog posts or articles. You can choose the schema either to show with the type of Article or NewsArticle from the settings page.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/schema-for-article/" class="checkout-button" title="<?php esc_html_e( 'SCHEMA for Article', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/remove-links-and-scripts.svg' ); ?>" alt="<?php esc_html_e( 'Remove Links and Scripts', 'stealthguard' ); ?>" title="<?php esc_html_e( 'Remove Links and Scripts', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'Remove Links and Scripts', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'It removes some meta data from the WordPress header so, your header keeps clean of useless information like shortlink, rsd_link, wlwmanifest_link, emoji_scripts, wp_embed, wp_json, emoji_styles, generator and so on.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/remove-links-and-scripts/" class="checkout-button" title="<?php esc_html_e( 'Remove Links and Scripts', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/media-post-permalink.png' ); ?>" style="transform:scale(1.5)" alt="<?php esc_html_e( 'Media Post Permalink', 'stealthguard' ); ?>" title="<?php esc_html_e( 'Media Post Permalink', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'Media Post Permalink', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'On uploading  any image, let\'s say services.png, WordPress creates the attachment post with the permalink of /services/ and doesn\'t allow you to use that permalink to point your page. In this case, we come up with this great solution.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/media-post-permalink/" class="checkout-button" title="<?php esc_html_e( 'Media Post Permalink', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>

				<div class="box">
					<div class="img">
						<img src="<?php echo esc_url( $img_src . '/json-structuring-markup.svg' ); ?>" alt="<?php esc_html_e( 'JSON Structuring Markup', 'stealthguard' ); ?>" title="<?php esc_html_e( 'JSON Structuring Markup', 'stealthguard' ); ?>" />
					</div>

					<h3>
						<?php esc_html_e( 'JSON Structuring Markup', 'stealthguard' ); ?>
					</h3>
					<p>
						<?php
						esc_html_e(
							'Simply the easiest solution to add valid schema.org as a JSON script in the head of posts and pages. It provides you multiple SCHEMA types like Article, News Article, Organization and Website Schema.',
							'stealthguard'
						);
						?>
					</p>
					<a href="https://wordpress.org/plugins/json-structuring-markup/" class="checkout-button" title="<?php esc_html_e( 'JSON Structuring Markup', 'stealthguard' ); ?>" target="_blank">
						<?php esc_html_e( 'Check it out', 'stealthguard' ); ?>
					</a>
				</div>
			</div>
		</div>
		<?php
	}
}
