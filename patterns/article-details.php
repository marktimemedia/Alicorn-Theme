<?php
/**
 * Title: Article details
 * Slug: alicorn/article-details
 * Categories: alicorn-posts
 * Description: Author, date, reading time, topics and summary, beside an article. Stays in view while people read. The summary only shows if you write an excerpt.
 * Keywords: sidebar, details, author, date, excerpt, summary, article, sticky
 * Viewport Width: 420
 */

?>
<!-- wp:group {"metadata":{"name":"Sticky"},"style":{"position":{"type":"sticky","top":"0px"},"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"Author"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":48,"style":{"border":{"radius":"50%"}}} /-->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Date"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-date {"className":"is-style-post-date-icon","fontSize":"small"} /-->

<!-- wp:post-time-to-read {"displayAsRange":false,"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:post-terms {"term":"category","className":"is-style-post-category-icon","fontSize":"small"} /-->

<!-- wp:post-terms {"term":"post_tag","className":"is-style-post-tag-icon","fontSize":"small"} /-->

<!-- wp:post-excerpt {"className":"alicorn-summary","fontSize":"intermediate"} /--></div>
<!-- /wp:group -->
