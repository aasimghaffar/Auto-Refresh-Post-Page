<?php
/**
 * Admin settings dashboard markup.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	return;
}

$arpp_settings     = Auto_Refresh_Post_Page_Settings::get();
$arpp_post_types   = Auto_Refresh_Post_Page_Settings::get_public_post_types();
$arpp_roles        = Auto_Refresh_Post_Page_Settings::get_role_names();
$arpp_active_rules = Auto_Refresh_Post_Page_Settings::count_active_rules( $arpp_settings );
$arpp_is_enabled   = ! empty( $arpp_settings['global_enabled'] );
?>
<div class="wrap arpp-wrap" id="arpp-app">

	<!-- ============ Header ============ -->
	<header class="arpp-header">
		<div class="arpp-header__brand">
			<img src="<?php echo esc_url( ARPP_PLUGIN_URL . 'assets/img/icon.png' ); ?>" alt="" class="arpp-header__logo" />
			<div>
				<h1 class="arpp-header__title">
					<?php esc_html_e( 'Auto Refresh', 'auto-refresh-post-page' ); ?>
					<span class="arpp-header__subtitle"><?php esc_html_e( 'Post & Page', 'auto-refresh-post-page' ); ?></span>
				</h1>
				<span class="arpp-header__version">v<?php echo esc_html( ARPP_VERSION ); ?></span>
			</div>
		</div>
		<div class="arpp-header__meta">
			<span class="arpp-badge <?php echo esc_attr( $arpp_is_enabled ? 'arpp-badge--active' : 'arpp-badge--paused' ); ?>" id="arpp-status-badge">
				<span class="arpp-badge__dot"></span>
				<span class="arpp-badge__text"><?php echo $arpp_is_enabled ? esc_html__( 'Active', 'auto-refresh-post-page' ) : esc_html__( 'Paused', 'auto-refresh-post-page' ); ?></span>
			</span>
			<span class="arpp-counter" id="arpp-rules-counter">
				<strong id="arpp-rules-count"><?php echo esc_html( $arpp_active_rules ); ?></strong>
				<?php esc_html_e( 'active rules', 'auto-refresh-post-page' ); ?>
			</span>
		</div>
	</header>

	<!-- ============ Tabs ============ -->
	<nav class="arpp-tabs" role="tablist">
		<button type="button" class="arpp-tab is-active" data-tab="general" role="tab" aria-selected="true">
			<span class="dashicons dashicons-admin-settings"></span><?php esc_html_e( 'General Settings', 'auto-refresh-post-page' ); ?>
		</button>
		<button type="button" class="arpp-tab" data-tab="behavior" role="tab" aria-selected="false">
			<span class="dashicons dashicons-update"></span><?php esc_html_e( 'Refresh Behavior', 'auto-refresh-post-page' ); ?>
		</button>
		<button type="button" class="arpp-tab" data-tab="design" role="tab" aria-selected="false">
			<span class="dashicons dashicons-art"></span><?php esc_html_e( 'Design & Timer', 'auto-refresh-post-page' ); ?>
		</button>
		<button type="button" class="arpp-tab" data-tab="help" role="tab" aria-selected="false">
			<span class="dashicons dashicons-editor-help"></span><?php esc_html_e( 'Help & Shortcodes', 'auto-refresh-post-page' ); ?>
		</button>
	</nav>

	<!-- ============ Tab: General ============ -->
	<section class="arpp-panel is-active" data-panel="general">
		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Master Switch', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Turn all automatic refreshing on or off with one click. Individual rules are preserved.', 'auto-refresh-post-page' ); ?></p>
				</div>
				<label class="arpp-switch">
					<input type="checkbox" id="arpp-global-enabled" <?php checked( $arpp_is_enabled ); ?> />
					<span class="arpp-switch__slider"></span>
				</label>
			</div>
		</div>

		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Post Type Rules', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Choose which post types refresh automatically and how often. Individual posts can override these rules from their edit screen.', 'auto-refresh-post-page' ); ?></p>
				</div>
			</div>
			<div class="arpp-bulk">
				<label class="arpp-check">
					<input type="checkbox" id="arpp-select-all" />
					<span><?php esc_html_e( 'Select all', 'auto-refresh-post-page' ); ?></span>
				</label>
				<input type="number" min="0" id="arpp-bulk-interval" class="arpp-input arpp-input--sm" placeholder="<?php esc_attr_e( 'Apply interval to all', 'auto-refresh-post-page' ); ?>" />
				<select id="arpp-bulk-unit" class="arpp-select arpp-select--sm">
					<option value="seconds"><?php esc_html_e( 'Seconds', 'auto-refresh-post-page' ); ?></option>
					<option value="minutes"><?php esc_html_e( 'Minutes', 'auto-refresh-post-page' ); ?></option>
					<option value="hours"><?php esc_html_e( 'Hours', 'auto-refresh-post-page' ); ?></option>
				</select>
				<button type="button" class="arpp-btn arpp-btn--ghost" id="arpp-bulk-apply"><?php esc_html_e( 'Apply to all', 'auto-refresh-post-page' ); ?></button>
			</div>
			<table class="arpp-table">
				<thead>
					<tr>
						<th class="arpp-table__toggle"><?php esc_html_e( 'Enabled', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Post type', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Interval', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Unit', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Status', 'auto-refresh-post-page' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $arpp_post_types as $arpp_type => $arpp_label ) : ?>
						<?php
						$arpp_rule = isset( $arpp_settings['post_types'][ $arpp_type ] )
							? $arpp_settings['post_types'][ $arpp_type ]
							: Auto_Refresh_Post_Page_Settings::default_rule();

						$arpp_rule_active = ! empty( $arpp_rule['enabled'] ) && absint( $arpp_rule['interval'] ) > 0;
						?>
						<tr class="arpp-rule" data-post-type="<?php echo esc_attr( $arpp_type ); ?>">
							<td class="arpp-table__toggle">
								<label class="arpp-switch arpp-switch--sm">
									<input type="checkbox" class="arpp-rule-enabled" <?php checked( ! empty( $arpp_rule['enabled'] ) ); ?> />
									<span class="arpp-switch__slider"></span>
								</label>
							</td>
							<td>
								<strong class="arpp-rule__label"><?php echo esc_html( $arpp_label ); ?></strong>
								<code class="arpp-rule__slug"><?php echo esc_html( $arpp_type ); ?></code>
							</td>
							<td>
								<input type="number" min="0" class="arpp-input arpp-input--sm arpp-rule-interval" value="<?php echo esc_attr( $arpp_rule['interval'] ); ?>" />
							</td>
							<td>
								<select class="arpp-select arpp-select--sm arpp-rule-unit">
									<option value="seconds" <?php selected( $arpp_rule['unit'], 'seconds' ); ?>><?php esc_html_e( 'Seconds', 'auto-refresh-post-page' ); ?></option>
									<option value="minutes" <?php selected( $arpp_rule['unit'], 'minutes' ); ?>><?php esc_html_e( 'Minutes', 'auto-refresh-post-page' ); ?></option>
									<option value="hours" <?php selected( $arpp_rule['unit'], 'hours' ); ?>><?php esc_html_e( 'Hours', 'auto-refresh-post-page' ); ?></option>
								</select>
							</td>
							<td>
								<span class="arpp-chip <?php echo esc_attr( $arpp_rule_active ? 'arpp-chip--on' : 'arpp-chip--off' ); ?>">
									<?php echo $arpp_rule_active ? esc_html__( 'Refreshing', 'auto-refresh-post-page' ) : esc_html__( 'Idle', 'auto-refresh-post-page' ); ?>
								</span>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>

	<!-- ============ Tab: Behavior ============ -->
	<section class="arpp-panel" data-panel="behavior">
		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Refresh Mode', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Choose how content is refreshed on the front end.', 'auto-refresh-post-page' ); ?></p>
				</div>
			</div>
			<div class="arpp-mode-grid">
				<label class="arpp-mode <?php echo esc_attr( ( 'reload' === $arpp_settings['mode'] ) ? 'is-selected' : '' ); ?>">
					<input type="radio" name="arpp_mode" value="reload" <?php checked( $arpp_settings['mode'], 'reload' ); ?> />
					<span class="dashicons dashicons-image-rotate"></span>
					<strong><?php esc_html_e( 'Full Page Reload', 'auto-refresh-post-page' ); ?></strong>
					<p><?php esc_html_e( 'A classic full browser reload. Simple and works with every theme.', 'auto-refresh-post-page' ); ?></p>
				</label>
				<label class="arpp-mode <?php echo esc_attr( ( 'ajax' === $arpp_settings['mode'] ) ? 'is-selected' : '' ); ?>">
					<input type="radio" name="arpp_mode" value="ajax" <?php checked( $arpp_settings['mode'], 'ajax' ); ?> />
					<span class="dashicons dashicons-superhero-alt"></span>
					<strong><?php esc_html_e( 'Smart Content Refresh (AJAX)', 'auto-refresh-post-page' ); ?></strong>
					<p><?php esc_html_e( 'Fetches the page in the background and swaps only the target container. No flicker, scroll position preserved.', 'auto-refresh-post-page' ); ?></p>
				</label>
			</div>
			<div class="arpp-field arpp-conditional" data-show-when-mode="ajax">
				<label for="arpp-target-selector"><?php esc_html_e( 'Target CSS selector', 'auto-refresh-post-page' ); ?></label>
				<input type="text" id="arpp-target-selector" class="arpp-input" value="<?php echo esc_attr( $arpp_settings['target_selector'] ); ?>" placeholder="#main-content, .entry-content" />
				<span class="arpp-hint"><?php esc_html_e( 'The first element matching this selector will be replaced on each refresh. If the selector cannot be found, the plugin safely falls back to a full reload.', 'auto-refresh-post-page' ); ?></span>
			</div>
		</div>

		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'User Role Exemptions', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Logged-in users with these roles will never be auto-refreshed — handy so editors are not interrupted while working.', 'auto-refresh-post-page' ); ?></p>
				</div>
			</div>
			<div class="arpp-roles" id="arpp-roles">
				<?php foreach ( $arpp_roles as $arpp_role_slug => $arpp_role_name ) : ?>
					<label class="arpp-check arpp-check--pill">
						<input type="checkbox" class="arpp-role" value="<?php echo esc_attr( $arpp_role_slug ); ?>" <?php checked( in_array( $arpp_role_slug, $arpp_settings['excluded_roles'], true ) ); ?> />
						<span><?php echo esc_html( $arpp_role_name ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Smart Pausing', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Avoid refreshing at the worst possible moment.', 'auto-refresh-post-page' ); ?></p>
				</div>
			</div>
			<div class="arpp-option-row">
				<div>
					<strong><?php esc_html_e( 'Pause while the visitor interacts', 'auto-refresh-post-page' ); ?></strong>
					<p><?php esc_html_e( 'The countdown pauses while a visitor is typing in a form field or hovering over the content area.', 'auto-refresh-post-page' ); ?></p>
				</div>
				<label class="arpp-switch arpp-switch--sm">
					<input type="checkbox" id="arpp-pause-interaction" <?php checked( ! empty( $arpp_settings['pause_on_interaction'] ) ); ?> />
					<span class="arpp-switch__slider"></span>
				</label>
			</div>
			<div class="arpp-option-row">
				<div>
					<strong><?php esc_html_e( 'Pause in background tabs', 'auto-refresh-post-page' ); ?></strong>
					<p><?php esc_html_e( 'The countdown pauses when the tab is hidden and resumes when the visitor comes back.', 'auto-refresh-post-page' ); ?></p>
				</div>
				<label class="arpp-switch arpp-switch--sm">
					<input type="checkbox" id="arpp-pause-hidden" <?php checked( ! empty( $arpp_settings['pause_on_hidden_tab'] ) ); ?> />
					<span class="arpp-switch__slider"></span>
				</label>
			</div>
			<div class="arpp-option-row">
				<div>
					<strong><?php esc_html_e( 'URL bypass', 'auto-refresh-post-page' ); ?></strong>
					<p>
						<?php esc_html_e( 'Append', 'auto-refresh-post-page' ); ?>
						<code>?no_refresh=true</code>
						<?php esc_html_e( 'to any URL to disable refreshing for that visit. Always on.', 'auto-refresh-post-page' ); ?>
					</p>
				</div>
				<span class="arpp-chip arpp-chip--on"><?php esc_html_e( 'Built-in', 'auto-refresh-post-page' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ============ Tab: Design ============ -->
	<section class="arpp-panel" data-panel="design">
		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Countdown Timer', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Show visitors when the next refresh will happen.', 'auto-refresh-post-page' ); ?></p>
				</div>
				<label class="arpp-switch">
					<input type="checkbox" id="arpp-timer-enabled" <?php checked( ! empty( $arpp_settings['timer_enabled'] ) ); ?> />
					<span class="arpp-switch__slider"></span>
				</label>
			</div>

			<div class="arpp-conditional" data-show-when-timer="1">
				<div class="arpp-field-grid">
					<div class="arpp-field">
						<label><?php esc_html_e( 'Timer style', 'auto-refresh-post-page' ); ?></label>
						<div class="arpp-seg" id="arpp-timer-style">
							<button type="button" class="arpp-seg__btn <?php echo ( 'bar' === $arpp_settings['timer_style'] ) ? 'is-active' : ''; ?>" data-value="bar"><?php esc_html_e( 'Progress bar', 'auto-refresh-post-page' ); ?></button>
							<button type="button" class="arpp-seg__btn <?php echo ( 'circle' === $arpp_settings['timer_style'] ) ? 'is-active' : ''; ?>" data-value="circle"><?php esc_html_e( 'Circular widget', 'auto-refresh-post-page' ); ?></button>
						</div>
					</div>
					<div class="arpp-field">
						<label><?php esc_html_e( 'Position', 'auto-refresh-post-page' ); ?></label>
						<div class="arpp-seg" id="arpp-timer-position">
							<button type="button" class="arpp-seg__btn <?php echo ( 'top' === $arpp_settings['timer_position'] ) ? 'is-active' : ''; ?>" data-value="top"><?php esc_html_e( 'Top of page', 'auto-refresh-post-page' ); ?></button>
							<button type="button" class="arpp-seg__btn <?php echo ( 'bottom' === $arpp_settings['timer_position'] ) ? 'is-active' : ''; ?>" data-value="bottom"><?php esc_html_e( 'Bottom of page', 'auto-refresh-post-page' ); ?></button>
						</div>
					</div>
					<div class="arpp-field">
						<label for="arpp-timer-color"><?php esc_html_e( 'Accent color', 'auto-refresh-post-page' ); ?></label>
						<input type="color" id="arpp-timer-color" class="arpp-color" value="<?php echo esc_attr( $arpp_settings['timer_color'] ); ?>" />
					</div>
					<div class="arpp-field">
						<label for="arpp-timer-label"><?php esc_html_e( 'Label (circular widget)', 'auto-refresh-post-page' ); ?></label>
						<input type="text" id="arpp-timer-label" class="arpp-input" value="<?php echo esc_attr( $arpp_settings['timer_label'] ); ?>" placeholder="<?php esc_attr_e( 'Refreshing in', 'auto-refresh-post-page' ); ?>" />
					</div>
				</div>

				<div class="arpp-preview">
					<label><?php esc_html_e( 'Live preview', 'auto-refresh-post-page' ); ?></label>
					<div class="arpp-preview__stage" id="arpp-preview-stage">
						<div class="arpp-preview__bar" id="arpp-preview-bar"><span></span></div>
						<div class="arpp-preview__circle" id="arpp-preview-circle">
							<svg viewBox="0 0 44 44"><circle class="arpp-preview__track" cx="22" cy="22" r="19"></circle><circle class="arpp-preview__progress" cx="22" cy="22" r="19"></circle></svg>
							<em>30</em>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============ Tab: Help ============ -->
	<section class="arpp-panel" data-panel="help">
		<div class="arpp-card">
			<div class="arpp-card__head">
				<div>
					<h2><?php esc_html_e( 'Shortcode Reference', 'auto-refresh-post-page' ); ?></h2>
					<p><?php esc_html_e( 'Drop a shortcode into any post, page or widget to control refreshing locally. Click any example to copy it.', 'auto-refresh-post-page' ); ?></p>
				</div>
			</div>

			<div class="arpp-shortcode-doc">
				<div class="arpp-code" data-copy>
					<code>[auto_refresh interval="30"]</code>
					<span><?php esc_html_e( 'Reload the full page every 30 seconds.', 'auto-refresh-post-page' ); ?></span>
				</div>
				<div class="arpp-code" data-copy>
					<code>[auto_refresh interval="2" unit="minutes" mode="ajax" target="#main-content"]</code>
					<span><?php esc_html_e( 'AJAX-refresh only #main-content every 2 minutes.', 'auto-refresh-post-page' ); ?></span>
				</div>
				<div class="arpp-code" data-copy>
					<code>[auto_refresh interval="60" show_timer="true" style="circle" color="#45c4bc"]</code>
					<span><?php esc_html_e( 'Show an inline circular countdown with a teal accent.', 'auto-refresh-post-page' ); ?></span>
				</div>
				<div class="arpp-code" data-copy>
					<code>[auto_refresh interval="45" mode="ajax" target=".entry-content" show_timer="true" style="bar" label="Live scores update in"]</code>
					<span><?php esc_html_e( 'A labelled progress bar with smart content refresh — perfect for live scores or stock tickers.', 'auto-refresh-post-page' ); ?></span>
				</div>
			</div>

			<h3 class="arpp-subhead"><?php esc_html_e( 'Attributes', 'auto-refresh-post-page' ); ?></h3>
			<table class="arpp-table arpp-table--doc">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Attribute', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Values', 'auto-refresh-post-page' ); ?></th>
						<th><?php esc_html_e( 'Description', 'auto-refresh-post-page' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr><td><code>interval</code></td><td><?php esc_html_e( 'number', 'auto-refresh-post-page' ); ?></td><td><?php esc_html_e( 'How often to refresh. Minimum effective value is 2 seconds.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>unit</code></td><td>seconds | minutes | hours</td><td><?php esc_html_e( 'Unit for the interval. Default: seconds.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>mode</code></td><td>reload | ajax</td><td><?php esc_html_e( 'Full reload or background content swap.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>target</code></td><td><?php esc_html_e( 'CSS selector', 'auto-refresh-post-page' ); ?></td><td><?php esc_html_e( 'Required for AJAX mode, e.g. #main-content.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>show_timer</code></td><td>true | false</td><td><?php esc_html_e( 'Render an inline countdown where the shortcode is placed.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>style</code></td><td>bar | circle</td><td><?php esc_html_e( 'Inline timer style.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>color</code></td><td><?php esc_html_e( 'hex color', 'auto-refresh-post-page' ); ?></td><td><?php esc_html_e( 'Accent color for the inline timer.', 'auto-refresh-post-page' ); ?></td></tr>
					<tr><td><code>label</code></td><td><?php esc_html_e( 'text', 'auto-refresh-post-page' ); ?></td><td><?php esc_html_e( 'Optional label shown next to the countdown.', 'auto-refresh-post-page' ); ?></td></tr>
				</tbody>
			</table>

			<h3 class="arpp-subhead"><?php esc_html_e( 'Good to know', 'auto-refresh-post-page' ); ?></h3>
			<ul class="arpp-tips">
				<li><?php esc_html_e( 'Per-post settings (in the post editor sidebar) always beat post-type rules.', 'auto-refresh-post-page' ); ?></li>
				<li><?php esc_html_e( 'AJAX mode falls back to a full reload automatically if the target selector is missing.', 'auto-refresh-post-page' ); ?></li>
				<li><?php echo wp_kses( __( 'Add <code>?no_refresh=true</code> to any URL to pause refreshing for that visit.', 'auto-refresh-post-page' ), array( 'code' => array() ) ); ?></li>
				<li><?php esc_html_e( 'Settings from version 1.x are migrated automatically the first time version 2 runs.', 'auto-refresh-post-page' ); ?></li>
			</ul>
		</div>
	</section>

	<!-- ============ Floating save ============ -->
	<div class="arpp-savebar">
		<span class="arpp-savebar__msg" id="arpp-save-msg" role="status" aria-live="polite"></span>
		<button type="button" class="arpp-btn arpp-btn--primary" id="arpp-save">
			<span class="dashicons dashicons-saved"></span>
			<?php esc_html_e( 'Save Changes', 'auto-refresh-post-page' ); ?>
		</button>
	</div>
</div>
