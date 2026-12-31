<?php
/**
 * Pattern categories. The patterns themselves are in patterns/.
 *
 * @package alicorn
 */

/**
 * Register pattern categories.
 */
function alicorn_register_pattern_categories() {
	register_block_pattern_category( 'utilities', array( 'label' => __( 'Utilities', 'alicorn' ) ) );
}
add_action( 'init', 'alicorn_register_pattern_categories' );
