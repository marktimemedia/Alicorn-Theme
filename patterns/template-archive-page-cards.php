<?php
/**
 * Title: Archive Template: Cards
 * Slug: alicorn/template-archive-page-cards
 * Template Types: date, tag, category, taxonomy
 * Inserter: no
 */
?>
<!-- wp:group {"lock":{"move":true,"remove":true},"metadata":{"name":"Wrapper"},"className":"wrapper"} -->
<div class="wp-block-group wrapper">
	<!-- wp:template-part {"slug":"header-standard","tagName":"header","className":"header-sticky"} /-->
	<!-- wp:group {"lock":{"move":true,"remove":true},"className":"content-body","metadata":{"name":"Body"},"tagName":"main"} -->
	<main class="wp-block-group content-body">
		<!-- wp:group {"lock":{"move":true,"remove":true},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"className":"content-header","layout":{"inherit":true,"type":"constrained"},"metadata":{"name":"Content Header"}} -->
		<div class="wp-block-group content-header" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)">
			<!-- wp:query-title {"type":"archive","align":"wide"} /-->
		</div>
		<!-- /wp:group -->
		<!-- wp:group {"lock":{"move":true,"remove":true},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"className":"content-main","layout":{"type":"default"},"metadata":{"name":"Content Main"}} -->
		<div class="wp-block-group content-main" style="margin-top:0;margin-bottom:0">
			<!-- wp:pattern {"slug":"alicorn/query-cards-archive"} /-->
		</div>
		<!-- /wp:group -->
	</main>
	<!-- /wp:group -->
	<!-- wp:template-part {"slug":"footer-columns","tagName":"footer","className":"site-footer-container"} /-->
</div>
<!-- /wp:group -->
