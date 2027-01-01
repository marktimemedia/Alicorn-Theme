<?php
/**
 * Title: Page not found
 * Slug: alicorn/not-found
 * Categories: alicorn-posts
 * Description: What people see when a page doesn’t exist: a search box and recent posts.
 * Keywords: 404, not found, error, search
 * Inserter: no
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Not found"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"40rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'We can’t find that page', 'alicorn' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'It may have moved, or the link may be old. Try a search.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>"} /-->

<!-- wp:paragraph -->
<p>
<?php
/* translators: %s: Home page address. */
echo wp_kses_post( sprintf( __( 'Or start again from the <a href="%s">home page</a>.', 'alicorn' ), esc_url( home_url( '/' ) ) ) );
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"alicorn/related-posts"} /-->
