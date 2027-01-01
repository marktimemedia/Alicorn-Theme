<?php
/**
 * Motion settings, and the buttons that need a script.
 *
 * @package alicorn
 */

/**
 * How much motion this site uses, from settings.custom.motion.show in theme.json:
 * "all", "small" (hover, press and menus, but no entrances, scroll effects or page
 * transitions) or "none".
 *
 * @return string
 */
function alicorn_motion_level() {
	return (string) wp_get_global_settings( array( 'custom', 'motion', 'show' ) );
}

/**
 * Add a pause button to background videos. WordPress only stops them for people whose
 * device asks for less motion. Videos embedded from other sites can't be paused from here.
 *
 * @param string $content Rendered cover.
 * @param array  $block   The cover block.
 * @return string
 */
function alicorn_add_pause_button( $content, $block ) {
	// A cover inside this one adds its own button.
	$is_video = 'video' === ( $block['attrs']['backgroundType'] ?? '' );
	$end      = strrpos( $content, '</div>' );
	if ( ! $is_video || ! $end || ! str_contains( $content, '<video' ) ) {
		return $content;
	}

	$button = sprintf(
		'<button type="button" class="alicorn-pause" aria-label="%1$s" data-pause="%1$s" data-play="%2$s" hidden>'
		. '<svg class="alicorn-pause__pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4v16H6zM14 4h4v16h-4z"/></svg>'
		. '<svg class="alicorn-pause__play" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4l13 8-13 8z"/></svg></button>',
		esc_attr__( 'Pause background video', 'alicorn' ),
		esc_attr__( 'Play background video', 'alicorn' )
	);
	return substr_replace( $content, $button, $end, 0 );
}
add_filter( 'render_block_core/cover', 'alicorn_add_pause_button', 20, 2 );

/**
 * A button linked to #copy-link copies the page's address.
 *
 * @param string $content Rendered button.
 * @return string
 */
function alicorn_copy_link_button( $content ) {
	$tags = new WP_HTML_Tag_Processor( $content );
	while ( $tags->next_tag( 'a' ) ) {
		if ( '#copy-link' === $tags->get_attribute( 'href' ) ) {
			// Without the script it's an ordinary link to this page.
			$tags->set_attribute( 'href', is_singular() ? (string) get_permalink( get_queried_object_id() ) : '' );
			$tags->set_attribute( 'data-copied', __( 'Link copied', 'alicorn' ) );
			$tags->set_attribute( 'data-failed', __( 'Couldn’t copy. Use the address bar.', 'alicorn' ) );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/button', 'alicorn_copy_link_button' );

/**
 * Put an image's rounded corners on its frame too, so they stay round when it zooms.
 *
 * @param string $content Rendered featured image.
 * @return string
 */
function alicorn_round_image_frame( $content ) {
	$html = new WP_HTML_Tag_Processor( $content );

	if ( ! $html->next_tag( 'figure' ) ) {
		return $content;
	}
	$html->set_bookmark( 'frame' );

	if ( ! $html->next_tag( 'img' ) || ! preg_match_all( '/border(?:-[a-z]+)*-radius:[^;]+/', (string) $html->get_attribute( 'style' ), $corners ) ) {
		return $content;
	}
	$html->seek( 'frame' );
	$style = rtrim( (string) $html->get_attribute( 'style' ), '; ' );
	$html->set_attribute( 'style', ( $style ? "$style;" : '' ) . implode( ';', $corners[0] ) );

	return $html->get_updated_html();
}
add_filter( 'render_block_core/post-featured-image', 'alicorn_round_image_frame' );
