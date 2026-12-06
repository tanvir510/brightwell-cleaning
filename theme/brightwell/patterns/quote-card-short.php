<?php
/**
 * Title: Quote card — short form
 * Slug: brightwell/quote-card-short
 * Categories: brightwell-form
 * Description: The six-question quote card used in the home hero and on every service page. It renders Fluent Forms form "quote-short".
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * The form itself is Fluent Forms, referenced by key rather than by id so that
 * rebuilding the forms cannot leave a blank space here. Its "Service" field
 * carries a dynamic default of {embed_post.post_title}, which means that on a
 * service page the right service is already chosen, and anywhere else the
 * placeholder simply shows.
 */
?>
<!-- wp:html -->
<div class="bw-quote-card">
	<h2 class="bw-quote-card__title">Get a free quote</h2>
	<p class="bw-quote-card__note">Six questions. A fixed price by email within 1 working day.</p>
	<?php echo do_shortcode( '[brightwell_form key="quote-short"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<!-- /wp:html -->
