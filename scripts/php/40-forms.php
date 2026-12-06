<?php
/**
 * Phase 5 — build the four enquiry forms.
 *
 *   wp eval-file /var/www/html/wp-content/brightwell-cli/40-forms.php
 *
 * Safe to run again: forms are matched on a key stored in their own meta, so
 * rebuilding updates the existing form rather than leaving a second copy and
 * orphaning every entry already attached to the first.
 *
 * @package Brightwell
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/_form-builder.php';
require_once __DIR__ . '/_form-emails.php';

if ( ! function_exists( 'brightwell_enquiry_email' ) ) {
	WP_CLI::error( 'The brightwell-enquiries mu-plugin is not loaded.' );
}

$office = brightwell_enquiry_email();

/* ---------------------------------------------------------------------------
 * Shared option lists. One source, so a service cannot be offered on one form
 * and missing from another.
 * ------------------------------------------------------------------------ */

$services = array(
	'Regular cleaning'               => 'Regular cleaning',
	// These labels are also the service page titles, exactly, so that
	// {embed_post.post_title} preselects the right one on a service page.
	'Deep and one-off cleaning'      => 'Deep and one-off cleaning',
	'End of tenancy cleaning'        => 'End of tenancy cleaning',
	'Carpet and upholstery cleaning' => 'Carpet and upholstery cleaning',
	'After builders cleaning'        => 'After builders cleaning',
	'Ironing'                        => 'Ironing',
	'Window cleaning'                => 'Window cleaning',
	'Gardening'                      => 'Gardening',
	'Something else'                 => 'Something else',
);

$bedrooms  = array( 'Studio' => 'Studio', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5 or more' => '5 or more' );
$bathrooms = array( '1' => '1', '2' => '2', '3' => '3', '4 or more' => '4 or more' );

$towns = array(
	'Kingston upon Thames' => 'Kingston upon Thames',
	'Surbiton'             => 'Surbiton',
	'New Malden'           => 'New Malden',
	'Wimbledon'            => 'Wimbledon',
	'Richmond'             => 'Richmond',
	'Twickenham'           => 'Twickenham',
	'Teddington'           => 'Teddington',
	'Esher'                => 'Esher',
	'Somewhere else'       => 'Somewhere else nearby',
);

$consent_text = 'Yes, Brightwell may use these details to answer my enquiry.';

/* ---------------------------------------------------------------------------
 * Form settings and notifications.
 * ------------------------------------------------------------------------ */

/**
 * @param int|null $thank_you_id Page to send people to, or null to show a message in place.
 */
function bw_form_settings( $thank_you_id, $message ) {
	return array(
		'confirmation' => array(
			'redirectTo'           => $thank_you_id ? 'customPage' : 'samePage',
			'messageToShow'        => $message,
			'customPage'           => $thank_you_id,
			'samePageFormBehavior' => 'hide_form',
			'customUrl'            => null,
			'query_strings'        => '',
		),
		'restrictions' => array(
			'limitNumberOfEntries' => array( 'enabled' => false, 'numberOfEntries' => null, 'period' => 'total', 'limitReachedMsg' => 'Maximum number of entries exceeded.' ),
			'scheduleForm'         => array( 'enabled' => false, 'start' => null, 'end' => null, 'pendingMsg' => '', 'expiredMsg' => '' ),
			'requireLogin'         => array( 'enabled' => false, 'requireLoginMsg' => '' ),
			'denyEmptySubmission'  => array( 'enabled' => true, 'message' => 'Please fill the form in before sending it.' ),
		),
		'layout' => array(
			'labelPlacement'       => 'top',
			// 'with_label' renders help text as a tooltip icon, which is a
			// target to hit and a thing to discover. Under the field it is
			// simply readable.
			'helpMessagePlacement' => 'under_input',
			'errorMessagePlacement' => 'inline',
			'asteriskPlacement'    => 'asterisk-right',
		),
		'delete_entry_on_submission' => 'no',
		'appendSurveyResult'         => array( 'enabled' => false, 'showLabel' => false, 'showCount' => false ),
	);
}

/**
 * One email.
 *
 * @param string $name     What it is called in the admin.
 * @param string $to       An address, or the name of a field to read it from.
 * @param bool   $to_field Whether $to names a field rather than an address.
 */
function bw_notification( $name, $to, $to_field, $subject, $message, $reply_to = '' ) {
	return array(
		'name'     => $name,
		'sendTo'   => array(
			'type'    => $to_field ? 'field' : 'email',
			'email'   => $to_field ? '' : $to,
			'field'   => $to_field ? $to : '',
			'routing' => array( array( 'email' => null, 'field' => null, 'operator' => '=', 'value' => null ) ),
		),
		'fromName'  => 'Brightwell Home Cleaning',
		'fromEmail' => brightwell_enquiry_email(),
		'replyTo'   => $reply_to,
		'bcc'       => '',
		'subject'   => $subject,
		'message'   => $message,
		'conditionals' => array( 'status' => false, 'type' => 'all', 'conditions' => array( array( 'field' => null, 'operator' => '=', 'value' => null ) ) ),
		'enabled'      => true,
		'email_template' => '',
	);
}

/* ---------------------------------------------------------------------------
 * Create or update a form.
 * ------------------------------------------------------------------------ */

function bw_upsert_form( $key, $title, array $fields, $submit_text, array $settings, array $notifications, $primary_email ) {
	global $wpdb;

	$forms = $wpdb->prefix . 'fluentform_forms';
	$meta  = $wpdb->prefix . 'fluentform_form_meta';

	$form_fields = wp_json_encode(
		array(
			'fields'       => bw_index_fields( $fields ),
			'submitButton' => bw_submit( $submit_text ),
		)
	);

	// phpcs:disable WordPress.DB.DirectDatabaseQuery
	$form_id = $wpdb->get_var(
		$wpdb->prepare( "SELECT form_id FROM $meta WHERE meta_key = %s AND value = %s LIMIT 1", 'brightwell_form_key', $key )
	);

	if ( $form_id && ! $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $forms WHERE id = %d", $form_id ) ) ) {
		// The form was deleted but its meta was left behind.
		$wpdb->delete( $meta, array( 'form_id' => $form_id ) );
		$form_id = null;
	}

	$row = array(
		'title'       => $title,
		'status'      => 'published',
		'form_fields' => $form_fields,
		'has_payment' => 0,
		'type'        => 'form',
		'created_by'  => 1,
		'updated_at'  => current_time( 'mysql' ),
	);

	if ( $form_id ) {
		$wpdb->update( $forms, $row, array( 'id' => $form_id ) );
		$action = 'updated';
	} else {
		$row['created_at'] = current_time( 'mysql' );
		$wpdb->insert( $forms, $row );
		$form_id = (int) $wpdb->insert_id;
		$action  = 'created';
	}

	// Replace the metas outright. Notifications especially: appending would
	// quietly double every email each time this ran.
	$wpdb->delete( $meta, array( 'form_id' => $form_id ) );

	$wpdb->insert( $meta, array( 'form_id' => $form_id, 'meta_key' => 'formSettings', 'value' => wp_json_encode( $settings ) ) );
	$wpdb->insert( $meta, array( 'form_id' => $form_id, 'meta_key' => 'template_name', 'value' => 'blank_form' ) );
	$wpdb->insert( $meta, array( 'form_id' => $form_id, 'meta_key' => '_primary_email_field', 'value' => $primary_email ) );
	$wpdb->insert( $meta, array( 'form_id' => $form_id, 'meta_key' => 'brightwell_form_key', 'value' => $key ) );

	foreach ( $notifications as $notification ) {
		$wpdb->insert( $meta, array( 'form_id' => $form_id, 'meta_key' => 'notifications', 'value' => wp_json_encode( $notification ) ) );
	}
	// phpcs:enable

	WP_CLI::log( sprintf( '  %-9s #%-3d %s (%d fields, %d emails)', $action, $form_id, $title, count( $fields ), count( $notifications ) ) );

	return $form_id;
}

/* ------------------------------------------------------------------------ */

$thank_you = get_page_by_path( 'thank-you' );
$thank_you_id = $thank_you ? $thank_you->ID : null;

if ( ! $thank_you_id ) {
	WP_CLI::warning( 'No /thank-you/ page yet — forms will show a message in place instead of redirecting.' );
}

$fallback_message = '<p><strong>Thank you.</strong> Your enquiry has reached us and we will send you a fixed price by email within 1 working day.</p>';

$ids = array();

/* ===========================================================================
 * 1. The short quote form — the hero and every service page.
 * ======================================================================== */

$ids['quote-short'] = bw_upsert_form(
	'quote-short',
	'Quote request (short)',
	array(
		bw_text( 'postcode', 'Postcode', array(
			'placeholder' => 'KT1 2AB',
			'class'       => 'bw-ff-half',
			'rules'       => bw_required( 'We need your postcode to know whether we cover you.' ),
			'help'        => '',
		) ),
		bw_select( 'service', 'Service', $services, array(
			'class'           => 'bw-ff-half',
			'rules'           => bw_required( 'Please choose a service.' ),
			'placeholder'     => 'Choose a service',
			// On a service page this is already the right answer.
			'dynamic_default' => '{embed_post.post_title}',
		) ),
		bw_select( 'bedrooms', 'Bedrooms', $bedrooms, array( 'class' => 'bw-ff-half' ) ),
		bw_select( 'bathrooms', 'Bathrooms', $bathrooms, array( 'class' => 'bw-ff-half' ) ),
		bw_email( 'email', 'Email address', array(
			'placeholder' => 'you@example.co.uk',
			'rules'       => bw_required( 'We send the price by email, so we need an address.' ),
		) ),
		bw_text( 'phone', 'Phone number', array(
			'type'        => 'tel',
			'placeholder' => '07700 900123',
			'help'        => 'Optional. We only ring if the email bounces.',
		) ),
		bw_hidden( 'enquiry_source', 'Short form' ),
		bw_turnstile(),
		bw_html( '<p class="bw-ff-small">We only use your details to answer your enquiry. See our <a href="/privacy-policy/">privacy policy</a>. There is nothing to pay now and no card details are taken.</p>' ),
	),
	'Get my quote',
	bw_form_settings( $thank_you_id, $fallback_message ),
	array(
		bw_notification(
			'Office — new short enquiry',
			$office,
			false,
			'New enquiry — {inputs.service} — {inputs.postcode}',
			bw_office_email( 'New enquiry', 'Sent from the short quote form.' ),
			'{inputs.email}'
		),
		bw_notification(
			'Customer — copy of their enquiry',
			'email',
			true,
			'We have your enquiry — Brightwell Home Cleaning',
			bw_customer_quote_email( 'Hello,' )
		),
	),
	'email'
);

/* ===========================================================================
 * 2. The full quote form — /contact/.
 * ======================================================================== */

$regular_only = bw_show_when( 'service', array( 'Regular cleaning' ) );

$ids['quote-full'] = bw_upsert_form(
	'quote-full',
	'Quote request (full)',
	array(
		bw_section( 'What you need', 'The more you tell us, the closer the price will be to the final one.' ),

		bw_select( 'service', 'Which service do you need?', $services, array(
			'rules'           => bw_required( 'Please choose a service.' ),
			'placeholder'     => 'Choose a service',
			// Every "ask for a price" link carries ?service=.
			'dynamic_default' => '{get.service}',
		) ),

		// Only a regular clean has a frequency; asking everyone would be noise.
		bw_radio( 'frequency', 'How often?', array(
			'Weekly'       => 'Weekly',
			'Fortnightly'  => 'Fortnightly',
			'Every 4 weeks' => 'Every 4 weeks',
			'Not sure yet' => 'Not sure yet — tell me what you suggest',
		), array( 'logic' => $regular_only, 'rules' => bw_optional() ) ),

		bw_radio( 'property_empty', 'Will the property be empty?', array(
			'Yes, completely empty' => 'Yes, completely empty',
			'Mostly empty'          => 'Mostly empty',
			'No, still furnished'   => 'No, still furnished',
		), array(
			'logic' => bw_show_when( 'service', array( 'End of tenancy cleaning' ) ),
			'help'  => 'An empty property is both a better clean and a cheaper one.',
		) ),

		bw_section( 'Your home' ),

		bw_select( 'bedrooms', 'Bedrooms', $bedrooms, array( 'class' => 'bw-ff-half', 'rules' => bw_required( 'Please tell us how many bedrooms.' ) ) ),
		bw_select( 'bathrooms', 'Bathrooms', $bathrooms, array( 'class' => 'bw-ff-half', 'rules' => bw_required( 'Please tell us how many bathrooms.' ) ) ),

		bw_select( 'property_type', 'Type of home', array(
			'Flat'     => 'Flat',
			'Terraced' => 'Terraced house',
			'Semi-detached' => 'Semi-detached house',
			'Detached' => 'Detached house',
			'Other'    => 'Something else',
		), array( 'class' => 'bw-ff-half' ) ),

		bw_select( 'floors', 'Floors to clean', array(
			'1' => '1', '2' => '2', '3' => '3', '4 or more' => '4 or more',
		), array( 'class' => 'bw-ff-half' ) ),

		bw_checkbox( 'extras', 'Anything extra?', array(
			'Inside the oven'      => 'Inside the oven',
			'Inside the windows'   => 'Inside the windows',
			'Inside the fridge'    => 'Inside the fridge or freezer',
			'Ironing'              => 'Ironing',
			'Carpets'              => 'Carpet cleaning',
			'Eco kit'              => 'Plant-based products and reusable cloths (£5 a visit)',
		), array( 'help' => 'These are priced separately because they take real time. Tick any and we will put them in the quote.' ) ),

		bw_section( 'Getting in and getting on' ),

		bw_radio( 'access', 'How will your cleaner get in?', array(
			'I will be home'            => 'I will be home',
			'Key safe'                  => 'Key safe',
			'Leave a key with the cleaner' => 'Leave a key with the cleaner',
			'Something else'            => 'Something else',
		), array( 'rules' => bw_required( 'Please tell us how we get in.' ) ) ),

		bw_textarea( 'access_notes', 'Tell us about access', array(
			'rows'        => 3,
			'placeholder' => 'Buzzer code, a neighbour who holds a key, a concierge…',
			'logic'       => bw_show_when( 'access', array( 'Something else' ) ),
			'rules'       => bw_required( 'Please say how we get in.' ),
		) ),

		bw_radio( 'parking', 'Is there parking?', array(
			'Free on the street' => 'Free on the street',
			'Permit needed'      => 'Permit needed',
			'Driveway'           => 'Driveway or off-street',
			'Not sure'           => 'Not sure',
		), array( 'help' => 'A cleaner circling for twenty minutes has twenty minutes less for your kitchen.' ) ),

		bw_radio( 'pets', 'Any pets at home?', array(
			'No'  => 'No',
			'Yes' => 'Yes',
		), array() ),

		bw_text( 'pets_notes', 'Tell us about them', array(
			'placeholder' => 'A nervous cat who hides upstairs…',
			'logic'       => bw_show_when( 'pets', array( 'Yes' ) ),
		) ),

		bw_date( 'preferred_start', 'When would you like us to start?', array(
			'class' => 'bw-ff-half',
			'help'  => 'A rough date is fine. Nothing is booked until you have agreed the price.',
		) ),

		bw_checkbox( 'preferred_days', 'Days that would suit', array(
			'Monday' => 'Monday', 'Tuesday' => 'Tuesday', 'Wednesday' => 'Wednesday',
			'Thursday' => 'Thursday', 'Friday' => 'Friday', 'Any' => 'Any weekday',
		), array( 'display' => 'inline' ) ),

		bw_section( 'About you' ),

		bw_text( 'first_name', 'First name', array( 'class' => 'bw-ff-half', 'rules' => bw_required( 'Please tell us your name.' ) ) ),
		bw_text( 'last_name', 'Last name', array( 'class' => 'bw-ff-half' ) ),
		bw_email( 'email', 'Email address', array(
			'class'       => 'bw-ff-half',
			'placeholder' => 'you@example.co.uk',
			'rules'       => bw_required( 'We send the price by email, so we need an address.' ),
		) ),
		bw_text( 'phone', 'Phone number', array( 'type' => 'tel', 'class' => 'bw-ff-half', 'placeholder' => '07700 900123' ) ),
		bw_text( 'address', 'Address', array( 'placeholder' => '12 Example Road, Kingston upon Thames' ) ),
		bw_text( 'postcode', 'Postcode', array(
			'class'       => 'bw-ff-half',
			'placeholder' => 'KT1 2AB',
			'rules'       => bw_required( 'We need your postcode to know whether we cover you.' ),
		) ),

		bw_textarea( 'message', 'Anything else we should know?', array(
			'rows'        => 4,
			'placeholder' => 'A room you would rather we left alone, a surface that needs care, a deadline…',
		) ),

		bw_consent( 'consent', 'Permission to reply', $consent_text ),
		bw_hidden( 'enquiry_source', 'Full quote form' ),
		bw_turnstile(),
		bw_html( '<p class="bw-ff-small">We only use your details to answer your enquiry and we do not pass them to anyone. See our <a href="/privacy-policy/">privacy policy</a>. There is nothing to pay now, no card details are taken, and nothing is booked until you have agreed the price by email.</p>' ),
	),
	'Send my enquiry',
	bw_form_settings( $thank_you_id, $fallback_message ),
	array(
		bw_notification(
			'Office — new quote enquiry',
			$office,
			false,
			'New quote enquiry — {inputs.service} — {inputs.postcode}',
			bw_office_email( 'New quote enquiry', 'Sent from the full quote form on /contact/.' ),
			'{inputs.email}'
		),
		bw_notification(
			'Customer — copy of their enquiry',
			'email',
			true,
			'We have your enquiry — Brightwell Home Cleaning',
			bw_customer_quote_email( 'Hello {inputs.first_name},' )
		),
	),
	'email'
);

/* ===========================================================================
 * 3. The monthly email.
 * ======================================================================== */

$ids['newsletter'] = bw_upsert_form(
	'newsletter',
	'Newsletter sign-up',
	array(
		bw_text( 'first_name', 'First name', array( 'class' => 'bw-ff-half' ) ),
		bw_email( 'email', 'Email address', array(
			'class'       => 'bw-ff-half',
			'placeholder' => 'you@example.co.uk',
			'rules'       => bw_required( 'Please give us an email address.' ),
		) ),
		// PECR: a marketing list needs consent that is specific, informed and
		// freely given. An unticked box, asked for separately, is all three.
		bw_consent( 'consent', 'Permission to email you', 'Yes, send me the monthly cleaning tips. I can unsubscribe at any time.' ),
		bw_hidden( 'enquiry_source', 'Newsletter' ),
		bw_turnstile(),
	),
	'Sign me up',
	bw_form_settings( null, '<p><strong>You are on the list.</strong> Check your inbox — we have sent you a note confirming it.</p>' ),
	array(
		bw_notification(
			'Office — new subscriber',
			$office,
			false,
			'New newsletter sign-up — {inputs.email}',
			bw_office_email( 'New newsletter sign-up' )
		),
		bw_notification(
			'Customer — welcome',
			'email',
			true,
			'You are on the list — Brightwell Home Cleaning',
			bw_customer_newsletter_email( 'Hello,' )
		),
	),
	'email'
);

/* ===========================================================================
 * 4. Cleaning jobs.
 * ======================================================================== */

$ids['jobs'] = bw_upsert_form(
	'jobs',
	'Cleaning jobs application',
	array(
		bw_section( 'About you' ),
		bw_text( 'first_name', 'First name', array( 'class' => 'bw-ff-half', 'rules' => bw_required( 'Please tell us your name.' ) ) ),
		bw_text( 'last_name', 'Last name', array( 'class' => 'bw-ff-half' ) ),
		bw_email( 'email', 'Email address', array(
			'class' => 'bw-ff-half',
			'rules' => bw_required( 'We reply by email, so we need an address.' ),
		) ),
		bw_text( 'phone', 'Phone number', array( 'type' => 'tel', 'class' => 'bw-ff-half', 'rules' => bw_required( 'Please give us a number we can reach you on.' ) ) ),

		bw_section( 'The work' ),
		bw_select( 'area', 'Where would you like to work?', $towns, array(
			'rules' => bw_required( 'Please choose an area.' ),
		) ),
		bw_radio( 'transport', 'How would you get to jobs?', array(
			'Own car'          => 'Own car',
			'Public transport' => 'Public transport',
			'Bicycle'          => 'Bicycle',
			'On foot'          => 'On foot, locally',
		), array() ),
		bw_checkbox( 'availability', 'When are you available?', array(
			'Monday' => 'Monday', 'Tuesday' => 'Tuesday', 'Wednesday' => 'Wednesday',
			'Thursday' => 'Thursday', 'Friday' => 'Friday', 'Saturday' => 'Saturday',
		), array( 'display' => 'inline', 'rules' => bw_required( 'Please tell us which days you can work.' ) ) ),
		bw_radio( 'hours', 'How many hours a week?', array(
			'Up to 10'   => 'Up to 10',
			'10 to 20'   => '10 to 20',
			'20 to 30'   => '20 to 30',
			'Full time'  => 'Full time',
		), array() ),
		bw_textarea( 'experience', 'Tell us about your experience', array(
			'rows'        => 4,
			'placeholder' => 'Where you have cleaned before, how long for, and anything you are particularly good at.',
			'rules'       => bw_required( 'Please tell us a little about your experience.' ),
		) ),
		// Asked because the law requires the check, and asked plainly.
		bw_radio( 'right_to_work', 'Do you have the right to work in the UK?', array(
			'Yes' => 'Yes',
			'No'  => 'No',
			'Not sure' => 'Not sure',
		), array(
			'rules' => bw_required( 'We have to ask this before we can go further.' ),
			'help'  => 'We check documents in person before anyone starts. It is a legal requirement, not a formality.',
		) ),
		bw_consent( 'consent', 'Permission to reply', 'Yes, Brightwell may use these details to consider my application and reply to me.' ),
		bw_hidden( 'enquiry_source', 'Cleaning jobs' ),
		bw_turnstile(),
		bw_html( '<p class="bw-ff-small">We keep applications for 6 months and then delete them. We will never ask you to pay anything to apply or to start, and we will never ask for your bank details by email. See our <a href="/privacy-policy/">privacy policy</a>.</p>' ),
	),
	'Send my application',
	bw_form_settings( null, '<p><strong>Thank you.</strong> Your application has reached us and a person will read it. We reply to every applicant, usually within 5 working days.</p>' ),
	array(
		bw_notification(
			'Office — job application',
			$office,
			false,
			'Cleaning job application — {inputs.first_name} {inputs.last_name} — {inputs.area}',
			bw_office_email( 'New job application' ),
			'{inputs.email}'
		),
		bw_notification(
			'Applicant — copy of their application',
			'email',
			true,
			'We have your application — Brightwell Home Cleaning',
			bw_customer_jobs_email( 'Hello {inputs.first_name},' )
		),
	),
	'email'
);

update_option( 'brightwell_form_ids', $ids );
WP_CLI::log( "\n  form ids: " . wp_json_encode( $ids ) );
WP_CLI::success( 'Forms built.' );
