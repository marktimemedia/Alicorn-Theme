<?php
/**
 * Appearance, contrast and motion: the visitor's device decides, unless they choose here.
 *
 * @package alicorn
 */

/**
 * Apply saved choices before the page paints, so dark pages don't flash white.
 */
function alicorn_print_visitor_settings() {
	$level  = alicorn_motion_level();
	$scheme = wp_get_global_settings( array( 'custom', 'colorScheme' ) );
	wp_print_inline_script_tag(
		"(function(r){var s={};try{s=JSON.parse(localStorage.getItem('alicorn-display'))||{}}catch(e){}"
		. "var q=matchMedia('(prefers-reduced-motion: reduce)'),d=r.dataset;"
		. 'window.alicornDisplay=function(n){if(n)s=n;'
		// A saved choice doesn't apply on a site that's always light or always dark.
		. ( 'light dark' === $scheme ? 's.appearance?d.appearance=s.appearance:delete d.appearance;' : '' )
		. 's.contrast?d.contrast=s.contrast:delete d.contrast;'
		. ( 'none' === $level ? "d.motion='reduced';" : "d.motion=s.motion||(q.matches?'reduced':'full');" )
		. ( 'all' === $level ? '' : "d.entrances='off';" )
		. 'return s};'
		. "q.addEventListener('change',function(){window.alicornDisplay()});window.alicornDisplay()})(document.documentElement)",
		array( 'id' => 'alicorn-visitor-settings' )
	);
}
add_action( 'wp_head', 'alicorn_print_visitor_settings', 0 );

/**
 * Register the Display settings block.
 */
function alicorn_register_display_settings() {
	$script = alicorn_asset( 'display-settings' );
	wp_register_script( 'alicorn-display-settings', get_template_directory_uri() . '/build/display-settings.js', $script['dependencies'], $script['version'], array( 'strategy' => 'defer' ) );
	register_block_type( get_template_directory() . '/blocks/display-settings' );
}
add_action( 'init', 'alicorn_register_display_settings' );
