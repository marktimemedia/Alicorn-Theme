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

/**
 * Products come up one after another as they scroll into view.
 *
 * @param string $content Product list.
 * @return string
 */
function alicorn_reveal_products( $content ) {
	$html = new WP_HTML_Tag_Processor( $content );

	if ( $html->next_tag( 'ul' ) ) {
		$html->add_class( 'has-reveal-children-up' );
	}
	return $html->get_updated_html();
}
add_filter( 'render_block_woocommerce/product-template', 'alicorn_reveal_products' );
add_filter( 'woocommerce_product_loop_start', 'alicorn_reveal_products' );
