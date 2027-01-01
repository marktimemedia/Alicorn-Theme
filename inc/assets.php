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

/**
 * Load the Alicorn preview choices, and the picker spacing that keeps each color on its own row.
 */
function alicorn_enqueue_editor_ui() {
	$editor = alicorn_asset( 'editor-ui' );
	wp_enqueue_script( 'alicorn-editor-ui', get_template_directory_uri() . '/build/editor-ui.js', $editor['dependencies'], $editor['version'], true );
	wp_add_inline_script(
		'alicorn-editor-ui',
		'window.alicornEditor=' . wp_json_encode(
			array(
				'hasDarkMode' => 'light dark' === wp_get_global_settings( array( 'custom', 'colorScheme' ) ),
				'motion'      => alicorn_motion_level(),
			)
		),
		'before'
	);

	// WordPress fits 6 swatches in a row. Each of our colors has 7 steps.
	wp_register_style( 'alicorn-editor-ui', false, array(), $editor['version'] );
	wp_enqueue_style( 'alicorn-editor-ui' );
	wp_add_inline_style( 'alicorn-editor-ui', '.components-circular-option-picker .components-circular-option-picker__swatches{column-gap:5px;row-gap:8px}' );
}
add_action( 'enqueue_block_editor_assets', 'alicorn_enqueue_editor_ui' );
