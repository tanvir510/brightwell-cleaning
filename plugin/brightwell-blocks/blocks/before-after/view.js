/**
 * Before and after slider.
 *
 * The range input is the control; everything else follows it. That means
 * keyboard support, touch support and screen-reader support come from the
 * browser rather than from us. Under 1 KB, no dependencies.
 */
( function () {
	'use strict';

	function connect( root ) {
		var range = root.querySelector( '.bw-ba__range' );
		if ( ! range ) {
			return;
		}

		function apply() {
			var value = Number( range.value );
			root.style.setProperty( '--bw-ba-pos', value + '%' );
			range.setAttribute(
				'aria-valuetext',
				value + '% of the cleaned photograph shown'
			);
		}

		range.addEventListener( 'input', apply );
		apply();
	}

	function init() {
		document.querySelectorAll( '[data-bw-before-after]' ).forEach( connect );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
