<?php
/**
 * Loads the built CSS and JavaScript.
 *
 * @package alicorn
 */

/**
 * Get a built file's dependencies and version. The version only changes when the file does.
 *
 * @param string $name File name in build/, without the extension.
 * @return array{dependencies: string[], version: string|false}
 */
function alicorn_asset( $name ) {
	$file = get_template_directory() . "/build/$name.asset.php";

	return file_exists( $file ) ? require $file : array(
		'dependencies' => array(),
		'version'      => false,
	);
}

/**
 * Load styles and scripts on the site.
 */
function alicorn_enqueue_assets() {
	$styles = alicorn_asset( 'styles' );
	wp_enqueue_style( 'alicorn-styles', get_template_directory_uri() . '/build/styles.css', array(), $styles['version'] );
	wp_style_add_data( 'alicorn-styles', 'rtl', 'replace' );

	$theme = alicorn_asset( 'theme' );
	wp_enqueue_script(
		'alicorn-theme',
		get_template_directory_uri() . '/build/theme.js',
		$theme['dependencies'],
		$theme['version'],
		array( 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'alicorn_enqueue_assets' );

/**
 * Load the same styles in the editor, plus the few that only help with editing.
 */
function alicorn_editor_styles() {
	add_editor_style( array( 'build/styles.css', 'build/editor.css' ) );
}
add_action( 'after_setup_theme', 'alicorn_editor_styles' );
