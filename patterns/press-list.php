<?php
/**
 * Title: Press, podcasts and talks
 * Slug: alicorn/press-list
 * Categories: alicorn-sections
 * Description: A list of places you’ve appeared, newest first.
 * Keywords: press, podcast, talks, media, interviews, list
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Press"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"Heading"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"42rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Elsewhere', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"align":"wide","className":"is-style-alicorn-table-borderless"} -->
<figure class="wp-block-table alignwide is-style-alicorn-table-borderless"><table><thead><tr><th><?php esc_html_e( 'Date', 'alicorn' ); ?></th><th><?php esc_html_e( 'What', 'alicorn' ); ?></th><th><?php esc_html_e( 'Where', 'alicorn' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Mar 2026', 'alicorn' ); ?></td><td><?php echo wp_kses_post( __( '<a href="#">Why small teams need fewer pages</a>', 'alicorn' ) ); ?></td><td><?php esc_html_e( 'The Example Podcast', 'alicorn' ); ?></td></tr><tr><td><?php esc_html_e( 'Nov 2025', 'alicorn' ); ?></td><td><?php echo wp_kses_post( __( '<a href="#">Designing for tired people</a>', 'alicorn' ) ); ?></td><td><?php esc_html_e( 'Example Conference', 'alicorn' ); ?></td></tr><tr><td><?php esc_html_e( 'Jun 2025', 'alicorn' ); ?></td><td><?php echo wp_kses_post( __( '<a href="#">Ten years of working for yourself</a>', 'alicorn' ) ); ?></td><td><?php esc_html_e( 'Example Magazine', 'alicorn' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
