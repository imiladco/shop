/**
 * برندها: اسکلتون هر کاشی تا رسیدن لوگویش، و رسیدن صفحه‌کلید به ردیف
 * کشیدنی (فقط وقتی واقعاً چیزی برای کشیدن هست).
 */
( function () {
	'use strict';

	function init( root ) {
		( root || document ).querySelectorAll( '[data-ck-br]' ).forEach( function ( el ) {
			if ( el.ckReady ) {
				return;
			}
			el.ckReady = true;

			el.querySelectorAll( '.has-logo' ).forEach( function ( item ) {
				var img = item.querySelector( 'img' );
				if ( ! img || img.complete ) {
					return;
				}
				var done = function () {
					item.classList.remove( 'is-loading' );
				};
				item.classList.add( 'is-loading' );
				img.addEventListener( 'load', done, { once: true } );
				img.addEventListener( 'error', done, { once: true } );
			} );

			var list = el.querySelector( '.ck-br__list' );
			var reach = function () {
				if ( list.scrollWidth > list.clientWidth + 1 && getComputedStyle( list ).overflowX === 'auto' ) {
					list.setAttribute( 'tabindex', '0' );
				} else {
					list.removeAttribute( 'tabindex' );
				}
			};
			if ( window.ResizeObserver ) {
				new window.ResizeObserver( reach ).observe( list );
			} else {
				reach();
			}
		} );
	}

	window.addEventListener( 'elementor/frontend/init', function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/cnckaran-brands.default', function ( $scope ) {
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

	window.cnckaranBrands = { init: init };
}() );
