/**
 * The Animation panel. WordPress has no entrance animations. This only adds classes, so
 * content stays valid without the theme.
 */
/* eslint-disable import/no-unresolved, import/no-extraneous-dependencies -- WordPress provides these. */
import { InspectorControls } from '@wordpress/block-editor';
import { hasBlockSupport } from '@wordpress/blocks';
import {
	Button,
	PanelBody,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { useSelect } from '@wordpress/data';
import { addFilter } from '@wordpress/hooks';
import { __, isRTL } from '@wordpress/i18n';
import { store as preferencesStore } from '@wordpress/preferences';

export const SCOPE = 'alicorn';

// Blocks whose items can come in one after another.
const PARENTS = [
	'core/accordion',
	'core/buttons',
	'core/columns',
	'core/gallery',
	'core/group',
	'core/list',
	'core/post-template',
	'core/social-links',
];
const NUMBERS = [ 'core/heading', 'core/paragraph' ];
// Parts of the page frame, or of another block, where an entrance would get in the way.
const SKIPPED =
	/^(alicorn\/|core\/(navigation|home-link|page-list|template|pattern|block$|query-|comment|post-comment|accordion-|tab-|tab-panels|button$|list-item|site-|spacer|more|nextpage|freeform|missing|shortcode|html|legacy|widget|term-template|breadcrumbs))/;

const canAnimate = ( name ) =>
	! SKIPPED.test( name ) && hasBlockSupport( name, 'customClassName', true );

const FROM_LEFT = __( 'From the left', 'alicorn' );
const FROM_RIGHT = __( 'From the right', 'alicorn' );

const ENTRANCE =
	/^has-reveal-(children-)?(fade|up|down|start|end|zoom|draw|count)$/;
const SCROLL = /^has-scroll-(drift|fade)$/;

export const getCanvas = () =>
	document.querySelector( 'iframe[name="editor-canvas"]' )?.contentDocument;

export const isStill = () =>
	window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

/**
 * Play a block's entrance in the editor, without changing the block.
 *
 * @param {Element} element The block in the canvas.
 */
export const play = ( element ) => {
	const { defaultView: view } = element.ownerDocument;
	const names = [ ...element.classList ];
	const [ , isParent, entrance ] =
		names.map( ( name ) => name.match( ENTRANCE ) ).find( Boolean ) ?? [];

	if ( ! entrance || entrance === 'count' || isStill() ) {
		return;
	}

	( isParent ? [ ...element.children ] : [ element ] ).forEach(
		( target, index ) => {
			const styles = view.getComputedStyle( target );
			const get = ( name ) =>
				styles.getPropertyValue( `--wp--custom--motion--${ name }` );
			const from =
				entrance === 'draw'
					? { clipPath: 'inset(0 100% 0 0)' }
					: {
							opacity: 0,
							transform:
								styles.getPropertyValue( '--alicorn-from' ) ||
								'none',
						};
			const to =
				entrance === 'draw'
					? { clipPath: 'inset(0)' }
					: { opacity: 1, transform: 'none' };

			target.animate( [ from, to ], {
				delay: index * parseFloat( get( 'stagger' ) ),
				duration: parseFloat( get( 'duration--slow' ) ),
				easing: get( 'easing' ).trim(),
				fill: 'backwards',
			} );
		}
	);
};

export const playAll = () =>
	getCanvas()?.querySelectorAll( '[class*="has-reveal-"]' ).forEach( play );

const playBlock = ( clientId ) => {
	const element = ( getCanvas() ?? document ).querySelector(
		`[data-block="${ clientId }"]`
	);
	if ( element ) {
		play( element );
	}
};

function AnimationPanel( { name, clientId, attributes, setAttributes } ) {
	const classes = ( attributes.className ?? '' )
		.split( /\s+/ )
		.filter( Boolean );
	const [ , isParent, entrance = '' ] =
		classes.map( ( item ) => item.match( ENTRANCE ) ).find( Boolean ) ?? [];
	const scroll =
		classes
			.map( ( item ) => item.match( SCROLL )?.[ 1 ] )
			.find( Boolean ) ?? '';
	const replays = classes.includes( 'has-reveal-replay' );
	const progress = classes.includes( 'has-scroll-progress' );
	const canHaveChildren = PARENTS.includes( name );
	const autoplays = useSelect(
		( select ) => !! select( preferencesStore ).get( SCOPE, 'animations' ),
		[]
	);

	const change = ( isOurs, added ) => {
		const next = [
			...classes.filter( ( item ) => ! isOurs( item ) ),
			...added.filter( Boolean ),
		].join( ' ' );
		setAttributes( { className: next || undefined } );
	};

	const setEntrance = ( value, children, again ) => {
		change(
			( item ) => ENTRANCE.test( item ) || item === 'has-reveal-replay',
			value
				? [
						`has-reveal-${
							children && value !== 'count' ? 'children-' : ''
						}${ value }`,
						again && 'has-reveal-replay',
					]
				: []
		);
		if ( autoplays ) {
			// Wait for the block to get its new class.
			setTimeout( () => playBlock( clientId ), 100 );
		}
	};

	const isPost = name === 'core/post-content';
	let help = __(
		'Plays as visitors scroll down to it. Whatever is on screen when the page opens stays still.',
		'alicorn'
	);
	if ( entrance === 'count' ) {
		help = __( 'Counts up to the first number in the text.', 'alicorn' );
	}

	return (
		<InspectorControls>
			<PanelBody
				title={ __( 'Animation', 'alicorn' ) }
				initialOpen={ !! ( entrance || scroll || progress ) }
			>
				{ isPost ? (
					<ToggleControl
						label={ __( 'Reading progress bar', 'alicorn' ) }
						help={ __(
							'A line across the top of the page that fills in as people read.',
							'alicorn'
						) }
						checked={ progress }
						onChange={ ( value ) =>
							change(
								( item ) => item === 'has-scroll-progress',
								[ value && 'has-scroll-progress' ]
							)
						}
					/>
				) : (
					<>
						<SelectControl
							label={ __( 'Entrance', 'alicorn' ) }
							help={ help }
							value={ entrance }
							options={ [
								{ value: '', label: __( 'None', 'alicorn' ) },
								{
									value: 'fade',
									label: __( 'Fade in', 'alicorn' ),
								},
								{ value: 'up', label: __( 'Rise', 'alicorn' ) },
								{
									value: 'down',
									label: __( 'Drop', 'alicorn' ),
								},
								{
									value: 'start',
									label: isRTL() ? FROM_RIGHT : FROM_LEFT,
								},
								{
									value: 'end',
									label: isRTL() ? FROM_LEFT : FROM_RIGHT,
								},
								{
									value: 'zoom',
									label: __( 'Zoom in', 'alicorn' ),
								},
								{
									value: 'draw',
									label: __( 'Draw across', 'alicorn' ),
								},
								...( NUMBERS.includes( name )
									? [
											{
												value: 'count',
												label: __(
													'Count up',
													'alicorn'
												),
											},
										]
									: [] ),
							] }
							onChange={ ( value ) =>
								setEntrance( value, isParent, replays )
							}
						/>
						{ entrance && canHaveChildren && (
							<ToggleControl
								label={ __( 'One after another', 'alicorn' ) }
								help={ __(
									'The blocks inside come in one at a time.',
									'alicorn'
								) }
								checked={ !! isParent }
								onChange={ ( value ) =>
									setEntrance( entrance, value, replays )
								}
							/>
						) }
						{ entrance && (
							<ToggleControl
								label={ __( 'Play every time', 'alicorn' ) }
								help={ __(
									'Best for stories. On most pages, once is enough.',
									'alicorn'
								) }
								checked={ replays }
								onChange={ ( value ) =>
									setEntrance( entrance, isParent, value )
								}
							/>
						) }
						{ entrance && entrance !== 'count' && (
							<p>
								<Button
									variant="secondary"
									size="compact"
									accessibleWhenDisabled
									disabled={ isStill() }
									description={
										isStill()
											? __(
													'Off, because your device asks for less motion.',
													'alicorn'
												)
											: undefined
									}
									onClick={ () => playBlock( clientId ) }
								>
									{ __( 'Play', 'alicorn' ) }
								</Button>
							</p>
						) }
						<SelectControl
							label={ __( 'While scrolling', 'alicorn' ) }
							value={ scroll }
							options={ [
								{ value: '', label: __( 'None', 'alicorn' ) },
								{
									value: 'drift',
									label: __( 'Drift', 'alicorn' ),
								},
								{
									value: 'fade',
									label: __(
										'Fade at the edges of the screen',
										'alicorn'
									),
								},
							] }
							onChange={ ( value ) =>
								change(
									( item ) => SCROLL.test( item ),
									[ value && `has-scroll-${ value }` ]
								)
							}
						/>
					</>
				) }
			</PanelBody>
		</InspectorControls>
	);
}

if ( ( window.alicornEditor?.motion ?? 'all' ) === 'all' ) {
	addFilter(
		'editor.BlockEdit',
		'alicorn/animation',
		createHigherOrderComponent(
			( BlockEdit ) => ( props ) => (
				<>
					<BlockEdit { ...props } />
					{ props.isSelected && canAnimate( props.name ) && (
						<AnimationPanel { ...props } />
					) }
				</>
			),
			'withAnimationPanel'
		)
	);
}
