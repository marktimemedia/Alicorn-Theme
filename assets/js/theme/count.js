/**
 * Counts up to the first number in a block. Screen readers get the real number throughout.
 */
const LENGTH = 1200;

// 1,200 and 1.200 are both twelve hundred. 1.5 and 1,5 are both one and a half.
export const parseNumber = ( text ) => {
	const decimal = text.match( /[.,](\d{1,2}|\d{4,})$/ );
	const places = decimal ? decimal[ 1 ].length : 0;
	const whole = places ? text.slice( 0, -places - 1 ) : text;

	return {
		value: Number(
			`${ whole.replace( /\D/g, '' ) }.${ decimal?.[ 1 ] ?? 0 }`
		),
		format: ( number ) => {
			const [ left, right ] = number.toFixed( places ).split( '.' );
			const separator = whole.match( /\D/ )?.[ 0 ];
			const grouped = separator
				? left.replace( /\B(?=(\d{3})+$)/g, separator )
				: left;
			return right ? grouped + decimal[ 0 ][ 0 ] + right : grouped;
		},
	};
};

export function countUp( block ) {
	const walker = document.createTreeWalker(
		block,
		window.NodeFilter.SHOW_TEXT
	);
	let node = walker.nextNode();
	while ( node && ! /\d/.test( node.data ) ) {
		node = walker.nextNode();
	}
	if ( ! node || block.querySelector( '.alicorn-count' ) ) {
		return;
	}

	const [ text ] = node.data.match( /\d+(?:[.,]\d+)*/ );
	const { value, format } = parseNumber( text );
	const original = node.data;
	const at = original.indexOf( text );
	const wrap = document.createElement( 'span' );
	const real = document.createElement( 'span' );
	const shown = document.createElement( 'span' );

	wrap.className = 'alicorn-count';
	real.className = 'screen-reader-text';
	real.textContent = text;
	shown.setAttribute( 'aria-hidden', 'true' );
	shown.textContent = text;
	wrap.append( real, shown );
	node.replaceWith(
		original.slice( 0, at ),
		wrap,
		original.slice( at + text.length )
	);
	// Hold the final width so nothing beside it moves.
	shown.style.cssText = `display:inline-block;text-align:end;min-width:${
		shown.getBoundingClientRect().width
	}px`;

	const start = window.performance.now();
	const step = ( now ) => {
		const progress = Math.min( 1, Math.max( 0, now - start ) / LENGTH );
		if ( progress < 1 ) {
			shown.textContent = format( value * ( 1 - ( 1 - progress ) ** 3 ) );
			window.requestAnimationFrame( step );
		} else {
			wrap.replaceWith( text );
			block.normalize();
		}
	};
	window.requestAnimationFrame( step );
}
