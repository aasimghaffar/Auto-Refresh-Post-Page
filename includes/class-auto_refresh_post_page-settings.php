<?php
/**
 * Central settings helper.
 *
 * Owns the option schema, defaults, deep sanitization, legacy (1.x)
 * migration and the runtime "which config applies to this post"
 * resolution logic.
 *
 * @since      2.0.0
 * @package    Auto_Refresh_Post_Page
 * @subpackage Auto_Refresh_Post_Page/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Auto_Refresh_Post_Page_Settings {

	/**
	 * Default per-post-type rule.
	 *
	 * @return array
	 */
	public static function default_rule() {
		return array(
			'enabled'  => 0,
			'interval' => 60,
			'unit'     => 'seconds',
		);
	}

	/**
	 * Default global settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'global_enabled'       => 1,
			'mode'                 => 'reload', // reload | ajax.
			'target_selector'      => '',
			'excluded_roles'       => array( 'administrator' ),
			'pause_on_interaction' => 1,
			'pause_on_hidden_tab'  => 1,
			'timer_enabled'        => 0,
			'timer_style'          => 'bar',    // bar | circle.
			'timer_position'       => 'top',    // top | bottom.
			'timer_color'          => '#45c4bc',
			'timer_label'          => '',
			'post_types'           => array(),
		);
	}

	/**
	 * Get merged, sanitized settings.
	 *
	 * @return array
	 */
	public static function get() {
		$saved = get_option( ARPP_OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return self::sanitize( wp_parse_args( $saved, self::defaults() ) );
	}

	/**
	 * Persist settings after deep sanitization.
	 *
	 * @param array $settings Raw settings.
	 * @return array Sanitized settings actually saved.
	 */
	public static function save( $settings ) {
		$clean = self::sanitize( $settings );
		update_option( ARPP_OPTION_KEY, $clean );
		return $clean;
	}

	/**
	 * Deeply sanitize a settings array.
	 *
	 * @param array $raw Raw settings.
	 * @return array
	 */
	public static function sanitize( $raw ) {
		$defaults = self::defaults();
		$raw      = is_array( $raw ) ? $raw : array();
		$clean    = array();

		$clean['global_enabled']       = ! empty( $raw['global_enabled'] ) ? 1 : 0;
		$clean['mode']                 = ( isset( $raw['mode'] ) && 'ajax' === $raw['mode'] ) ? 'ajax' : 'reload';
		$clean['target_selector']      = isset( $raw['target_selector'] ) ? self::sanitize_selector( $raw['target_selector'] ) : '';
		$clean['pause_on_interaction'] = ! empty( $raw['pause_on_interaction'] ) ? 1 : 0;
		$clean['pause_on_hidden_tab']  = ! empty( $raw['pause_on_hidden_tab'] ) ? 1 : 0;
		$clean['timer_enabled']        = ! empty( $raw['timer_enabled'] ) ? 1 : 0;
		$clean['timer_style']          = ( isset( $raw['timer_style'] ) && 'circle' === $raw['timer_style'] ) ? 'circle' : 'bar';
		$clean['timer_position']       = ( isset( $raw['timer_position'] ) && 'bottom' === $raw['timer_position'] ) ? 'bottom' : 'top';
		$clean['timer_label']          = isset( $raw['timer_label'] ) ? sanitize_text_field( $raw['timer_label'] ) : '';

		$color                = isset( $raw['timer_color'] ) ? sanitize_hex_color( $raw['timer_color'] ) : '';
		$clean['timer_color'] = $color ? $color : $defaults['timer_color'];

		$clean['excluded_roles'] = array();
		if ( isset( $raw['excluded_roles'] ) && is_array( $raw['excluded_roles'] ) ) {
			$valid_roles = array_keys( self::get_role_names() );
			foreach ( $raw['excluded_roles'] as $role ) {
				$role = sanitize_key( $role );
				if ( in_array( $role, $valid_roles, true ) ) {
					$clean['excluded_roles'][] = $role;
				}
			}
		}

		$clean['post_types'] = array();
		if ( isset( $raw['post_types'] ) && is_array( $raw['post_types'] ) ) {
			$public_types = self::get_public_post_types();
			foreach ( $raw['post_types'] as $type => $rule ) {
				$type = sanitize_key( $type );
				if ( ! isset( $public_types[ $type ] ) || ! is_array( $rule ) ) {
					continue;
				}
				$clean['post_types'][ $type ] = array(
					'enabled'  => ! empty( $rule['enabled'] ) ? 1 : 0,
					'interval' => isset( $rule['interval'] ) ? absint( $rule['interval'] ) : 0,
					'unit'     => self::sanitize_unit( isset( $rule['unit'] ) ? $rule['unit'] : 'seconds' ),
				);
			}
		}

		return $clean;
	}

	/**
	 * Allow only a safe subset of characters in a CSS selector.
	 *
	 * @param string $selector Raw selector.
	 * @return string
	 */
	public static function sanitize_selector( $selector ) {
		$selector = sanitize_text_field( (string) $selector );
		// Strip anything that is not a common CSS selector character.
		$selector = preg_replace( '/[^a-zA-Z0-9\s\.\#\-\_\>\:\[\]\=\"\'\,\*\(\)]/', '', $selector );
		return trim( (string) $selector );
	}

	/**
	 * Validate a time unit.
	 *
	 * @param string $unit Raw unit.
	 * @return string
	 */
	public static function sanitize_unit( $unit ) {
		return in_array( $unit, array( 'seconds', 'minutes', 'hours' ), true ) ? $unit : 'seconds';
	}

	/**
	 * Convert interval + unit into seconds.
	 *
	 * @param int    $interval Interval value.
	 * @param string $unit     Unit.
	 * @return int Seconds.
	 */
	public static function to_seconds( $interval, $unit ) {
		$interval = absint( $interval );
		switch ( $unit ) {
			case 'hours':
				return $interval * HOUR_IN_SECONDS;
			case 'minutes':
				return $interval * MINUTE_IN_SECONDS;
			default:
				return $interval;
		}
	}

	/**
	 * Public post types keyed by slug => label.
	 *
	 * @return array
	 */
	public static function get_public_post_types() {
		$types = get_post_types( array( 'public' => true ), 'objects' );
		$out   = array();
		foreach ( $types as $slug => $object ) {
			if ( 'attachment' === $slug ) {
				continue;
			}
			$out[ $slug ] = $object->labels->name;
		}
		return $out;
	}

	/**
	 * Editable roles keyed by slug => display name.
	 *
	 * @return array
	 */
	public static function get_role_names() {
		if ( ! function_exists( 'get_editable_roles' ) ) {
			require_once ABSPATH . 'wp-admin/includes/user.php';
		}
		$out = array();
		foreach ( get_editable_roles() as $slug => $role ) {
			$out[ $slug ] = translate_user_role( $role['name'] );
		}
		return $out;
	}

	/**
	 * Sanitize per-post override meta.
	 *
	 * @param array $raw Raw meta values.
	 * @return array
	 */
	public static function sanitize_post_meta( $raw ) {
		$raw   = is_array( $raw ) ? $raw : array();
		$clean = array();

		$behaviour          = isset( $raw['behaviour'] ) ? $raw['behaviour'] : 'inherit';
		$clean['behaviour'] = in_array( $behaviour, array( 'inherit', 'on', 'off' ), true ) ? $behaviour : 'inherit';
		$clean['interval']  = isset( $raw['interval'] ) ? absint( $raw['interval'] ) : 0;
		$clean['unit']      = self::sanitize_unit( isset( $raw['unit'] ) ? $raw['unit'] : 'seconds' );
		$mode               = isset( $raw['mode'] ) ? $raw['mode'] : 'inherit';
		$clean['mode']      = in_array( $mode, array( 'inherit', 'reload', 'ajax' ), true ) ? $mode : 'inherit';
		$clean['selector']  = isset( $raw['selector'] ) ? self::sanitize_selector( $raw['selector'] ) : '';

		return $clean;
	}

	/**
	 * Resolve the effective refresh config for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array|false Config array or false when refreshing is off.
	 */
	public static function resolve_for_post( $post_id ) {
		$post_id  = absint( $post_id );
		$settings = self::get();

		if ( empty( $settings['global_enabled'] ) || ! $post_id ) {
			return false;
		}

		$post_type = get_post_type( $post_id );
		if ( ! $post_type ) {
			return false;
		}

		$rule    = isset( $settings['post_types'][ $post_type ] ) ? $settings['post_types'][ $post_type ] : self::default_rule();
		$meta    = get_post_meta( $post_id, ARPP_META_KEY, true );
		$meta    = self::sanitize_post_meta( is_array( $meta ) ? $meta : array() );
		$seconds = 0;

		// Per-post behaviour wins over the post-type rule.
		if ( 'off' === $meta['behaviour'] ) {
			return false;
		}

		if ( 'on' === $meta['behaviour'] && $meta['interval'] > 0 ) {
			$seconds = self::to_seconds( $meta['interval'], $meta['unit'] );
		} elseif ( 'inherit' === $meta['behaviour'] ) {
			// Legacy 1.x per-post meta stored a plain number of seconds.
			$legacy = get_post_meta( $post_id, ARPP_LEGACY_META_KEY, true );
			if ( '' !== $legacy && absint( $legacy ) > 0 && ! metadata_exists( 'post', $post_id, ARPP_META_KEY ) ) {
				$seconds = absint( $legacy );
			} elseif ( ! empty( $rule['enabled'] ) ) {
				$seconds = self::to_seconds( $rule['interval'], $rule['unit'] );
			}
		}

		if ( $seconds < 1 ) {
			return false;
		}

		// Never allow sub-2-second loops; they can lock a browser up.
		$seconds = max( 2, $seconds );

		$mode     = ( 'inherit' === $meta['mode'] ) ? $settings['mode'] : $meta['mode'];
		$selector = ( '' !== $meta['selector'] ) ? $meta['selector'] : $settings['target_selector'];

		if ( 'ajax' === $mode && '' === $selector ) {
			// AJAX mode without a target cannot work; fall back safely.
			$mode = 'reload';
		}

		return array(
			'seconds'              => $seconds,
			'mode'                 => $mode,
			'selector'             => $selector,
			'excluded_roles'       => $settings['excluded_roles'],
			'pause_on_interaction' => (int) $settings['pause_on_interaction'],
			'pause_on_hidden_tab'  => (int) $settings['pause_on_hidden_tab'],
			'timer_enabled'        => (int) $settings['timer_enabled'],
			'timer_style'          => $settings['timer_style'],
			'timer_position'       => $settings['timer_position'],
			'timer_color'          => $settings['timer_color'],
			'timer_label'          => $settings['timer_label'],
		);
	}

	/**
	 * Whether the current user is exempt from refreshing.
	 *
	 * @param array $excluded_roles Excluded role slugs.
	 * @return bool
	 */
	public static function current_user_is_exempt( $excluded_roles ) {
		if ( empty( $excluded_roles ) || ! is_user_logged_in() ) {
			return false;
		}
		$user = wp_get_current_user();
		foreach ( (array) $user->roles as $role ) {
			if ( in_array( $role, (array) $excluded_roles, true ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Migrate 1.x options into the 2.x schema (runs once).
	 *
	 * @return void
	 */
	public static function maybe_migrate_legacy() {
		if ( get_option( ARPP_OPTION_KEY, false ) ) {
			return; // Already on 2.x schema.
		}

		$legacy   = get_option( ARPP_LEGACY_OPTION_KEY, array() );
		$settings = self::defaults();

		if ( is_array( $legacy ) && ! empty( $legacy ) ) {
			foreach ( $legacy as $key => $value ) {
				if ( 0 === strpos( $key, 'checkbox-' ) ) {
					$type = sanitize_key( str_replace( 'checkbox-', '', $key ) );
					if ( ! isset( $settings['post_types'][ $type ] ) ) {
						$settings['post_types'][ $type ] = self::default_rule();
					}
					$settings['post_types'][ $type ]['enabled'] = ( 1 === (int) $value ) ? 1 : 0;
				} elseif ( 0 === strpos( $key, 'duration-' ) ) {
					$type = sanitize_key( str_replace( 'duration-', '', $key ) );
					if ( ! isset( $settings['post_types'][ $type ] ) ) {
						$settings['post_types'][ $type ] = self::default_rule();
					}
					$settings['post_types'][ $type ]['interval'] = absint( $value );
				} elseif ( 0 === strpos( $key, 'time_unit-' ) ) {
					$type = sanitize_key( str_replace( 'time_unit-', '', $key ) );
					if ( ! isset( $settings['post_types'][ $type ] ) ) {
						$settings['post_types'][ $type ] = self::default_rule();
					}
					$settings['post_types'][ $type ]['unit'] = self::sanitize_unit( $value );
				}
			}
		}

		self::save( $settings );
	}

	/**
	 * Count post types with an active rule (for the dashboard badge).
	 *
	 * @param array|null $settings Optional pre-fetched settings.
	 * @return int
	 */
	public static function count_active_rules( $settings = null ) {
		if ( null === $settings ) {
			$settings = self::get();
		}
		$count = 0;
		foreach ( $settings['post_types'] as $rule ) {
			if ( ! empty( $rule['enabled'] ) && absint( $rule['interval'] ) > 0 ) {
				$count++;
			}
		}
		return $count;
	}
}
