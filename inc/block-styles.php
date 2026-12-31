<?php
/**
 * Block styles offered in the editor. Their CSS is in assets/sass/blocks/ and assets/sass/post/.
 *
 * @package alicorn
 */

/**
 * Register block styles.
 */
function alicorn_register_block_styles() {
	$styles = array(
		'core/button'      => array(
			'button-secondary' => __( 'Secondary', 'alicorn' ),
			'button-reverse'   => __( 'Reverse', 'alicorn' ),
		),
		'core/navigation'  => array(
			'alicorn-megamenu' => __( 'Megamenu', 'alicorn' ),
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
