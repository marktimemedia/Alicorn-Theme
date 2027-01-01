<?php
/**
 * Display settings button and panel.
 *
 * @package alicorn
 *
 * @var array $attributes Block attributes.
 */

$alicorn_id     = wp_unique_id( 'alicorn-display-' );
$alicorn_groups = array(
	'appearance' => array(
		__( 'Appearance', 'alicorn' ),
		array(
			'light' => __( 'Light', 'alicorn' ),
			'dark'  => __( 'Dark', 'alicorn' ),
		),
	),
	'contrast'   => array(
		__( 'Contrast', 'alicorn' ),
		array(
			'standard' => __( 'Standard', 'alicorn' ),
			'more'     => __( 'More', 'alicorn' ),
		),
	),
	'motion'     => array(
		__( 'Motion', 'alicorn' ),
		array(
			'full'    => __( 'Full', 'alicorn' ),
			'reduced' => __( 'Reduced', 'alicorn' ),
		),
	),
);

// A site that's always light or always dark has no appearance to choose.
if ( 'light dark' !== wp_get_global_settings( array( 'custom', 'colorScheme' ) ) ) {
	unset( $alicorn_groups['appearance'] );
}

if ( 'none' === alicorn_motion_level() ) {
	unset( $alicorn_groups['motion'] );
}

foreach ( array_keys( $alicorn_groups ) as $alicorn_name ) {
	if ( ! ( $attributes[ 'offer' . ucfirst( $alicorn_name ) ] ?? true ) ) {
		unset( $alicorn_groups[ $alicorn_name ] );
	}
}
if ( ! $alicorn_groups ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'alicorn-display' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped. ?> hidden>
	<button type="button" class="alicorn-display__toggle" popovertarget="<?php echo esc_attr( $alicorn_id ); ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 18V4a8 8 0 0 1 0 16Z"/></svg>
		<span<?php echo empty( $attributes['showLabel'] ) ? ' class="screen-reader-text"' : ''; ?>><?php esc_html_e( 'Display settings', 'alicorn' ); ?></span>
	</button>
	<div id="<?php echo esc_attr( $alicorn_id ); ?>" class="alicorn-display__panel" popover role="dialog" aria-label="<?php esc_attr_e( 'Display settings', 'alicorn' ); ?>">
		<?php foreach ( $alicorn_groups as $alicorn_name => list( $alicorn_legend, $alicorn_choices ) ) : ?>
			<fieldset>
				<legend><?php echo esc_html( $alicorn_legend ); ?></legend>
				<?php foreach ( array( '' => __( 'Match my device', 'alicorn' ) ) + $alicorn_choices as $alicorn_value => $alicorn_label ) : ?>
					<label><input type="radio" name="<?php echo esc_attr( "$alicorn_id-$alicorn_name" ); ?>" data-setting="<?php echo esc_attr( $alicorn_name ); ?>" value="<?php echo esc_attr( $alicorn_value ); ?>"> <?php echo esc_html( $alicorn_label ); ?></label>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>
		<button type="button" class="alicorn-display__reset"><?php esc_html_e( 'Reset to my device', 'alicorn' ); ?></button>
	</div>
</div>
