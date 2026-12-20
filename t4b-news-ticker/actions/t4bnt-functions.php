<?php
/**
 * Class T4BNT_Functions
 *
 * This class handles various functionalities for the T4B News Ticker plugin.
 * It includes methods for modifying the ticker query, retrieving post categories,
 * and generating JavaScript for ticker effects.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('T4BNT_Functions')) {
    class T4BNT_Functions
    {

        private static $instance;

        private function __construct()
        {
        }

        public static function get_instances()
        {
            if (self::$instance) {
                return self::$instance;
            }

            self::$instance = new self();

            return self::$instance;
        }

        public function t4bnt_sanitize_float($value, $option)
        {
            $value = floatval($value);
            $min = isset($option['min']) ? floatval($option['min']) : 0.01;
            $max = isset($option['max']) ? floatval($option['max']) : 1;
            $default = isset($option['default']) ? floatval($option['default']) : 0.05;

            // Ensure value is within min/max range, fallback to default if invalid
            if ($value < $min || $value > $max) {
                return $default;
            }
            return $value;
        }

        /**
         * Retrieves and displays the post categories.
         *
         * This method fetches the categories of posts for the ticker settings.
         *
         * @return array The list of categories.
         */
        public function t4bnt_render_category_checklist()
        {
            $args = array(
                'orderby' => 'name',
                'order' => 'DESC',
            );

            $post_categories = get_categories($args);
            $categories = array(__('Select a category', 't4b-news-ticker'));

            foreach ($post_categories as $category) {
                $categories[$category->cat_ID] = $category->name;
            }

            return $categories;
        }

        /**
         * Generates the JavaScript for the scroll effect of the news ticker.
         *
         * @param array $settings An associative array of settings for the ticker. Default settings include:
         *      - 'id' (unique HTML id of the ticker list element)
         *      - 'speed' (scroll speed)
         *      - 'control' (whether to show scroll controls)
         * @return string The JavaScript code to enable the scroll effect.
         */
        public function t4bnt_scroll_ticker_script($settings = array())
        {
            $element_id = !empty($settings['id']) ? $settings['id'] : 'ticker';
            $speed = isset($settings['speed']) ? floatval($settings['speed']) : 0.05;
            $show_controls = (isset($settings['control']) && $settings['control'] === 'on');

            $script = 'jQuery(function($) {';
            $script .= 'var $t = $("#' . esc_js($element_id) . '");';
            $script .= 'if ($t.length && !$t.hasClass("t4bnt-initialized")) {';
            $script .= '$t.addClass("t4bnt-initialized").liScroll({';
            $script .= 'travelocity: ' . $speed;
            if ($show_controls) {
                $script .= ', showControls: true';
            }
            $script .= '});';
            $script .= '}';
            $script .= '});';

            return $script;
        }

        /**
         * Generates the JavaScript for the non-scroll (ticker) effect of the news ticker.
         *
         * @param array $settings An associative array of settings for the ticker. Default settings include:
         *      - 'id' (unique HTML id of the ticker list element)
         *      - 'speed' (ticker animation speed)
         *      - 'title' (ticker title text)
         *      - 'effect' (type of animation effect)
         *      - 'timeout' (pause duration between items)
         * @return string The JavaScript code to enable the ticker effect.
         */
        public function t4bnt_non_scroll_switch($settings = array())
        {
            $element_id = !empty($settings['id']) ? $settings['id'] : 'ticker';
            $speed = isset($settings['speed']) ? floatval($settings['speed']) : 0.10;
            $title = isset($settings['title']) ? $settings['title'] : '';
            $effect = isset($settings['effect']) ? $settings['effect'] : 'reveal';
            $timeout = isset($settings['timeout']) ? absint($settings['timeout']) : 2000;

            $script = 'jQuery(function($) {';
            $script .= 'var $t = $("#' . esc_js($element_id) . '");';
            $script .= 'if ($t.length && !$t.hasClass("t4bnt-initialized")) {';
            $script .= '$t.addClass("t4bnt-initialized").ticker({';
            $script .= 'speed: ' . $speed . ',';
            $script .= 'titleText: "' . esc_js($title) . '",';
            $script .= 'displayType: "' . esc_js($effect) . '",';
            $script .= 'pauseOnItems: ' . $timeout;
            $script .= '});';
            $script .= '}';
            $script .= '});';

            return $script;
        }
    }
}

// T4BNT_Functions::get_instances();