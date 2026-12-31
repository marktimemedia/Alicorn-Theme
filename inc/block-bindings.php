<?php
/**
 * Values that WordPress fills in on a normal paragraph.
 *
 * @package alicorn
 */

/**
 * The copyright line, so the year is never out of date.
 */
function alicorn_register_block_bindings() {
	register_block_bindings_source(
		'alicorn/copyright',
		array(
			'label'              => __( 'Copyright line', 'alicorn' ),
			'get_value_callback' => function () {
				/* translators: 1: year, 2: site name. */
				return esc_html( sprintf( __( '© %1$s %2$s', 'alicorn' ), wp_date( 'Y' ), get_bloginfo( 'name' ) ) );
			},
		)
	);
}
add_action( 'init', 'alicorn_register_block_bindings' );
