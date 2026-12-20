<?php
/**
 * Class T4BNT_Elementor
 *
 * Registers the T4B News Ticker Elementor widget only when Elementor is active.
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'T4BNT_Elementor' ) ) {
	class T4BNT_Elementor {

		private static $instance;

		private function __construct() {
			add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
			add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );
		}

		public static function get_instances() {
			if ( self::$instance ) {
				return self::$instance;
			}

			self::$instance = new self();

			return self::$instance;
		}

		/**
		 * Register preview script for Elementor editor.
		 *
		 * @return void
		 */
		public function register_scripts() {
			wp_register_script(
				't4bnt-elementor-preview',
				T4BNT_PLUGIN_URL . 'inc/integrations/elementor/t4bnt-elementor.js',
				array( 'jquery', 'elementor-frontend' ),
				T4BNT_PLUGIN_VERSION,
				array( 'in_footer' => true )
			);
		}

		/**
		 * Register the T4B News Ticker widget.
		 *
		 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
		 * @return void
		 */
		public function register_widgets( $widgets_manager ) {
			require_once T4BNT_PLUGIN_PATH . 'inc/integrations/elementor/class-t4bnt-elementor-widget.php';
			$widgets_manager->register( new T4BNT_Elementor_Widget() );
		}
	}
}

T4BNT_Elementor::get_instances();
