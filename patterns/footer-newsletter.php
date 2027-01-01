<?php
/**
 * Title: Footer: large with newsletter
 * Slug: alicorn/footer-newsletter
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A newsletter invitation above the footer columns.
 * Keywords: footer, newsletter, sign up
 */

?>
<!-- wp:group {"metadata":{"name":"Site Footer"},"align":"full","className":"site-footer is-style-section-bold","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-footer is-style-section-bold"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"60%","metadata":{"name":"Invitation"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'One good email a month', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Say what people get and how often. Then swap the button for your newsletter plugin’s form.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%","metadata":{"name":"Sign up"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-reverse"} -->
<div class="wp-block-button is-style-button-reverse"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Join the newsletter', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity alignwide"/>
<!-- /wp:separator -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"metadata":{"name":"Brand"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:site-title {"level":0,"fontSize":"medium"} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"Menu"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"intermediate"} -->
<h2 class="wp-block-heading has-intermediate-font-size"><?php esc_html_e( 'Explore', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"submenuVisibility":"always","overlayMenu":"never","className":"is-style-top-level","ariaLabel":"<?php esc_attr_e( 'Footer', 'alicorn' ); ?>","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"metadata":{"name":"Social"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-column"><!-- wp:heading {"fontSize":"intermediate"} -->
<h2 class="wp-block-heading has-intermediate-font-size"><?php esc_html_e( 'Follow along', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:social-links {"iconColor":"background","iconColorValue":"#fefefe","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"bluesky"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"Site Footer Legal"},"align":"wide","layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"alicorn/copyright"}}},"fontSize":"small"} -->
<p class="has-small-font-size">© Site name</p>
<!-- /wp:paragraph -->

<!-- wp:alicorn/display-settings {"showLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
