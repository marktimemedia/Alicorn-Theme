/**
 * Counts up to the first number in a block. Screen readers get the real number throughout.
 */
const LENGTH = 1200;

// Digits, with commas, dots or the spaces some languages put between thousands.
const NUMBER = /\d+(?:[.,]\d+|[\u00a0\u2009\u202f]\d{3}(?!\d))*/;

const canMove = () => document.documentElement.dataset.motion === 'full';

// 1,200 and 1.200 are both twelve hundred. 1.5, 1,5 and 0.125 have decimals, and so
// does 1,200.125, because its last mark is different.
export const parseNumber = ( text ) => {
	const last = text.match( /([.,])(\d+)$/ );
	const mark = last && text.slice( 0, last.index ).match( /\D/ )?.[ 0 ];
	const isDecimal =
		last &&
		( last[ 2 ].length !== 3 ||
			/^0[.,]/.test( text ) ||
			( mark && mark !== last[ 1 ] ) );
	const places = isDecimal ? last[ 2 ].length : 0;
	const whole = places ? text.slice( 0, -places - 1 ) : text;

	return {
		value: Number(
			`${ whole.replace( /\D/g, '' ) }.${ places ? last[ 2 ] : 0 }`
		),
		format: ( number ) => {
			const [ left, right ] = number.toFixed( places ).split( '.' );
			const separator = whole.match( /\D/ )?.[ 0 ];
			const grouped = separator
				? left.replace( /\B(?=(\d{3})+$)/g, separator )
				: left;
			return right ? grouped + last[ 1 ] + right : grouped;
		},
	};
};

export function countUp( block ) {
	if ( ! canMove() ) {
		return;
	}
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

	const [ text ] = node.data.match( NUMBER );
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
		if ( progress < 1 && canMove() ) {
			shown.textContent = format( value * ( 1 - ( 1 - progress ) ** 3 ) );
			window.requestAnimationFrame( step );
		} else {
			wrap.replaceWith( text );
			block.normalize();
		}
	};
	window.requestAnimationFrame( step );
}
