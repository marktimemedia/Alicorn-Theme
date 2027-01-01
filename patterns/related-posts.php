<?php
/**
 * Title: Keep reading
 * Slug: alicorn/related-posts
 * Categories: alicorn-posts
 * Description: Three recent posts for the end of an article.
 * Keywords: related, recent, posts, more, keep reading
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Keep reading"},"align":"full","className":"is-style-section-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-panel" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"align":"wide","fontSize":"large"} -->
<h2 class="wp-block-heading alignwide has-large-font-size"><?php esc_html_e( 'Keep reading', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"alicorn-query"} -->
<div class="wp-block-query alignwide alicorn-query"><!-- wp:post-template {"align":"wide","className":"has-reveal-children-up","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:group {"metadata":{"name":"Card"},"className":"alicorn-query__group alicorn-card","style":{"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-query__group alicorn-card" style="min-height:100%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:group {"metadata":{"name":"Text"},"className":"alicorn-query__body","layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-query__body"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"intermediate"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-terms {"term":"category","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":20} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
