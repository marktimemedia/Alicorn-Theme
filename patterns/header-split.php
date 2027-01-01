<?php
/**
 * Title: Header: logo between two menus
 * Slug: alicorn/header-split
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Half the menu on each side of the logo. Choose a menu for each side, and one with every link for phones.
 * Keywords: header, menu, logo, split
 */

?>
<!-- wp:group {"metadata":{"name":"Site Header"},"align":"full","className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"align":"wide","className":"header-split"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center is-not-stacked-on-mobile header-split"><!-- wp:column {"verticalAlignment":"center","metadata":{"name":"Desktop Menu Left","blockVisibility":{"viewport":{"mobile":false,"tablet":false}}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","ariaLabel":"First menu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"left"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"16rem","metadata":{"name":"Brand"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:16rem"><!-- wp:group {"metadata":{"name":"Site Brand"},"className":"site-brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group site-brand"><!-- wp:site-logo {"width":96} /-->

<!-- wp:site-title {"level":0,"fontSize":"emphasis"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","metadata":{"name":"Menu Right"}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","metadata":{"name":"Desktop Menu Right","blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"ariaLabel":"Second menu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"always","overlay":"navigation-overlay","icon":"menu","metadata":{"name":"Mobile Menu","blockVisibility":{"viewport":{"desktop":false}}},"ariaLabel":"Menu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
