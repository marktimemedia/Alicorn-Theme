<?php
/**
 * Pattern categories, named for what someone wants to do. The patterns are in patterns/.
 *
 * @package alicorn
 */

/**
 * Register pattern categories.
 */
function alicorn_register_pattern_categories() {
	$categories = array(
		'alicorn-heroes'   => __( 'Heroes and page headers', 'alicorn' ),
		'alicorn-layouts'  => __( 'Layouts', 'alicorn' ),
		'alicorn-sections' => __( 'Sections', 'alicorn' ),
		'alicorn-stories'  => __( 'Stories', 'alicorn' ),
		'alicorn-posts'    => __( 'Posts and news', 'alicorn' ),
		'alicorn-pages'    => __( 'Whole pages', 'alicorn' ),
	);

	foreach ( $categories as $name => $label ) {
		register_block_pattern_category( $name, array( 'label' => $label ) );
	}
}
add_action( 'init', 'alicorn_register_pattern_categories' );

/**
 * Leave the current post out of lists of posts shown beside or below it.
 *
 * @param array $query Query arguments.
 * @return array
 */
function alicorn_exclude_current_post( $query ) {
	if ( is_singular() && empty( $query['post__in'] ) ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( get_queried_object_id() ) );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'alicorn_exclude_current_post' );
