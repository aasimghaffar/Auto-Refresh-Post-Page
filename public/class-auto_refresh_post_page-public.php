<?php
/**
 * Public-facing functionality.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Public {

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
	 * Resolved refresh config for the current request (or false).
	 *
	 * @var array|false
	 */
	private $config = false;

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
	 * Resolve the refresh configuration for the current front-end request.
	 *
	 * Runs on `wp` so conditional tags are available.
	 *
	 * @return void
	 */
	public function setup_refresh_context() {
		if ( is_admin() || is_feed() || is_preview() || is_customize_preview() ) {
			return;
		}

		if ( function_exists( 'wp_is_json_request' ) && wp_is_json_request() ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		// URL bypass: ?no_refresh=true disables refreshing for this visit.
		if ( isset( $_GET['no_refresh'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['no_refresh'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only feature flag.
			return;
		}

		$post_id = get_queried_object_id();
		$config  = Auto_Refresh_Post_Page_Settings::resolve_for_post( $post_id );

		if ( false === $config ) {
			return;
		}

		if ( Auto_Refresh_Post_Page_Settings::current_user_is_exempt( $config['excluded_roles'] ) ) {
			return;
		}

		/**
		 * Filter the resolved refresh configuration before it is used.
		 *
		 * Return false to cancel refreshing for this request.
		 *
		 * @since 2.0.0
		 *
		 * @param array|false $config  Resolved configuration.
		 * @param int         $post_id Current post ID.
		 */
		$this->config = apply_filters( 'arpp_refresh_config', $config, $post_id );
	}

	/**
	 * Register + conditionally enqueue public assets.
	 *
	 * Assets are always registered so the shortcode can enqueue them on
	 * demand; they are only enqueued automatically when a rule matched.
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		wp_register_style(
			$this->plugin_name,
			ARPP_PLUGIN_URL . 'public/css/auto-refresh-post-page-public.css',
			array(),
			$this->version,
			'all'
		);

		wp_register_script(
			$this->plugin_name,
			ARPP_PLUGIN_URL . 'public/js/auto-refresh-post-page-public.js',
			array(),
			$this->version,
			true
		);

		wp_localize_script(
			$this->plugin_name,
			'ARPPConfig',
			array(
				'page'   => is_array( $this->config ) ? $this->config : null,
				'i18n'   => array(
					'refreshing' => esc_html__( 'Refreshing…', 'auto-refresh-post-page' ),
					'paused'     => esc_html__( 'Paused', 'auto-refresh-post-page' ),
				),
			)
		);

		if ( is_array( $this->config ) ) {
			wp_enqueue_style( $this->plugin_name );
			wp_enqueue_script( $this->plugin_name );
		}
	}

	/**
	 * Print the countdown timer markup when enabled.
	 *
	 * @return void
	 */
	public function render_timer_markup() {
		if ( ! is_array( $this->config ) || empty( $this->config['timer_enabled'] ) ) {
			return;
		}
		include ARPP_PLUGIN_PATH . 'public/partials/auto_refresh_post_page-public-display.php';
	}
}
