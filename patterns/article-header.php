<?php
/**
 * Title: Article header
 * Slug: alicorn/article-header
 * Categories: alicorn-posts
 * Description: Topic, title, author, date and reading time, filled in from the post.
 * Keywords: article, header, title, author, date, reading time
 * Viewport Width: 900
 */

?>
<!-- wp:group {"metadata":{"name":"Article header"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|20"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:post-terms {"term":"category","className":"alicorn-topic","fontSize":"small"} /-->

<!-- wp:post-title {"level":1} /-->

<!-- wp:group {"metadata":{"name":"Details"},"className":"post-meta","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group post-meta"><!-- wp:avatar {"size":40,"style":{"border":{"radius":"50%"}}} /-->

<!-- wp:post-author-name {"isLink":true,"fontSize":"small"} /-->

<!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false,"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
