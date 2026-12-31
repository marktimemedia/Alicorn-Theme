<?php
/**
 * Title: Talk or workshop
 * Slug: alicorn/talk
 * Categories: alicorn-sections
 * Description: Slides or video, with the event, the date and links to more.
 * Keywords: talk, workshop, slides, video, event, speaking
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Talk"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|large"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" alt="<?php esc_html_e( 'First slide of the talk', 'alicorn' ); ?>" style="border-radius:var(--wp--preset--border-radius--large);aspect-ratio:16/9;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Swap this image for a video or your embedded slides.', 'alicorn' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php esc_html_e( 'Example Conference, November 2025', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Designing for tired people', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most of us use websites when we’re busy, distracted or worn out. This talk shows how to make them easier on everyone.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"intermediate"} -->
<h3 class="wp-block-heading has-intermediate-font-size"><?php esc_html_e( 'Links from the talk', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<a href="#">Slides (PDF)</a>', 'alicorn' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<a href="#">Transcript</a>', 'alicorn' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<a href="#">Further reading</a>', 'alicorn' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
