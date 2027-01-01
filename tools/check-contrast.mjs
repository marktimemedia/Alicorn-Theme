/**
 * Checks that text is readable in every color mode: 4.5:1 in light and dark,
 * 7:1 when a visitor asks for more contrast. Borders and controls need 3:1.
 */
import { readdirSync, readFileSync } from 'node:fs';

const read = ( file ) => readFileSync( file, 'utf8' );
const theme = JSON.parse( read( 'theme.json' ) );
const { settings, styles } = theme;
const { dark, ...tokens } = settings.custom;
const kebab = ( key ) =>
	key.replace( /([a-z0-9])([A-Z])/g, '$1-$2' ).toLowerCase();

// Every custom value and palette color, by CSS variable name.
const variables = {};
const walk = ( value, path ) => {
	if ( value && typeof value === 'object' ) {
		Object.entries( value ).forEach( ( [ key, child ] ) =>
			walk( child, [ ...path, kebab( key ) ] )
		);
	} else {
		variables[ `--wp--custom--${ path.join( '--' ) }` ] = String( value );
	}
};
walk( tokens, [] );

const pairs = Object.fromEntries(
	settings.color.palette.map( ( { slug, color } ) => [
		slug,
		[ color, dark[ slug ] ?? color ],
	] )
);

// The "more contrast" moves, read from the PHP so there's one list.
const php = read( 'inc/color-modes.php' );
const moves = Object.fromEntries(
	[ ...php.matchAll( /'([a-z0-9-]+)'\s*=> '([a-z0-9-]+)',/g ) ].map(
		( match ) => [ match[ 1 ], match[ 2 ] ]
	)
);
const brands = [
	...php
		.match( /foreach \( array\( ([^)]+) \) as \$name/ )[ 1 ]
		.matchAll( /'([a-z0-9-]+)'/g ),
].map( ( match ) => match[ 1 ] );
for ( const brand of brands ) {
	for ( const [ , from, to ] of php.matchAll(
		/\$moves\[ "?\$name([a-z-]*)"? \]\s*= "\$name([a-z-]+)"/g
	) ) {
		moves[ brand + from ] = brand + to;
	}
}
if ( ! brands.length || Object.keys( moves ).length < brands.length * 5 ) {
	throw new Error( "Can't read the contrast moves in inc/color-modes.php" );
}

// Section styles that swap variables do it in Sass.
const sectionVariables = {};
for ( const [ , slug, body ] of read(
	'assets/sass/blocks/_group.scss'
).matchAll( /^\.is-style-([a-z-]+) \{\n((?:\t--.*\n)+)/gm ) ) {
	sectionVariables[ slug ] = Object.fromEntries(
		[ ...body.matchAll( /(--[a-z0-9-]+): (.+);/g ) ].map( ( match ) => [
			match[ 1 ],
			match[ 2 ],
		] )
	);
}

// The ones light boxes set back to the page's own.
const group = read( 'assets/sass/blocks/_group.scss' );
const flipped = group
	.match( /\$flipped: \(([^)]+)\)/ )[ 1 ]
	.split( ',' )
	.map( ( name ) => `--wp--custom--${ name.trim() }` );

const parse = ( color ) => {
	if ( /^#[0-9a-f]{6}([0-9a-f]{2})?$/i.test( color ) ) {
		const [ r, g, b, a = 255 ] = color
			.slice( 1 )
			.match( /../g )
			.map( ( part ) => parseInt( part, 16 ) );
		return [ r, g, b, a / 255 ];
	}
	const rgb = color.match( /^rgba?\(([^)]+)\)$/ );
	if ( rgb ) {
		const [ r, g, b, a = 1 ] = rgb[ 1 ]
			.split( /[\s,/]+/ )
			.filter( Boolean )
			.map( Number );
		return [ r, g, b, a ];
	}
	throw new Error( `Can't read the color ${ color }` );
};
const over = ( [ r, g, b, a ], below ) =>
	[ r, g, b ].map( ( part, i ) => part * a + below[ i ] * ( 1 - a ) );
const luminance = ( color ) =>
	color
		.map( ( part ) => part / 255 )
		.map( ( part ) =>
			part <= 0.04045 ? part / 12.92 : ( ( part + 0.055 ) / 1.055 ) ** 2.4
		)
		.reduce(
			( sum, part, i ) => sum + part * [ 0.2126, 0.7152, 0.0722 ][ i ],
			0
		);
const ratio = ( one, two ) => {
	const [ high, low ] = [ luminance( one ), luminance( two ) ].sort(
		( a, b ) => b - a
	);
	return ( high + 0.05 ) / ( low + 0.05 );
};

const problems = new Set();
let checked = 0;

for ( const mode of [ 'light', 'dark' ] ) {
	for ( const more of [ false, true ] ) {
		const side = mode === 'dark' ? 1 : 0;

		// Follow variables until there's a real color.
		const resolve = ( value, scope = {} ) => {
			const name =
				value.match( /^var\((--[a-z0-9-]+)\)$/ )?.[ 1 ] ??
				value.replace(
					/^var:preset\|color\|(.+)$/,
					'--wp--preset--color--$1'
				);
			const slug = name.match( /^--wp--preset--color--(.+)$/ )?.[ 1 ];
			if ( slug ) {
				const target = more ? ( moves[ slug ] ?? slug ) : slug;
				if ( ! pairs[ target ] ) {
					throw new Error( `No palette color called ${ target }` );
				}
				return pairs[ target ][ side ];
			}
			if ( name.startsWith( '--' ) ) {
				const next = scope[ name ] ?? variables[ name ];
				if ( next === undefined ) {
					throw new Error( `${ name } isn't defined` );
				}
				return resolve( next, scope );
			}
			const both = value.match( /^light-dark\(([^,]+), ?([^)]+)\)$/ );
			return both ? both[ side + 1 ] : value;
		};

		const check = ( label, text, background, below, scope, need ) => {
			const behind = over(
				parse( resolve( below, scope ) ),
				[ 0, 0, 0 ]
			);
			const back = resolve( background, scope );
			const surface =
				back === 'transparent' ? behind : over( parse( back ), behind );
			const color = resolve( text, scope );
			if ( [ 'transparent', 'inherit' ].includes( color ) ) {
				return;
			}
			const result = ratio( over( parse( color ), surface ), surface );
			checked++;
			if ( result < need ) {
				problems.add(
					`${ result.toFixed( 2 ) } (needs ${ need }) ${ label }, ${ mode }${
						more ? ' with more contrast' : ''
					}`
				);
			}
		};
		const text = more ? 7 : 4.5;
		const edge = more ? 4.5 : 3;
		const preset = ( slug ) => `var(--wp--preset--color--${ slug })`;
		const role = ( name ) => `var(--wp--custom--${ name })`;

		// Every color in a set of styles, on the section it sits in.
		const checkStyles = ( label, node, parent, below, scope ) => {
			const color = {
				background: node.color?.background ?? parent.background,
				text: node.color?.text ?? parent.text,
			};
			if ( node.color?.text || node.color?.background ) {
				check(
					label,
					color.text,
					color.background,
					below,
					scope,
					text
				);
			}
			for ( const [ key, child ] of Object.entries( node ) ) {
				if ( key.startsWith( ':' ) ) {
					checkStyles(
						`${ label }${ key }`,
						child,
						color,
						below,
						scope
					);
				} else if (
					[ 'elements', 'blocks', 'variations' ].includes( key )
				) {
					for ( const [ name, inner ] of Object.entries( child ) ) {
						checkStyles(
							`${ label } ${ name }`,
							inner,
							color,
							below,
							scope
						);
					}
				}
			}
		};

		const partials = ( dir ) =>
			readdirSync( dir )
				.filter( ( file ) => file.endsWith( '.json' ) )
				.map( ( file ) => JSON.parse( read( `${ dir }/${ file }` ) ) );
		const buttons = partials( 'styles/blocks' ).filter(
			( { blockTypes } ) => blockTypes.includes( 'core/button' )
		);
		const sections = [
			{ title: 'Page', slug: '', styles },
			...partials( 'styles/sections' ),
			...partials( 'styles/blocks' ).filter( ( { blockTypes } ) =>
				blockTypes.includes( 'core/group' )
			),
		];

		for ( const section of sections ) {
			const scope = sectionVariables[ section.slug ] ?? {};
			const { background, text: color } = section.styles.color;
			const base = { background, text: color };
			checkStyles(
				section.title,
				section.styles,
				base,
				background,
				scope
			);

			// Buttons can go in any section. The reverse ones are for bold sections.
			const { button, link } = styles.elements;
			const outline = styles.blocks[ 'core/button' ].variations.outline;
			const isBold = section.slug === 'section-bold';
			const fits = buttons.filter( ( { slug } ) =>
				isBold
					? slug.includes( 'reverse' )
					: ! slug.includes( 'reverse' )
			);
			for ( const [ name, style ] of [
				[ 'button', button ],
				[ 'outline button', outline ],
				...fits.map( ( { title, styles: own } ) => [
					`${ title } button`,
					own,
				] ),
				...( isBold ? [] : [ [ 'link', link ] ] ),
			] ) {
				checkStyles(
					`${ section.title } ${ name }`,
					style,
					base,
					background,
					scope
				);
			}
			if ( ! isBold ) {
				for ( const name of [ 'error', 'warn', 'success', 'info' ] ) {
					check(
						`${ section.title } ${ name }`,
						role( `color--${ name }` ),
						'transparent',
						background,
						scope,
						text
					);
				}
				check(
					`${ section.title } field border`,
					role( 'form--border--color' ),
					'transparent',
					background,
					scope,
					edge
				);
				check(
					`${ section.title } button edge`,
					role( 'color--interactive' ),
					'transparent',
					background,
					scope,
					edge
				);
			}
		}

		// Light boxes on a bold section, where text, links and buttons have to flip back.
		const bold = sections.find( ( { slug } ) => slug === 'section-bold' );
		for ( const box of sections.filter(
			( section ) => section.slug && section !== bold
		) ) {
			const scope = Object.fromEntries(
				Object.entries( sectionVariables[ bold.slug ] ).filter(
					( [ name ] ) => ! flipped.includes( name )
				)
			);
			const { background, text: color } = box.styles.color;
			for ( const [ name, style ] of [
				[ 'text', { color: { text: color } } ],
				[ 'link', styles.elements.link ],
				[ 'button', styles.elements.button ],
				[
					'outline button',
					styles.blocks[ 'core/button' ].variations.outline,
				],
			] ) {
				checkStyles(
					`${ box.title } in Bold, ${ name }`,
					style,
					{ background, text: color },
					background,
					scope
				);
			}
		}

		// Messages: normal text on a tinted box, with an edge that stands out from the page.
		for ( const name of [ 'info', 'success', 'warn', 'error' ] ) {
			const box = role( `color--${ name }-background` );
			check(
				`${ name } message`,
				preset( 'foreground' ),
				box,
				preset( 'background' ),
				{},
				text
			);
			check(
				`${ name } message edge`,
				role( `color--${ name }` ),
				box,
				preset( 'background' ),
				{},
				edge
			);
		}

		// Parts styled in Sass.
		for ( const part of [
			'navigation--hover',
			'navigation--submenu',
			'navigation--current',
			'pagination',
			'pagination--hover',
			'pagination--active',
			'table--header',
			'table--striped',
		] ) {
			const own = ( name ) => {
				const key = `--wp--custom--${ part }--color--${ name }`;
				return key in variables ? `var(${ key })` : undefined;
			};
			check(
				part,
				own( 'text' ) ?? preset( 'foreground' ),
				own( 'background' ) ?? 'transparent',
				preset( 'background' ),
				{},
				text
			);
		}

		// What the color picker's names promise: dark steps work as text on
		// light ones, and page-colored text works on the solid steps.
		for ( const gray of [ 'base-plus-1', 'base-plus-2', 'base-plus-3' ] ) {
			for ( const behind of [ 'background', 'subtle' ] ) {
				check(
					`${ gray } on ${ behind }`,
					preset( gray ),
					preset( behind ),
					preset( 'background' ),
					{},
					text
				);
			}
		}
		for ( const brand of brands ) {
			for ( const step of [ '', '-dark', '-darker', '-darkest' ] ) {
				check(
					`Background on ${ brand }${ step }`,
					preset( 'background' ),
					preset( brand + step ),
					preset( 'background' ),
					{},
					text
				);
			}
			for ( const step of [ '-dark', '-darker', '-darkest' ] ) {
				for ( const behind of [
					'background',
					'subtle',
					`${ brand }-lightest`,
				] ) {
					check(
						`${ brand }${ step } on ${ behind }`,
						preset( brand + step ),
						preset( behind ),
						preset( 'background' ),
						{},
						text
					);
				}
			}
			for ( const step of [ '-lightest', '-lighter' ] ) {
				check(
					`Foreground on ${ brand }${ step }`,
					preset( 'foreground' ),
					preset( brand + step ),
					preset( 'background' ),
					{},
					text
				);
			}
		}
	}
}

/* eslint-disable no-console */
if ( problems.size ) {
	console.error( [ ...problems ].join( '\n' ) );
	process.exitCode = 1;
} else {
	console.log( `Contrast checks out in every mode: ${ checked } pairs.` );
}
