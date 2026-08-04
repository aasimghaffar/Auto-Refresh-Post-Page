<?php
/**
 * Fired during plugin deactivation.
 *
 * Settings are intentionally preserved so nothing is lost when the
 * plugin is temporarily switched off. Cleanup happens in uninstall.php.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Deactivator {

	/**
	 * Deactivation routine.
	 *
	 * @return void
	 */
	public static function deactivate() {
		// Nothing destructive on deactivation by design.
	}
}
