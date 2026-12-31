<?php
/**
 * Title: Audience switcher
 * Slug: alicorn/audience-tabs
 * Categories: alicorn-sections
 * Description: Tabs that show different text to different people, such as clients and partners.
 * Keywords: tabs, audience, switcher, options, choices
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Audience"},"align":"full","className":"is-style-section-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-panel" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"metadata":{"name":"Heading"},"align":"wide","layout":{"type":"constrained","justifyContent":"left","contentSize":"42rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'What brings you here?', 'alicorn' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:tabs {"align":"wide"} -->
<div class="wp-block-tabs alignwide"><!-- wp:tab-list -->
<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab"><?php esc_attr_e( 'I need a website', 'alicorn' ); ?></button><button type="button" role="tab"><?php esc_attr_e( 'I need a teammate', 'alicorn' ); ?></button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":"<?php esc_attr_e( 'I need a website', 'alicorn' ); ?>"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Let’s start with a conversation', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell us what’s working and what isn’t. You’ll get a short plan and a price within a week.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":"<?php esc_attr_e( 'I need a teammate', 'alicorn' ); ?>"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Borrow us for a while', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We join agency and in-house teams for design, code or a second opinion on accessibility.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Check our dates', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:tab-panel --></div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs --></div>
<!-- /wp:group -->
