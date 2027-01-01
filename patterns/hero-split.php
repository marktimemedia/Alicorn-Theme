<?php
/**
 * Title: Hero: text and image
 * Slug: alicorn/hero-split
 * Categories: alicorn-heroes
 * Description: Big heading with an underlined phrase, two buttons and an image
 */

?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","className":"alicorn-hero-split","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"gradient":"primary-tertiary-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull alicorn-hero-split has-primary-tertiary-light-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:heading {"level": 1, "fontSize": "display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo wp_kses_post( __( 'Websites with a point of view, <em>built to last</em>', 'alicorn' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize": "emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'We design and build sites for small teams with big ideas. Clear words, quick pages, and room for some personality.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project', 'alicorn' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className": "is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#process"><?php esc_html_e( 'See how it works', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"color":{"duotone":"var:preset|duotone|tertiary-primary"}}} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-tall.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
