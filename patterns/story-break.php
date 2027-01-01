<?php
/**
 * Title: Story: full-width photo with a line
 * Slug: alicorn/story-break
 * Categories: alicorn-stories
 * Description: A pause between chapters: a photo edge to edge, with one sentence.
 * Keywords: story, break, pause, photo, full width
 * Viewport Width: 1400
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>","dimRatio":60,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":70,"minHeightUnit":"vh","metadata":{"name":"Photo break"},"align":"full","className":"is-style-cover-photo","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"48rem"}} -->
<div class="wp-block-cover alignfull is-style-cover-photo" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);min-height:70vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"x-large"} -->
<p class="has-text-align-center has-x-large-font-size"><?php esc_html_e( '“You could hear it from the church. Like a train that never arrived.”', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
