/**
 * Finds names that point at nothing: theme.json values that are used but never
 * defined (or defined but never used), missing files, unregistered block
 * styles, and versions that disagree.
 */
import { existsSync, readdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

const read = ( file ) => readFileSync( file, 'utf8' );
const list = ( dir, ext ) =>
	existsSync( dir )
		? readdirSync( dir, { recursive: true } )
				.map( ( file ) => join( dir, file ) )
				.filter( ( file ) => ext.test( file ) )
		: [];

const problems = [];
const theme = JSON.parse( read( 'theme.json' ) );
const { settings } = theme;
// Known gaps, each with the reason it can wait.
const pending = JSON.parse( read( 'tools/unused-allowed.json' ) );

const sources = [
	'theme.json',
	...list( 'styles', /\.json$/ ),
	...list( 'assets/sass', /\.scss$/ ),
	...list( 'assets/js', /\.js$/ ),
	...list( 'inc', /\.php$/ ),
	...list( 'blocks', /\.(php|json)$/ ),
	...list( 'patterns', /\.php$/ ),
	...list( 'parts', /\.html$/ ),
	...list( 'templates', /\.html$/ ),
].map( ( file ) => [
	file,
	// The message mixin builds its names from the type.
	read( file ).replace( /^.*#\{\$type\}.*$/gm, ( line ) =>
		[ 'info', 'success', 'warn', 'error' ]
			.map( ( type ) => line.replaceAll( '#{$type}', type ) )
			.join( '\n' )
	),
] );

// WordPress turns camelCase keys into kebab-case variable names.
const kebab = ( key ) =>
	key.replace( /([a-z0-9])([A-Z])/g, '$1-$2' ).toLowerCase();

const custom = new Set();
const walk = ( value, path ) => {
	if ( value && typeof value === 'object' ) {
		Object.entries( value ).forEach( ( [ key, child ] ) =>
			walk( child, [ ...path, kebab( key ) ] )
		);
	} else {
		custom.add( `--wp--custom--${ path.join( '--' ) }` );
	}
};
const { dark = {}, ...tokens } = settings.custom;
walk( tokens, [] );

// Every palette color needs a dark value, and nothing else does.
const palette = new Set( settings.color.palette.map( ( { slug } ) => slug ) );
for ( const slug of new Set( [ ...palette, ...Object.keys( dark ) ] ) ) {
	if ( ! palette.has( slug ) || ! ( slug in dark ) ) {
		problems.push(
			`${ slug } needs both a palette color and a dark value`
		);
	}
}

// The mobile menu and WordPress's tablet size switch at the same width.
if (
	! read( 'assets/sass/base/_breakpoints.scss' ).includes(
		`$break-navigation: ${ settings.viewport.tablet };`
	)
) {
	problems.push(
		'settings.viewport.tablet and $break-navigation should be the same'
	);
}

const presets = new Set();
const addPresets = ( type, items = [] ) =>
	items.forEach( ( { slug } ) =>
		presets.add( `--wp--preset--${ type }--${ slug }` )
	);
addPresets( 'color', settings.color.palette );
addPresets( 'gradient', settings.color.gradients );
addPresets( 'duotone', settings.color.duotone );
addPresets( 'font-size', settings.typography.fontSizes );
addPresets( 'font-family', settings.typography.fontFamilies );
addPresets( 'spacing', settings.spacing.spacingSizes );
addPresets( 'shadow', settings.shadow.presets );
addPresets( 'border-radius', settings.border.radiusSizes );

const used = new Map();
const markUsed = ( name, file ) =>
	used.set( name, ( used.get( name ) ?? new Set() ).add( file ) );

for ( const [ file, text ] of sources ) {
	for ( const [ name ] of text.matchAll(
		/--wp--(?:custom|preset)--[a-zA-Z0-9-]+(?![\w$-])/g
	) ) {
		markUsed( name, file );
	}
	// PHP reads settings by path: array( 'custom', 'motion', 'show' ).
	for ( const [ , path ] of text.matchAll(
		/array\( 'custom', ((?:'\w+'(?:, )?)+) \)/g
	) ) {
		const keys = [ ...path.matchAll( /\w+/g ) ].map( ( [ key ] ) =>
			kebab( key )
		);
		if ( custom.has( `--wp--custom--${ keys.join( '--' ) }` ) ) {
			markUsed( `--wp--custom--${ keys.join( '--' ) }`, file );
		}
	}
	for ( const [ , type, slug ] of text.matchAll(
		/var:preset\|([a-z-]+)\|([a-z0-9-]+)/g
	) ) {
		markUsed( `--wp--preset--${ type }--${ slug }`, file );
	}
	for ( const [ , slug ] of text.matchAll(
		/"(?:backgroundColor|textColor|overlayColor|borderColor|iconColor)":\s*"([a-z0-9-]+)"/g
	) ) {
		markUsed( `--wp--preset--color--${ slug }`, file );
	}
	for ( const [ , slug ] of text.matchAll(
		/"gradient":\s*"([a-z0-9-]+)"/g
	) ) {
		markUsed( `--wp--preset--gradient--${ slug }`, file );
	}
}

for ( const [ name, files ] of used ) {
	if ( ! custom.has( name ) && ! presets.has( name ) ) {
		problems.push(
			`${ name } is used in ${ [ ...files ].join(
				', '
			) } but not defined`
		);
	}
}
for ( const name of custom ) {
	const short = name.replace( '--wp--custom--', '' );
	if ( ! used.has( name ) && ! ( short in pending ) ) {
		problems.push( `${ name } is defined in theme.json but never used` );
	}
}
for ( const short of Object.keys( pending ) ) {
	const name = `--wp--custom--${ short }`;
	if ( used.has( name ) || ! custom.has( name ) ) {
		problems.push( `${ short } can come out of tools/unused-allowed.json` );
	}
}

// Files that theme.json and the Sass point to.
for ( const [ , file ] of read( 'theme.json' ).matchAll(
	/file:\.\/([^"]+)/g
) ) {
	if ( ! existsSync( file ) ) {
		problems.push( `theme.json names ${ file }, which doesn't exist` );
	}
}

// Block styles that patterns, parts, templates and Sass rely on.
const registered = new Set( [
	...[
		...read( 'inc/block-styles.php' ).matchAll( /'([a-z0-9-]+)'\s*=>/g ),
	].map( ( match ) => match[ 1 ] ),
	...list( 'styles', /\.json$/ ).flatMap(
		( file ) => JSON.parse( read( file ) ).slug ?? []
	),
	// From WordPress.
	'default',
	'dots',
	'fill',
	'logos-only',
	'outline',
	'plain',
	'rounded',
	'stripes',
	'wide',
] );
for ( const [ file, text ] of sources ) {
	for ( const [ , name ] of text.matchAll( /is-style-([a-z0-9-]+)/g ) ) {
		if ( ! registered.has( name ) ) {
			problems.push( `${ file } uses the unregistered style ${ name }` );
		}
	}
}

// Patterns and parts have to exist, and block comments have to be valid JSON.
const slugs = new Set(
	list( 'patterns', /\.php$/ ).map(
		( file ) => read( file ).match( /slug:\s*(\S+)/i )?.[ 1 ]
	)
);
for ( const [ file, text ] of sources ) {
	for ( const [ , block, json ] of text.matchAll(
		/<!-- wp:(\S+) (\{.*?\}) \/?-->/g
	) ) {
		let attributes;
		try {
			attributes = JSON.parse( json.replace( /<\?php.*?\?>/g, '' ) );
		} catch {
			problems.push( `${ file } has a broken ${ block } block` );
			continue;
		}
		if ( block === 'pattern' && ! slugs.has( attributes.slug ) ) {
			problems.push( `${ file } uses missing ${ attributes.slug }` );
		}
		if (
			block === 'template-part' &&
			! existsSync( `parts/${ attributes.slug }.html` )
		) {
			problems.push( `${ file } uses missing part ${ attributes.slug }` );
		}
	}
}

// style.css and readme.txt have to agree.
for ( const field of [ 'Requires at least', 'Tested up to', 'Requires PHP' ] ) {
	const [ style, readme ] = [ 'style.css', 'readme.txt' ].map(
		( file ) =>
			read( file ).match( new RegExp( `${ field }: *(\\S+)` ) )?.[ 1 ]
	);
	if ( style !== readme ) {
		problems.push(
			`${ field } is ${ style } in style.css but ${ readme } in readme.txt`
		);
	}
}

/* eslint-disable no-console */
const waiting = Object.keys( pending ).length;
if ( problems.length ) {
	console.error( problems.join( '\n' ) );
	process.exitCode = 1;
} else {
	console.log(
		`Theme names check out. ${ waiting } unused value(s) allowed.`
	);
}
