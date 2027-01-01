<?php
/**
 * Title: Portfolio grid
 * Slug: alicorn/portfolio
 * Categories: alicorn-posts
 * Description: Projects as large image cards, with links to each type above. Choose your project post type and its categories in the block settings.
 * Keywords: portfolio, projects, work, grid, filter, case studies
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Portfolio"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"},"anchor":"work"} -->
<div class="wp-block-group alignfull" id="work" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"Heading"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"42rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Selected work', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"metadata":{"name":"Project types"},"align":"wide","className":"alicorn-filters"} -->
<div class="wp-block-terms-query alignwide alicorn-filters"><!-- wp:term-template {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query -->

<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"alicorn-lead"} -->
<div class="wp-block-query alignwide alicorn-lead"><!-- wp:post-template {"align":"wide","className":"has-reveal-children-up","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<!-- wp:group {"metadata":{"name":"Project"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->

<!-- wp:post-terms {"term":"category","fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No projects yet.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
