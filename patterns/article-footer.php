<?php
/**
 * Title: Article ending
 * Slug: alicorn/article-footer
 * Categories: alicorn-posts
 * Description: Tags, a card about the author, and links to the posts before and after.
 * Keywords: article, author, bio, tags, previous, next
 * Viewport Width: 900
 */

?>
<!-- wp:group {"metadata":{"name":"Article ending"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:post-terms {"term":"post_tag","prefix":"<?php esc_attr_e( 'Tags: ', 'alicorn' ); ?>","fontSize":"small"} /-->

<!-- wp:group {"metadata":{"name":"Author"},"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"metadata":{"name":"Author"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":80,"style":{"border":{"radius":"50%"}}} /-->

<!-- wp:group {"metadata":{"name":"Bio"},"style":{"layout":{"selfStretch":"fill","flexSize":null},"spacing":{"blockGap":"var:preset|spacing|05"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-author-name {"isLink":true,"fontSize":"intermediate"} /-->

<!-- wp:post-author-biography /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"More posts"},"className":"alicorn-prev-next","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alicorn-prev-next"><!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( 'Previous post: ', 'alicorn' ); ?>","showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next post: ', 'alicorn' ); ?>","showTitle":true,"linkLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
