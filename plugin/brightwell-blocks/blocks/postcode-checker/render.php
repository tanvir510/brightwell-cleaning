<?php
/**
 * Postcode checker.
 *
 * The check runs in the browser against a list the client can edit, so there
 * is no request and nothing to go wrong offline. Without JavaScript the form
 * still submits to the contact page, which is the outcome we want anyway.
 *
 * @package BrightwellBlocks
 *
 * @var array $attributes
 */

$bw_prefixes = array_values(
	array_filter(
		array_map( 'trim', explode( ',', (string) ( $attributes['prefixes'] ?? '' ) ) )
	)
);

$bw_towns = array();
foreach ( explode( "\n", (string) ( $attributes['towns'] ?? '' ) ) as $bw_line ) {
	$bw_line = trim( $bw_line );
	if ( '' === $bw_line ) {
		continue;
	}
	$bw_parts = array_map( 'trim', explode( '|', $bw_line ) );
	$bw_towns[] = array(
		'label' => $bw_parts[0],
		'slug'  => $bw_parts[1] ?? sanitize_title( $bw_parts[0] ),
	);
}

$bw_id      = wp_unique_id( 'bw-pc-' );
$bw_wrapper = get_block_wrapper_attributes( array( 'class' => 'bw-postcode' ) );
?>
<div <?php echo $bw_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	data-bw-postcode
	data-prefixes="<?php echo esc_attr( implode( ',', $bw_prefixes ) ); ?>">

	<form class="bw-postcode__form" action="/contact/" method="get" novalidate>
		<div class="bw-postcode__field">
			<label class="bw-label" for="<?php echo esc_attr( $bw_id ); ?>">
				<?php echo esc_html( (string) ( $attributes['fieldLabel'] ?? 'Your postcode' ) ); ?>
			</label>
			<input class="bw-field"
				id="<?php echo esc_attr( $bw_id ); ?>"
				name="postcode"
				type="text"
				inputmode="text"
				autocomplete="postal-code"
				autocapitalize="characters"
				spellcheck="false"
				placeholder="KT1 2AB"
				aria-describedby="<?php echo esc_attr( $bw_id ); ?>-result">
		</div>
		<button class="wp-element-button bw-postcode__button" type="submit">
			<?php echo esc_html( (string) ( $attributes['buttonText'] ?? 'Check my postcode' ) ); ?>
		</button>
	</form>

	<p class="bw-postcode__result" id="<?php echo esc_attr( $bw_id ); ?>-result" role="status" aria-live="polite"></p>

	<?php if ( $bw_towns ) : ?>
		<ul class="bw-postcode__towns">
			<?php foreach ( $bw_towns as $bw_town ) : ?>
				<li>
					<a class="bw-chip" href="/areas/<?php echo esc_attr( $bw_town['slug'] ); ?>/">
						<?php echo esc_html( $bw_town['label'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<p class="bw-postcode__note">
		<?php esc_html_e( 'Not on the list? Send us an enquiry anyway — we often take on work just outside these postcodes.', 'brightwell-blocks' ); ?>
	</p>
</div>
