<?php
/**
 * Title: Testimonials
 * Slug: alicorn/testimonials
 * Categories: alicorn-sections
 * Description: Three short quotes with star ratings. For one large quote, use “Quote on a gradient”.
 * Keywords: testimonials, quotes, reviews, stars, ratings
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Testimonials"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"Heading"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"42rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'What people say', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Quotes"},"align":"wide","className":"has-reveal-children-up","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide has-reveal-children-up"><!-- wp:group {"metadata":{"name":"Testimonial"},"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:paragraph {"textColor":"primary-dark"} -->
<p class="has-primary-dark-color has-text-color"><?php echo wp_kses_post( __( '<span aria-hidden="true">★★★★★</span><span class="screen-reader-text">5 out of 5 stars</span>', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-plain"} -->
<blockquote class="wp-block-quote is-style-plain"><!-- wp:paragraph -->
<p><?php esc_html_e( '“Clear from the first email to the last invoice.”', 'alicorn' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Priya, clinic manager', 'alicorn' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Testimonial"},"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:paragraph {"textColor":"primary-dark"} -->
<p class="has-primary-dark-color has-text-color"><?php echo wp_kses_post( __( '<span aria-hidden="true">★★★★★</span><span class="screen-reader-text">5 out of 5 stars</span>', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-plain"} -->
<blockquote class="wp-block-quote is-style-plain"><!-- wp:paragraph -->
<p><?php esc_html_e( '“Our members use the site now. They used to phone us.”', 'alicorn' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Tom, club secretary', 'alicorn' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Testimonial"},"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:paragraph {"textColor":"primary-dark"} -->
<p class="has-primary-dark-color has-text-color"><?php echo wp_kses_post( __( '<span aria-hidden="true">★★★★★</span><span class="screen-reader-text">5 out of 5 stars</span>', 'alicorn' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote {"className":"is-style-plain"} -->
<blockquote class="wp-block-quote is-style-plain"><!-- wp:paragraph -->
<p><?php esc_html_e( '“It’s the first redesign nobody here complained about.”', 'alicorn' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Ana, head of communications', 'alicorn' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
