<?php
/**
 * Title: Announcement bar
 * Slug: alicorn/announcement
 * Categories: alicorn-sections
 * Description: One line of news at the top of a page. Keep it short, with one link.
 * Keywords: announcement, notice, banner, news, alert
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Announcement"},"align":"full","className":"is-style-section-bold","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-bold" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo wp_kses_post( __( 'We’re closed from December 24 to January 2. <a href="#">See holiday hours</a>', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
