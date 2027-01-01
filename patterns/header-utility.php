<?php
/**
 * Title: Header: bar above the main menu
 * Slug: alicorn/header-utility
 * Categories: header
 * Block Types: core/template-part/header
 * Description: A thin top bar for quick links and search, with the main menu below. For bigger sites.
 * Keywords: header, menu, utility, search, quick links
 */

?>
<!-- wp:group {"metadata":{"name":"Header with Top Bar"},"align":"full","style":{"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"metadata":{"name":"Top Bar"},"align":"full","className":"site-header__bar is-style-section-bold","style":{"spacing":{"padding":{"top":"var:preset|spacing|05","bottom":"var:preset|spacing|05"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header__bar is-style-section-bold" style="padding-top:var(--wp--preset--spacing--05);padding-bottom:var(--wp--preset--spacing--05)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:navigation {"submenuVisibility":"click","overlayMenu":"never","ariaLabel":"Quick links","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"fontSize":"x-small","layout":{"type":"flex","justifyContent":"left"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Help', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Log in', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>","showLabel":false,"buttonText":"<?php esc_attr_e( 'Search', 'alicorn' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"is-style-small-search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Site Header"},"align":"full","className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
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
<!-- /wp:group --></div>
<!-- /wp:group -->
