<?php
/**
 * Title: Hero: full-screen story opening
 * Slug: alicorn/hero-story
 * Categories: alicorn-heroes
 * Description: Fill the screen with a photo and a title, with a link that invites people to scroll.
 * Keywords: hero, banner, story, full screen, scroll, long read
 * Viewport Width: 1400
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>","dimRatio":60,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":90,"minHeightUnit":"vh","contentPosition":"bottom center","metadata":{"name":"Story opening"},"align":"full","className":"is-style-cover-photo","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center is-style-cover-photo" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);min-height:90vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"metadata":{"name":"Opening"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"48rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'A story in four parts', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'The town that fixed its own river', 'alicorn' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'It took eleven years, two floods and a lot of borrowed shovels.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"align":"wide"} -->
<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-button-arrow"} -->
<div class="wp-block-button is-style-button-arrow"><a class="wp-block-button__link wp-element-button" href="#story"><?php esc_html_e( 'Start reading', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
