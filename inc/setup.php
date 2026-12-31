<?php
/**
 * Theme supports.
 *
 * WordPress already turns on editor styles, featured images, title tags and
 * responsive embeds for block themes.
 *
 * @package alicorn
 */

/**
 * Only offer this theme's patterns, not WordPress's own.
 */
function alicorn_setup() {
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'alicorn_setup' );
