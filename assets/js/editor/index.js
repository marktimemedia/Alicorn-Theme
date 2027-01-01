/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- WordPress provides these. */
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { PluginPreviewMenuItem } from '@wordpress/editor';
import { useEffect } from '@wordpress/element';
import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { store as preferencesStore } from '@wordpress/preferences';
import { SCOPE, getCanvas, isStill, playAll } from './animation';

const hasDarkMode = window.alicornEditor?.hasDarkMode ?? true;
const hasEntrances = ( window.alicornEditor?.motion ?? 'all' ) === 'all';

// Has to match alicorn_open_submenus_on_click() in inc/navigation.php.
addFilter(
	'blocks.registerBlockType',
	'alicorn/submenus-on-click',
	( settings, name ) =>
		name === 'core/navigation' && settings.attributes?.submenuVisibility
			? {
					...settings,
					attributes: {
						...settings.attributes,
						submenuVisibility: {
							...settings.attributes.submenuVisibility,
							default: 'click',
						},
					},
				}
			: settings
);

registerBlockType( 'alicorn/display-settings', {
	edit: function Edit( { attributes, setAttributes } ) {
		const { showLabel } = attributes;
		// A site that's always light or always dark has no appearance to offer.
		const offers = [
			hasDarkMode && [
				'offerAppearance',
				__( 'Light and dark', 'alicorn' ),
			],
			[ 'offerContrast', __( 'Contrast', 'alicorn' ) ],
			[ 'offerMotion', __( 'Motion', 'alicorn' ) ],
		].filter( Boolean );

		return (
			<>
				<InspectorControls>
					<PanelBody title={ __( 'Settings', 'alicorn' ) }>
						<ToggleControl
							label={ __( 'Show label', 'alicorn' ) }
							checked={ showLabel }
							onChange={ ( value ) =>
								setAttributes( { showLabel: value } )
							}
						/>
					</PanelBody>
					<PanelBody title={ __( 'Visitors can change', 'alicorn' ) }>
						{ offers.map( ( [ name, label ] ) => (
							<ToggleControl
								key={ name }
								label={ label }
								checked={ attributes[ name ] }
								onChange={ ( value ) =>
									setAttributes( { [ name ]: value } )
								}
							/>
						) ) }
					</PanelBody>
				</InspectorControls>
				<div { ...useBlockProps( { className: 'alicorn-display' } ) }>
					<span className="alicorn-display__toggle">
						<svg viewBox="0 0 24 24" aria-hidden="true">
							<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18V4a8 8 0 0 1 0 16Z" />
						</svg>
						<span
							className={ showLabel ? '' : 'screen-reader-text' }
						>
							{ __( 'Display settings', 'alicorn' ) }
						</span>
					</span>
				</div>
			</>
		);
	},
} );

const setOnCanvas = ( name, value ) => {
	const canvas = getCanvas();
	[ canvas?.documentElement, canvas?.body ].forEach( ( element ) => {
		if ( element && value ) {
			element.dataset[ name ] = value;
		} else if ( element ) {
			delete element.dataset[ name ];
		}
	} );
};

// WordPress can't preview dark mode, contrast or animations. These only change what
// this person sees while editing.
function AlicornPreview() {
	const { set } = useDispatch( preferencesStore );
	const [ dark, contrast, animations ] = useSelect( ( select ) => {
		const { get } = select( preferencesStore );
		return [
			hasDarkMode && !! get( SCOPE, 'dark' ),
			!! get( SCOPE, 'contrast' ),
			!! get( SCOPE, 'animations' ),
		];
	}, [] );

	// The canvas is replaced when switching templates or devices, so keep applying.
	useEffect( () => {
		const apply = () => {
			if ( ! getCanvas()?.body ) {
				return;
			}
			setOnCanvas( 'appearance', dark && 'dark' );
			setOnCanvas( 'contrast', contrast && 'more' );
		};
		apply();
		const timer = setInterval( apply, 500 );
		return () => clearInterval( timer );
	}, [ dark, contrast ] );

	return (
		<>
			{ hasDarkMode && (
				<PluginPreviewMenuItem
					onClick={ () => set( SCOPE, 'dark', ! dark ) }
				>
					{ dark
						? __( 'Turn off dark preview', 'alicorn' )
						: __( 'Dark preview', 'alicorn' ) }
				</PluginPreviewMenuItem>
			) }
			<PluginPreviewMenuItem
				onClick={ () => set( SCOPE, 'contrast', ! contrast ) }
			>
				{ contrast
					? __( 'Turn off more contrast preview', 'alicorn' )
					: __( 'More contrast preview', 'alicorn' ) }
			</PluginPreviewMenuItem>
			{ hasEntrances && ! isStill() && (
				<>
					<PluginPreviewMenuItem
						onClick={ () =>
							set( SCOPE, 'animations', ! animations )
						}
					>
						{ animations
							? __( 'Turn off animation previews', 'alicorn' )
							: __(
									'Preview animations as I choose',
									'alicorn'
								) }
					</PluginPreviewMenuItem>
					<PluginPreviewMenuItem onClick={ playAll }>
						{ __( 'Play animations once', 'alicorn' ) }
					</PluginPreviewMenuItem>
				</>
			) }
		</>
	);
}

registerPlugin( 'alicorn-preview', { render: AlicornPreview } );
