<?php
/**
 * Gravity Forms and WooCommerce, only on sites that use them.
 *
 * @package alicorn
 */

/**
 * Match plugin forms and messages to the theme, only on sites that use those plugins.
 */
function alicorn_enqueue_plugin_styles() {
	$plugins = array(
		'gravity-forms' => class_exists( 'GFForms' ),
		'woocommerce'   => class_exists( 'WooCommerce' ),
	);

	foreach ( array_keys( array_filter( $plugins ) ) as $name ) {
		$asset = alicorn_asset( $name );
		wp_enqueue_style( "alicorn-$name", get_template_directory_uri() . "/build/$name.css", array(), $asset['version'] );
	}
}
add_action( 'enqueue_block_assets', 'alicorn_enqueue_plugin_styles' );

/**
 * Mark forms with colors chosen in the block, so the theme leaves those colors alone.
 *
 * @param string $content Rendered form block.
 * @param array  $block   The block.
 * @return string
 */
function alicorn_mark_forms_with_own_colors( $content, $block ) {
	foreach ( $block['attrs'] as $name => $value ) {
		if ( str_ends_with( $name, 'Color' ) && $value ) {
			return "<div class=\"has-own-form-colors\">$content</div>";
		}
	}
	return $content;
}
add_filter( 'render_block_gravityforms/form', 'alicorn_mark_forms_with_own_colors', 10, 2 );
