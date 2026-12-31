<?php
/**
 * Title: Section menu
 * Slug: alicorn/section-menu
 * Categories: navigation
 * Description: A vertical menu for the pages in one part of the site. Works well in a sidebar column.
 * Keywords: menu, vertical, sidebar, section
 */

?>
<!-- wp:group {"metadata":{"name":"Section Menu"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"intermediate"} -->
<h2 class="wp-block-heading has-intermediate-font-size"><?php esc_html_e( 'In this section', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"submenuVisibility":"always","overlayMenu":"never","className":"is-style-section-menu","ariaLabel":"<?php esc_attr_e( 'In this section', 'alicorn' ); ?>","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->
