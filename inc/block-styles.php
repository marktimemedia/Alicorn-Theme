<?php
/**
 * Block styles that need their own CSS, in assets/sass/. The rest are in styles/.
 *
 * @package alicorn
 */

/**
 * Register block styles.
 */
function alicorn_register_block_styles() {
	$styles = array(
		'core/group'       => array(
			'swipe' => __( 'Swipe sideways (use on a Row)', 'alicorn' ),
		),
		'core/list'        => array(
			'check' => __( 'Check marks', 'alicorn' ),
		),
		'core/navigation'  => array(
			'alicorn-megamenu' => __( 'Mega menu', 'alicorn' ),
			'section-menu'     => __( 'Section menu (vertical)', 'alicorn' ),
			'top-level'        => __( 'Top level only', 'alicorn' ),
		),
		'core/post-author' => array(
			'post-author-icon' => __( 'With icon', 'alicorn' ),
		),
		'core/post-date'   => array(
			'post-date-icon' => __( 'With icon', 'alicorn' ),
		),
		'core/post-terms'  => array(
			'post-category-icon' => __( 'Category icon', 'alicorn' ),
			'post-tag-icon'      => __( 'Tag icon', 'alicorn' ),
		),
		'core/search'      => array(
			'small-search' => __( 'Small', 'alicorn' ),
		),
		'core/table'       => array(
			'alicorn-table-borderless' => __( 'Lines only', 'alicorn' ),
			'alicorn-table-invisible'  => __( 'No borders', 'alicorn' ),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'alicorn_register_block_styles' );

/**
 * Let people scroll a swipe row with the keyboard, in every browser.
 *
 * @param string $content Block HTML.
 * @param array  $block   Block data.
 * @return string
 */
function alicorn_swipe_row( $content, $block ) {
	if ( ! preg_match( '/\bis-style-swipe\b/', $block['attrs']['className'] ?? '' ) ) {
		return $content;
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag() ) {
		$tags->set_attribute( 'tabindex', '0' );
		$tags->set_attribute( 'role', 'region' );
		$tags->set_attribute( 'aria-label', $block['attrs']['metadata']['name'] ?? __( 'Scrolls sideways', 'alicorn' ) );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'alicorn_swipe_row', 10, 2 );
