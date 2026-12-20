<?php
/**
 * Class T4BNT_Elementor_Widget
 *
 * Lightweight Elementor widget that delegates rendering to T4BNT_Shortcode::render_ticker().
 *
 * @package T4B News Ticker v1.5.0 - 20 December, 2026
 * @link https://www.realwebcare.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'T4BNT_Elementor_Widget' ) ) {
	class T4BNT_Elementor_Widget extends \Elementor\Widget_Base {

		public function get_name() {
			return 't4bnt_news_ticker';
		}

		public function get_title() {
			return esc_html__( 'T4B News Ticker', 't4b-news-ticker' );
		}

		public function get_icon() {
			return 'eicon-posts-ticker';
		}

		public function get_categories() {
			return array( 'general' );
		}

		public function get_keywords() {
			return array( 'news', 'ticker', 'breaking', 'scroll', 't4b' );
		}

		public function get_script_depends() {
			return array( 't4bnt-script', 't4bnt-elementor-preview' );
		}

		public function get_style_depends() {
			return array( 't4bnt-style' );
		}

		protected function register_controls() {
			$this->start_controls_section(
				't4bnt_section_content',
				array(
					'label' => esc_html__( 'Ticker Settings', 't4b-news-ticker' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				)
			);

			$settings_url = admin_url( 'admin.php?page=t4bnt-settings' );

			$this->add_control(
				't4bnt_global_note',
				array(
					'type'            => \Elementor\Controls_Manager::RAW_HTML,
					'raw'             => wp_kses_post(
						sprintf(
							/* translators: %s: URL to global T4B Ticker settings page */
							__( 'Animation style, speed, categories, tags, and custom text are managed in <a href="%s" target="_blank" rel="noopener noreferrer">T4B Ticker Settings</a>.', 't4b-news-ticker' ),
							esc_url( $settings_url )
						)
					),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				)
			);

			$this->add_control(
				'title',
				array(
					'label'       => esc_html__( 'Title Override', 't4b-news-ticker' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => '',
					'placeholder' => esc_html__( 'Leave empty to use global title', 't4b-news-ticker' ),
					'label_block' => true,
				)
			);

			$ticker_type = sanitize_text_field( t4bnt_get_option( 'ticker_type', 't4bnt_content', 'category' ) );
			if ( '' === $ticker_type ) {
				$ticker_type = 'category';
			}

			if ( 'custom' !== $ticker_type ) {
				$this->add_control(
					'order',
					array(
						'label'   => esc_html__( 'Post Order', 't4b-news-ticker' ),
						'type'    => \Elementor\Controls_Manager::SELECT,
						'default' => '',
						'options' => array(
							''     => esc_html__( 'Use Global Setting', 't4b-news-ticker' ),
							'DESC' => esc_html__( 'Descending (DESC)', 't4b-news-ticker' ),
							'ASC'  => esc_html__( 'Ascending (ASC)', 't4b-news-ticker' ),
						),
					)
				);

				$this->add_control(
					'orderby',
					array(
						'label'   => esc_html__( 'Order By', 't4b-news-ticker' ),
						'type'    => \Elementor\Controls_Manager::SELECT,
						'default' => '',
						'options' => array(
							''     => esc_html__( 'Use Global Setting', 't4b-news-ticker' ),
							'date' => esc_html__( 'Post Date', 't4b-news-ticker' ),
							'ID'   => esc_html__( 'Post ID', 't4b-news-ticker' ),
							'name' => esc_html__( 'Post Name', 't4b-news-ticker' ),
							'rand' => esc_html__( 'Random', 't4b-news-ticker' ),
						),
					)
				);

				$this->add_control(
					'limit',
					array(
						'label'       => esc_html__( 'Post Limit Override', 't4b-news-ticker' ),
						'type'        => \Elementor\Controls_Manager::NUMBER,
						'min'         => 1,
						'max'         => 50,
						'step'        => 1,
						'default'     => '',
						'description' => esc_html__( 'Leave empty to use the global post count (1 to 50).', 't4b-news-ticker' ),
					)
				);
			} else {
				$this->add_control(
					't4bnt_custom_content_note',
					array(
						'type'            => \Elementor\Controls_Manager::RAW_HTML,
						'raw'             => esc_html__( 'Post order and limit options appear when Ticker Contents is set to Categories or Tags.', 't4b-news-ticker' ),
						'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
					)
				);
			}

			$this->add_control(
				't4bnt_pro_box',
				array(
					'type' => \Elementor\Controls_Manager::RAW_HTML,
					'raw'  => '<div style="margin-top:12px;padding:12px;border:1px solid #dcdcde;border-left:3px solid #dd3737;background:#f9f9f9;border-radius:3px;">'
						. '<div style="font-weight:600;margin-bottom:4px;color:#1d2327;">' . esc_html__( 'T4B News Ticker Pro', 't4b-news-ticker' ) . '</div>'
						. '<div style="font-size:12px;line-height:1.5;color:#50575e;margin-bottom:8px;">'
						. esc_html__( 'Need multiple tickers, 12 ready-made templates, RSS or JSON feeds, RTL support, and custom colors? Check out the Pro version.', 't4b-news-ticker' )
						. '</div>'
						. '<a href="' . esc_url( 'https://www.realwebcare.com/item/wp-news-ticker-t4b-news-ticker-pro-dynamic-scrolling-plugin/' ) . '" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:4px 10px;background:#dd3737;color:#fff;text-decoration:none;border-radius:2px;font-size:11px;font-weight:600;">'
						. esc_html__( 'Learn More', 't4b-news-ticker' )
						. '</a>'
						. '</div>',
				)
			);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();

			$args = array();

			if ( ! empty( $settings['title'] ) ) {
				$args['title'] = sanitize_text_field( $settings['title'] );
			}
			if ( ! empty( $settings['order'] ) ) {
				$args['order'] = sanitize_text_field( $settings['order'] );
			}
			if ( ! empty( $settings['orderby'] ) ) {
				$args['orderby'] = sanitize_text_field( $settings['orderby'] );
			}
			if ( isset( $settings['limit'] ) && $settings['limit'] !== '' ) {
				$limit = absint( $settings['limit'] );
				if ( $limit >= 1 && $limit <= 50 ) {
					$args['limit'] = $limit;
				}
			}

			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Output is escaped inside T4BNT_Shortcode::render_ticker().
			echo T4BNT_Shortcode::get_instances()->render_ticker( $args );
		}
	}
}
