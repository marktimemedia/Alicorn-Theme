<?php
/**
 * Title: Call to action on a photo
 * Slug: alicorn/call-to-action-image
 * Categories: alicorn-sections
 * Description: A heading and a button over a full-width photo.
 * Keywords: call to action, cta, photo, image, buttons
 * Viewport Width: 1400
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>","dimRatio":60,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":50,"minHeightUnit":"vh","metadata":{"name":"Call to action"},"align":"full","className":"is-style-cover-photo","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-style-cover-photo" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);min-height:50vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'Come and see for yourself', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"emphasis"} -->
<p class="has-text-align-center has-emphasis-font-size"><?php esc_html_e( 'Tours run every Thursday at ten. Bring good shoes.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-reverse"} -->
<div class="wp-block-button is-style-button-reverse"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Save a place', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
