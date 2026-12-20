<?php
/**
 * Class T4BNT_WP_Enqueue
 *
 * This class is responsible for enqueuing front-end styles and scripts.
 *
 * Methods:
 * - t4bnt_enqueue_script(): Enqueues the necessary CSS and JS files for the front-end.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! class_exists( 'T4BNT_WP_Enqueue' ) ) {
    class T4BNT_WP_Enqueue {

        // Hold the single instance of the class.
        private static $instance;

        // Constructor is private to enforce the Singleton pattern.
        private function __construct() {
            // Hook to enqueue styles for the plugin.
            add_action( 'wp_enqueue_scripts', array( $this, 't4bnt_enqueue_script' ) );
        }

        // Public static method to retrieve the singleton instance.
        public static function get_instances() {
            if ( self::$instance ) {
                return self::$instance;
            }

            self::$instance = new self();

            return self::$instance;
        }

        // Register styles and scripts for conditional enqueuing on the front-end.
        public function t4bnt_enqueue_script() {
            $ticker_effect = sanitize_text_field( t4bnt_get_option( 'ticker_effect', 't4bnt_advance', 'scroll' ) );

            if ( $ticker_effect === 'scroll' ) {
                wp_register_script( 't4bnt-script', T4BNT_PLUGIN_URL . 'assets/js/t4bnt.liscroll.js', array( 'jquery' ), T4BNT_PLUGIN_VERSION, array( 'in_footer' => true ) );
                wp_register_style( 't4bnt-style', T4BNT_PLUGIN_URL . 'assets/css/t4bnt-styles.css', array(), T4BNT_PLUGIN_VERSION );
            } else {
                wp_register_script( 't4bnt-script', T4BNT_PLUGIN_URL . 'assets/js/t4bnt.atickers.js', array( 'jquery' ), T4BNT_PLUGIN_VERSION, array( 'in_footer' => true ) );
                wp_register_style( 't4bnt-style', T4BNT_PLUGIN_URL . 'assets/css/t4bnt-scroll.css', array(), T4BNT_PLUGIN_VERSION );
            }
        }
    }
}

// Instantiate the plugin class.
T4BNT_WP_Enqueue::get_instances();