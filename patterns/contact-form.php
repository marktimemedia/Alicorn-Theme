<?php
/**
 * Title: Contact form (design only)
 * Slug: alicorn/contact-form
 * Categories: alicorn-sections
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
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:group {"className":"is-style-note","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-note"><!-- wp:paragraph -->
<p><?php esc_html_e( 'This form is a sample and doesn’t send anything. Replace it, and this note, with a form from your form plugin.', 'alicorn' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<form class="alicorn-form">
	<div class="alicorn-form__field">
		<label for="contact-name"><?php esc_html_e( 'Your name', 'alicorn' ); ?></label>
		<input id="contact-name" name="contact-name" type="text" autocomplete="name" required aria-describedby="contact-name-error">
		<p class="alicorn-form__error" id="contact-name-error"><?php esc_html_e( 'Enter your name so we know who to reply to.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__field">
		<label for="contact-email"><?php esc_html_e( 'Email address', 'alicorn' ); ?></label>
		<input id="contact-email" name="contact-email" type="email" autocomplete="email" required aria-describedby="contact-email-error">
		<p class="alicorn-form__error" id="contact-email-error"><?php esc_html_e( 'Enter an email address like name@example.com.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__field">
		<label for="contact-topic"><?php esc_html_e( 'What do you need?', 'alicorn' ); ?></label>
		<select id="contact-topic" name="contact-topic">
			<option><?php esc_html_e( 'A new website', 'alicorn' ); ?></option>
			<option><?php esc_html_e( 'Help with the one I have', 'alicorn' ); ?></option>
			<option><?php esc_html_e( 'I’m not sure yet', 'alicorn' ); ?></option>
		</select>
	</div>
	<div class="alicorn-form__field">
		<label for="contact-message"><?php esc_html_e( 'Tell us a little about it (optional)', 'alicorn' ); ?></label>
		<textarea id="contact-message" name="contact-message" rows="4" aria-describedby="contact-message-hint"></textarea>
		<p class="alicorn-form__hint" id="contact-message-hint"><?php esc_html_e( 'A sentence or two is plenty.', 'alicorn' ); ?></p>
	</div>
	<div class="alicorn-form__check">
		<input id="contact-news" name="contact-news" type="checkbox">
		<label for="contact-news"><?php esc_html_e( 'Send me the occasional newsletter', 'alicorn' ); ?></label>
	</div>
	<div><button type="button" class="wp-element-button"><?php esc_html_e( 'Send message', 'alicorn' ); ?></button></div>
</form>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
