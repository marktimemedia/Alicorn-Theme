<?php
/**
 * Title: Story: large image with a caption
 * Slug: alicorn/story-image
 * Categories: alicorn-stories
 * Description: One image given plenty of room, with a caption that adds to it.
 * Keywords: story, image, photo, caption, feature
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Image"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide","style":{"border":{"radius":"var:preset|border-radius|large"}}} -->
<figure class="wp-block-image alignwide size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" alt="<?php esc_html_e( 'Describe what matters in this photo', 'alicorn' ); ?>" style="border-radius:var(--wp--preset--border-radius--large);aspect-ratio:16/9;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Volunteers at the lower bend, the morning after the second flood. Photo: Example Name', 'alicorn' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
