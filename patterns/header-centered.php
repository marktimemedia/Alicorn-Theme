<?php
/**
 * Title: Header: centered logo
 * Slug: alicorn/header-centered
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Logo in the middle with the menu underneath. Suits a short menu and a logo worth showing off.
 * Keywords: header, menu, logo, center
 */

?>
<!-- wp:group {"metadata":{"name":"Site Header"},"align":"full","className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:group {"align":"wide","className":"header-centered","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group alignwide header-centered"><!-- wp:group {"metadata":{"name":"Site Brand"},"className":"site-brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group site-brand"><!-- wp:site-logo {"width":96} /-->

<!-- wp:site-title {"level":0,"fontSize":"medium"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation {"submenuVisibility":"click","overlay":"navigation-overlay","icon":"menu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"center"}} /-->

<!-- wp:alicorn/display-settings {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
