<?php
/**
 * Front-end countdown timer markup.
 *
 * Available in scope: $this->config (via including class method).
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/public/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$arpp_cfg      = $this->config;
$arpp_style    = isset( $arpp_cfg['timer_style'] ) ? $arpp_cfg['timer_style'] : 'bar';
$arpp_position = isset( $arpp_cfg['timer_position'] ) ? $arpp_cfg['timer_position'] : 'top';
$arpp_color    = isset( $arpp_cfg['timer_color'] ) ? $arpp_cfg['timer_color'] : '#45c4bc';
$arpp_label    = isset( $arpp_cfg['timer_label'] ) ? $arpp_cfg['timer_label'] : '';
?>
<?php if ( 'circle' === $arpp_style ) : ?>
	<div class="arpp-timer arpp-timer--circle arpp-timer--<?php echo esc_attr( $arpp_position ); ?>"
		id="arpp-page-timer"
		style="--arpp-accent: <?php echo esc_attr( $arpp_color ); ?>;"
		role="timer"
		aria-live="off">
		<?php if ( '' !== $arpp_label ) : ?>
			<span class="arpp-timer__label"><?php echo esc_html( $arpp_label ); ?></span>
		<?php endif; ?>
		<span class="arpp-timer__ring">
			<svg viewBox="0 0 44 44" aria-hidden="true">
				<circle class="arpp-timer__track" cx="22" cy="22" r="19"></circle>
				<circle class="arpp-timer__progress" cx="22" cy="22" r="19"></circle>
			</svg>
			<em class="arpp-timer__count">0</em>
		</span>
	</div>
<?php else : ?>
	<div class="arpp-timer arpp-timer--bar arpp-timer--<?php echo esc_attr( $arpp_position ); ?>"
		id="arpp-page-timer"
		style="--arpp-accent: <?php echo esc_attr( $arpp_color ); ?>;"
		role="timer"
		aria-live="off">
		<span class="arpp-timer__fill"></span>
	</div>
<?php endif; ?>
