/**
 * Slogan banner on the home page.
 * - Keeps the loop seamless on any screen. The band scrolls by half its track, so each half has to be wider than the
 *   band, or the end of the slogans shows before the loop restarts. The page prints enough copies for most screens;
 *   this adds more on wide screens or when zoomed out.
 * - Keeps the same speed whatever the slogans' length, by setting the scroll time from the track's length.
 * - Stops by itself after the band has been on screen for 15 seconds, so it isn't moving while people read the rest
 *   of the page. At 60px a second that is about 900px of travel, enough for every slogan to pass even on a phone.
 * - Shows the round Pause / Play button (WCAG 2.2.2 Pause, Stop, Hide; the band moves for longer than 5 seconds, so
 *   it needs one). Once someone uses the button, the automatic stop leaves their choice alone. The button stays
 *   hidden without JavaScript, and CSS hides it when the visitor prefers reduced motion (nothing moves then).
 */
( function () {
	const banner = document.querySelector( '.slogan-banner' );
	const toggle = banner ? banner.querySelector( '.slogan-banner__toggle' ) : null;

	if ( ! toggle ) {
		return;
	}

	const band = banner.querySelector( '.slogan-banner__band' );
	const track = banner.querySelector( '.slogan-banner__track' );
	const first = track.querySelector( '.slogan-banner__list' );
	const label = toggle.querySelector( '.screen-reader-text' );
	const speed = 60; // Pixels per second.
	let remaining = 15000; // Milliseconds on screen before the band stops by itself.
	let timer = 0;
	let shownAt = 0;
	let done = false; // True once the automatic stop has run, or someone used the button first.
	let touched = false; // True once someone has used the button.

	function addCopy() {
		const copy = first.cloneNode( true );
		copy.setAttribute( 'aria-hidden', 'true' );
		track.append( copy );
	}

	function fill() {
		const listWidth = first.offsetWidth;

		if ( ! listWidth ) {
			return;
		}

		// Copies go in pairs so both halves of the track stay identical.
		while ( ( track.children.length / 2 ) * listWidth < band.offsetWidth + listWidth ) {
			addCopy();
			addCopy();
		}

		track.style.animationDuration = ( ( track.children.length / 2 ) * listWidth ) / speed + 's';
	}

	function setPaused( paused ) {
		banner.classList.toggle( 'is-paused', paused );
		label.textContent = paused ? toggle.dataset.labelPlay : toggle.dataset.labelPause;
	}

	// Slows the band down over a second, then pauses it, unless the visitor takes over in the meantime.
	function stopGently() {
		const animation = track.getAnimations()[ 0 ];
		const start = performance.now();

		done = true;
		timer = 0;
		if ( ! animation || touched ) {
			return;
		}

		requestAnimationFrame( function step( now ) {
			const progress = Math.min( 1, ( now - start ) / 1000 );

			if ( touched ) {
				animation.playbackRate = 1;
				return;
			}

			animation.playbackRate = 1 - progress;
			if ( progress < 1 ) {
				requestAnimationFrame( step );
			} else {
				setPaused( true );
				animation.playbackRate = 1;
			}
		} );
	}

	// Runs once now, then again whenever the band or the slogans change size (resize, zoom, web font loading).
	if ( 'ResizeObserver' in window ) {
		const resizeObserver = new ResizeObserver( fill );
		resizeObserver.observe( band );
		resizeObserver.observe( first );
	} else {
		fill();
	}

	// The 15 seconds only count while at least half the band is on screen; on phones it starts below the fold.
	if ( 'IntersectionObserver' in window ) {
		const viewObserver = new IntersectionObserver(
			function ( entries ) {
				const onScreen = entries[ entries.length - 1 ].isIntersecting;

				if ( done ) {
					return;
				}

				if ( onScreen && ! timer ) {
					shownAt = performance.now();
					timer = setTimeout( stopGently, Math.max( 0, remaining ) );
				} else if ( ! onScreen && timer ) {
					clearTimeout( timer );
					timer = 0;
					remaining -= performance.now() - shownAt;
				}
			},
			{ threshold: 0.5 }
		);
		viewObserver.observe( band );
	} else {
		timer = setTimeout( stopGently, remaining );
	}

	toggle.hidden = false;
	toggle.addEventListener( 'click', function () {
		touched = true;
		done = true;
		clearTimeout( timer );
		timer = 0;
		setPaused( ! banner.classList.contains( 'is-paused' ) );
	} );
}() );
