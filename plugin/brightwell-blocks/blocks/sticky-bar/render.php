<?php
/**
 * Sticky mobile bar.
 *
 * Shown only at 768px and below — above that the header already carries the
 * phone number and the quote button, so a second copy would be noise. The
 * theme adds matching bottom padding to the page so the bar never covers the
 * end of the footer.
 *
 * @package BrightwellBlocks
 *
 * @var array $attributes
 */

$bw_href = (string) ( $attributes['phoneHref'] ?? '' );

$bw_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bw-sticky-bar bw-show-mobile',
	)
);
?>
<div <?php echo $bw_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<a class="wp-element-button bw-sticky-bar__call"
		href="tel:<?php echo esc_attr( $bw_href ); ?>">
		<?php echo esc_html( (string) ( $attributes['callLabel'] ?? 'Call' ) ); ?>
		<span class="screen-reader-text">
			<?php
			printf(
				/* translators: %s: phone number. */
				esc_html__( 'Brightwell on %s', 'brightwell-blocks' ),
				esc_html( (string) ( $attributes['phoneDisplay'] ?? '' ) )
			);
			?>
		</span>
	</a>

	<a class="wp-element-button bw-sticky-bar__quote"
		href="<?php echo esc_url( (string) ( $attributes['quoteUrl'] ?? '/contact/' ) ); ?>">
		<?php echo esc_html( (string) ( $attributes['quoteLabel'] ?? 'Get a quote' ) ); ?>
	</a>
</div>
