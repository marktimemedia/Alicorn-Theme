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
		'core/navigation'  => array(
			'alicorn-megamenu' => __( 'Mega menu', 'alicorn' ),
			'section-menu'     => __( 'Section menu (vertical)', 'alicorn' ),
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
