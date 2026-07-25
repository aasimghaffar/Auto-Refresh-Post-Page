<?php
/**
 * The plugin bootstrap file.
 *
 * @link              https://cubixsol.com/
 * @since             2.0.0
 * @package           Auto_Refresh_Post_Page
 *
 * @wordpress-plugin
 * Plugin Name:       Auto Refresh Post & Page
 * Plugin URI:        https://cubixsol.com/our-products/
 * Description:       Automatically refresh posts and pages on a schedule. Full page reload or smart AJAX content refresh, visual countdown timer, user-role exemptions, smart pausing and a flexible shortcode.
 * Version:           2.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Cubixsol
 * Author URI:        https://cubixsol.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       auto-refresh-post-page
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin constants.
 */
define( 'ARPP_VERSION', '2.0.0' );
define( 'ARPP_PLUGIN_FILE', __FILE__ );
define( 'ARPP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ARPP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'ARPP_OPTION_KEY', 'ARPP_settings' );
define( 'ARPP_LEGACY_OPTION_KEY', 'ARPP_my_option_name' );
define( 'ARPP_META_KEY', '_arpp_post_settings' );
define( 'ARPP_LEGACY_META_KEY', 'ARPP_duration_options' );

/**
 * Runs during plugin activation.
 */
function arpp_activate_auto_refresh_post_page() {
	require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-activator.php';
	Auto_Refresh_Post_Page_Activator::activate();
}
register_activation_hook( __FILE__, 'arpp_activate_auto_refresh_post_page' );

/**
 * Runs during plugin deactivation.
 */
function arpp_deactivate_auto_refresh_post_page() {
	require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-deactivator.php';
	Auto_Refresh_Post_Page_Deactivator::deactivate();
}
register_deactivation_hook( __FILE__, 'arpp_deactivate_auto_refresh_post_page' );

/**
 * The core plugin class.
 */
require ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page.php';

/**
 * Begins execution of the plugin.
 *
 * @since 2.0.0
 */
function arpp_run_auto_refresh_post_page() {
	$plugin = Auto_Refresh_Post_Page::get_instance();
	$plugin->run();
}
arpp_run_auto_refresh_post_page();
