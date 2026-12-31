/**
 * Display settings panel. The script in the page head applies the choices.
 */
const KEY = 'alicorn-display';
const root = document.documentElement;
const blocks = document.querySelectorAll( '.alicorn-display' );

const show = ( choices ) =>
	blocks.forEach( ( block ) =>
		block.querySelectorAll( '[data-setting]' ).forEach( ( input ) => {
			input.checked =
				input.value === ( choices[ input.dataset.setting ] ?? '' );
		} )
	);

const save = ( choices ) => {
	try {
		window.localStorage.setItem( KEY, JSON.stringify( choices ) );
	} catch {
		// Private windows can refuse. The choice still lasts for this page.
	}

	const apply = () => {
		window.alicornDisplay( choices );
		show( choices );
	};

	if ( document.startViewTransition && root.dataset.motion === 'full' ) {
		document.startViewTransition( apply );
	} else {
		apply();
	}
};

if ( window.alicornDisplay ) {
	blocks.forEach( ( block ) => {
		block.hidden = false;

		block.addEventListener( 'change', ( { target } ) => {
			const choices = { ...window.alicornDisplay() };
			if ( target.value ) {
				choices[ target.dataset.setting ] = target.value;
			} else {
				delete choices[ target.dataset.setting ];
			}
			save( choices );
		} );

		block
			.querySelector( '.alicorn-display__reset' )
			.addEventListener( 'click', () => save( {} ) );

		// Escape closes this panel, not the mobile menu around it.
		block.addEventListener( 'keydown', ( event ) => {
			const panel = block.querySelector( '[popover]' );
			if ( event.key === 'Escape' && panel.matches( ':popover-open' ) ) {
				event.stopPropagation();
				panel.hidePopover();
			}
		} );
	} );

	show( window.alicornDisplay() );
}
