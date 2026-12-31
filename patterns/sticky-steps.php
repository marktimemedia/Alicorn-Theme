<?php
/**
 * Title: Sticky text beside steps
 * Slug: alicorn/sticky-steps
 * Categories: text
 * Description: Text that stays in view while numbered steps scroll past
 */

?>
<!-- wp:group {"metadata":{"name":"Steps section"},"align":"full","anchor":"process","className":"is-style-section-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="process" class="wp-block-group alignfull is-style-section-panel" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"metadata":{"name":"Sticky text"},"style":{"position":{"type":"sticky","top":"0px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize": "x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'How it works', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize": "emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'Five steps, usually eight to ten weeks. This side stays put while you read the other one.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Book a first call', 'alicorn' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"metadata":{"name":"Steps"},"className":"alicorn-steps","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alicorn-steps"><!-- wp:group {"metadata":{"name":"Step"},"className":"has-reveal-up","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-reveal-up" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level": 3, "fontSize": "medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Listen', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A relaxed call about what you do, who it’s for, and what’s bugging you about your site now.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Step"},"className":"has-reveal-up","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-reveal-up" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level": 3, "fontSize": "medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Plan', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A short written plan with pages, words and a price. No surprises later, for either of us.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Step"},"className":"has-reveal-up","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-reveal-up" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level": 3, "fontSize": "medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Make', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'You see real pages early, in a browser, on your own phone. We change what isn’t working.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Step"},"className":"has-reveal-up","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-reveal-up" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level": 3, "fontSize": "medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Launch', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We move everything over, check it by keyboard and screen reader, and switch it on.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Step"},"className":"has-reveal-up","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group has-reveal-up" style="padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"level": 3, "fontSize": "medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Look after it', 'alicorn' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'You get a site you can edit yourself, and a person to ask when you’d rather not.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
