<?php
/**
 * The wording of every email the site sends.
 *
 * Kept apart from the form structure so somebody can change a sentence without
 * reading JSON, and so the two emails for a form sit side by side where their
 * tone can be compared.
 *
 * Every submission sends two: one to the office, one to the customer. The
 * customer's copy is their receipt — it is the only record they have that the
 * enquiry arrived, so it repeats what happens next in plain words.
 *
 * NOTHING in these emails may offer online booking or payment. The journey is
 * always: enquiry, then a fixed price by email, then a reply to agree a day,
 * then payment direct to the cleaner on the day.
 *
 * @package Brightwell
 */

defined( 'ABSPATH' ) || exit;

/** The shell every customer email sits in. */
function bw_email_wrap( $body ) {
	return '<div style="font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;font-size:16px;line-height:1.6;color:#13201C;max-width:600px">'
		. $body
		. '<hr style="border:none;border-top:1px solid #DCE3DF;margin:28px 0">'
		. '<p style="font-size:14px;color:#4A5852;margin:0">'
		. 'Brightwell Home Cleaning<br>'
		. 'Kingston upon Thames<br>'
		. '<a href="tel:+442079460321" style="color:#0B6B5A">020 7946 0321</a> &middot; '
		. '<a href="mailto:' . esc_attr( brightwell_enquiry_email() ) . '" style="color:#0B6B5A">' . esc_html( brightwell_enquiry_email() ) . '</a>'
		. '</p>'
		. '<p style="font-size:13px;color:#4A5852;margin:14px 0 0">'
		. 'You are getting this because you sent us an enquiry. We only use your details to answer it. '
		. 'See our <a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '" style="color:#0B6B5A">privacy policy</a>.'
		. '</p>'
		. '</div>';
}

/** The office copy of any enquiry: the data, and nothing else to read past. */
function bw_office_email( $heading, $lead = '' ) {
	return '<div style="font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;font-size:15px;line-height:1.6;color:#13201C">'
		. '<h2 style="margin:0 0 4px">' . $heading . '</h2>'
		. ( $lead ? '<p style="margin:0 0 16px;color:#4A5852">' . $lead . '</p>' : '' )
		. '<p style="margin:0 0 16px;color:#4A5852">Reply straight to this email and it goes to the customer.</p>'
		. '{all_data}'
		. '<hr style="border:none;border-top:1px solid #DCE3DF;margin:24px 0">'
		. '<p style="font-size:14px;color:#4A5852;margin:0">'
		. 'Sent from {embed_post.permalink}<br>'
		. 'This enquiry is also saved under <strong>Fluent Forms &rarr; Entries</strong>, where its status can be moved '
		. 'from New to Quoted, Accepted, Booked and Done.'
		. '</p>'
		. '</div>';
}

/**
 * What the customer gets after asking for a quote.
 *
 * The greeting is passed in rather than guessed: the short form does not ask
 * for a name, and "Hello ," is worse than "Hello,".
 */
function bw_customer_quote_email( $greeting = 'Hello,' ) {
	return bw_email_wrap(
		'<p style="margin:0 0 16px">' . $greeting . '</p>'
		. '<p style="margin:0 0 16px">Thank you for your enquiry. A person has it &mdash; not an automated system &mdash; '
		. 'and we will read it properly.</p>'
		. '<h3 style="margin:24px 0 8px;font-size:17px">What happens next</h3>'
		. '<ol style="margin:0 0 16px;padding-left:20px">'
		. '<li style="margin-bottom:6px"><strong>We send you a fixed price by email, within 1 working day.</strong> '
		. 'It says exactly what is included and what it costs.</li>'
		. '<li style="margin-bottom:6px"><strong>You reply if you are happy with it</strong>, and we agree a day that suits you.</li>'
		. '<li style="margin-bottom:6px"><strong>You pay your cleaner directly</strong>, after the work is done, by bank transfer or cash.</li>'
		. '</ol>'
		. '<p style="margin:0 0 16px">There is nothing to pay now and nothing to arrange on our website. '
		. 'We will never ask you for bank or card details by email, and nobody will ring you unless you asked us to.</p>'
		. '<h3 style="margin:24px 0 8px;font-size:17px">What you told us</h3>'
		. '<p style="margin:0 0 8px;color:#4A5852">If any of this is wrong, just reply to this email and say so.</p>'
		. '{all_data}'
		. '<p style="margin:24px 0 0">Thanks,<br>The Brightwell team</p>'
	);
}

/** What somebody gets after signing up for the monthly email. */
function bw_customer_newsletter_email( $greeting = 'Hello,' ) {
	return bw_email_wrap(
		'<p style="margin:0 0 16px">' . $greeting . '</p>'
		. '<p style="margin:0 0 16px">You are on the list. We send one email a month: '
		. 'cleaning tips that actually work, and nothing else.</p>'
		. '<p style="margin:0 0 16px">We will not pass your address to anyone, and every email has an '
		. 'unsubscribe link at the bottom. One click and you are off, with no questions.</p>'
		. '<p style="margin:0 0 16px">If you did not sign up for this, ignore this email and you will hear '
		. 'nothing further &mdash; or reply and tell us, and we will remove the address straight away.</p>'
		. '<p style="margin:24px 0 0">Thanks,<br>The Brightwell team</p>'
	);
}

/** What somebody gets after applying for a job. */
function bw_customer_jobs_email( $greeting = 'Hello,' ) {
	return bw_email_wrap(
		'<p style="margin:0 0 16px">' . $greeting . '</p>'
		. '<p style="margin:0 0 16px">Thank you for applying. Your application has reached us and a person will read it.</p>'
		. '<p style="margin:0 0 16px">We reply to every applicant, usually within 5 working days, '
		. 'whether or not we have something at the time. If we do, the next step is a short chat on the phone '
		. 'and then a meeting in person.</p>'
		. '<p style="margin:0 0 16px">We will never ask you to pay anything to apply or to start, and we will never '
		. 'ask for your bank details by email.</p>'
		. '<h3 style="margin:24px 0 8px;font-size:17px">What you sent us</h3>'
		. '{all_data}'
		. '<p style="margin:24px 0 0">Thanks,<br>The Brightwell team</p>'
	);
}
