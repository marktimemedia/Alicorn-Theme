/**
 * Sticky header: slides away on the way down, comes back on the way up.
 * Keyboard focus brings it back in CSS.
 */
const header = document.querySelector( '.header-sticky' );

if ( header ) {
	const root = document.documentElement;
	const tolerance = 8;
	let last = window.scrollY;
	let waiting = false;

	const update = () => {
		waiting = false;
		const now = Math.max( 0, window.scrollY );
		const moved = now - last;

		if ( Math.abs( moved ) < tolerance && now > 0 ) {
			return;
		}
		header.classList.toggle(
			'is-tucked',
			moved > 0 && now > header.offsetHeight
		);
		last = now;
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ! waiting ) {
				waiting = true;
				window.requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);

	// Keeps anchors and focused fields clear of the header.
	new window.ResizeObserver( () => {
		root.style.setProperty(
			'--alicorn-header-height',
			`${ header.offsetHeight }px`
		);
	} ).observe( header );
}
