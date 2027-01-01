<?php
/**
 * Title: Mobile menu: drawer
 * Slug: alicorn/navigation-overlay-drawer
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Description: Slides in from the side. The page stays visible, and tapping it closes the menu.
 * Keywords: mobile menu, drawer, side
 */

?>
<!-- wp:group {"metadata":{"name":"Mobile Menu"},"className":"alicorn-overlay alicorn-overlay-drawer","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-overlay alicorn-overlay-drawer" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"fontSize":"emphasis"} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:alicorn/display-settings {"showLabel":true} /--></div>
<!-- /wp:group -->
