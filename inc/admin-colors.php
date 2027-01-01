<?php
/**
 * WordPress's Default admin color scheme, in the site's primary color.
 * People who chose another scheme in their profile keep it.
 *
 * @package alicorn
 */

/**
 * Contrast between two colors, by the WCAG formula.
 *
 * @param string $one Color as #rrggbb.
 * @param string $two Color as #rrggbb.
 * @return float
 */
function alicorn_contrast( $one, $two ) {
	$light = array_map(
		fn( $hex ) => alicorn_luminance( alicorn_oklab_to_rgb( ...alicorn_hex_to_oklab( $hex ) ) ),
		array( $one, $two )
	);
	return ( max( $light ) + 0.05 ) / ( min( $light ) + 0.05 );
}

/**
 * Write a color the way WordPress's --rgb variables expect it.
 *
 * @param string $hex Color as #rrggbb.
 * @return string Such as "222,30,126".
 */
function alicorn_rgb_list( $hex ) {
	return implode( ',', array_map( 'hexdec', str_split( substr( $hex, 1 ), 2 ) ) );
}

/**
 * Pick the admin colors: the first step of the primary color that's readable in each place.
 *
 * @return array<string, string> Empty if the palette has nothing that works.
 */
function alicorn_admin_colors() {
	$pairs = alicorn_color_pairs();
	$pick  = function ( $steps, $behind ) use ( $pairs ) {
		foreach ( $steps as $step ) {
			$color = $pairs[ "primary$step" ][0] ?? '';
			if ( preg_match( '/^#[0-9a-f]{6}$/i', $color ) && alicorn_contrast( $color, $behind ) >= 4.5 ) {
				return $color;
			}
		}
		return '';
	};

	$colors = array(
		// Behind white text in the menu.
		'fill'      => $pick( array( '', '-dark', '-darker', '-darkest' ), '#ffffff' ),
		// Links and buttons on the gray page.
		'accent'    => $pick( array( '', '-dark', '-darker', '-darkest' ), '#f0f0f0' ),
		'hover'     => $pick( array( '-darker', '-darkest' ), '#f0f0f0' ),
		'active'    => $pick( array( '-darkest', '-darker' ), '#f0f0f0' ),
		// Links on the dark menu and toolbar.
		'highlight' => $pick( array( '-light', '-lighter', '-lightest' ), '#303030' ),
	);
	return in_array( '', $colors, true ) ? array() : $colors;
}

/**
 * Use Default for people whose color scheme is gone, like one from a plugin that was removed.
 *
 * @param string|false $scheme The saved color scheme.
 * @return string|false
 */
function alicorn_missing_admin_scheme( $scheme ) {
	global $_wp_admin_css_colors;
	return $scheme && $_wp_admin_css_colors && ! isset( $_wp_admin_css_colors[ $scheme ] ) ? 'modern' : $scheme;
}
add_filter( 'get_user_option_admin_color', 'alicorn_missing_admin_scheme' );

/**
 * Load the colors in the admin and on the login page.
 */
function alicorn_enqueue_admin_colors() {
	$is_login = doing_action( 'login_enqueue_scripts' );
	$scheme   = get_user_option( 'admin_color' );
	$colors   = alicorn_admin_colors();
	if ( ! $colors || ( ! $is_login && $scheme && 'modern' !== $scheme ) ) {
		return;
	}

	$admin = alicorn_asset( 'admin' );
	wp_enqueue_style( 'alicorn-admin', get_template_directory_uri() . '/build/admin.css', array( $is_login ? 'login' : 'colors' ), $admin['version'] );
	$css = '--alicorn-admin-accent-rgb:' . alicorn_rgb_list( $colors['accent'] );
	foreach ( $colors as $name => $color ) {
		$css .= ";--alicorn-admin-$name:$color";
	}
	wp_add_inline_style( 'alicorn-admin', "body.admin-color-modern{{$css}}" );
}
add_action( 'admin_enqueue_scripts', 'alicorn_enqueue_admin_colors' );
add_action( 'customize_controls_enqueue_scripts', 'alicorn_enqueue_admin_colors' );
add_action( 'login_enqueue_scripts', 'alicorn_enqueue_admin_colors' );

/**
 * Give block outlines in the editor canvas the same accent. The canvas is its own document.
 */
function alicorn_enqueue_canvas_accent() {
	$colors = is_admin() ? alicorn_admin_colors() : array();
	if ( ! $colors ) {
		return;
	}
	wp_register_style( 'alicorn-canvas-accent', false, array(), '1' );
	wp_enqueue_style( 'alicorn-canvas-accent' );
	wp_add_inline_style(
		'alicorn-canvas-accent',
		"body.editor-styles-wrapper.admin-color-modern{--wp-admin-theme-color:{$colors['accent']};--wp-admin-theme-color--rgb:" . alicorn_rgb_list( $colors['accent'] ) . '}'
	);
}
add_action( 'enqueue_block_assets', 'alicorn_enqueue_canvas_accent' );

/**
 * Show the site's colors next to Default on the profile page.
 */
function alicorn_admin_color_swatches() {
	global $_wp_admin_css_colors;
	$colors = alicorn_admin_colors();
	if ( $colors && isset( $_wp_admin_css_colors['modern'] ) ) {
		$_wp_admin_css_colors['modern']->colors = array( '#1e1e1e', $colors['fill'], $colors['highlight'] );
	}
}
add_action( 'admin_init', 'alicorn_admin_color_swatches' );
