<?php
/**
 * Admin-specific functionality.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Admin {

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
	 * Settings page hook suffix.
	 *
	 * @var string
	 */
	private $page_hook = '';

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
	 * Enqueue admin styles only where needed.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public function enqueue_styles( $hook ) {
		if ( $this->is_plugin_screen( $hook ) ) {
			wp_enqueue_style(
				$this->plugin_name . '-admin',
				ARPP_PLUGIN_URL . 'admin/css/auto-refresh-post-page-admin.css',
				array(),
				$this->version,
				'all'
			);
		}
	}

	/**
	 * Enqueue admin scripts only where needed.
	 *
	 * @param string $hook Current admin page hook.
	 * @return void
	 */
	public function enqueue_scripts( $hook ) {
		if ( $this->is_metabox_screen( $hook ) ) {
			wp_enqueue_script(
				$this->plugin_name . '-metabox',
				ARPP_PLUGIN_URL . 'admin/js/auto-refresh-post-page-metabox.js',
				array(),
				$this->version,
				true
			);
		}

		if ( ! $this->is_plugin_screen( $hook ) ) {
			return;
		}

		wp_enqueue_script(
			$this->plugin_name . '-admin',
			ARPP_PLUGIN_URL . 'admin/js/auto-refresh-post-page-admin.js',
			array(),
			$this->version,
			true
		);

		wp_localize_script(
			$this->plugin_name . '-admin',
			'ARPPAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'arpp_save_settings' ),
				'i18n'    => array(
					'saved'      => esc_html__( 'Settings saved successfully.', 'auto-refresh-post-page' ),
					'error'      => esc_html__( 'Something went wrong. Please try again.', 'auto-refresh-post-page' ),
					'saving'     => esc_html__( 'Saving…', 'auto-refresh-post-page' ),
					'save'       => esc_html__( 'Save Changes', 'auto-refresh-post-page' ),
					'active'     => esc_html__( 'Active', 'auto-refresh-post-page' ),
					'paused'     => esc_html__( 'Paused', 'auto-refresh-post-page' ),
					'copied'     => esc_html__( 'Copied!', 'auto-refresh-post-page' ),
					'ruleSuffix' => esc_html__( 'active rules', 'auto-refresh-post-page' ),
					'refreshing' => esc_html__( 'Refreshing', 'auto-refresh-post-page' ),
					'idle'       => esc_html__( 'Idle', 'auto-refresh-post-page' ),
				),
			)
		);
	}

	/**
	 * Whether the given hook is our settings screen.
	 *
	 * @param string $hook Hook suffix.
	 * @return bool
	 */
	private function is_plugin_screen( $hook ) {
		return ! empty( $this->page_hook ) && $hook === $this->page_hook;
	}

	/**
	 * Whether the given hook is a post edit screen for a post type that
	 * carries our meta box. Resolved dynamically from the same post type
	 * list used to register the meta box.
	 *
	 * @param string $hook Hook suffix.
	 * @return bool
	 */
	private function is_metabox_screen( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return false;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || empty( $screen->post_type ) ) {
			return false;
		}

		$types = array_keys( Auto_Refresh_Post_Page_Settings::get_public_post_types() );

		return in_array( $screen->post_type, $types, true );
	}

	/**
	 * Register the admin menu.
	 *
	 * @return void
	 */
	public function register_admin_menu() {
		$this->page_hook = add_menu_page(
			esc_html__( 'Auto Refresh Post & Page', 'auto-refresh-post-page' ),
			esc_html__( 'Auto Refresh', 'auto-refresh-post-page' ),
			'manage_options',
			'auto_refresh_post_page',
			array( $this, 'render_dashboard' ),
			'dashicons-update',
			66
		);
	}

	/**
	 * Ensure legacy 1.x settings get migrated on upgrade (not only activation).
	 *
	 * @return void
	 */
	public function maybe_migrate_settings() {
		if ( ARPP_VERSION !== get_option( 'ARPP_version' ) ) {
			Auto_Refresh_Post_Page_Settings::maybe_migrate_legacy();
			update_option( 'ARPP_version', ARPP_VERSION );
		}
	}

	/**
	 * Add a "Settings" link on the Plugins list row.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function add_settings_link( $links ) {
		$url  = admin_url( 'admin.php?page=auto_refresh_post_page' );
		$link = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'auto-refresh-post-page' ) . '</a>';
		array_unshift( $links, $link );
		return $links;
	}

	/**
	 * Render the settings dashboard.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'auto-refresh-post-page' ) );
		}
		include ARPP_PLUGIN_PATH . 'admin/partials/auto_refresh_post_page-admin-dashboard.php';
	}

	/**
	 * AJAX: save settings.
	 *
	 * @return void
	 */
	public function ajax_save_settings() {
		check_ajax_referer( 'arpp_save_settings', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error(
				array( 'message' => esc_html__( 'You are not allowed to change these settings.', 'auto-refresh-post-page' ) ),
				403
			);
		}

		$raw = array();
		if ( isset( $_POST['settings'] ) ) {
			$decoded = json_decode( wp_unslash( $_POST['settings'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- deep-sanitized below.
			if ( is_array( $decoded ) ) {
				$raw = $decoded;
			}
		}

		if ( empty( $raw ) ) {
			wp_send_json_error(
				array( 'message' => esc_html__( 'No settings received.', 'auto-refresh-post-page' ) ),
				400
			);
		}

		$clean = Auto_Refresh_Post_Page_Settings::save( $raw );

		wp_send_json_success(
			array(
				'message'      => esc_html__( 'Settings saved successfully.', 'auto-refresh-post-page' ),
				'active_rules' => Auto_Refresh_Post_Page_Settings::count_active_rules( $clean ),
				'enabled'      => (int) $clean['global_enabled'],
			)
		);
	}

	/**
	 * Register the per-post meta box on public post types.
	 *
	 * @return void
	 */
	public function register_meta_box() {
		$types = array_keys( Auto_Refresh_Post_Page_Settings::get_public_post_types() );
		foreach ( $types as $type ) {
			add_meta_box(
				'arpp_refresh_options',
				esc_html__( 'Auto Refresh Post & Page', 'auto-refresh-post-page' ),
				array( $this, 'render_meta_box' ),
				$type,
				'side',
				'low'
			);
		}
	}

	/**
	 * Output the meta box.
	 *
	 * @param WP_Post $post Current post.
	 * @return void
	 */
	public function render_meta_box( $post ) {
		$meta = get_post_meta( $post->ID, ARPP_META_KEY, true );
		$meta = Auto_Refresh_Post_Page_Settings::sanitize_post_meta( is_array( $meta ) ? $meta : array() );

		// Surface a legacy value so nothing looks lost after upgrading.
		if ( 'inherit' === $meta['behaviour'] && ! metadata_exists( 'post', $post->ID, ARPP_META_KEY ) ) {
			$legacy = absint( get_post_meta( $post->ID, ARPP_LEGACY_META_KEY, true ) );
			if ( $legacy > 0 ) {
				$meta['behaviour'] = 'on';
				$meta['interval']  = $legacy;
				$meta['unit']      = 'seconds';
			}
		}

		wp_nonce_field( 'arpp_save_meta_' . $post->ID, 'arpp_meta_nonce' );
		?>
		<div class="arpp-metabox">
			<p>
				<label for="arpp_behaviour"><strong><?php esc_html_e( 'Refresh behaviour', 'auto-refresh-post-page' ); ?></strong></label><br />
				<select name="arpp_meta[behaviour]" id="arpp_behaviour" data-arpp-control="behaviour" style="width:100%;">
					<option value="inherit" <?php selected( $meta['behaviour'], 'inherit' ); ?>><?php esc_html_e( 'Inherit global settings', 'auto-refresh-post-page' ); ?></option>
					<option value="on" <?php selected( $meta['behaviour'], 'on' ); ?>><?php esc_html_e( 'Custom refresh for this post', 'auto-refresh-post-page' ); ?></option>
					<option value="off" <?php selected( $meta['behaviour'], 'off' ); ?>><?php esc_html_e( 'Disable refresh for this post', 'auto-refresh-post-page' ); ?></option>
				</select>
			</p>
			<p class="arpp-conditional" data-arpp-when='{"behaviour":"on"}'>
				<label for="arpp_interval"><strong><?php esc_html_e( 'Interval', 'auto-refresh-post-page' ); ?></strong></label><br />
				<input type="number" min="0" name="arpp_meta[interval]" id="arpp_interval" value="<?php echo esc_attr( $meta['interval'] ); ?>" style="width:48%;" />
				<select name="arpp_meta[unit]" style="width:48%;">
					<option value="seconds" <?php selected( $meta['unit'], 'seconds' ); ?>><?php esc_html_e( 'Seconds', 'auto-refresh-post-page' ); ?></option>
					<option value="minutes" <?php selected( $meta['unit'], 'minutes' ); ?>><?php esc_html_e( 'Minutes', 'auto-refresh-post-page' ); ?></option>
					<option value="hours" <?php selected( $meta['unit'], 'hours' ); ?>><?php esc_html_e( 'Hours', 'auto-refresh-post-page' ); ?></option>
				</select>
			</p>
			<p class="arpp-conditional" data-arpp-when='{"behaviour":"on"}'>
				<label for="arpp_mode"><strong><?php esc_html_e( 'Refresh mode', 'auto-refresh-post-page' ); ?></strong></label><br />
				<select name="arpp_meta[mode]" id="arpp_mode" data-arpp-control="mode" style="width:100%;">
					<option value="inherit" <?php selected( $meta['mode'], 'inherit' ); ?>><?php esc_html_e( 'Inherit global settings', 'auto-refresh-post-page' ); ?></option>
					<option value="reload" <?php selected( $meta['mode'], 'reload' ); ?>><?php esc_html_e( 'Full page reload', 'auto-refresh-post-page' ); ?></option>
					<option value="ajax" <?php selected( $meta['mode'], 'ajax' ); ?>><?php esc_html_e( 'Smart content refresh (AJAX)', 'auto-refresh-post-page' ); ?></option>
				</select>
			</p>
			<p class="arpp-conditional" data-arpp-when='{"behaviour":"on","mode":"ajax"}'>
				<label for="arpp_selector"><strong><?php esc_html_e( 'AJAX target selector', 'auto-refresh-post-page' ); ?></strong></label><br />
				<input type="text" name="arpp_meta[selector]" id="arpp_selector" value="<?php echo esc_attr( $meta['selector'] ); ?>" placeholder="#main-content" style="width:100%;" />
				<span class="description"><?php esc_html_e( 'Only used in AJAX mode. Leave empty to use the global selector.', 'auto-refresh-post-page' ); ?></span>
			</p>
		</div>
		<?php
	}

	/**
	 * Save meta box values.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public function save_meta_box( $post_id, $post ) {
		if ( ! isset( $_POST['arpp_meta_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['arpp_meta_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'arpp_save_meta_' . $post_id ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw   = isset( $_POST['arpp_meta'] ) && is_array( $_POST['arpp_meta'] ) ? wp_unslash( $_POST['arpp_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- deep-sanitized below.
		$clean = Auto_Refresh_Post_Page_Settings::sanitize_post_meta( $raw );

		update_post_meta( $post_id, ARPP_META_KEY, $clean );

		// Keep the legacy key in sync so a rollback to 1.x still works.
		if ( 'on' === $clean['behaviour'] ) {
			update_post_meta( $post_id, ARPP_LEGACY_META_KEY, Auto_Refresh_Post_Page_Settings::to_seconds( $clean['interval'], $clean['unit'] ) );
		} else {
			delete_post_meta( $post_id, ARPP_LEGACY_META_KEY );
		}
	}
}
