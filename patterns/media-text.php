<?php
/**
 * Title: Image beside text
 * Slug: alicorn/media-text
 * Categories: alicorn-layouts
 * Description: An image on one side and text on the other. Flip the sides from the block toolbar.
 * Keywords: image, media, text, fifty fifty, feature
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Image and text"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:media-text {"align":"wide","mediaType":"image","verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile is-vertically-aligned-center"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-1.webp' ) ); ?>" alt=""/></figure><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Show it, then explain it', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose an image that adds something the words can’t. If it’s only decoration, leave the alternative text empty.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-arrow"} -->
<div class="wp-block-button is-style-button-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See how it’s made', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
