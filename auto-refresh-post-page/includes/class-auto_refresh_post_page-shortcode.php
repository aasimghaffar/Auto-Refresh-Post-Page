<?php
/**
 * Shortcode engine.
 *
 * [auto_refresh interval="30" unit="seconds" mode="ajax" target="#main-content" show_timer="true" style="circle" color="#45c4bc" label="Refreshing in"]
 *
 * The shortcode overrides global/post settings for the page it is
 * rendered on and can also embed an inline countdown widget.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Shortcode {

	/**
	 * Plugin slug.
	 *
	 * @var string
	 */
	private $plugin_name;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_name Plugin slug.
	 * @param string $version     Plugin version.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Render the shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'interval'   => 60,
				'unit'       => 'seconds',
				'mode'       => 'reload',
				'target'     => '',
				'show_timer' => 'false',
				'style'      => 'circle',
				'color'      => '#45c4bc',
				'label'      => '',
			),
			$atts,
			'auto_refresh'
		);

		$interval = absint( $atts['interval'] );
		$unit     = Auto_Refresh_Post_Page_Settings::sanitize_unit( $atts['unit'] );
		$seconds  = Auto_Refresh_Post_Page_Settings::to_seconds( $interval, $unit );

		if ( $seconds < 2 ) {
			return '';
		}

		$mode     = ( 'ajax' === $atts['mode'] ) ? 'ajax' : 'reload';
		$selector = Auto_Refresh_Post_Page_Settings::sanitize_selector( $atts['target'] );
		if ( 'ajax' === $mode && '' === $selector ) {
			$mode = 'reload';
		}

		$show_timer  = in_array( strtolower( (string) $atts['show_timer'] ), array( 'true', '1', 'yes' ), true );
		$timer_style = ( 'bar' === $atts['style'] ) ? 'bar' : 'circle';
		$color       = sanitize_hex_color( $atts['color'] );
		$color       = $color ? $color : '#45c4bc';
		$label       = sanitize_text_field( $atts['label'] );

		// Make sure the front-end app is loaded even if no global rule matched.
		wp_enqueue_style( $this->plugin_name );
		wp_enqueue_script( $this->plugin_name );

		$markup  = '<div class="arpp-shortcode" ';
		$markup .= 'data-arpp-interval="' . esc_attr( $seconds ) . '" ';
		$markup .= 'data-arpp-mode="' . esc_attr( $mode ) . '" ';
		$markup .= 'data-arpp-target="' . esc_attr( $selector ) . '" ';
		$markup .= 'data-arpp-show-timer="' . ( $show_timer ? '1' : '0' ) . '" ';
		$markup .= 'data-arpp-style="' . esc_attr( $timer_style ) . '" ';
		$markup .= 'data-arpp-color="' . esc_attr( $color ) . '" ';
		$markup .= 'data-arpp-label="' . esc_attr( $label ) . '">';
		$markup .= '</div>';

		return $markup;
	}
}
