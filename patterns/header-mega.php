<?php
/**
 * Title: Header: mega menu
 * Slug: alicorn/header-mega
 * Categories: header
 * Block Types: core/template-part/header
 * Description: One wide panel with headed columns. For menus with a lot of links. Links can have a description.
 * Keywords: header, mega menu, columns
 */

?>
<!-- wp:group {"metadata":{"name":"Site Header"},"align":"full","className":"site-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header has-background-background-color has-background" style="padding-top:var(--wp--preset--spacing--10);padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"metadata":{"name":"Site Brand"},"className":"site-brand","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group site-brand"><!-- wp:site-logo {"width":48} /-->

<!-- wp:site-title {"level":0,"fontSize":"emphasis"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"submenuVisibility":"click","icon":"menu","className":"is-style-alicorn-megamenu","style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Services', 'alicorn' ); ?>","url":"#","kind":"custom"} -->
<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Design', 'alicorn' ); ?>","url":"#","kind":"custom"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Branding', 'alicorn' ); ?>","description":"<?php esc_attr_e( 'Names, logos and guidelines', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Websites', 'alicorn' ); ?>","description":"<?php esc_attr_e( 'Designed and built for you', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Support', 'alicorn' ); ?>","url":"#","kind":"custom"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Care plans', 'alicorn' ); ?>","description":"<?php esc_attr_e( 'Updates, backups and fixes', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Training', 'alicorn' ); ?>","description":"<?php esc_attr_e( 'Learn to run it yourself', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-submenu {"label":"<?php esc_attr_e( 'Featured', 'alicorn' ); ?>","url":"#","kind":"custom"} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'See our latest project', 'alicorn' ); ?>","description":"<?php esc_attr_e( 'A short line about why it matters', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Work', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Journal', 'alicorn' ); ?>","url":"#","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:alicorn/display-settings {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->

<!-- wp:buttons {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Get in touch', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
