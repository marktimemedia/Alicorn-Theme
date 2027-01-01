<?php
/**
 * Title: Archive: list
 * Slug: alicorn/archive-list
 * Categories: alicorn-posts
 * Description: For archive templates: posts in one column, with page numbers.
 * Keywords: archive, blog, posts, list, search, template
 * Block Types: core/query
 * Post Types: wp_template
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Archive"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"52rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:query {"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"alicorn-query"} -->
<div class="wp-block-query alicorn-query"><!-- wp:post-template {"className":"has-reveal-children-up","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<!-- wp:group {"metadata":{"name":"Post"},"className":"alicorn-query__group alicorn-list","layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-query__group alicorn-list"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","sizeSlug":"medium"} /-->

<!-- wp:group {"metadata":{"name":"Text"},"className":"alicorn-query__body","layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-query__body"><!-- wp:post-title {"isLink":true,"fontSize":"medium"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-terms {"term":"category","fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":30} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing here yet. Try a search, or pick another topic.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
