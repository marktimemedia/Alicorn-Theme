<?php
/**
 * Title: Case study
 * Slug: alicorn/page-case-study
 * Categories: alicorn-pages
 * Description: A project from problem to result, with facts, images and a quote.
 * Keywords: case study, project, portfolio, work
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 */

?>
<!-- wp:pattern {"slug":"alicorn/page-header-large"} /-->

<!-- wp:pattern {"slug":"alicorn/case-facts"} /-->

<!-- wp:group {"metadata":{"name":"Challenge"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'The challenge', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'What was wrong, and who it was wrong for.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Keep it to a few sentences. Say what was at stake, and use a number if you have one.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"alicorn/story-image"} /-->

<!-- wp:group {"metadata":{"name":"Approach"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'What we did', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Describe the decisions, not every task. What did you learn, and what did you change because of it?', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Talked to twelve people who use the service', 'alicorn' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cut ninety pages to twenty', 'alicorn' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Rewrote every form', 'alicorn' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"alicorn/gallery"} /-->

<!-- wp:pattern {"slug":"alicorn/numbers"} /-->

<!-- wp:pattern {"slug":"alicorn/quote-band"} /-->

<!-- wp:pattern {"slug":"alicorn/call-to-action"} /-->
