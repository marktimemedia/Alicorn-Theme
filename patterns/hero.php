<?php
/**
 * Title: Hero: photo with text on a panel
 * Slug: alicorn/hero
 * Categories: alicorn-heroes
 * Description: Open a page with a photo, a heading and two buttons. The panel keeps the text readable on any photo.
 * Keywords: hero, banner, photo, image, landing
 * Viewport Width: 1400
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>","dimRatio":0,"minHeight":70,"minHeightUnit":"vh","contentPosition":"bottom center","metadata":{"name":"Hero"},"align":"full","className":"alicorn-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-center alicorn-hero" style="margin-top:0;margin-bottom:0;min-height:70vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:group {"metadata":{"name":"Panel"},"className":"alicorn-hero__callout","layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-hero__callout"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Good work, made simple to use', 'alicorn' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'Two sentences are plenty here. Say who you help and what changes for them.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-reverse"} -->
<div class="wp-block-button is-style-button-reverse"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project', 'alicorn' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-button-outline-reverse"} -->
<div class="wp-block-button is-style-button-outline-reverse"><a class="wp-block-button__link wp-element-button" href="#work"><?php esc_html_e( 'See our work', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->
