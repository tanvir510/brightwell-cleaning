<?php
/**
 * Plugin Name:  Brightwell — enquiries
 * Description:  The enquiry workflow: the statuses an enquiry moves through, spam keys read from constants, and the office address every form reports to.
 * Author:       Brightwell
 * Version:      0.1.0
 *
 * A must-use plugin rather than theme code, because none of this should stop
 * working if somebody switches theme. Enquiries are the business; the theme is
 * the paint.
 *
 * @package Brightwell
 */

defined( 'ABSPATH' ) || exit;

/**
 * The office address every form reports to.
 *
 * Kept in a constant rather than in the database so it is one edit in
 * wp-config.php on the server, and so it cannot be changed by anyone who gets
 * into the admin.
 */
function brightwell_enquiry_email() {
	$email = defined( 'BRIGHTWELL_ENQUIRY_EMAIL' ) ? BRIGHTWELL_ENQUIRY_EMAIL : '';

	if ( ! $email || ! is_email( $email ) ) {
		// Never silently drop an enquiry: fall back to the site administrator.
		$email = get_option( 'admin_email' );
	}

	return $email;
}

/*
 * ---------------------------------------------------------------------------
 * The statuses an enquiry moves through.
 * ---------------------------------------------------------------------------
 *
 * Fluent Forms ships with Unread, Read and Favorites. The office works to a
 * longer list, so an enquiry's state is visible at a glance in the entries
 * table rather than living in somebody's head:
 *
 *   New       it has arrived and nobody has looked at it
 *   Read      somebody has read it
 *   Quoted    a fixed price has been sent by email
 *   Accepted  the customer has replied and agreed the price
 *   Booked    a day is agreed and it is in the diary
 *   Done      the work is finished
 *   Closed    no work came of it, and nothing more is owed
 *
 * Fluent Forms writes 'unread' on every new submission, so 'unread' is
 * relabelled rather than replaced — renaming the key would orphan every
 * enquiry already in the table.
 */
function brightwell_entry_statuses( $statuses ) {
	$ours = array(
		'unread'    => __( 'New', 'brightwell' ),
		'read'      => __( 'Read', 'brightwell' ),
		'quoted'    => __( 'Quoted', 'brightwell' ),
		'accepted'  => __( 'Accepted', 'brightwell' ),
		'booked'    => __( 'Booked', 'brightwell' ),
		'done'      => __( 'Done', 'brightwell' ),
		'closed'    => __( 'Closed', 'brightwell' ),
		'favorites' => __( 'Favourites', 'brightwell' ),
	);

	// Keep anything another plugin has added that we do not know about.
	return array_merge( $statuses, $ours );
}
add_filter( 'fluentform/entry_statuses_core', 'brightwell_entry_statuses', 10, 1 );
add_filter( 'fluentform/entry_statuses_for_mutation', 'brightwell_entry_statuses', 10, 1 );

/*
 * ---------------------------------------------------------------------------
 * Spam protection keys.
 * ---------------------------------------------------------------------------
 *
 * Cloudflare Turnstile was chosen over reCAPTCHA because it sets no cookie and
 * does not profile the visitor, which keeps the site's cookie banner honest.
 *
 * The keys come from constants so the secret is never committed and never sits
 * in the database. Until they are filled in, Turnstile stays switched off and
 * the forms fall back to the honeypot — which is why the field is added to the
 * forms now rather than later.
 */
function brightwell_turnstile_keys( $value ) {
	$site   = defined( 'BRIGHTWELL_TURNSTILE_SITE_KEY' ) ? BRIGHTWELL_TURNSTILE_SITE_KEY : '';
	$secret = defined( 'BRIGHTWELL_TURNSTILE_SECRET_KEY' ) ? BRIGHTWELL_TURNSTILE_SECRET_KEY : '';

	if ( ! $site || ! $secret ) {
		return $value;
	}

	return array(
		'siteKey'   => $site,
		'secretKey' => $secret,
		'status'    => true,
		'appearance' => 'always',
		'theme'     => 'light',
	);
}
add_filter( 'option__fluentform_turnstile_details', 'brightwell_turnstile_keys' );

/**
 * Report whether spam protection is actually switched on.
 *
 * Used by the admin notice below and by scripts/php/50-check-mail.php, so
 * "are the keys in?" has one answer rather than three.
 */
function brightwell_turnstile_ready() {
	return defined( 'BRIGHTWELL_TURNSTILE_SITE_KEY' ) && BRIGHTWELL_TURNSTILE_SITE_KEY
		&& defined( 'BRIGHTWELL_TURNSTILE_SECRET_KEY' ) && BRIGHTWELL_TURNSTILE_SECRET_KEY;
}

/**
 * Say so in the admin, on the forms screens, while the keys are missing.
 *
 * A quiet failure here means a spam-protected form that is not protected, so
 * it is worth one notice rather than a line in a file nobody opens.
 */
function brightwell_turnstile_notice() {
	if ( brightwell_turnstile_ready() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || false === strpos( (string) $screen->id, 'fluent_forms' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
		esc_html__( 'Turnstile is not switched on.', 'brightwell' ),
		esc_html__(
			'The forms carry a Turnstile field, but no keys are set, so the only spam protection running is the honeypot. Add BRIGHTWELL_TURNSTILE_SITE_KEY and BRIGHTWELL_TURNSTILE_SECRET_KEY to wp-config.php.',
			'brightwell'
		)
	);
}
add_action( 'admin_notices', 'brightwell_turnstile_notice' );

/**
 * Without keys, skip the Turnstile check instead of failing shut.
 *
 * Fluent Forms validates a Turnstile field against Cloudflare whenever the
 * form has one. With no secret key that check can only fail, and it fails
 * with an error attached to a field name no visitor can see — so the form
 * takes the enquiry, answers 422, and shows nothing at all. Every enquiry
 * would be lost silently, which is the worst way for this to go wrong.
 *
 * A site with no keys is no worse protected than before: the honeypot and
 * the field-level validation still run. The admin notice above says the keys
 * are missing, and the moment they are added this filter stops disabling
 * anything and Turnstile starts working — no rebuild, no redeploy.
 */
function brightwell_disable_turnstile_without_keys( $disabled, $form = null, $type = '' ) {
	if ( 'turnstile' === $type && ! brightwell_turnstile_ready() ) {
		return true;
	}
	return $disabled;
}
add_filter( 'fluentform/disable_captcha', 'brightwell_disable_turnstile_without_keys', 10, 3 );

/**
 * ...and take the widget out of the form while it cannot work.
 *
 * Otherwise the form carries an empty Turnstile slot: a blank gap above the
 * submit button, and a promise of spam protection that is not being kept.
 */
function brightwell_strip_turnstile_without_keys( $form ) {
	if ( brightwell_turnstile_ready() || empty( $form->fields['fields'] ) ) {
		return $form;
	}

	$form->fields['fields'] = array_values(
		array_filter(
			$form->fields['fields'],
			static function ( $field ) {
				return 'turnstile' !== ( $field['element'] ?? '' );
			}
		)
	);

	return $form;
}
add_filter( 'fluentform/rendering_form', 'brightwell_strip_turnstile_without_keys', 10, 1 );

/**
 * Make a form's section headings H2 rather than H3.
 *
 * Fluent Forms hard-codes <h3> for a section break. On a page whose only other
 * heading is the H1, that skips a level, which fails WCAG 2.2 SC 1.3.1 and
 * genuinely misleads anyone navigating by headings — a screen reader announces
 * a level-three heading with no level two above it, so the form reads as if it
 * were nested inside a section that is not there.
 *
 * Only the wrapper is rewritten; the label inside has already been sanitised
 * and escaped by the plugin, and is not touched.
 */
function brightwell_section_break_heading_level( $html ) {
	return preg_replace(
		'#<h3(\s[^>]*class=[\'"][^\'"]*ff-el-section-title[^\'"]*[\'"][^>]*)>(.*?)</h3>#is',
		'<h2$1>$2</h2>',
		$html
	);
}
add_filter( 'fluentform/rendering_field_html_section_break', 'brightwell_section_break_heading_level', 10, 1 );

/*
 * ---------------------------------------------------------------------------
 * Keep enquiries out of search engines and out of the browser's back button.
 * ---------------------------------------------------------------------------
 */
function brightwell_noindex_thank_you() {
	if ( is_page( 'thank-you' ) ) {
		wp_no_robots();
	}
}
add_action( 'wp_head', 'brightwell_noindex_thank_you', 1 );

/*
 * ---------------------------------------------------------------------------
 * [brightwell_form key="quote-short"]
 * ---------------------------------------------------------------------------
 *
 * Fluent Forms' own shortcode takes a numeric id. Page content that names an
 * id breaks the moment a form is rebuilt with a new one, and leaves a blank
 * space on the page with nothing to say why.
 *
 * This takes the stable key the build script writes instead, looks the id up,
 * and says plainly when it cannot find one rather than rendering nothing.
 *
 * Keys: quote-short, quote-full, newsletter, jobs.
 */
function brightwell_form_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts, 'brightwell_form' );
	$ids  = get_option( 'brightwell_form_ids', array() );
	$id   = $atts['key'] && isset( $ids[ $atts['key'] ] ) ? (int) $ids[ $atts['key'] ] : 0;

	if ( ! $id ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p class="bw-form-missing"><strong>Form not found.</strong> No form is registered under the key &ldquo;'
				. esc_html( $atts['key'] ) . '&rdquo;. Run <code>./scripts/40-forms.sh</code> to rebuild the forms.</p>';
		}

		// A visitor must never meet a dead end where a form should be.
		return '<p class="bw-form-missing">This form is temporarily unavailable. Please email us at <a href="mailto:'
			. esc_attr( brightwell_enquiry_email() ) . '">' . esc_html( brightwell_enquiry_email() )
			. '</a> or ring 020 7946 0321 and we will help.</p>';
	}

	return do_shortcode( '[fluentform id="' . $id . '"]' );
}
add_shortcode( 'brightwell_form', 'brightwell_form_shortcode' );
