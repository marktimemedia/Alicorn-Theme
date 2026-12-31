<?php
/**
 * Title: Image and text, edge to edge
 * Slug: alicorn/halves
 * Categories: alicorn-sections
 * Description: Half image, half text, filling the whole width. Flip the sides from the toolbar.
 * Keywords: image, text, split, fifty fifty, full width
 * Viewport Width: 1400
 */

?>
<!-- wp:media-text {"align":"full","mediaType":"image","verticalAlignment":"center","imageFill":true,"className":"is-style-default","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"color":{}},"backgroundColor":"subtle"} -->
<div class="wp-block-media-text alignfull is-stacked-on-mobile is-vertically-aligned-center is-image-fill-element is-style-default has-subtle-background-color has-background" style="margin-top:0;margin-bottom:0"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-2.webp' ) ); ?>" alt="" style="object-position:50% 50%"/></figure><div class="wp-block-media-text__content"><!-- wp:group {"metadata":{"name":"Text"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'For growing teams', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'One place for all of it', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bring your bookings, news and donations together, so nobody has to copy things between three systems.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See how it works', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:media-text -->
