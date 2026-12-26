/**
 * فهرست لینک: روی صفحهٔ کوچک تا می‌شود و روی بقیه باز می‌ماند.
 * نقطهٔ شکست از خود المنتور می‌آید (data-fold).
 */
( function () {
	'use strict';

	function init( root ) {
		( root || document ).querySelectorAll( '.ck-ln[data-fold]' ).forEach( function ( el ) {
			var group = el.querySelector( 'details' );
			if ( el.ckReady || ! group || ! window.matchMedia ) {
				return;
			}
			el.ckReady = true;

			var small = window.matchMedia( '(max-width: ' + parseInt( el.getAttribute( 'data-fold' ), 10 ) + 'px)' );
			var head = group.querySelector( 'summary' );
			var apply = function () {
				el.classList.toggle( 'is-foldable', small.matches );
				group.open = ! small.matches;
				// روی دسکتاپ عنوان دکمه نیست؛ صفحه‌کلید هم نباید رویش بایستد
				if ( small.matches ) {
					head.removeAttribute( 'tabindex' );
				} else {
					head.setAttribute( 'tabindex', '-1' );
				}
			};
			apply();
			if ( small.addEventListener ) {
				small.addEventListener( 'change', apply );
			} else {
				small.addListener( apply );
			}
		} );
	}

	window.addEventListener( 'elementor/frontend/init', function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/cnckaran-links.default', function ( $scope ) {
			init( $scope[ 0 ] );
		} );
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init();
		} );
	} else {
		init();
	}

	window.cnckaranLinks = { init: init };
}() );
