<?php
/**
 * Title: Footer: columns
 * Slug: alicorn/footer-columns
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Site name, menu and social links side by side.
 * Keywords: footer, columns, menu, social
 */

?>
<!-- wp:group {"metadata":{"name":"Site Footer"},"align":"full","className":"site-footer is-style-section-bold","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-footer is-style-section-bold"><!-- wp:columns {"align":"wide"} -->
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
