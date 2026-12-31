<?php
/**
 * Title: Note, update or correction
 * Slug: alicorn/note
 * Categories: alicorn-posts
 * Description: A highlighted note inside an article. Start with the date if it’s a correction.
 * Keywords: note, update, correction, aside, info, callout
 * Viewport Width: 760
 */

?>
<!-- wp:group {"metadata":{"name":"Note"},"className":"is-style-note","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-note"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Updated March 4, 2026:</strong> an earlier version of this post gave the wrong opening hours.', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
