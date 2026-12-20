<?php
/**
 * Class T4BNT_Shortcode
 * 
 * This class handles the creation and management of the news ticker shortcode 
 * for the T4B News Ticker plugin. It registers the shortcode, processes its attributes, 
 * and renders the news ticker based on the provided settings. The class also ensures proper 
 * sanitization and validation of all inputs and options to maintain security and data integrity.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */
if (!defined('ABSPATH'))
	exit; // Exit if accessed directly

if (!class_exists('T4BNT_Shortcode')) {
	class T4BNT_Shortcode
	{

		private static $instance;
		private $get_functions;

		private function __construct()
		{
			// Adding the Shortcode
			add_shortcode('t4b-ticker', array($this, 't4bnt_show_news_ticker'));

			// Access the Functions
			$this->get_functions = T4BNT_Functions::get_instances();
		}

		public static function get_instances()
		{
			if (self::$instance) {
				return self::$instance;
			}

			self::$instance = new self();

			return self::$instance;
		}

		/**
		 * Shortcode callback for [t4b-ticker].
		 *
		 * @param array|string $atts Shortcode attributes.
		 * @return string Rendered ticker HTML.
		 */
		public function t4bnt_show_news_ticker($atts)
		{
			$raw_atts = is_array($atts) ? $atts : array();

			$atts = shortcode_atts(array(
				'orderby' => '',
				'order' => '',
				'title' => '',
				'limit' => null,
				'id' => 1,
			), $raw_atts, 't4b-ticker');

			return $this->render_ticker($atts);
		}

		/**
		 * Shared reusable renderer for the news ticker.
		 *
		 * @param array $args Optional overrides (orderby, order, title, limit, id).
		 * @return string Rendered ticker HTML.
		 */
		public function render_ticker($args = array())
		{
			$defaults = array(
				'orderby' => '',
				'order' => '',
				'title' => '',
				'limit' => null,
				'id' => 1,
			);
			$args = wp_parse_args($args, $defaults);

			$orderby_allowed = array('none', 'ID', 'name', 'date', 'rand');
			$arg_orderby = (!empty($args['orderby']) && in_array($args['orderby'], $orderby_allowed, true)) ? $args['orderby'] : '';
			$arg_order_upper = strtoupper((string) $args['order']);
			$arg_order = (!empty($args['order']) && in_array($arg_order_upper, array('ASC', 'DESC'), true)) ? $arg_order_upper : '';

			// Get ticker settings with proper sanitization
			$ticker_news = sanitize_text_field(t4bnt_get_option('ticker_news', 't4bnt_general', 'on'));
			$ticker_home = sanitize_text_field(t4bnt_get_option('ticker_home', 't4bnt_general', 'off'));
			$ticker_ntab = sanitize_text_field(t4bnt_get_option('ticker_ntab', 't4bnt_general', 'off'));
			$hide_notice = sanitize_text_field(t4bnt_get_option('hide_notice', 't4bnt_general', 'on'));

			$is_editor_preview = (defined('REST_REQUEST') && REST_REQUEST);

			ob_start();

			if ($ticker_news === 'on' && ($is_editor_preview || $ticker_home === 'off' || ($ticker_home === 'on' && is_front_page()))) {

				$ticker_taxon = sanitize_text_field(t4bnt_get_option('ticker_taxon', 't4bnt_general', 'off'));
				$ticker_title = !empty($args['title'])
					? sanitize_text_field($args['title'])
					: sanitize_text_field(t4bnt_get_option('ticker_title', 't4bnt_general', 'Trending Now'));
				$ticker_type = sanitize_text_field(t4bnt_get_option('ticker_type', 't4bnt_content', 'category'));
				$ticker_cat = sanitize_text_field(t4bnt_get_option('ticker_cat', 't4bnt_content', ''));
				$ticker_tag = sanitize_text_field(t4bnt_get_option('ticker_tag', 't4bnt_content', ''));

				if ($args['limit'] !== null && is_numeric($args['limit'])) {
					$ticker_postno = (int) $args['limit'];
				} else {
					$ticker_postno = t4bnt_get_option('ticker_postno', 't4bnt_content', -1);
					$ticker_postno = filter_var($ticker_postno, FILTER_VALIDATE_INT, array('options' => array('min_range' => -1)));
				}

				if (false === $ticker_postno || $ticker_postno <= 0 || $ticker_postno > 100) {
					$ticker_postno = 100;
				}

				$title_length = t4bnt_get_option('title_length', 't4bnt_content', -1);
				$title_length = filter_var($title_length, FILTER_VALIDATE_INT, array('options' => array('min_range' => -1)));

				if (false === $title_length) {
					$title_length = -1;
				}

				$ticker_effect = sanitize_text_field(t4bnt_get_option('ticker_effect', 't4bnt_advance', 'scroll'));
				$timeout = absint(t4bnt_get_option('ticker_fadetime', 't4bnt_advance', 2000));
				$scroll_control = sanitize_text_field(t4bnt_get_option('scroll_control', 't4bnt_advance', 'off'));
				$scroll_speed = floatval(t4bnt_get_option('scroll_speed', 't4bnt_advance', 0.05));
				$reveal_speed = floatval(t4bnt_get_option('reveal_speed', 't4bnt_advance', 0.10));

				$saved_order_by = sanitize_text_field(t4bnt_get_option('ticker_order_by', 't4bnt_content', 'date'));
				$order_by = ($arg_orderby !== '')
					? $arg_orderby
					: (in_array($saved_order_by, $orderby_allowed, true) ? $saved_order_by : 'date');

				$saved_order = strtoupper(sanitize_text_field(t4bnt_get_option('ticker_order', 't4bnt_content', 'DESC')));
				$ticker_order = ($arg_order !== '')
					? $arg_order
					: (in_array($saved_order, array('ASC', 'DESC'), true) ? $saved_order : 'DESC');

				$ticker_custom = wp_kses_post(t4bnt_get_option('ticker_custom', 't4bnt_content', ''));

				if ($ticker_effect === 'ticker') {
					$ticker_effect = 'reveal';
				}

				$unique_id = wp_unique_id('t4bnt-ticker-');

				if ($ticker_effect === 'scroll') {
					$data = array(
						'id' => $unique_id,
						'speed' => $scroll_speed,
						'control' => $scroll_control,
					);
					$js_config = array(
						'mode' => 'scroll',
						'speed' => $scroll_speed,
						'control' => $scroll_control,
					);
				} else {
					$data = array(
						'id' => $unique_id,
						'effect' => $ticker_effect,
						'speed' => $reveal_speed,
						'title' => $ticker_title,
						'timeout' => $timeout,
					);
					$js_config = array(
						'mode' => 'ticker',
						'effect' => $ticker_effect,
						'speed' => $reveal_speed,
						'title' => $ticker_title,
						'timeout' => $timeout,
					);
				}

				$ticker_query = null;
				if ($ticker_type !== 'custom') {
					$query_args = array(
						'post_type' => 'post',
						'post_status' => 'publish',
						'posts_per_page' => $is_editor_preview ? 1 : $ticker_postno,
						'orderby' => $order_by,
						'order' => $ticker_order,
						'no_found_rows' => true,
						'ignore_sticky_posts' => true,
						'update_post_meta_cache' => false,
						'update_post_term_cache' => false,
					);

					if ($ticker_type === 'tag' && !empty($ticker_tag)) {
						$tag_slugs = array();
						$tag_lists = array_map('trim', explode(',', $ticker_tag));

						foreach ($tag_lists as $tag) {
							$term = get_term_by('name', $tag, 'post_tag');
							if ($term && !is_wp_error($term)) {
								$tag_slugs[] = $term->slug;
							}
						}

						if (!empty($tag_slugs)) {
							$query_args['tag_slug__in'] = $tag_slugs;
						}
					} elseif ($ticker_type === 'category' && !empty($ticker_cat)) {
						$query_args['cat'] = intval($ticker_cat);
					}

					// Check if the ticker should be disabled on category or tag pages
					if ($is_editor_preview || $ticker_taxon !== 'on' || (!is_category() && !is_tag())) {
						$ticker_query = new WP_Query($query_args);
					}
				}

				$aria_label = !empty($ticker_title) ? $ticker_title : __('News Ticker', 't4b-news-ticker');

				// Render a static single-line preview bar inside the Block Editor REST request.
				if ($is_editor_preview) {
					$preview_item = '';

					if ($ticker_type === 'custom') {
						if ($ticker_custom) {
							$all_custom_texts = explode("\n", $ticker_custom);
							foreach ($all_custom_texts as $custom_text) {
								$trimmed_text = trim($custom_text);
								if ($trimmed_text !== '') {
									$preview_item = wp_kses_post($trimmed_text);
									break;
								}
							}
						}
					} elseif ($ticker_query instanceof WP_Query && !empty($ticker_query->posts)) {
						$first_post = $ticker_query->posts[0];
						$content_title = get_the_title($first_post);
						if (!$content_title) {
							$content_title = __('Untitled', 't4b-news-ticker');
						}
						if ($title_length > 0) {
							$content_title = wp_html_excerpt($content_title, $title_length, '...');
						}
						$preview_item = sprintf(
							'<a href="%1$s" title="%2$s">%3$s</a>',
							esc_url(get_permalink($first_post)),
							esc_attr($content_title),
							esc_html($content_title)
						);
					}

					if ($preview_item === '') {
						$preview_item = esc_html__('No ticker items found for the current settings.', 't4b-news-ticker');
					}
					?>
					<div class="ticker-news t4bnt-editor-preview" role="region" aria-label="<?php echo esc_attr($aria_label); ?>">
						<span class="t4bnt-editor-preview-title"><?php echo esc_html($ticker_title); ?></span>
						<div class="t4bnt-editor-preview-item"><?php echo wp_kses_post($preview_item); ?></div>
					</div>
					<?php
					return ob_get_clean();
				}

				// Conditionally enqueue frontend assets only when ticker actually renders
				if ($ticker_effect === 'scroll') {
					if (!wp_script_is('t4bnt-script', 'registered')) {
						wp_register_script('t4bnt-script', T4BNT_PLUGIN_URL . 'assets/js/t4bnt.liscroll.js', array('jquery'), T4BNT_PLUGIN_VERSION, array('in_footer' => true));
					}
					if (!wp_style_is('t4bnt-style', 'registered')) {
						wp_register_style('t4bnt-style', T4BNT_PLUGIN_URL . 'assets/css/t4bnt-styles.css', array(), T4BNT_PLUGIN_VERSION);
					}
				} else {
					if (!wp_script_is('t4bnt-script', 'registered')) {
						wp_register_script('t4bnt-script', T4BNT_PLUGIN_URL . 'assets/js/t4bnt.atickers.js', array('jquery'), T4BNT_PLUGIN_VERSION, array('in_footer' => true));
					}
					if (!wp_style_is('t4bnt-style', 'registered')) {
						wp_register_style('t4bnt-style', T4BNT_PLUGIN_URL . 'assets/css/t4bnt-scroll.css', array(), T4BNT_PLUGIN_VERSION);
					}
				}
				wp_enqueue_script('t4bnt-script');
				wp_enqueue_style('t4bnt-style');
				$config_json = wp_json_encode($js_config);
				?>
				<div class="ticker-news" role="region" aria-label="<?php echo esc_attr($aria_label); ?>"><?php
				if ($ticker_effect === 'scroll'): ?>
						<span><?php echo esc_html($ticker_title); ?></span><?php
				endif;

				if ($ticker_type !== 'custom'): ?>
						<div class="tickercontainer">
							<div class="ticker-mask">
								<ul id="<?php echo esc_attr($unique_id); ?>" class="js-hidden" data-t4bnt-config="<?php echo esc_attr($config_json); ?>"><?php
								if ($ticker_query instanceof WP_Query && $ticker_query->have_posts()):
									while ($ticker_query->have_posts()):
										$ticker_query->the_post();

										// Get the post title with a fallback
										$content_title = get_the_title() ? get_the_title() : __('Untitled', 't4b-news-ticker');

										// Safely extract not more than the first $title_length characters
										if ($title_length > 0) {
											$content_title = wp_html_excerpt($content_title, $title_length, '...');
										} ?>

											<li>
												<a href="<?php echo esc_url(get_permalink()); ?>" title="<?php echo esc_attr($content_title); ?>"<?php if ($ticker_ntab === 'on') { echo ' target="_blank" rel="noopener noreferrer"'; } ?>><?php echo esc_html($content_title); ?></a>
											</li><?php
									endwhile;

									wp_reset_postdata();
								endif; ?>
								</ul>
							</div>
						</div><?php
				else:
					if ($ticker_custom):
						$all_custom_texts = explode("\n", $ticker_custom); ?>

							<div class="tickercontainer">
								<div class="ticker-mask">
									<ul id="<?php echo esc_attr($unique_id); ?>" data-t4bnt-config="<?php echo esc_attr($config_json); ?>"><?php
									foreach ($all_custom_texts as $custom_text):
										if (trim($custom_text) !== ''): ?>
											<li><?php echo wp_kses_post($custom_text); ?></li><?php
										endif;
									endforeach; ?>
									</ul>
								</div>
							</div>
							<?php
					endif;
				endif;

				// Attach inline initializer to the registered/enqueued ticker script
				$script = ($ticker_effect === 'scroll')
					? $this->get_functions->t4bnt_scroll_ticker_script($data)
					: $this->get_functions->t4bnt_non_scroll_switch($data);

				wp_add_inline_script('t4bnt-script', $script);
				?>
				</div>
				<!-- .ticker-news -->
				<?php
			} else {
				if ($hide_notice !== 'on') {
					if ($ticker_news !== 'on') { ?>
						<span style="background: #dd3737;color:#fff;text-align:center"><?php echo esc_html__('Ticker news is disabled.', 't4b-news-ticker'); ?></span><?php
					} else {
						if ($ticker_home === 'on' && !is_front_page()) { ?>
							<span style="background: #dd3737;color:#fff;text-align:center"><?php echo esc_html__('Ticker news is only displayed on the front page.', 't4b-news-ticker'); ?></span><?php
						}
					}
				}
			}

			return ob_get_clean();
		}
	}
}

T4BNT_Shortcode::get_instances();
