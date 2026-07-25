/**
 * Auto Refresh Post & Page — meta box conditional fields.
 *
 * A generic, data-driven visibility engine. No field names are hard-coded:
 *
 *  - Any element with [data-arpp-control="key"] contributes its current
 *    value to the meta box state under that key.
 *  - Any element with .arpp-conditional[data-arpp-when='{"key":"value"}']
 *    is shown only while EVERY rule in the JSON matches the state.
 *    Rule values may also be arrays: {"mode":["ajax","reload"]}.
 *
 * Adding a new conditional field in PHP therefore requires zero JS changes.
 *
 * @since 2.0.0
 */
( function () {
	'use strict';

	/**
	 * Read the current value of a control element.
	 *
	 * @param {HTMLElement} el Control element.
	 * @return {string} Current value.
	 */
	const controlValue = function ( el ) {
		if ( 'checkbox' === el.type || 'radio' === el.type ) {
			return el.checked ? el.value : '';
		}
		return el.value;
	};

	/**
	 * Check a single conditional element against the current state.
	 *
	 * @param {HTMLElement} el    Conditional wrapper.
	 * @param {Object}      state Current control values keyed by control name.
	 * @return {boolean} Whether the element should be visible.
	 */
	const matches = function ( el, state ) {
		let rules;

		try {
			rules = JSON.parse( el.dataset.arppWhen || '{}' );
		} catch ( e ) {
			rules = {};
		}

		return Object.keys( rules ).every( function ( key ) {
			const expected = rules[ key ];
			const actual   = state[ key ];

			if ( Array.isArray( expected ) ) {
				return expected.map( String ).indexOf( String( actual ) ) !== -1;
			}

			return String( expected ) === String( actual );
		} );
	};

	/**
	 * Wire up one meta box instance.
	 *
	 * @param {HTMLElement} box Meta box root (.arpp-metabox).
	 * @return {void}
	 */
	const init = function ( box ) {
		const controls     = box.querySelectorAll( '[data-arpp-control]' );
		const conditionals = box.querySelectorAll( '.arpp-conditional' );

		if ( ! conditionals.length ) {
			return;
		}

		const apply = function () {
			const state = {};

			controls.forEach( function ( el ) {
				state[ el.dataset.arppControl ] = controlValue( el );
			} );

			conditionals.forEach( function ( el ) {
				const visible = matches( el, state );
				el.hidden = ! visible;
				el.setAttribute( 'aria-hidden', visible ? 'false' : 'true' );
			} );
		};

		controls.forEach( function ( el ) {
			el.addEventListener( 'change', apply );
			el.addEventListener( 'input', apply );
		} );

		apply();
	};

	/**
	 * Boot on every meta box on the screen (classic editor and Gutenberg
	 * both render PHP meta boxes into the document).
	 *
	 * @return {void}
	 */
	const boot = function () {
		document.querySelectorAll( '.arpp-metabox' ).forEach( init );
	};

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
