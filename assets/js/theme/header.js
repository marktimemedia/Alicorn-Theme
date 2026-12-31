/**
 * Sticky header: slides away on the way down, comes back on the way up. Keyboard focus
 * brings it back in CSS. is-scrolled turns the see-through header solid.
 */
const header = document.querySelector( '.header-sticky' );

if ( header ) {
	const root = document.documentElement;
	const tolerance = 8;
	// A see-through header has no height of its own, so measure what's in it.
	const getHeight = () => header.firstElementChild?.offsetHeight ?? 0;
	let last = window.scrollY;
	let waiting = false;

	const update = () => {
		waiting = false;
		const now = Math.max( 0, window.scrollY );
		const moved = now - last;

		header.classList.toggle( 'is-scrolled', now > tolerance );

		if ( Math.abs( moved ) < tolerance && now > 0 ) {
			return;
		}
		header.classList.toggle( 'is-tucked', moved > 0 && now > getHeight() );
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
			`${ getHeight() }px`
		);
	} ).observe( header.firstElementChild ?? header );

	// The page can load part way down.
	header.classList.toggle( 'is-scrolled', last > tolerance );
}
