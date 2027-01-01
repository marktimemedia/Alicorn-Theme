<?php
/**
 * Title: Hero: person on a texture with a card
 * Slug: alicorn/hero-cutout
 * Categories: alicorn-heroes
 * Description: A cut-out photo of a person standing on the edge of the section, beside a card of text. Use a photo with the background removed.
 * Keywords: hero, banner, portrait, person, personal, cutout
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","className":"alicorn-cutout","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"gradient":"primary-tertiary-light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull alicorn-cutout has-primary-tertiary-light-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:50%"><!-- wp:group {"metadata":{"name":"Card"},"className":"is-style-card alicorn-cutout__card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card alicorn-cutout__card"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Hello, I’m Sam', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'I make hard things friendly', 'alicorn' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'Designer, speaker and writer. I help small teams explain what they do and enjoy doing it.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Work with me', 'alicorn' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#blog"><?php esc_html_e( 'Read the blog', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"alicorn-cutout__figure","style":{}} -->
<figure class="wp-block-image size-full alicorn-cutout__figure"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-figure.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
