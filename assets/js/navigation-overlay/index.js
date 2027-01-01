/**
 * Keyboard focus in menus, and tapping beside the drawer to close it.
 *
 * WordPress notes the first and last links when the menu opens, so its focus loop is
 * wrong once a submenu changes what's visible. It also closes a submenu when focus
 * leaves it, which moves the links below as they're being tapped.
 */
const MENU = '.wp-block-navigation__responsive-container.is-menu-open';
const FOCUSABLE =
	'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex^="-"])';

const getMenu = ( target ) => target.closest?.( MENU );

// The whole dropdown a link is in, however deep.
const getDropdown = ( target ) => {
	let item = target.closest?.( '.wp-block-navigation .has-child' );
	while ( item?.parentElement.closest( '.has-child' ) ) {
		item = item.parentElement.closest( '.has-child' );
	}
	return item;
};
const close = ( menu ) =>
	menu
		.querySelector(
			'.wp-block-navigation-overlay-close, .wp-block-navigation__responsive-container-close'
		)
		?.click();

document.addEventListener(
	'keydown',
	( event ) => {
		const menu =
			[ 'Escape', 'Tab' ].includes( event.key ) &&
			getMenu( event.target );
		if ( ! menu || menu.querySelector( ':popover-open' ) ) {
			return;
		}

		// WordPress would close an open submenu first, and need a second press.
		if ( event.key === 'Escape' ) {
			event.stopPropagation();
			close( menu );
			return;
		}

		// Replaces WordPress's own loop.
		event.stopPropagation();

		const items = [ ...menu.querySelectorAll( FOCUSABLE ) ].filter(
			( item ) => item.checkVisibility( { visibilityProperty: true } )
		);
		const edge = event.shiftKey ? items[ 0 ] : items.at( -1 );

		if ( event.target === edge ) {
			event.preventDefault();
			( event.shiftKey ? items.at( -1 ) : items[ 0 ] ).focus();
		}
	},
	true
);

document.addEventListener(
	'focusout',
	( event ) => {
		const menu = getMenu( event.target ) ?? getDropdown( event.target );
		if ( event.relatedTarget && menu?.contains( event.relatedTarget ) ) {
			event.stopPropagation();
		}
	},
	true
);

document.addEventListener( 'click', ( { target } ) => {
	if (
		target.matches( MENU ) &&
		target.querySelector( '.alicorn-overlay-drawer' )
	) {
		close( target );
	}
} );
