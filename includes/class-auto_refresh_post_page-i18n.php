<?php
/**
 * Internationalization loader.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_I18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @return void
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'auto-refresh-post-page',
			false,
			dirname( plugin_basename( ARPP_PLUGIN_FILE ) ) . '/languages/'
		);
	}
}
