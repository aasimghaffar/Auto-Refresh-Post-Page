<?php
/**
 * The core plugin class.
 *
 * Loads dependencies, sets internationalization and registers every
 * admin- and public-facing hook through the loader.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page {

	/**
	 * Singleton instance.
	 *
	 * @var Auto_Refresh_Post_Page|null
	 */
	private static $instance = null;

	/**
	 * Hook loader.
	 *
	 * @var Auto_Refresh_Post_Page_Loader
	 */
	protected $loader;

	/**
	 * Plugin slug.
	 *
	 * @var string
	 */
	protected $plugin_name;

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	protected $version;

	/**
	 * Get the singleton instance.
	 *
	 * @return Auto_Refresh_Post_Page
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Define core functionality.
	 */
	private function __construct() {
		$this->version     = defined( 'ARPP_VERSION' ) ? ARPP_VERSION : '2.0.0';
		$this->plugin_name = 'auto-refresh-post-page';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_shortcodes();
	}

	/**
	 * Load required dependencies.
	 *
	 * @return void
	 */
	private function load_dependencies() {
		require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-loader.php';
		require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-i18n.php';
		require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-settings.php';
		require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-shortcode.php';
		require_once ARPP_PLUGIN_PATH . 'admin/class-auto_refresh_post_page-admin.php';
		require_once ARPP_PLUGIN_PATH . 'public/class-auto_refresh_post_page-public.php';

		$this->loader = new Auto_Refresh_Post_Page_Loader();
	}

	/**
	 * Set up internationalization.
	 *
	 * @return void
	 */
	private function set_locale() {
		$plugin_i18n = new Auto_Refresh_Post_Page_I18n();
		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
	}

	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	private function define_admin_hooks() {
		$plugin_admin = new Auto_Refresh_Post_Page_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'register_admin_menu' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'maybe_migrate_settings' );
		$this->loader->add_action( 'add_meta_boxes', $plugin_admin, 'register_meta_box' );
		$this->loader->add_action( 'save_post', $plugin_admin, 'save_meta_box', 10, 2 );
		$this->loader->add_action( 'wp_ajax_arpp_save_settings', $plugin_admin, 'ajax_save_settings' );
		$this->loader->add_filter(
			'plugin_action_links_' . plugin_basename( ARPP_PLUGIN_FILE ),
			$plugin_admin,
			'add_settings_link'
		);
	}

	/**
	 * Register public hooks.
	 *
	 * @return void
	 */
	private function define_public_hooks() {
		$plugin_public = new Auto_Refresh_Post_Page_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp', $plugin_public, 'setup_refresh_context' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_assets' );
		$this->loader->add_action( 'wp_footer', $plugin_public, 'render_timer_markup' );
	}

	/**
	 * Register shortcodes.
	 *
	 * @return void
	 */
	private function define_shortcodes() {
		$shortcode = new Auto_Refresh_Post_Page_Shortcode( $this->get_plugin_name(), $this->get_version() );
		add_shortcode( 'auto_refresh', array( $shortcode, 'render' ) );
	}

	/**
	 * Run the loader.
	 *
	 * @return void
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * Plugin slug getter.
	 *
	 * @return string
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * Version getter.
	 *
	 * @return string
	 */
	public function get_version() {
		return $this->version;
	}
}
