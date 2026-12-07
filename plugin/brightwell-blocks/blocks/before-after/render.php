<?php
/**
 * Before and after slider.
 *
 * Renders as two stacked images. The top one is clipped by a CSS custom
 * property that the range input drives. With JavaScript off, the range input
 * still works as a native control and the default split still shows, so the
 * block degrades to a readable pair of photographs rather than a blank box.
 *
 * @package BrightwellBlocks
 *
 * @var array    $attributes
 * @var string   $content
 * @var WP_Block $block
 */

$bw_before_url = (string) ( $attributes['beforeUrl'] ?? '' );
$bw_after_url  = (string) ( $attributes['afterUrl'] ?? '' );

if ( '' === $bw_before_url || '' === $bw_after_url ) {
	return;
}

/*
 * Both images are the same size by definition — they are the same view of the
 * same room — so one pair of dimensions covers the block. Without them the
 * frame has no height until the images load and everything below it jumps,
 * which is exactly the layout shift Core Web Vitals measures.
 */
$bw_w = max( 1, (int) ( $attributes['imageWidth'] ?? 1200 ) );
$bw_h = max( 1, (int) ( $attributes['imageHeight'] ?? 800 ) );

$bw_start = max( 0, min( 100, (int) ( $attributes['startAt'] ?? 50 ) ) );
$bw_id    = wp_unique_id( 'bw-ba-' );

$bw_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bw-ba',
		'style' => '--bw-ba-pos:' . $bw_start . '%',
	)
);
?>
<div <?php echo $bw_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-bw-before-after>
	<div class="bw-ba__frame">
		<img class="bw-ba__img bw-ba__img--after"
			src="<?php echo esc_url( $bw_after_url ); ?>"
			alt="<?php echo esc_attr( (string) ( $attributes['afterAlt'] ?? '' ) ); ?>"
			width="<?php echo esc_attr( (string) $bw_w ); ?>" height="<?php echo esc_attr( (string) $bw_h ); ?>"
			loading="lazy" decoding="async">

		<div class="bw-ba__clip">
			<img class="bw-ba__img bw-ba__img--before"
				src="<?php echo esc_url( $bw_before_url ); ?>"
				alt="<?php echo esc_attr( (string) ( $attributes['beforeAlt'] ?? '' ) ); ?>"
				width="<?php echo esc_attr( (string) $bw_w ); ?>" height="<?php echo esc_attr( (string) $bw_h ); ?>"
				loading="lazy" decoding="async">
		</div>

		<span class="bw-ba__tag bw-ba__tag--before" aria-hidden="true"><?php echo esc_html( (string) ( $attributes['beforeLabel'] ?? 'Before' ) ); ?></span>
		<span class="bw-ba__tag bw-ba__tag--after" aria-hidden="true"><?php echo esc_html( (string) ( $attributes['afterLabel'] ?? 'After' ) ); ?></span>

		<span class="bw-ba__handle" aria-hidden="true"></span>
	</div>

	<label class="screen-reader-text" for="<?php echo esc_attr( $bw_id ); ?>">
		<?php echo esc_html( (string) ( $attributes['sliderLabel'] ?? '' ) ); ?>
	</label>
	<input class="bw-ba__range"
		id="<?php echo esc_attr( $bw_id ); ?>"
		type="range" min="0" max="100" step="1"
		value="<?php echo esc_attr( (string) $bw_start ); ?>"
		aria-valuetext="<?php echo esc_attr( sprintf( /* translators: %d: percentage shown. */ __( '%d%% of the cleaned photograph shown', 'brightwell-blocks' ), $bw_start ) ); ?>">
</div>
