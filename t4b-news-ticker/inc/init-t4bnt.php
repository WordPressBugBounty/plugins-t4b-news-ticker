<?php
/**
 * Class T4BNT_Init
 *
 * This file contains functions that play a crucial role in the initial setup
 * of the "T4B News Ticker" plugin. These functions handle tasks such as
 * text domain setup for translations, adding action links to the plugin settings,
 * and various other essential tasks needed when the plugin is live at the front-end.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

if (!class_exists('T4BNT_Init')) {
    class T4BNT_Init
    {

        private static $instance;

        public function __construct()
        {
            // Load necessary required files.
            $this->required_files();

            // Register Gutenberg block
            add_action('init', array($this, 't4bnt_register_block'));

            // Load optional integrations (e.g. Elementor) only when active
            add_action('plugins_loaded', array($this, 't4bnt_load_integrations'), 20);

            // Init admin notice for review
            add_action('admin_init', array($this, 't4bnt_check_i10n_date'));

            // Init to remove admin notice
            add_action('admin_init', array($this, 't4bnt_review_nt'), 5);

            // This filter allows us to modify the action links displayed on the Plugins page
            add_filter('plugin_action_links_' . plugin_basename(T4BNT_AUF), array($this, 't4bnt_plugin_actions'));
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
         * Includes required files for the plugin's functionality.
         *
         * This method loads the necessary PHP files that provide core functionality for the plugin. 
         * By requiring these files, the plugin ensures that all actions, options, and shortcodes 
         * are properly initialized and available.
         *
         * @return void
         */
        private function required_files()
        {
            // Handles the enqueueing of scripts and styles.
            require_once T4BNT_PLUGIN_PATH . 'inc/t4bnt-enqueue.php';

            // Initializes any additional functions required by the plugin.
            require_once T4BNT_PLUGIN_PATH . 'actions/t4bnt-functions.php';

            // Help file of the plugin
            require_once T4BNT_PLUGIN_PATH . 'inc/t4bnt-help.php';

            // Sidebar of the plugin
            require_once T4BNT_PLUGIN_PATH . 'inc/t4bnt-sidebar.php';

            // Contains options and settings logic for the plugin.
            require_once T4BNT_PLUGIN_PATH . 'settings/ticker-settings.php';

            // Manages shortcodes for user interactions.
            require_once T4BNT_PLUGIN_PATH . 'actions/ticker-shortcode.php';
        }

        /**
         * Load optional third-party integrations only when the target plugin is active.
         *
         * @return void
         */
        public function t4bnt_load_integrations()
        {
            if (did_action('elementor/loaded')) {
                require_once T4BNT_PLUGIN_PATH . 'inc/integrations/elementor/class-t4bnt-elementor.php';
            }
        }

        /**
         * Register the dynamic Gutenberg block using the shared ticker renderer.
         *
         * @return void
         */
        public function t4bnt_register_block()
        {
            if (!function_exists('register_block_type')) {
                return;
            }

            if (!wp_style_is('t4bnt-style', 'registered')) {
                $ticker_effect = sanitize_text_field(t4bnt_get_option('ticker_effect', 't4bnt_advance', 'scroll'));
                $style_file = ($ticker_effect === 'scroll') ? 'assets/css/t4bnt-styles.css' : 'assets/css/t4bnt-scroll.css';
                wp_register_style('t4bnt-style', T4BNT_PLUGIN_URL . $style_file, array(), T4BNT_PLUGIN_VERSION);
            }

            $block_type = register_block_type(
                T4BNT_PLUGIN_PATH . 'blocks/ticker',
                array(
                    'render_callback' => array($this, 't4bnt_render_block'),
                )
            );

            if ($block_type instanceof WP_Block_Type) {
                $script_handles = !empty($block_type->editor_script_handles)
                    ? $block_type->editor_script_handles
                    : (!empty($block_type->editor_script) ? array($block_type->editor_script) : array());
                $ticker_type = sanitize_text_field(t4bnt_get_option('ticker_type', 't4bnt_content', 'category'));
                if ('' === $ticker_type) {
                    $ticker_type = 'category';
                }

                foreach ($script_handles as $handle) {
                    wp_add_inline_script(
                        $handle,
                        'window.t4bntBlockSettings = ' . wp_json_encode(array('tickerType' => $ticker_type)) . ';',
                        'before'
                    );
                }
            }
        }

        /**
         * Render callback for the t4b-news-ticker/ticker Gutenberg block.
         *
         * @param array $attributes Block attributes.
         * @return string Rendered ticker HTML.
         */
        public function t4bnt_render_block($attributes = array())
        {
            $args = array();

            if (!empty($attributes['title'])) {
                $args['title'] = sanitize_text_field($attributes['title']);
            }
            if (!empty($attributes['order'])) {
                $args['order'] = sanitize_text_field($attributes['order']);
            }
            if (!empty($attributes['orderby'])) {
                $args['orderby'] = sanitize_text_field($attributes['orderby']);
            }
            if (!empty($attributes['limit'])) {
                $limit = absint($attributes['limit']);
                if ($limit >= 1 && $limit <= 50) {
                    $args['limit'] = $limit;
                }
            }

            return T4BNT_Shortcode::get_instances()->render_ticker($args);
        }

        /* Add plugin action links */
        public function t4bnt_plugin_actions($links)
        {
            $create_ticker_url = esc_url(menu_page_url('t4bnt-settings', false));
            $support_url = esc_url('https://wordpress.org/support/plugin/t4b-news-ticker/');

            $links[] = '<a href="' . $create_ticker_url . '">' . esc_html__('Settings', 't4b-news-ticker') . '</a>';
            $links[] = '<a href="' . $support_url . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Support', 't4b-news-ticker') . '</a>';

            return $links;
        }

        /**
         * Check date on admin initiation and add to admin notice if it was over 7 days ago.
         *
         * @return void
         */
        public function t4bnt_check_i10n_date()
        {
            // Retrieve the 'review_nt' option
            $review_nt = get_option('t4bnt_review_nt', false);

            // Proceed only if 'review_nt' is not set
            if (!$review_nt) {
                // Retrieve the 'i10n_date' option and set a default value if not found
                $i10n_date = get_option('t4bnt_activation_time', false);

                if (empty($i10n_date) || !is_numeric($i10n_date)) {
                    update_option('t4bnt_activation_time', time());
                    return;
                }

                // Calculate the past date for the threshold (7 days in seconds: 7 * 24 * 60 * 60)
                $past_date = strtotime('-7 days');

                // Display notice if installed/updated over 7 days ago
                if ((int) $i10n_date < $past_date) {
                    add_action('admin_notices', array($this, 't4bnt_display_admin_notice'));
                }
            }
        }

        /**
         * Display Admin Notice, asking for a review
         */
        public function t4bnt_display_admin_notice()
        {
            // WordPress global variable
            global $pagenow;

            // Validate current admin page and query parameters
            if (is_admin() && $pagenow === 'admin.php' && isset($_GET['page']) && sanitize_text_field(wp_unslash($_GET['page'])) === 't4bnt-settings') {

                // Generate URLs with proper escaping
                $dont_disturb = esc_url_raw(admin_url('admin.php?page=t4bnt-settings&review_nt=1'));
                $dont_disturb = wp_nonce_url($dont_disturb, 't4bnt_disturb_action');

                // Retrieve plugin data securely
                $plugin_info = get_plugin_data(T4BNT_AUF, true, true);

                // Validate and sanitize plugin data
                $plugin_name = esc_html__('T4B News Ticker', 't4b-news-ticker');
                $text_domain = !empty($plugin_info['TextDomain']) ? sanitize_title($plugin_info['TextDomain']) : 't4b-news-ticker';

                // Construct the review URL (external URL — never append a site nonce)
                $review_url = 'https://wordpress.org/support/plugin/' . $text_domain . '/reviews/';

                // Output the notice with proper escaping
                printf(
                    '<div id="t4bnt-review" class="notice notice-success is-dismissible">
                        <p>%1$s</p>
                        <p>%2$s</p>
                        <div class="t4bnt-review-btn">
                            <a href="%3$s" class="button button-primary" target="_blank" rel="noopener noreferrer">%4$s</a>
                            <a href="%5$s" class="t4bnt-grid-review-done button button-secondary">%6$s</a>
                        </div>
                    </div>',
                    esc_html__('It\'s been 7 days since your last update or installation of the latest version of ', 't4b-news-ticker') . '<b>' . esc_html($plugin_name) . '</b>' . esc_html__('! We hope you\'ve had a positive experience so far.', 't4b-news-ticker'),
                    esc_html__('Your feedback is important to us and can help us improve. If you enjoy our plugin, please leave a quick review!', 't4b-news-ticker'),
                    esc_url($review_url),
                    esc_html__('Leave a Review', 't4b-news-ticker'),
                    esc_url($dont_disturb),
                    esc_html__('Already Left a Review', 't4b-news-ticker')
                );
            }
        }

        /**
         * Remove the notice for the user if review already done or dismissed.
         */
        public function t4bnt_review_nt()
        {
            if (!isset($_GET['review_nt']) || empty($_GET['review_nt'])) {
                return;
            }

            if (!current_user_can('manage_options')) {
                return;
            }

            if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 't4bnt_disturb_action')) {
                return;
            }

            $review_nt = sanitize_text_field(wp_unslash($_GET['review_nt']));

            if ($review_nt === '1') {
                update_option('t4bnt_review_nt', true);
            }
        }
    }
}

T4BNT_Init::get_instances();