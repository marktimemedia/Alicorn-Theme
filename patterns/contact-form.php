<?php
/**
 * Title: Contact form (design only)
 * Slug: alicorn/contact-form
 * Categories: contact
 * Description: Shows how form fields look. It doesn’t send anything: replace it with your form plugin’s block.
 */

?>
<!-- wp:group {"metadata":{"name":"Contact"},"align":"full","anchor":"contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"fontSize": "x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Tell us what you’re working on', 'alicorn' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize": "emphasis"} -->
<p class="has-emphasis-font-size"><?php esc_html_e( 'We read every message ourselves and reply within two working days.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:html -->
<form class="alicorn-form" method="post">
	<div class="alicorn-form__field">
		<label for="proof-name"><?php esc_html_e( 'Your name', 'alicorn' ); ?></label>
		<input id="proof-name" name="proof-name" type="text" autocomplete="name" required aria-describedby="proof-name-error">
		<p class="alicorn-form__error" id="proof-name-error"><?php esc_html_e( 'Enter your name so we know who to reply to.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__field">
		<label for="proof-email"><?php esc_html_e( 'Email address', 'alicorn' ); ?></label>
		<input id="proof-email" name="proof-email" type="email" autocomplete="email" required aria-describedby="proof-email-error">
		<p class="alicorn-form__error" id="proof-email-error"><?php esc_html_e( 'Enter an email address like name@example.com.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__field">
		<label for="proof-topic"><?php esc_html_e( 'What do you need?', 'alicorn' ); ?></label>
		<select id="proof-topic" name="proof-topic">
			<option><?php esc_html_e( 'A new website', 'alicorn' ); ?></option>
			<option><?php esc_html_e( 'Help with the one I have', 'alicorn' ); ?></option>
			<option><?php esc_html_e( 'I’m not sure yet', 'alicorn' ); ?></option>
		</select>
	</div>
	<div class="alicorn-form__field">
		<label for="proof-message"><?php esc_html_e( 'Tell us a little about it (optional)', 'alicorn' ); ?></label>
		<textarea id="proof-message" name="proof-message" rows="4" aria-describedby="proof-message-hint"></textarea>
		<p class="alicorn-form__hint" id="proof-message-hint"><?php esc_html_e( 'A sentence or two is plenty.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__check">
		<input id="proof-news" name="proof-news" type="checkbox">
		<label for="proof-news"><?php esc_html_e( 'Send me the occasional newsletter', 'alicorn' ); ?></label>
	</div>
	<div><button type="submit" class="wp-element-button"><?php esc_html_e( 'Send message', 'alicorn' ); ?></button></div>
</form>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
