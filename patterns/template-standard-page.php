<?php
/**
 * Title: Page Template: Standard
 * Slug: alicorn/template-standard-page
 * Template Types: front-page, page, single, singular, privacy-policy
 * Inserter: no
 */
?>
<!-- wp:group {"lock":{"move":true,"remove":true},"metadata":{"name":"Wrapper"},"className":"wrapper"} -->
<div class="wp-block-group wrapper">
	<!-- wp:template-part {"slug":"header-quicklinks","tagName":"header","className":"header-sticky"} /-->

	<!-- wp:group {"lock":{"move":true,"remove":true},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"className":"content-body","metadata":{"name":"Body"},"tagName":"main"} -->
	<main class="wp-block-group content-body" style="margin-top:0;margin-bottom:0">
		<!-- wp:group {"lock":{"move":true,"remove":true},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"className":"content-main","layout":{"type":"default"},"metadata":{"name":"Content Main"}} -->
		<div class="wp-block-group content-main" style="margin-top:0;margin-bottom:0">
		<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->
		</div>
		<!-- /wp:group -->
	</main>
	<!-- /wp:group -->

	<!-- wp:template-part {"slug":"footer-columns","tagName":"footer","className":"site-footer-container"} /-->
</div>
<!-- /wp:group -->
