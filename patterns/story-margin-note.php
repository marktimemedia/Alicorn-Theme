<?php
/**
 * Title: Story: text with a note beside it
 * Slug: alicorn/story-margin-note
 * Categories: alicorn-stories
 * Description: Main text with a small note in the margin for a source, a definition or an aside.
 * Keywords: story, margin, note, aside, sidenote, footnote
 * Viewport Width: 1400
 */

?>
<!-- wp:group {"metadata":{"name":"Text and note"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"60rem"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"className":"alicorn-margin-note","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alicorn-margin-note"><!-- wp:column {"width":"68%"} -->
<div class="wp-block-column" style="flex-basis:68%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The old maps show two channels. By 1960 there was one, straightened with concrete so that trucks could park beside it. Fish left first. Then the herons, then the people who came to watch them.', 'alicorn' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'What stayed was the smell in August, and a fence.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The concrete channel was finished in 1958. The drawings are in the county archive.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
