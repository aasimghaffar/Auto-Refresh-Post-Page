/**
 * Auto Refresh Post & Page — Front-end app.
 *
 * Modern ES6, dependency-free. Powers:
 *  - the page-level countdown (full reload or AJAX content swap)
 *  - smart pausing (typing, hover, hidden tab)
 *  - the ?no_refresh=true URL bypass
 *  - inline [auto_refresh] shortcode widgets
 */
( function () {
	'use strict';

	const CIRCUMFERENCE = 119.38; // 2 * PI * r (r = 19), matches the SVG.

	/* ------------------------------------------------------------------ */
	/* Helpers                                                            */
	/* ------------------------------------------------------------------ */

	function urlBypassActive() {
		try {
			const params = new URLSearchParams( window.location.search );
			return params.get( 'no_refresh' ) === 'true';
		} catch ( error ) {
			return false;
		}
	}

	function fullReload() {
		window.location.reload();
	}

	/**
	 * Fetch the current page and swap the target container in place.
	 * Falls back to a full reload on any failure.
	 *
	 * @param {string}   selector CSS selector of the container to replace.
	 * @param {Function} done     Callback fired after a successful swap.
	 */
	function ajaxRefresh( selector, done ) {
		const target = document.querySelector( selector );

		if ( ! target ) {
			fullReload();
			return;
		}

		const url = new URL( window.location.href );
		url.searchParams.set( 'arpp_ts', Date.now().toString() ); // Cache-buster.

		window.fetch( url.toString(), {
			credentials: 'same-origin',
			headers: { 'X-Requested-With': 'ARPP' },
		} )
			.then( ( response ) => {
				if ( ! response.ok ) {
					throw new Error( 'HTTP ' + response.status );
				}
				return response.text();
			} )
			.then( ( html ) => {
				const doc = new window.DOMParser().parseFromString( html, 'text/html' );
				const fresh = doc.querySelector( selector );

				if ( ! fresh ) {
					throw new Error( 'Selector not found in response' );
				}

				const scrollX = window.scrollX;
				const scrollY = window.scrollY;

				target.replaceWith( fresh );
				fresh.classList.add( 'arpp-refreshing' );
				window.setTimeout( () => fresh.classList.remove( 'arpp-refreshing' ), 700 );

				window.scrollTo( scrollX, scrollY );

				document.dispatchEvent(
					new CustomEvent( 'arpp:refreshed', { detail: { selector } } )
				);

				if ( typeof done === 'function' ) {
					done();
				}
			} )
			.catch( () => fullReload() );
	}

	/* ------------------------------------------------------------------ */
	/* Countdown engine                                                   */
	/* ------------------------------------------------------------------ */

	/**
	 * Create a pausable countdown.
	 *
	 * @param {Object}   options
	 * @param {number}   options.seconds  Interval in seconds.
	 * @param {Function} options.onTick   Called every second with remaining seconds.
	 * @param {Function} options.onDone   Called when the countdown reaches zero.
	 * @return {Object} Controller with pause()/resume().
	 */
	function createCountdown( { seconds, onTick, onDone } ) {
		let remaining = seconds;
		let paused = false;
		let finished = false;

		onTick( remaining, paused );

		const timerId = window.setInterval( () => {
			if ( paused || finished ) {
				return;
			}

			remaining -= 1;

			if ( remaining <= 0 ) {
				finished = true;
				window.clearInterval( timerId );
				onTick( 0, paused );
				onDone();
				return;
			}

			onTick( remaining, paused );
		}, 1000 );

		return {
			pause() {
				paused = true;
				onTick( remaining, paused );
			},
			resume() {
				if ( ! finished ) {
					paused = false;
					onTick( remaining, paused );
				}
			},
			isPaused() {
				return paused;
			},
		};
	}

	/**
	 * Wire smart-pause triggers to a countdown controller.
	 *
	 * @param {Object}  countdown          Controller from createCountdown().
	 * @param {Object}  flags              Behaviour flags.
	 * @param {boolean} flags.interaction  Pause on typing/hover.
	 * @param {boolean} flags.hiddenTab    Pause when the tab is hidden.
	 * @param {Element} [hoverTarget]      Element whose hover pauses the timer.
	 */
	function bindPauseTriggers( countdown, flags, hoverTarget ) {
		const reasons = new Set();

		const sync = () => {
			if ( reasons.size > 0 ) {
				countdown.pause();
			} else {
				countdown.resume();
			}
		};

		const addReason = ( reason ) => {
			reasons.add( reason );
			sync();
		};

		const removeReason = ( reason ) => {
			reasons.delete( reason );
			sync();
		};

		if ( flags.hiddenTab ) {
			document.addEventListener( 'visibilitychange', () => {
				if ( document.hidden ) {
					addReason( 'hidden' );
				} else {
					removeReason( 'hidden' );
				}
			} );
		}

		if ( flags.interaction ) {
			// Pause while any input/textarea/select/contenteditable has focus.
			const isFormField = ( el ) =>
				el &&
				( el.matches( 'input, textarea, select' ) || el.isContentEditable );

			document.addEventListener( 'focusin', ( event ) => {
				if ( isFormField( event.target ) ) {
					addReason( 'typing' );
				}
			} );

			document.addEventListener( 'focusout', ( event ) => {
				if ( isFormField( event.target ) ) {
					removeReason( 'typing' );
				}
			} );

			// Pause while hovering the content area.
			if ( hoverTarget ) {
				hoverTarget.addEventListener( 'mouseenter', () => addReason( 'hover' ) );
				hoverTarget.addEventListener( 'mouseleave', () => removeReason( 'hover' ) );
			}
		}
	}

	/* ------------------------------------------------------------------ */
	/* Page-level refresh (settings driven)                               */
	/* ------------------------------------------------------------------ */

	function initPageRefresh( config ) {
		const timerEl = document.getElementById( 'arpp-page-timer' );
		const total = Math.max( 2, parseInt( config.seconds, 10 ) || 0 );

		const fill = timerEl ? timerEl.querySelector( '.arpp-timer__fill' ) : null;
		const progress = timerEl ? timerEl.querySelector( '.arpp-timer__progress' ) : null;
		const count = timerEl ? timerEl.querySelector( '.arpp-timer__count' ) : null;

		const paint = ( remaining, paused ) => {
			if ( ! timerEl ) {
				return;
			}
			timerEl.classList.toggle( 'is-paused', paused );

			const ratio = remaining / total;

			if ( fill ) {
				fill.style.transform = 'scaleX(' + ratio + ')';
			}
			if ( progress ) {
				progress.style.strokeDashoffset = String( CIRCUMFERENCE * ( 1 - ratio ) );
			}
			if ( count ) {
				count.textContent = String( remaining );
			}
		};

		const refresh = () => {
			if ( config.mode === 'ajax' && config.selector ) {
				ajaxRefresh( config.selector, () => {
					// Restart the countdown after a successful AJAX swap.
					startCycle();
				} );
			} else {
				fullReload();
			}
		};

		let controller = null;

		const startCycle = () => {
			controller = createCountdown( {
				seconds: total,
				onTick: paint,
				onDone: refresh,
			} );
			bindPauseObserver( controller );
		};

		// Pause triggers are bound once against a proxy so restarted
		// countdown cycles keep working after AJAX refreshes.
		let activeController = null;
		const proxy = {
			pause() {
				if ( activeController ) {
					activeController.pause();
				}
			},
			resume() {
				if ( activeController ) {
					activeController.resume();
				}
			},
		};

		const bindPauseObserver = ( instance ) => {
			activeController = instance;
		};

		const hoverTarget = config.selector ? document.querySelector( config.selector ) : null;

		bindPauseTriggers(
			proxy,
			{
				interaction: !! parseInt( config.pause_on_interaction, 10 ),
				hiddenTab: !! parseInt( config.pause_on_hidden_tab, 10 ),
			},
			hoverTarget
		);

		startCycle();
	}

	/* ------------------------------------------------------------------ */
	/* Shortcode widgets                                                  */
	/* ------------------------------------------------------------------ */

	function initShortcode( el ) {
		const total = Math.max( 2, parseInt( el.dataset.arppInterval, 10 ) || 0 );
		const mode = el.dataset.arppMode === 'ajax' ? 'ajax' : 'reload';
		const selector = el.dataset.arppTarget || '';
		const showTimer = el.dataset.arppShowTimer === '1';
		const style = el.dataset.arppStyle === 'bar' ? 'bar' : 'circle';
		const color = el.dataset.arppColor || '#45c4bc';
		const label = el.dataset.arppLabel || '';

		el.style.setProperty( '--arpp-accent', color );

		let fill = null;
		let progress = null;
		let count = null;

		if ( showTimer ) {
			if ( label ) {
				const labelEl = document.createElement( 'span' );
				labelEl.className = 'arpp-inline-label';
				labelEl.textContent = label;
				el.appendChild( labelEl );
			}

			if ( style === 'bar' ) {
				const bar = document.createElement( 'span' );
				bar.className = 'arpp-inline-bar';
				const inner = document.createElement( 'span' );
				bar.appendChild( inner );
				el.appendChild( bar );
				fill = inner;
			} else {
				const ring = document.createElement( 'span' );
				ring.className = 'arpp-timer__ring';
				ring.innerHTML =
					'<svg viewBox="0 0 44 44" aria-hidden="true">' +
					'<circle class="arpp-timer__track" cx="22" cy="22" r="19"></circle>' +
					'<circle class="arpp-timer__progress" cx="22" cy="22" r="19" style="stroke: ' + color + ';"></circle>' +
					'</svg>' +
					'<em class="arpp-timer__count">' + total + '</em>';
				el.appendChild( ring );
				progress = ring.querySelector( '.arpp-timer__progress' );
				count = ring.querySelector( '.arpp-timer__count' );
			}
		}

		const paint = ( remaining, paused ) => {
			el.classList.toggle( 'is-paused', paused );
			const ratio = remaining / total;

			if ( fill ) {
				fill.style.transform = 'scaleX(' + ratio + ')';
			}
			if ( progress ) {
				progress.style.strokeDashoffset = String( CIRCUMFERENCE * ( 1 - ratio ) );
			}
			if ( count ) {
				count.textContent = String( remaining );
			}
		};

		const start = () => {
			const controller = createCountdown( {
				seconds: total,
				onTick: paint,
				onDone: () => {
					if ( mode === 'ajax' && selector ) {
						ajaxRefresh( selector, start );
					} else {
						fullReload();
					}
				},
			} );

			bindPauseTriggers(
				controller,
				{ interaction: true, hiddenTab: true },
				selector ? document.querySelector( selector ) : null
			);
		};

		start();
	}

	/* ------------------------------------------------------------------ */
	/* Boot                                                               */
	/* ------------------------------------------------------------------ */

	function boot() {
		if ( urlBypassActive() ) {
			return;
		}

		const config = window.ARPPConfig && window.ARPPConfig.page ? window.ARPPConfig.page : null;
		const shortcodes = document.querySelectorAll( '.arpp-shortcode' );

		// Shortcode instances take precedence over the page-level rule to
		// avoid two timers fighting over the same page.
		if ( shortcodes.length > 0 ) {
			shortcodes.forEach( initShortcode );
			return;
		}

		if ( config && parseInt( config.seconds, 10 ) > 0 ) {
			initPageRefresh( config );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
