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

/**
 * Show an article's summary only when someone wrote one. Core repeats the opening lines.
 *
 * @param string   $content  Block HTML.
 * @param array    $block    Block data.
 * @param WP_Block $instance Block instance.
 * @return string
 */
function alicorn_written_summary( $content, $block, $instance ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'alicorn-summary' ) ) {
		return $content;
	}
	return has_excerpt( $instance->context['postId'] ?? 0 ) ? $content : '';
}
add_filter( 'render_block_core/post-excerpt', 'alicorn_written_summary', 10, 3 );
