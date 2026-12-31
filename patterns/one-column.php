<?php
/**
 * Title: One column
 * Slug: alicorn/one-column
 * Categories: alicorn-layouts
 * Description: A heading, an opening line and text at a comfortable reading width.
 * Keywords: text, one column, content
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Text"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'A heading that says the point', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'Open with one or two sentences that give away the answer. Busy people may stop here.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Then explain. Keep paragraphs short, and put the most useful one first. This column stays narrow on purpose, because long lines are hard to follow.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Add images, lists or quotes wherever they help. They’ll line up with the text.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
