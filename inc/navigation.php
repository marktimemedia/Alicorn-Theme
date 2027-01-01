<?php
/**
 * Menus: submenus on click, the mobile menu, and the mega menu.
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

/**
 * Submenus open on click unless a menu says otherwise. assets/js/editor/index.js does the same for the editor.
 * Submenus also need to know their menu's style, for alicorn_open_submenus().
 *
 * @param array $metadata Block metadata.
 * @return array
 */
function alicorn_navigation_metadata( $metadata ) {
	$name = $metadata['name'] ?? '';

	if ( 'core/navigation' === $name && isset( $metadata['attributes']['submenuVisibility'] ) ) {
		$metadata['attributes']['submenuVisibility']['default'] = 'click';
		$metadata['providesContext']['className']               = 'className';
	}
	if ( in_array( $name, array( 'core/navigation-submenu', 'core/page-list' ), true ) ) {
		$metadata['usesContext'][] = 'className';
	}
	return $metadata;
}
add_filter( 'block_type_metadata', 'alicorn_navigation_metadata' );

/**
 * Two menu styles have nothing to open, so their parent items shouldn't be buttons. In a mega
 * menu, submenus inside the panel are columns. In a top level only menu, submenus are hidden.
 *
 * @param array         $context      Block context.
 * @param array         $parsed_block Block being rendered.
 * @param WP_Block|null $parent_block Block it's in.
 * @return array
 */
function alicorn_open_submenus( $context, $parsed_block, $parent_block ) {
	$name  = $parsed_block['blockName'];
	$style = $context['className'] ?? '';

	$is_column    = 'core/navigation-submenu' === $name
		&& 'core/navigation-submenu' === ( $parent_block->name ?? '' )
		&& str_contains( $style, 'is-style-alicorn-megamenu' );
	$is_top_level = in_array( $name, array( 'core/navigation-submenu', 'core/page-list' ), true )
		&& str_contains( $style, 'is-style-top-level' );

	if ( $is_column || $is_top_level ) {
		$context['submenuVisibility'] = 'always';
	}
	return $context;
}
add_filter( 'render_block_context', 'alicorn_open_submenus', 10, 3 );
