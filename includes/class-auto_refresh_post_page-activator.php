<?php
/**
 * Fired during plugin activation.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Activator {

	/**
	 * Seed defaults and migrate 1.x settings when present.
	 *
	 * @return void
	 */
	public static function activate() {
		require_once ARPP_PLUGIN_PATH . 'includes/class-auto_refresh_post_page-settings.php';
		Auto_Refresh_Post_Page_Settings::maybe_migrate_legacy();
		update_option( 'ARPP_version', ARPP_VERSION );
	}
}
