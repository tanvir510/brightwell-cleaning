<?php
/**
 * Title: Quote card — short form
 * Slug: brightwell/quote-card-short
 * Categories: brightwell-form
 * Description: The six-question short quote card used in the home hero and on every service page. Phase 5 replaces its contents with Fluent Forms form 1.
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * PHASE 5 replaces the inner markup of this card with Fluent Forms form #1.
 * Until then it is a real GET form that carries the answers over to the full
 * quote form on /contact/, so nothing on the page is a dead control.
 *
 * Field ids are generated rather than fixed, because this card can appear more
 * than once on a page and duplicate ids would break every label.
 */
$bw_uid = wp_unique_id( 'bw-sq-' );

$bw_services = array(
	'regular-cleaning'           => 'Regular cleaning',
	'deep-cleaning'              => 'Deep or one-off cleaning',
	'end-of-tenancy-cleaning'    => 'End of tenancy cleaning',
	'carpet-upholstery-cleaning' => 'Carpet and upholstery',
	'after-builders-cleaning'    => 'After builders cleaning',
	'ironing'                    => 'Ironing',
	'window-cleaning'            => 'Window cleaning',
	'gardening'                  => 'Gardening',
);

/*
 * On a service page, preselect that service. The page slug is the service
 * slug, so no per-page configuration is needed.
 */
$bw_current = '';
if ( is_page() ) {
	$bw_slug = get_post_field( 'post_name', get_queried_object_id() );
	if ( isset( $bw_services[ $bw_slug ] ) ) {
		$bw_current = $bw_slug;
	}
}
?>
<!-- wp:html -->
<div class="bw-quote-card" data-bw-form-slot="fluentform-1">
	<h2 class="bw-quote-card__title">Get a free quote</h2>
	<p class="bw-quote-card__note">Six questions. A fixed price by email within 1 working day.</p>

	<form class="bw-quote-card__form" action="/contact/" method="get">
		<div class="bw-quote-card__row">
			<div>
				<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-postcode">Postcode</label>
				<input class="bw-field" id="<?php echo esc_attr( $bw_uid ); ?>-postcode" name="postcode" type="text" autocomplete="postal-code" placeholder="KT1 2AB" required>
			</div>
			<div>
				<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-service">Service</label>
				<select class="bw-field bw-field--select" id="<?php echo esc_attr( $bw_uid ); ?>-service" name="service">
					<?php foreach ( $bw_services as $bw_value => $bw_name ) : ?>
						<option value="<?php echo esc_attr( $bw_value ); ?>" <?php selected( $bw_current, $bw_value ); ?>>
							<?php echo esc_html( $bw_name ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="bw-quote-card__row">
			<div>
				<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-bedrooms">Bedrooms</label>
				<select class="bw-field bw-field--select" id="<?php echo esc_attr( $bw_uid ); ?>-bedrooms" name="bedrooms">
					<option>Studio</option><option>1</option><option>2</option>
					<option>3</option><option>4</option><option>5 or more</option>
				</select>
			</div>
			<div>
				<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-bathrooms">Bathrooms</label>
				<select class="bw-field bw-field--select" id="<?php echo esc_attr( $bw_uid ); ?>-bathrooms" name="bathrooms">
					<option>1</option><option>2</option><option>3</option><option>4 or more</option>
				</select>
			</div>
		</div>

		<div>
			<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-email">Email address</label>
			<input class="bw-field" id="<?php echo esc_attr( $bw_uid ); ?>-email" name="email" type="email" autocomplete="email" placeholder="you@example.co.uk" required>
		</div>

		<div>
			<label class="bw-label" for="<?php echo esc_attr( $bw_uid ); ?>-phone">Phone number</label>
			<input class="bw-field" id="<?php echo esc_attr( $bw_uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" placeholder="07700 900123">
		</div>

		<button class="wp-element-button bw-quote-card__submit" type="submit">Get my quote</button>

		<p class="bw-quote-card__small">We only use your details to answer your enquiry. See our <a href="/privacy-policy/">privacy policy</a>.</p>
	</form>
</div>
<!-- /wp:html -->
