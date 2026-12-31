/**
 * Entrances. Blocks already on screen are left alone, so nothing visible ever hides.
 */
const blocks = [
	...document.querySelectorAll(
		'[class*="has-reveal-"]:not([class*="has-reveal-children-"])'
	),
];

document
	.querySelectorAll( '[class*="has-reveal-children-"]' )
	.forEach( ( parent ) =>
		[ ...parent.children ].forEach( ( child, index ) => {
			child.style.setProperty( '--alicorn-index', index );
			blocks.push( child );
		} )
	);

if ( document.documentElement.dataset.motion === 'full' ) {
	const observer = new window.IntersectionObserver(
		( entries ) =>
			entries.forEach( ( { isIntersecting, target } ) => {
				if ( isIntersecting ) {
					target.classList.replace( 'will-reveal', 'is-revealed' );
					observer.unobserve( target );
				}
			} ),
		// The tall top margin counts blocks someone jumped past as seen.
		{ rootMargin: '100000px 0px -10% 0px' }
	);

	// Measure first, then change, so the browser lays the page out once.
	blocks
		.filter(
			( block ) => block.getBoundingClientRect().top > window.innerHeight
		)
		.forEach( ( block ) => {
			block.classList.add( 'will-reveal' );
			observer.observe( block );
		} );
}
