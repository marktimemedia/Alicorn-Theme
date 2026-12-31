<?php
/**
 * Title: Series banner
 * Slug: alicorn/series-banner
 * Categories: alicorn-posts
 * Description: Tells readers which part of a series they’re on, with a link to the rest.
 * Keywords: series, part, banner, collection, topic
 * Viewport Width: 760
 */

?>
<!-- wp:group {"metadata":{"name":"Series"},"className":"is-style-section-brand-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|05"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-brand-panel" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Part 2 of 4', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'This post is part of <a href="#">Working for yourself</a>, a series about the first two years.', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
