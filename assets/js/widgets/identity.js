/**
 * سکشن برند: بُریدن قطعهٔ آبیِ زیر لوگو و جایش در نوار روشن، و باز و بسته
 * کردن بخش ادامه.
 *
 * نوک زبانه لبهٔ چپ اسلات لوگو است، پس با عوض شدن لوگو خودش اندازه می‌شود.
 * وقتی ادامه باز است قطعه همان اندازه می‌ماند و نوار زیرش ادامه پیدا می‌کند.
 */
( function () {
	'use strict';

	var S = window.cnckaranShape;

	function Identity( el ) {
		this.el = el;
		this.stage = el.querySelector( '.ck-id__stage' );
		this.plate = el.querySelector( '.ck-id__plate' );
		this.part = el.querySelector( '.ck-id__part' );
		this.logo = el.querySelector( '.ck-id__slot--logo' );
		this.body = el.querySelector( '.ck-id__body' );
		this.fold = el.querySelector( '.ck-id__fold' );
		this.more = el.querySelector( '.ck-id__more' );
		this.passes = el.querySelectorAll( '.ck-id__passes' );
		this.calm = S.media( '(prefers-reduced-motion: reduce)' );
		this.draw();
		el.classList.add( 'is-ready' );
		this.setupFold();
		this.watch();
		this.setupPointer();
	}

	Identity.prototype.prop = function ( name, fallback ) {
		var value = parseFloat( getComputedStyle( this.stage ).getPropertyValue( name ) );
		return isFinite( value ) ? value : fallback;
	};

	Identity.prototype.draw = function () {
		var W = this.stage.clientWidth, H = this.stage.clientHeight;
		if ( ! W ) {
			return;
		}
		var inner = this.part.firstElementChild;
		if ( 1 === this.prop( '--stacked', 0 ) ) {
			// همه‌چیز روی یک کارت آبی است؛ گوشه‌اش با CSS گرد می‌شود
			this.part.style.clipPath = inner.style.clipPath = this.plate.style.clipPath = '';
			this.passes.forEach( function ( svg ) {
				svg.innerHTML = '';
			} );
			return;
		}

		var gap = this.prop( '--ck-id-gap', 10 ), R = this.prop( '--ck-id-r', 28 ), step = this.prop( '--ck-id-step', 7 );
		// نوار تا زیر لوگو و متن؛ هرچه پایین‌تر است بخش ادامه است
		var strip = this.logo.offsetTop + this.logo.offsetHeight + ( parseFloat( getComputedStyle( this.body ).paddingBottom ) || 0 );
		var open = this.fold && this.fold.offsetHeight > 14, h = open ? Math.min( strip, H ) : H;
		var box = this.logo.firstElementChild, tip = Math.max( 0, this.logo.offsetLeft );
		var b = Math.max( 24, Math.min( ( box ? box.offsetHeight : 58 ) / 2 + 13, h / 2 - 10 ) );
		var shapes = S.sideKey( { W: W, H: h, x: Math.min( tip + this.prop( '--ck-id-neck', 104 ), W - 2 * R ), tip: tip, cy: h / 2, a: b * 0.81, b: b, R: R, F: 12, r: 12, gap: gap } );
		var part = shapes[ 0 ], plate = shapes[ 1 ];
		if ( open ) {
			var c = S.grow( part, gap )[ 3 ], r = Math.max( 0, Math.min( R, ( H - c[ 1 ] ) / 2 ) );
			plate.splice( 6, 2, c, [ W, c[ 1 ], r ], [ W, H, R ], [ 0, H, R ] );
		}

		this.plate.style.clipPath = S.clip( plate );
		this.part.style.clipPath = S.clip( part );
		inner.style.clipPath = S.clip( S.grow( part, -1.5 ) );
		if ( this.passes.length ) {
			var html = S.rings( part, gap, step, Math.round( this.prop( '--ck-id-count', 3 ) ), this.prop( '--ck-id-strength', 0.42 ) );
			this.passes[ 1 ].innerHTML = html;
			this.passes[ 0 ].innerHTML = html + ( this.el.classList.contains( 'ck-id--trace' ) ? S.spark( S.grow( part, gap + step ), 'ck-id__spark' ) : '' );
		}
	};

	Identity.prototype.setupFold = function () {
		var self = this, more = this.more;
		if ( ! more ) {
			return;
		}
		var text = more.firstElementChild, words = [ text.textContent, more.dataset.less || text.textContent ];
		var show = function ( open ) {
			self.el.classList.toggle( 'is-open', open );
			more.setAttribute( 'aria-expanded', open );
			text.textContent = words[ open ? 1 : 0 ];
		};
		show( this.el.classList.contains( 'is-open' ) ); // ویرایشگر باز شروع می‌کند
		more.addEventListener( 'click', function () {
			var open = ! self.el.classList.contains( 'is-open' );
			show( open );
			if ( ! open ) {
				// با بسته شدن متن بلند، بازدیدکننده در میانهٔ صفحه رها نشود
				setTimeout( function () {
					self.el.scrollIntoView( { block: 'nearest' } );
				}, self.calm ? 0 : 460 );
			}
		} );
	};

	Identity.prototype.trace = function () {
		if ( ! this.calm && this.el.classList.contains( 'ck-id--trace' ) ) {
			S.trace( this.el );
		}
	};

	Identity.prototype.watch = function () {
		var self = this, el = this.el;
		var redraw = function () {
			self.draw();
		};
		if ( window.ResizeObserver ) {
			this.sizes = new window.ResizeObserver( redraw );
			this.sizes.observe( this.stage );
			this.sizes.observe( this.logo );
			if ( this.logo.firstElementChild ) {
				this.sizes.observe( this.logo.firstElementChild );
			}
		} else {
			window.addEventListener( 'resize', redraw );
		}
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( redraw );
		}
		if ( ! window.IntersectionObserver ) {
			el.classList.add( 'is-in' );
			return;
		}
		// دیده شدن خودِ لوگو ملاک است: بخش بازشده می‌تواند از صفحهٔ گوشی بلندتر باشد
		var seen = false;
		new window.IntersectionObserver( function ( entries ) {
			var now = entries[ entries.length - 1 ].isIntersecting;
			el.classList.toggle( 'is-run', now ); // هر بار که به دید می‌آید یک دور
			if ( now && ! seen ) {
				seen = true;
				el.classList.add( 'is-in' );
				setTimeout( function () {
					self.trace();
				}, 1000 );
			}
		}, { threshold: 0.6 } ).observe( this.logo );
	};

	Identity.prototype.setupPointer = function () {
		var self = this;
		if ( this.calm || ! S.media( '(hover: hover)' ) ) {
			return;
		}
		this.logo.addEventListener( 'pointerenter', function () {
			self.trace();
		} );
		if ( this.el.classList.contains( 'ck-id--light' ) ) {
			S.light( this.stage );
		}
	};

	function init( root ) {
		var found = [];
		( root || document ).querySelectorAll( '[data-ck-id]' ).forEach( function ( el ) {
			if ( ! el.ckIdentity ) {
				el.ckIdentity = new Identity( el );
			}
			found.push( el.ckIdentity );
		} );
		return found;
	}

	window.addEventListener( 'elementor/frontend/init', function () {
		var front = window.elementorFrontend;
		if ( ! front.isEditMode() || ! window.elementorModules ) {
			front.hooks.addAction( 'frontend/element_ready/cnckaran-identity.default', function ( $scope ) {
				init( $scope[ 0 ] );
			} );
			return;
		}
		// ویرایشگر: لوگو بعد از خود سکشن می‌آید و مدام عوض می‌شود
		front.elementsHandler.attachHandler( 'cnckaran-identity', class extends window.elementorModules.frontend.handlers.Base {
			onInit( ...args ) {
				super.onInit( ...args );
				this.identity = init( this.$element[ 0 ] )[ 0 ];
				if ( ! this.identity ) {
					return;
				}
				this.redraw = () => {
					clearTimeout( this.timer );
					this.timer = setTimeout( () => this.identity.draw(), 60 );
				};
				this.changes = new window.MutationObserver( this.redraw );
				this.changes.observe( this.identity.logo, { childList: true, subtree: true, characterData: true } );
				// عنصری پنهان که عرضش از عددهای تب استایل ساخته می‌شود؛ هرکدام عوض شود اندازه‌اش عوض می‌شود
				var ruler = document.createElement( 'span' );
				ruler.style.cssText = 'position:absolute;visibility:hidden;height:1px;width:calc(var(--ck-id-gap) + var(--ck-id-r)*1.37 + var(--ck-id-neck)*1.73 + (var(--ck-id-step)*2.1 + var(--ck-id-count)*3.3 + var(--ck-id-strength)*97)*1px)';
				this.identity.stage.appendChild( ruler );
				this.style = new window.ResizeObserver( this.redraw );
				this.style.observe( ruler );
				this.redraw();
			}
			onDestroy( ...args ) {
				[ this.changes, this.style ].forEach( ( watcher ) => watcher && watcher.disconnect() );
				super.onDestroy( ...args );
			}
		} );
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init();
		} );
	} else {
		init();
	}

	window.cnckaranIdentity = { init: init };
}() );
