/**
 * Auto Refresh Post & Page — Admin app.
 *
 * Vanilla ES6, no dependencies. Handles tabs, conditional fields,
 * live preview, settings collection and AJAX persistence.
 */
( function () {
	'use strict';

	if ( typeof window.ARPPAdmin === 'undefined' ) {
		return;
	}

	const cfg = window.ARPPAdmin;
	const app = document.getElementById( 'arpp-app' );

	if ( ! app ) {
		return;
	}

	const $ = ( selector, root ) => ( root || app ).querySelector( selector );
	const $$ = ( selector, root ) => Array.from( ( root || app ).querySelectorAll( selector ) );

	/* ------------------------------------------------------------------ */
	/* Tabs                                                               */
	/* ------------------------------------------------------------------ */
	$$( '.arpp-tab' ).forEach( ( tab ) => {
		tab.addEventListener( 'click', () => {
			$$( '.arpp-tab' ).forEach( ( t ) => {
				t.classList.remove( 'is-active' );
				t.setAttribute( 'aria-selected', 'false' );
			} );
			$$( '.arpp-panel' ).forEach( ( p ) => p.classList.remove( 'is-active' ) );

			tab.classList.add( 'is-active' );
			tab.setAttribute( 'aria-selected', 'true' );

			const panel = $( '.arpp-panel[data-panel="' + tab.dataset.tab + '"]' );
			if ( panel ) {
				panel.classList.add( 'is-active' );
			}
		} );
	} );

	/* ------------------------------------------------------------------ */
	/* Conditional fields                                                 */
	/* ------------------------------------------------------------------ */
	function syncModeConditionals() {
		const selected = $( 'input[name="arpp_mode"]:checked' );
		const isAjax = selected && selected.value === 'ajax';

		$$( '.arpp-mode' ).forEach( ( card ) => {
			const input = card.querySelector( 'input' );
			card.classList.toggle( 'is-selected', !! ( input && input.checked ) );
		} );

		$$( '[data-show-when-mode="ajax"]' ).forEach( ( el ) => {
			el.classList.toggle( 'is-visible', isAjax );
		} );
	}

	function syncTimerConditionals() {
		const on = !! ( $( '#arpp-timer-enabled' ) && $( '#arpp-timer-enabled' ).checked );
		$$( '[data-show-when-timer="1"]' ).forEach( ( el ) => {
			el.classList.toggle( 'is-visible', on );
		} );
	}

	$$( 'input[name="arpp_mode"]' ).forEach( ( radio ) => {
		radio.addEventListener( 'change', syncModeConditionals );
	} );

	const timerToggle = $( '#arpp-timer-enabled' );
	if ( timerToggle ) {
		timerToggle.addEventListener( 'change', syncTimerConditionals );
	}

	syncModeConditionals();
	syncTimerConditionals();

	/* ------------------------------------------------------------------ */
	/* Segmented controls + live preview                                  */
	/* ------------------------------------------------------------------ */
	const segState = {
		timer_style: getSegValue( '#arpp-timer-style' ) || 'bar',
		timer_position: getSegValue( '#arpp-timer-position' ) || 'top',
	};

	function getSegValue( wrapSelector ) {
		const active = $( wrapSelector + ' .arpp-seg__btn.is-active' );
		return active ? active.dataset.value : '';
	}

	function bindSeg( wrapSelector, key ) {
		const wrap = $( wrapSelector );
		if ( ! wrap ) {
			return;
		}
		wrap.addEventListener( 'click', ( event ) => {
			const btn = event.target.closest( '.arpp-seg__btn' );
			if ( ! btn ) {
				return;
			}
			Array.from( wrap.querySelectorAll( '.arpp-seg__btn' ) ).forEach( ( b ) => b.classList.remove( 'is-active' ) );
			btn.classList.add( 'is-active' );
			segState[ key ] = btn.dataset.value;
			updatePreview();
		} );
	}

	bindSeg( '#arpp-timer-style', 'timer_style' );
	bindSeg( '#arpp-timer-position', 'timer_position' );

	function updatePreview() {
		const stage = $( '#arpp-preview-stage' );
		if ( ! stage ) {
			return;
		}
		const color = $( '#arpp-timer-color' ) ? $( '#arpp-timer-color' ).value : '#45c4bc';

		stage.classList.toggle( 'show-circle', segState.timer_style === 'circle' );

		const bar = $( '#arpp-preview-bar' );
		if ( bar ) {
			bar.classList.toggle( 'at-bottom', segState.timer_position === 'bottom' );
			const fill = bar.querySelector( 'span' );
			if ( fill ) {
				fill.style.background = color;
			}
		}

		const progress = $( '#arpp-preview-circle .arpp-preview__progress' );
		if ( progress ) {
			progress.style.stroke = color;
		}
	}

	const colorInput = $( '#arpp-timer-color' );
	if ( colorInput ) {
		colorInput.addEventListener( 'input', updatePreview );
	}
	updatePreview();

	/* ------------------------------------------------------------------ */
	/* Bulk helpers                                                       */
	/* ------------------------------------------------------------------ */
	const selectAll = $( '#arpp-select-all' );
	if ( selectAll ) {
		selectAll.addEventListener( 'change', () => {
			$$( '.arpp-rule-enabled' ).forEach( ( cb ) => {
				cb.checked = selectAll.checked;
			} );
			refreshRuleChips();
		} );
	}

	const bulkApply = $( '#arpp-bulk-apply' );
	if ( bulkApply ) {
		bulkApply.addEventListener( 'click', () => {
			const interval = $( '#arpp-bulk-interval' ).value;
			const unit = $( '#arpp-bulk-unit' ).value;

			$$( '.arpp-rule' ).forEach( ( row ) => {
				if ( interval !== '' ) {
					row.querySelector( '.arpp-rule-interval' ).value = interval;
				}
				row.querySelector( '.arpp-rule-unit' ).value = unit;
			} );
			refreshRuleChips();
		} );
	}

	function refreshRuleChips() {
		$$( '.arpp-rule' ).forEach( ( row ) => {
			const enabled = row.querySelector( '.arpp-rule-enabled' ).checked;
			const interval = parseInt( row.querySelector( '.arpp-rule-interval' ).value, 10 ) || 0;
			const chip = row.querySelector( '.arpp-chip' );
			if ( ! chip ) {
				return;
			}
			const active = enabled && interval > 0;
			chip.classList.toggle( 'arpp-chip--on', active );
			chip.classList.toggle( 'arpp-chip--off', ! active );
			chip.textContent = active ? cfg.i18n.refreshing : cfg.i18n.idle;
		} );
	}

	app.addEventListener( 'change', ( event ) => {
		if ( event.target.closest( '.arpp-rule' ) ) {
			refreshRuleChips();
		}
	} );

	/* ------------------------------------------------------------------ */
	/* Copy-to-clipboard for shortcode docs                               */
	/* ------------------------------------------------------------------ */
	$$( '.arpp-code[data-copy]' ).forEach( ( block ) => {
		block.addEventListener( 'click', () => {
			const code = block.querySelector( 'code' );
			if ( ! code ) {
				return;
			}
			const write = ( text ) => {
				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					return navigator.clipboard.writeText( text );
				}
				const helper = document.createElement( 'textarea' );
				helper.value = text;
				document.body.appendChild( helper );
				helper.select();
				document.execCommand( 'copy' );
				document.body.removeChild( helper );
				return Promise.resolve();
			};

			write( code.textContent ).then( () => {
				block.setAttribute( 'data-copied', cfg.i18n.copied );
				window.setTimeout( () => block.setAttribute( 'data-copied', '' ), 1400 );
			} );
		} );
	} );

	/* ------------------------------------------------------------------ */
	/* Collect + save settings                                            */
	/* ------------------------------------------------------------------ */
	function collectSettings() {
		const modeInput = $( 'input[name="arpp_mode"]:checked' );

		const settings = {
			global_enabled: $( '#arpp-global-enabled' ) && $( '#arpp-global-enabled' ).checked ? 1 : 0,
			mode: modeInput ? modeInput.value : 'reload',
			target_selector: $( '#arpp-target-selector' ) ? $( '#arpp-target-selector' ).value : '',
			excluded_roles: $$( '.arpp-role:checked' ).map( ( cb ) => cb.value ),
			pause_on_interaction: $( '#arpp-pause-interaction' ) && $( '#arpp-pause-interaction' ).checked ? 1 : 0,
			pause_on_hidden_tab: $( '#arpp-pause-hidden' ) && $( '#arpp-pause-hidden' ).checked ? 1 : 0,
			timer_enabled: $( '#arpp-timer-enabled' ) && $( '#arpp-timer-enabled' ).checked ? 1 : 0,
			timer_style: segState.timer_style,
			timer_position: segState.timer_position,
			timer_color: $( '#arpp-timer-color' ) ? $( '#arpp-timer-color' ).value : '#45c4bc',
			timer_label: $( '#arpp-timer-label' ) ? $( '#arpp-timer-label' ).value : '',
			post_types: {},
		};

		$$( '.arpp-rule' ).forEach( ( row ) => {
			settings.post_types[ row.dataset.postType ] = {
				enabled: row.querySelector( '.arpp-rule-enabled' ).checked ? 1 : 0,
				interval: parseInt( row.querySelector( '.arpp-rule-interval' ).value, 10 ) || 0,
				unit: row.querySelector( '.arpp-rule-unit' ).value,
			};
		} );

		return settings;
	}

	function showMessage( text, isError ) {
		const msg = $( '#arpp-save-msg' );
		if ( ! msg ) {
			return;
		}
		msg.textContent = text;
		msg.classList.toggle( 'is-error', !! isError );
		msg.classList.add( 'is-visible' );
		window.setTimeout( () => msg.classList.remove( 'is-visible' ), 2600 );
	}

	function updateHeader( enabled, activeRules ) {
		const badge = $( '#arpp-status-badge' );
		if ( badge ) {
			badge.classList.toggle( 'arpp-badge--active', !! enabled );
			badge.classList.toggle( 'arpp-badge--paused', ! enabled );
			const label = badge.querySelector( '.arpp-badge__text' );
			if ( label ) {
				label.textContent = enabled ? cfg.i18n.active : cfg.i18n.paused;
			}
		}
		const count = $( '#arpp-rules-count' );
		if ( count && typeof activeRules !== 'undefined' ) {
			count.textContent = activeRules;
		}
	}

	const saveBtn = $( '#arpp-save' );
	if ( saveBtn ) {
		saveBtn.addEventListener( 'click', () => {
			const settings = collectSettings();
			const body = new FormData();

			body.append( 'action', 'arpp_save_settings' );
			body.append( 'nonce', cfg.nonce );
			body.append( 'settings', JSON.stringify( settings ) );

			saveBtn.disabled = true;
			const original = saveBtn.innerHTML;
			saveBtn.innerHTML = '<span class="dashicons dashicons-update"></span>' + cfg.i18n.saving;

			window.fetch( cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body,
			} )
				.then( ( response ) => response.json() )
				.then( ( response ) => {
					if ( response && response.success ) {
						showMessage( response.data.message || cfg.i18n.saved, false );
						updateHeader( response.data.enabled, response.data.active_rules );
					} else {
						const message = response && response.data && response.data.message ? response.data.message : cfg.i18n.error;
						showMessage( message, true );
					}
				} )
				.catch( () => showMessage( cfg.i18n.error, true ) )
				.finally( () => {
					saveBtn.disabled = false;
					saveBtn.innerHTML = original;
				} );
		} );
	}
} )();
