<?php
/**
 * Title: Section opening: heading and text side by side
 * Slug: alicorn/lockup-split
 * Categories: alicorn-layouts
 * Description: A heading on the left and a longer explanation on the right.
 * Keywords: lockup, heading, intro, two columns, eyebrow
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Opening"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Our approach', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Slow thinking, quick making', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'We spend more time than most on the first week, because it makes every week after it easier.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'That means fewer meetings, fewer surprises and a site that still makes sense next year.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
