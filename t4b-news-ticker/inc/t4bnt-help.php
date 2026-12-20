<?php
/**
 * Class T4BNT_Help
 *
 * This file contains the help page for the "T4B News Ticker" plugin
 * in the admin panel. The help page provides YouTube video instructions, and
 * assistance to administrators on how to use shortcode of the plugin.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */

if (!defined('ABSPATH'))
	exit; // Exit if accessed directly

if (!class_exists('T4BNT_Help')) {
	class T4BNT_Help
	{

		/**
		 * Render the help page.
		 */
		public function render_t4bnt_help_page()
		{ ?>
			<div class="t4bnt_settings_area">
				<div class="wrap t4bnt_settings">
					<h1 class="main-header">
						<?php esc_html_e('T4B News Ticker Guide', 't4b-news-ticker'); ?>
					</h1>
					<?php $this->render_t4bnt_help_content(); ?>
					<?php $this->render_t4bnt_builder_guide(); ?>
					<?php $this->render_t4bnt_dashboard_guide(); ?>
					<?php $this->render_t4bnt_shortcode_all_pages_guide(); ?>
				</div>
				<?php $this->render_sidebar(); ?>
			</div>
			<?php
		}

		/**
		 * Render YouTube Video and Documentation
		 */
		public function render_t4bnt_help_content()
		{
			?>
			<div class="t4bnt-help-info">
				<p class="get-instructed">
					<?php
					printf(
						esc_html__(
							'Watch the Tutorial Video:',
							't4b-news-ticker'
						)
					);
					?>
				</p>
				<p>
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: 1: Opening strong tag, 2: Closing strong tag */
							__('To help you get started with the T4B News Ticker plugin, we\'ve prepared a detailed tutorial video. This video is %1$s5 minutes and 42 seconds%2$s long and covers everything you need to know about how the plugin works, including setup, configuration, and advanced features.', 't4b-news-ticker'),
							'<strong>',
							'</strong>'
						)
					); ?>
				</p>
				<p><?php esc_html_e('We highly recommend watching this video to make the most out of the T4B News Ticker plugin. If you have any questions after watching, feel free to reach out to our support team.', 't4b-news-ticker'); ?></p>
				<div class="getting-started_video">
					<p><iframe width="620" height="350" src="https://www.youtube-nocookie.com/embed/CX72IvU51SY" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></p>
				</div>
			</div>
			<?php
		}

		/**
		 * Render instructions for using the Gutenberg block and Elementor widget.
		 */
		public function render_t4bnt_builder_guide()
		{
			?>
			<div class="t4bnt-help-info">
				<h3 class="get-instructed">
					<?php esc_html_e('Using Gutenberg Block or Elementor Widget', 't4b-news-ticker'); ?>
				</h3>
				<p>
					<?php esc_html_e('Starting with version 1.5.0, you do not have to copy and paste the shortcode every time. You can add the ticker directly in the WordPress editor or Elementor.', 't4b-news-ticker'); ?>
				</p>
				<ol class="t4bnt-help-instructions">
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('In the %1$sGutenberg Block Editor%2$s, click the plus (+) button, search for %1$sT4B News Ticker%2$s, and insert the block where you want it.', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('In %1$sElementor%2$s, search for the %1$sT4B News Ticker%2$s widget and drag it onto your page. This widget only loads when Elementor is active.', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('Both options pull your design, animation, and content source from the main %1$sT4B Ticker%2$s settings page. You can override the ticker title directly in the sidebar.', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('If Ticker Contents is set to %1$sCategories%2$s or %1$sTags%2$s, you will also see options to change the post order, sorting, and post limit. These stay hidden in Custom Text mode.', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
				</ol>
			</div>
			<?php
		}

		/**
		 * Render instructions for creating a new user front-end dashboard.
		 */
		public function render_t4bnt_dashboard_guide()
		{
			?>
			<div class="t4bnt-help-info">
				<h3 class="get-instructed">
					<?php
					printf(
						esc_html__(
							'Code Usage Instruction in the Theme',
							't4b-news-ticker'
						)
					);
					?>
				</h3>
				<ol class="t4bnt-help-instructions">
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('To display a news ticker shortcode in a WordPress theme file, you can use the %1$sdo_shortcode%2$s function:', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s: Example of do_shortcode usage in a PHP code block */
								__('Example of shortcode usage in PHP: %s', 't4b-news-ticker'),
								'<pre><code><span>&lt;?php</span> <span class="t4bnt-keyword">echo</span> <span class="t4bnt-function">do_shortcode</span>(<span class="t4bnt-string">\'[t4b-ticker]\'</span>); <span>?&gt;</span></code></pre>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo esc_html__('You can place this code anywhere in your theme file where you want the news ticker to appear. For example, you could place it in the template file for a specific page of your site.', 't4b-news-ticker');
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__('Keep in mind that if you are making changes directly to your theme files, those changes will be overwritten if you update the theme. To avoid this, you can create a child theme and make your changes there instead.', 't4b-news-ticker'),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
				</ol>
			</div>
			<?php
		}

		/**
		 * Render guidance for adding the ticker shortcode on all pages.
		 */
		public function render_t4bnt_shortcode_all_pages_guide()
		{
			?>
			<div class="t4bnt-help-info">
				<h3 class="get-instructed">
					<?php
					printf(
						esc_html__(
							'How to Add Ticker Shortcode on All Pages',
							't4b-news-ticker'
						)
					);
					?>
				</h3>
				<ol class="t4bnt-help-instructions">
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__(
									'Go to %1$sAppearance → Widgets%2$s and add a Text or Custom HTML widget to a sidebar or footer that appears on all pages.',
									't4b-news-ticker'
								),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__(
									'Paste your ticker shortcode (e.g., %1$s[t4b-ticker]%2$s) inside the widget to display it site-wide.',
									't4b-news-ticker'
								),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__(
									'Alternatively, you can add the shortcode directly in theme files using the %1$sdo_shortcode%2$s function.',
									't4b-news-ticker'
								),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: %s: Example code for do_shortcode usage */
								__('Example: %s', 't4b-news-ticker'),
								'<pre><code><span>&lt;?php</span> <span class="t4bnt-keyword">echo</span> <span class="t4bnt-function">do_shortcode</span>(<span class="t4bnt-string">\'[t4b-ticker]\'</span>); <span>?&gt;</span></code></pre>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__(
									'If you use %1$sElementor%2$s or %1$sGutenberg%2$s, place the %1$sT4B News Ticker%2$s widget, block, or shortcode into a global header or footer template.',
									't4b-news-ticker'
								),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
					<li>
						<?php
						echo wp_kses_post(
							sprintf(
								/* translators: 1: Opening strong tag, 2: Closing strong tag */
								__(
									'For developers, it is also possible to use hooks like %1$swp_head%2$s or %1$swp_footer%2$s to add the shortcode programmatically.',
									't4b-news-ticker'
								),
								'<strong>',
								'</strong>'
							)
						);
						?>
					</li>
				</ol>
			</div>
			<?php
		}


		/**
		 * Render the sidebar.
		 */
		private function render_sidebar()
		{
			if (class_exists('T4BNT_Sidebar')) {
				$t4bnt_sidebar = T4BNT_Sidebar::get_instances();

				if (method_exists($t4bnt_sidebar, 't4bnt_sidebar')) {
					// Render sidebar content
					$sidebar_content = $t4bnt_sidebar->t4bnt_sidebar(true, false, true);

					if ($sidebar_content !== null) {
						echo wp_kses_post($sidebar_content);
					} else {
						// Fallback for null content
						echo ''; // or provide alternative content if needed
					}
				}
			}
		}
	}
}