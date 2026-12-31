<?php
/**
 * Title: Article sidebar
 * Slug: alicorn/article-sidebar
 * Categories: alicorn-posts
 * Description: About the author and recent posts, beside an article.
 * Keywords: sidebar, author, recent posts, article
 * Viewport Width: 420
 */

?>
<!-- wp:group {"metadata":{"name":"Sticky"},"style":{"position":{"type":"sticky","top":"0px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Author"},"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":56,"style":{"border":{"radius":"50%"}}} /-->

<!-- wp:post-author-name {"isLink":true,"fontSize":"intermediate"} /--></div>
<!-- /wp:group -->

<!-- wp:post-author-biography {"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"intermediate"} -->
<h2 class="wp-block-heading has-intermediate-font-size"><?php esc_html_e( 'Recent posts', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"small"} /-->

<!-- wp:post-date {"fontSize":"x-small"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
