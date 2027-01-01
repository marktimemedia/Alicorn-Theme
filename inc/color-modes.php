<?php
/**
 * Light, dark and higher contrast colors.
 *
 * The palette in theme.json holds light colors, so the color picker works as normal.
 * Dark values are in settings.custom.dark. This prints each pair as light-dark().
 *
 * @package alicorn
 */

/**
 * Turn a hex color into OKLab.
 *
 * @param string $hex Color as #rrggbb.
 * @return float[] Lightness, a, b.
 */
function alicorn_hex_to_oklab( $hex ) {
	list( $r, $g, $b ) = array_map(
		function ( $part ) {
			$value = hexdec( $part ) / 255;
			return $value <= 0.04045 ? $value / 12.92 : ( ( $value + 0.055 ) / 1.055 ) ** 2.4;
		},
		str_split( ltrim( $hex, '#' ), 2 )
	);

	$l = ( 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b ) ** ( 1 / 3 );
	$m = ( 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b ) ** ( 1 / 3 );
	$s = ( 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b ) ** ( 1 / 3 );

	return array(
		0.2104542553 * $l + 0.7936177850 * $m - 0.0040720468 * $s,
		1.9779984951 * $l - 2.4285922050 * $m + 0.4505937099 * $s,
		0.0259040371 * $l + 0.7827717662 * $m - 0.8086757660 * $s,
	);
}

/**
 * Turn OKLab into linear RGB. Parts outside 0 to 1 can't be shown on screen.
 *
 * @param float $l Lightness.
 * @param float $a Green to red.
 * @param float $b Blue to yellow.
 * @return float[]
 */
function alicorn_oklab_to_rgb( $l, $a, $b ) {
	$x = ( $l + 0.3963377774 * $a + 0.2158037573 * $b ) ** 3;
	$y = ( $l - 0.1055613458 * $a - 0.0638541728 * $b ) ** 3;
	$z = ( $l - 0.0894841775 * $a - 1.2914855480 * $b ) ** 3;

	return array(
		4.0767416621 * $x - 3.3077115913 * $y + 0.2309699292 * $z,
		-1.2684380046 * $x + 2.6097574011 * $y - 0.3413193965 * $z,
		-0.0041960863 * $x - 0.7034186147 * $y + 1.7076147010 * $z,
	);
}

/**
 * How light a color looks, by the WCAG formula.
 *
 * @param float[] $rgb Linear RGB.
 * @return float
 */
function alicorn_luminance( $rgb ) {
	return 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2];
}

/**
 * Recolor one of the theme's colors with a new hue, keeping how light it is.
 * Same lightness means the same contrast, so text stays readable.
 *
 * @param string $hue_from   Color to take the hue from, as #rrggbb.
 * @param string $light_from Color to take the lightness and strength from, as #rrggbb.
 * @return string Color as #rrggbb.
 */
function alicorn_match_color( $hue_from, $light_from ) {
	list( , $a, $b )       = alicorn_hex_to_oklab( $hue_from );
	list( $l, $ta, $tb )   = alicorn_hex_to_oklab( $light_from );
	$chroma                = hypot( $a, $b );
	$scale                 = $chroma > 0.01 ? min( 1, hypot( $ta, $tb ) / $chroma ) : 0;
	$target                = alicorn_luminance( alicorn_oklab_to_rgb( $l, $ta, $tb ) );
	$rgb                   = array( 0, 0, 0 );
	$is_outside_the_screen = fn( $rgb ) => min( $rgb ) < -0.0005 || max( $rgb ) > 1.0005;

	// Soften the color until a screen can show it.
	do {
		$low  = 0;
		$high = 1;
		for ( $i = 0; $i < 24; $i++ ) {
			$middle = ( $low + $high ) / 2;
			$rgb    = alicorn_oklab_to_rgb( $middle, $a * $scale, $b * $scale );
			if ( alicorn_luminance( $rgb ) < $target ) {
				$low = $middle;
			} else {
				$high = $middle;
			}
		}
		$scale *= 0.92;
	} while ( $is_outside_the_screen( $rgb ) && $scale > 0.01 );

	$hex = '#';
	foreach ( $rgb as $value ) {
		$value = max( 0, min( 1, $value ) );
		$value = $value <= 0.0031308 ? $value * 12.92 : 1.055 * $value ** ( 1 / 2.4 ) - 0.055;
		$hex  .= sprintf( '%02x', (int) round( $value * 255 ) );
	}
	return $hex;
}

/**
 * Each palette color with its light and dark value.
 *
 * @return array<string, array{0: string, 1: string}>
 */
function alicorn_color_pairs() {
	$settings = wp_get_global_settings();
	$dark     = $settings['custom']['dark'] ?? array();
	$original = WP_Theme_JSON_Resolver::get_theme_data()->get_settings();
	$defaults = array_column( $original['color']['palette']['theme'] ?? array(), 'color', 'slug' );
	$palette  = $settings['color']['palette'] ?? array();
	$pairs    = array();

	foreach ( array_merge( $palette['theme'] ?? array(), $palette['custom'] ?? array() ) as $color ) {
		$slug  = $color['slug'];
		$light = $color['color'];

		if ( ! isset( $dark[ $slug ] ) ) {
			$pairs[ $slug ] = array( $light, $light );
			continue;
		}

		$value     = $dark[ $slug ];
		$is_edited = strcasecmp( $light, $defaults[ $slug ] ?? $light ) !== 0;
		$has_dark  = ( $original['custom']['dark'][ $slug ] ?? null ) !== $value;

		// Someone changed this color in the Site Editor, so its dark value has to follow.
		if ( $is_edited && ! $has_dark && preg_match( '/^#[0-9a-f]{6}$/i', $light ) && preg_match( '/^#[0-9a-f]{6}$/i', $value ) ) {
			$value = alicorn_match_color( $light, $value );
		}
		$pairs[ $slug ] = array( $light, $value );
	}

	return $pairs;
}

/**
 * Build the CSS that sets every palette color.
 *
 * @param array $pairs Light and dark values by slug.
 * @return string
 */
function alicorn_color_declarations( $pairs ) {
	$css = '';
	foreach ( $pairs as $slug => $pair ) {
		$css .= "--wp--preset--color--$slug:" . ( $pair[0] === $pair[1] ? $pair[0] : "light-dark({$pair[0]},{$pair[1]})" ) . ';';
	}
	return $css;
}

/**
 * Move brand colors one step further from the page, and grays two.
 *
 * @param array $pairs Light and dark values by slug.
 * @return array Only the colors that move.
 */
function alicorn_more_contrast( $pairs ) {
	$moves = array(
		'base-minus-4' => 'base',
		'base-minus-3' => 'base',
		'base-minus-2' => 'base',
		'base-minus-1' => 'base-plus-1',
		'base'         => 'base-plus-2',
		'base-plus-1'  => 'base-plus-2',
		'base-plus-2'  => 'foreground',
		'base-plus-3'  => 'foreground',
	);
	foreach ( array( 'primary', 'secondary', 'tertiary', 'extended-1', 'extended-2', 'extended-3' ) as $name ) {
		$moves[ $name ]           = "$name-dark";
		$moves[ "$name-dark" ]    = "$name-darker";
		$moves[ "$name-darker" ]  = "$name-darkest";
		$moves[ "$name-lighter" ] = "$name-lightest";
		$moves[ "$name-light" ]   = "$name-lighter";
	}

	$moved = array();
	foreach ( $moves as $slug => $to ) {
		if ( isset( $pairs[ $slug ], $pairs[ $to ] ) ) {
			$moved[ $slug ] = $pairs[ $to ];
		}
	}
	return $moved;
}

/**
 * Print the colors on the site and in the editor.
 */
function alicorn_enqueue_color_modes() {
	$pairs  = alicorn_color_pairs();
	$colors = alicorn_color_declarations( $pairs );
	$more   = alicorn_color_declarations( alicorn_more_contrast( $pairs ) );
	$scheme = wp_get_global_settings( array( 'custom', 'colorScheme' ) );

	if ( is_admin() ) {
		// Until someone previews dark mode, the editor uses WordPress's own colors,
		// so palette changes in the Site Editor show at once.
		$css = ":root:root[data-appearance=dark]{color-scheme:dark;$colors}"
			. ":root:root[data-contrast=more]{{$more}}";
		if ( 'dark' === $scheme ) {
			$css = ":root:root{color-scheme:dark;$colors}$css";
		}
	} else {
		$css = ":root:root{color-scheme:var(--wp--custom--color-scheme);$colors}"
			. ':root:root[data-appearance=light]{color-scheme:light}'
			. ':root:root[data-appearance=dark]{color-scheme:dark}'
			. ":root:root[data-contrast=more]{{$more}}"
			. "@media (prefers-contrast:more){:root:root:not([data-contrast]){{$more}}}";
	}

	if ( 'dark' === $scheme ) {
		$css .= ':root{--alicorn-picked-scheme:dark}';
	}

	wp_register_style( 'alicorn-colors', false, array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'alicorn-colors' );
	wp_add_inline_style( 'alicorn-colors', $css );
}
add_action( 'enqueue_block_assets', 'alicorn_enqueue_color_modes' );
