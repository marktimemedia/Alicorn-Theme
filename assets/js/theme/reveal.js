/**
 * Entrances. Blocks already on screen are left alone, so nothing visible ever hides.
 */
import { countUp } from './count';

const root = document.documentElement;
const targets = [];

document.querySelectorAll( '[class*="has-reveal-"]' ).forEach( ( block ) => {
	const isParent = block.matches( '[class*="has-reveal-children-"]' );
	const replays = block.classList.contains( 'has-reveal-replay' );
	const counts = block.classList.contains( 'has-reveal-count' );

	( isParent ? [ ...block.children ] : [ block ] ).forEach( ( element ) =>
		targets.push( { element, isParent, replays, counts } )
	);
} );

if (
	targets.length &&
	root.dataset.motion === 'full' &&
	root.dataset.entrances !== 'off'
) {
	const details = new Map( targets.map( ( t ) => [ t.element, t ] ) );
	// The tall top margin counts blocks someone jumped past as seen.
	const observe = ( callback, bottom ) =>
		new window.IntersectionObserver( callback, {
			rootMargin: `100000px 0px ${ bottom } 0px`,
		} );

	const reveal = ( elements ) => {
		const seen = new Map();
		elements.forEach( ( target ) => {
			const { isParent, replays, counts } = details.get( target );
			// Blocks that arrive together take turns.
			const index = isParent ? ( seen.get( target.parentNode ) ?? 0 ) : 0;
			seen.set( target.parentNode, index + 1 );
			target.style.setProperty( '--alicorn-index', index );
			target.classList.remove( 'will-reveal' );

			if ( counts ) {
				countUp( target );
			} else {
				target.classList.add( 'is-revealed' );
			}
			if ( ! replays ) {
				arriving.unobserve( target );
			}
		} );
	};

	const arriving = observe(
		( entries ) =>
			reveal(
				entries
					.filter(
						( { isIntersecting, target } ) =>
							isIntersecting &&
							target.classList.contains( 'will-reveal' )
					)
					.map( ( { target } ) => target )
			),
		'-10%'
	);

	// At the end of the page there's no scrolling left to bring the last blocks up.
	window.addEventListener(
		'scroll',
		() => {
			if (
				window.innerHeight + window.scrollY >=
				root.scrollHeight - 2
			) {
				reveal(
					targets
						.map( ( { element } ) => element )
						.filter( ( element ) =>
							element.classList.contains( 'will-reveal' )
						)
				);
			}
		},
		{ passive: true }
	);

	// Only blocks set to replay, and only once they're fully off the bottom of the screen.
	const leaving = observe(
		( entries ) =>
			entries.forEach( ( { isIntersecting, target } ) => {
				if ( ! isIntersecting ) {
					target.classList.add( 'will-reveal' );
				}
			} ),
		'0px'
	);

	// Measure first, then change, so the browser lays the page out once.
	targets
		.map( ( target ) => [
			target,
			target.element.getBoundingClientRect().top > window.innerHeight,
		] )
		.forEach( ( [ { element, replays }, isBelow ] ) => {
			if ( isBelow ) {
				element.classList.add( 'will-reveal' );
			}
			if ( isBelow || replays ) {
				arriving.observe( element );
			}
			if ( replays ) {
				leaving.observe( element );
			}
		} );

	document.addEventListener(
		'animationend',
		( { target, animationName } ) => {
			if ( /^alicorn-(reveal|wipe)$/.test( animationName ) ) {
				target.classList.remove( 'is-revealed' );
			}
		}
	);
}
