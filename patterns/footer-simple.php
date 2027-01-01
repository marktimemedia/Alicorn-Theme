<?php
/**
 * Title: Footer: one line
 * Slug: alicorn/footer-simple
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Copyright, a short menu and display settings. For small sites and landing pages.
 * Keywords: footer, simple, legal
 */

?>
<!-- wp:group {"metadata":{"name":"Site Footer"},"align":"full","className":"site-footer is-style-section-bold","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-footer is-style-section-bold" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"alicorn/copyright"}}},"fontSize":"small"} -->
<p class="has-small-font-size">© Site name</p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"submenuVisibility":"always","overlayMenu":"never","className":"is-style-top-level","ariaLabel":"<?php esc_attr_e( 'Footer', 'alicorn' ); ?>","layout":{"type":"flex"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Privacy', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Accessibility', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:alicorn/display-settings {"showLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
