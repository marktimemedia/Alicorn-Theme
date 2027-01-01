<?php
/**
 * Title: Gallery
 * Slug: alicorn/gallery
 * Categories: alicorn-sections
 * Description: A grid of images that open larger when selected.
 * Keywords: gallery, images, photos, grid
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Gallery"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:gallery {"columns":3,"linkTo":"none","align":"wide","className":"has-reveal-children-up"} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped has-reveal-children-up"><!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-1.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 1', 'alicorn' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-2.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 2', 'alicorn' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-3.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 3', 'alicorn' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-3.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 4', 'alicorn' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-1.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 5', 'alicorn' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-2.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe photo 6', 'alicorn' ); ?>"/></figure>
<!-- /wp:image --></figure>
<!-- /wp:gallery --></div>
<!-- /wp:group -->
