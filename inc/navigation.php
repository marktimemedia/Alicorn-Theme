<?php
/**
 * Submenus that open and close in WordPress's own mobile menu.
 *
 * @package alicorn
 */

/**
 * Since WordPress 7.2, core reports every submenu as open while its default mobile
 * menu is open, so the arrows do nothing. Its hasCustomOverlay flag turns that off.
 * Delete this once core's own arrows work.
 *
 * @param string $content Rendered navigation block.
 * @return string
 */
function alicorn_collapse_mobile_submenus( $content ) {
	$tags = new WP_HTML_Tag_Processor( $content );

	if (
		! $tags->next_tag( array( 'class_name' => 'wp-block-navigation__responsive-container' ) )
		|| $tags->has_class( 'disable-default-overlay' )
		|| null === $tags->get_attribute( 'data-wp-watch' )
	) {
		return $content;
	}

	$tags->set_attribute( 'data-wp-context', '{"hasCustomOverlay":true}' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/navigation', 'alicorn_collapse_mobile_submenus' );

/**
 * Keep keyboard focus right as submenus open and close, in any mobile menu.
 *
 * @param string $content Rendered navigation block.
 * @return string
 */
function alicorn_load_mobile_menu_script( $content ) {
	if ( str_contains( $content, 'wp-block-navigation__responsive-container' ) ) {
		$script = alicorn_asset( 'navigation-overlay' );
		wp_enqueue_script( 'alicorn-navigation-overlay', get_template_directory_uri() . '/build/navigation-overlay.js', $script['dependencies'], $script['version'], array( 'strategy' => 'defer' ) );
	}
	return $content;
}
add_filter( 'render_block_core/navigation', 'alicorn_load_mobile_menu_script' );
