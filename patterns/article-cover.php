<?php
/**
 * Title: Article header: title on the featured image
 * Slug: alicorn/article-cover
 * Categories: alicorn-posts
 * Description: The post’s title over its featured image, with a dark gradient so it stays readable. Without an image it’s a solid band.
 * Keywords: article, header, title, cover, featured image, gradient
 * Viewport Width: 1400
 */

?>
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":100,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":60,"gradient":"dark-fade","minHeightUnit":"vh","contentPosition":"bottom center","metadata":{"name":"Article header"},"align":"full","className":"is-style-cover-photo","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center is-style-cover-photo" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40);min-height:60vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient has-dark-fade-gradient-background" style="background-color:#000000"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"level":1,"align":"wide","fontSize":"xx-large"} /--></div></div>
<!-- /wp:cover -->
