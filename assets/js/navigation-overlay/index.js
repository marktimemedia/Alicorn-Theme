/**
 * Keyboard focus in the mobile menu.
 *
 * WordPress notes the first and last links when the menu opens, so its focus loop is
 * wrong once a submenu changes what's visible. It also closes a submenu when focus
 * leaves it, which moves the links below as they're being tapped.
 */
const MENU = '.wp-block-navigation__responsive-container.is-menu-open';
const FOCUSABLE =
	'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex^="-"])';

const getMenu = ( target ) => target.closest?.( MENU );

document.addEventListener(
	'keydown',
	( event ) => {
		const menu = event.key === 'Tab' && getMenu( event.target );
		if ( ! menu || event.target.closest( '[popover]' ) ) {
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
		const menu = getMenu( event.target );
		if ( menu?.contains( event.relatedTarget ) ) {
			event.stopPropagation();
		}
	},
	true
);
