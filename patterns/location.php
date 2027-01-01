<?php
/**
 * Title: Location and hours
 * Slug: alicorn/location
 * Categories: alicorn-sections
 * Description: Address, opening hours and phone number beside a map or photo.
 * Keywords: location, address, hours, phone, map, visit
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Location"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:media-text {"align":"wide","mediaPosition":"right","mediaType":"image","verticalAlignment":"center","imageFill":false} -->
<div class="wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile is-vertically-aligned-center"><div class="wp-block-media-text__content"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Visit us', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '12 Example Street<br>Springfield, ST 01234', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<a href="tel:+15555550100">555-555-0100</a><br><a href="mailto:hello@example.com">hello@example.com</a>', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-alicorn-table-borderless"} -->
<figure class="wp-block-table is-style-alicorn-table-borderless"><table><thead><tr><th><?php esc_html_e( 'Day', 'alicorn' ); ?></th><th><?php esc_html_e( 'Open', 'alicorn' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Monday to Thursday', 'alicorn' ); ?></td><td><?php esc_html_e( '9 am to 6 pm', 'alicorn' ); ?></td></tr><tr><td><?php esc_html_e( 'Friday', 'alicorn' ); ?></td><td><?php esc_html_e( '9 am to 4 pm', 'alicorn' ); ?></td></tr><tr><td><?php esc_html_e( 'Weekend', 'alicorn' ); ?></td><td><?php esc_html_e( 'Closed', 'alicorn' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-arrow"} -->
<div class="wp-block-button is-style-button-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get directions', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-3.webp' ) ); ?>" alt=""/></figure></div>
<!-- /wp:media-text --></div>
<!-- /wp:group -->
