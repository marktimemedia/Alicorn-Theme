<?php
/**
 * Title: Header: see-through over a hero
 * Slug: alicorn/header-transparent
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Sits on top of a full-width image or video at the start of the page, then turns solid on scroll. On other pages it looks like the standard header.
 * Keywords: header, menu, transparent, hero, overlay
 */

?>
<!-- wp:group {"metadata":{"name":"Site Header"},"align":"full","className":"site-header header-transparent","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header header-transparent has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"Site Brand"},"className":"site-brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group site-brand"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"fontSize":"emphasis"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"submenuVisibility":"click","overlay":"navigation-overlay","icon":"menu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:alicorn/display-settings {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

<!-- wp:buttons {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
