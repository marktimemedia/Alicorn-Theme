/**
 * Copy link buttons, and the pause button on background videos.
 */
const root = document.documentElement;

document.querySelectorAll( 'a[data-copied]' ).forEach( ( link ) => {
	const label = link.innerHTML;
	const status = document.createElement( 'span' );
	let timer;

	status.className = 'screen-reader-text';
	status.setAttribute( 'role', 'status' );
	link.after( status );

	link.addEventListener( 'click', async ( event ) => {
		event.preventDefault();
		let message = link.dataset.copied;
		try {
			await navigator.clipboard.writeText( link.href );
		} catch {
			message = link.dataset.failed;
		}
		link.textContent = message;
		status.textContent = message;

		clearTimeout( timer );
		timer = setTimeout( () => {
			link.innerHTML = label;
			status.textContent = '';
		}, 3000 );
	} );
} );

document.querySelectorAll( '.alicorn-pause' ).forEach( ( button ) => {
	const video = button.parentElement.querySelector(
		'video.wp-block-cover__video-background'
	);
	const show = () => {
		button.classList.toggle( 'is-paused', video.paused );
		button.setAttribute(
			'aria-label',
			video.paused ? button.dataset.play : button.dataset.pause
		);
	};
	// WordPress knows about the device's setting, but not the one in Display settings.
	const follow = () => {
		if ( root.dataset.motion !== 'full' ) {
			video.pause();
		}
	};

	button.hidden = false;
	button.addEventListener( 'click', () =>
		video.paused ? video.play() : video.pause()
	);
	video.addEventListener( 'play', show );
	video.addEventListener( 'pause', show );
	new window.MutationObserver( follow ).observe( root, {
		attributeFilter: [ 'data-motion' ],
	} );
	follow();
	show();
} );
