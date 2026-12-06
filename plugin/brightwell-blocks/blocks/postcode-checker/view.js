/**
 * Postcode checker.
 *
 * Compares the outward code (the part before the space) against the prefixes
 * the client set on the block. Nobody is ever told simply "no": a postcode we
 * do not cover gets an invitation to enquire, because the brief is clear that
 * every path leads to the quote form.
 */
( function () {
	'use strict';

	// Covers every current UK format, including the GIR 0AA special case.
	var UK_POSTCODE =
		/^(GIR ?0AA|[A-Z]{1,2}\d[A-Z\d]? ?\d[A-Z]{2})$/i;

	function outwardCode( value ) {
		var clean = value.replace( /\s+/g, '' ).toUpperCase();
		// The inward code is always the final three characters.
		return clean.slice( 0, -3 );
	}

	function connect( root ) {
		var form = root.querySelector( '.bw-postcode__form' );
		var input = root.querySelector( 'input[name="postcode"]' );
		var result = root.querySelector( '.bw-postcode__result' );
		if ( ! form || ! input || ! result ) {
			return;
		}

		var prefixes = ( root.dataset.prefixes || '' )
			.split( ',' )
			.map( function ( p ) {
				return p.trim().toUpperCase();
			} )
			.filter( Boolean );

		function say( state, message ) {
			result.textContent = message;
			result.dataset.state = state;
		}

		form.addEventListener( 'submit', function ( event ) {
			var raw = input.value.trim();

			if ( ! raw ) {
				event.preventDefault();
				say( 'error', 'Please enter your postcode.' );
				input.focus();
				return;
			}

			if ( ! UK_POSTCODE.test( raw ) ) {
				event.preventDefault();
				say( 'error', 'That does not look like a UK postcode. Try something like KT1 2AB.' );
				input.focus();
				return;
			}

			var outward = outwardCode( raw );
			var covered = prefixes.indexOf( outward ) !== -1;

			event.preventDefault();

			if ( covered ) {
				say( 'yes', 'Yes, we cover ' + outward + '. Ask for a quote and we will reply within 1 working day.' );
			} else {
				say(
					'no',
					'Not yet — ' +
						outward +
						' is outside our usual area. Send us an enquiry anyway; we often travel a little further.'
				);
			}
		} );
	}

	function init() {
		document.querySelectorAll( '[data-bw-postcode]' ).forEach( connect );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
