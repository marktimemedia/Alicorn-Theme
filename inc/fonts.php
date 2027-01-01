<?php
/**
 * Font loading.
 *
 * @package alicorn
 */

/**
 * Preload the fonts Global Styles picks for text and headings, so the first
 * screen doesn't rewrap when they arrive.
 */
function alicorn_preload_fonts() {
	$options = array( 'transforms' => array( 'resolve-variables' ) );
	$chosen  = array(
		wp_get_global_styles( array( 'typography', 'fontFamily' ), $options ),
		wp_get_global_styles( array( 'elements', 'heading', 'typography', 'fontFamily' ), $options ),
	);
	$chosen  = array_filter( $chosen, 'is_string' );
	$names   = array();
	foreach ( $chosen as $family ) {
		$names[] = trim( explode( ',', $family )[0], " '\"" );
	}

	foreach ( WP_Font_Face_Resolver::get_fonts_from_theme_json() as $faces ) {
		foreach ( $faces as $face ) {
			$range = $face['unicode-range'] ?? '';
			// Skip the files for italics and for characters most pages don't use.
			if ( 'normal' !== ( $face['font-style'] ?? 'normal' ) || ( $range && ! str_contains( $range, 'U+20-7E' ) ) ) {
				continue;
			}
			$name = array_search( trim( $face['font-family'], " '\"" ), $names, true );
			if ( false === $name ) {
				continue;
			}
			$src = ( (array) $face['src'] )[0];
			if ( str_ends_with( $src, '.woff2' ) ) {
				printf( '<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin>' . "\n", esc_url( $src ) );
			}
			// One file each: families with a file per weight would preload too much.
			$names = array_diff( $names, array( $names[ $name ] ) );
		}
	}
}
add_action( 'wp_head', 'alicorn_preload_fonts', 2 );
