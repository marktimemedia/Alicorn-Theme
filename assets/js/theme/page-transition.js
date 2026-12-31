/**
 * Going from a card to its post, the card's image grows into the post's image.
 * The name for the post's end is in base/_motion.scss.
 */
window.addEventListener( 'pageswap', ( event ) => {
	const url = event.activation?.entry?.url;
	if ( ! event.viewTransition || ! url ) {
		return;
	}
	const image = [
		...document.querySelectorAll( '.wp-block-post-featured-image' ),
	].find( ( figure ) => figure.querySelector( 'a' )?.href === url );

	if ( image ) {
		image.style.viewTransitionName = 'alicorn-image';
		// The page can be kept and shown again with the back button.
		event.viewTransition.finished.finally( () => {
			image.style.viewTransitionName = '';
		} );
	}
} );
