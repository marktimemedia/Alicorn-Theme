<?php
/**
 * Title: Topic tiles
 * Slug: alicorn/topic-tiles
 * Categories: alicorn-posts
 * Description: A tile for each category, each in its own palette color.
 * Keywords: topics, categories, tiles, browse, terms
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Topics"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"Heading"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"42rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Browse by topic', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":6,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"wide","className":"alicorn-topics"} -->
<div class="wp-block-terms-query alignwide alicorn-topics"><!-- wp:term-template {"className":"has-reveal-children-up","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:term-name {"level":3,"isLink":true,"fontSize":"medium"} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->
