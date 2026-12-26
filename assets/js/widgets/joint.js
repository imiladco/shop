/**
 * سکشن دوتکه: بُریدن قطعهٔ آبی و جایش در صفحهٔ سرمه‌ای.
 *
 * کنار هم: زبانه تا انتهای آخرین سطر تیتر کشیده می‌شود، پس با عوض شدن متن
 * خودش اندازه می‌گیرد. روی هم: زبانه پایین می‌آید و اولین ویجت صفحهٔ
 * سرمه‌ای (پیام‌رسان‌ها) را در بر می‌گیرد.
 */
( function () {
	'use strict';

	var S = window.cnckaranShape;

	/** زبانه رو به پایین تا عمق d، به نیم‌عرض root */
	function downKey( o ) {
		var c = o.W / 2, tip = o.root + 11;
		var part = [ [ 0, 0, o.R ], [ o.W, 0, o.R ], [ o.W, o.y, o.R ], [ c + o.root, o.y, o.F, 1 ], [ c + tip, o.d, 18 ], [ c - tip, o.d, 18 ], [ c - o.root, o.y, o.F, 1 ], [ 0, o.y, o.R ] ];
		var g = S.grow( part, o.gap );
		return [ part, [ [ 0, g[ 7 ][ 1 ], o.R * 0.7 ], g[ 6 ], g[ 5 ], g[ 4 ], g[ 3 ], [ o.W, g[ 2 ][ 1 ], o.R * 0.7 ], [ o.W, o.H, o.R ], [ 0, o.H, o.R ] ] ];
	}

	function Joint( el ) {
		this.el = el;
		this.stage = el.querySelector( '.ck-jo__stage' );
		this.plate = el.querySelector( '.ck-jo__plate' );
		this.part = el.querySelector( '.ck-jo__part' );
		this.slots = el.querySelectorAll( '.ck-jo__slot' );
		this.passes = el.querySelectorAll( '.ck-jo__passes' );
		this.calm = S.media( '(prefers-reduced-motion: reduce)' );
		this.draw();
		el.classList.add( 'is-ready' );
		this.watch();
		this.setupPointer();
	}

	Joint.prototype.prop = function ( name, fallback ) {
		var value = parseFloat( getComputedStyle( this.stage ).getPropertyValue( name ) );
		return isFinite( value ) ? value : fallback;
	};

	/** آخرین سطر اولین تیترِ قطعه؛ اگر تیتری نباشد null */
	Joint.prototype.lastLine = function () {
		var title = this.slots[ 0 ].querySelector( 'h1, h2, h3, h4, h5, h6, .ck-sh__title, .elementor-heading-title' );
		if ( ! title ) {
			return null;
		}
		var walker = document.createTreeWalker( title, 4 ), node, last = null; // 4 = متن
		while ( ( node = walker.nextNode() ) ) {
			if ( node.nodeValue.trim() ) {
				last = node;
			}
		}
		if ( ! last ) {
			return null;
		}
		var range = document.createRange();
		range.selectNodeContents( last );
		// متن فارسی و لاتین کنار هم چند تکه می‌شود؛ همهٔ تکه‌های پایین‌ترین سطر با هم
		var rects = Array.prototype.slice.call( range.getClientRects() );
		var low = rects.reduce( function ( max, rect ) {
			return Math.max( max, rect.bottom );
		}, -Infinity );
		rects = rects.filter( function ( rect ) {
			return rect.bottom > low - rect.height / 2;
		} );
		if ( ! rects.length ) {
			return null;
		}
		var left = Math.min.apply( null, rects.map( function ( rect ) {
			return rect.left;
		} ) );
		// نسبت به خود اسلات، تا وسط انیمیشنِ جا افتادن هم درست باشد
		var box = this.slots[ 0 ].getBoundingClientRect();
		return {
			left: this.slots[ 0 ].offsetWidth - ( box.right - left ),
			middle: rects[ 0 ].top - box.top + rects[ 0 ].height / 2,
			size: parseFloat( getComputedStyle( last.parentNode ).fontSize ) || 40,
		};
	};

	/** اولین ویجت یا کانتینرِ صفحهٔ سرمه‌ای */
	Joint.prototype.findKey = function () {
		var box = this.slots[ 1 ].querySelector( '.e-con' );
		box = box && ( box.querySelector( ':scope > .e-con-inner' ) || box );
		var key = null;
		Array.prototype.some.call( box ? box.children : [], function ( child ) {
			if ( child.classList.contains( 'elementor-element' ) && child.dataset.element_type ) {
				key = child;
			}
			return key;
		} );
		if ( key !== this.key ) {
			if ( this.key ) {
				this.key.classList.remove( 'ck-jo__key' );
			}
			if ( key ) {
				key.classList.add( 'ck-jo__key' );
			}
			this.key = key;
		}
		return key;
	};

	Joint.prototype.top = function ( node ) {
		var y = 0;
		while ( node && node !== this.stage ) {
			y += node.offsetTop;
			node = node.offsetParent;
		}
		return y;
	};

	Joint.prototype.draw = function () {
		var stage = this.stage;
		if ( ! stage.clientWidth || ! this.slots[ 1 ] ) {
			return;
		}
		var key = this.findKey(), stacked = 1 === this.prop( '--stacked', 0 );
		var gap = this.prop( '--ck-jo-gap', 10 ), R = this.prop( '--ck-jo-r', 28 ), W = stage.clientWidth, H, shapes;
		var F = R > 24 ? 20 : 14;

		if ( ! stacked ) {
			var x = W - this.slots[ 0 ].offsetWidth, line = this.lastLine(), f = line ? line.size : 44;
			var tip = Math.min( x - this.prop( '--ck-jo-tongue', 60 ), line ? line.left + x - Math.min( 38, f * 0.7 ) : x );
			tip = Math.max( tip, 40 );
			stage.style.setProperty( '--tongue', x - tip + 'px' );
			H = stage.clientHeight;
			line = line ? this.lastLine() : null; // زبانه ارتفاع سکشن را عوض کرده باشد
			var cy = line ? line.middle + f * 0.06 : H / 2;
			var b = Math.max( 24, Math.min( f * 1.14, cy - 10, H - cy - 10 ) );
			shapes = S.sideKey( { W: W, H: H, x: x, tip: tip, cy: cy, a: b * 0.74, b: b, R: R, F: F, r: 18, gap: gap } );
		} else {
			H = stage.clientHeight;
			var head = this.slots[ 0 ], y = head.offsetTop + head.offsetHeight + 12;
			if ( key ) {
				shapes = downKey( { W: W, H: H, y: y, d: Math.min( H - gap - 20, this.top( key ) + key.offsetHeight ), root: Math.min( W / 2 - 2 * R, key.offsetWidth / 2 + ( W <= 608 ? 8 : 12 ) ), R: R, F: F, gap: gap } );
			} else {
				shapes = downKey( { W: W, H: H, y: y, d: y + 30, root: 60, R: R, F: F, gap: gap } );
			}
		}

		this.plate.style.clipPath = S.clip( shapes[ 1 ] );
		this.part.style.clipPath = S.clip( shapes[ 0 ] );
		this.part.firstElementChild.style.clipPath = S.clip( S.grow( shapes[ 0 ], -1.5 ) );
		this.drawPasses( shapes[ 0 ], gap, stacked );
	};

	/** مسیرهای موازی که ابزار دور زبانه می‌زند */
	Joint.prototype.drawPasses = function ( part, gap, stacked ) {
		if ( ! this.passes.length ) {
			return;
		}
		var step = this.prop( '--step', 15 ), count = Math.round( this.prop( '--count', 18 ) ), strength = this.prop( '--ck-jo-strength', 0.5 );
		var html = S.rings( part, gap, step, count, strength );
		this.passes[ 1 ].innerHTML = html;
		if ( ! stacked && this.el.classList.contains( 'ck-jo--trace' ) ) {
			html += S.spark( S.grow( part, gap + step ), 'ck-jo__spark' );
		}
		this.passes[ 0 ].innerHTML = html;
	};

	Joint.prototype.trace = function () {
		if ( ! this.calm && this.el.classList.contains( 'ck-jo--trace' ) ) {
			S.trace( this.el );
		}
	};

	Joint.prototype.watch = function () {
		var self = this, el = this.el;
		var redraw = function () {
			self.draw();
		};
		if ( window.ResizeObserver ) {
			this.sizes = new window.ResizeObserver( redraw );
			this.sizes.observe( this.stage );
			Array.prototype.forEach.call( this.slots, function ( slot ) {
				self.sizes.observe( slot );
			} );
			var title = this.slots[ 0 ].querySelector( '.elementor-widget' );
			if ( title ) {
				this.sizes.observe( title );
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
		var seen = new window.IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				seen.disconnect();
				el.classList.add( 'is-in' );
				setTimeout( function () {
					self.trace();
				}, 1000 );
			}
		}, { threshold: 0.4 } );
		seen.observe( this.stage );
	};

	Joint.prototype.setupPointer = function () {
		var self = this, stage = this.stage;
		if ( this.calm || ! S.media( '(hover: hover)' ) ) {
			return;
		}
		this.slots[ 0 ].addEventListener( 'pointerover', function () {
			self.trace();
		} );
		if ( this.el.classList.contains( 'ck-jo--light' ) ) {
			S.light( stage );
		}
	};

	function init( root ) {
		var found = [];
		( root || document ).querySelectorAll( '[data-ck-jo]' ).forEach( function ( el ) {
			if ( ! el.ckJoint ) {
				el.ckJoint = new Joint( el );
			}
			found.push( el.ckJoint );
		} );
		return found;
	}

	window.addEventListener( 'elementor/frontend/init', function () {
		var front = window.elementorFrontend;
		if ( ! front.isEditMode() || ! window.elementorModules ) {
			front.hooks.addAction( 'frontend/element_ready/cnckaran-joint.default', function ( $scope ) {
				init( $scope[ 0 ] );
			} );
			return;
		}
		// ویرایشگر: محتوای کانتینرها بعد از خود سکشن می‌آید و مدام عوض می‌شود
		front.elementsHandler.attachHandler( 'cnckaran-joint', class extends window.elementorModules.frontend.handlers.Base {
			onInit( ...args ) {
				super.onInit( ...args );
				this.joint = init( this.$element[ 0 ] )[ 0 ];
				if ( ! this.joint ) {
					return;
				}
				this.redraw = () => {
					clearTimeout( this.timer );
					this.timer = setTimeout( () => this.joint.draw(), 60 );
				};
				this.changes = new window.MutationObserver( this.redraw );
				this.joint.slots.forEach( ( slot ) => this.changes.observe( slot, { childList: true, subtree: true, characterData: true } ) );
				this.watchStyle();
				this.redraw();
			}
			/** عنصری پنهان که عرضش از همهٔ عددهای تب استایل ساخته می‌شود؛ هرکدام عوض شود اندازه‌اش عوض می‌شود */
			watchStyle() {
				var ruler = document.createElement( 'span' );
				ruler.style.cssText = 'position:absolute;visibility:hidden;height:1px;width:calc(var(--ck-jo-gap) + var(--ck-jo-r)*1.37 + var(--ck-jo-tongue)*1.73 + (var(--step)*2.1 + var(--count)*3.3 + var(--ck-jo-strength)*97)*1px)';
				this.joint.stage.appendChild( ruler );
				this.style = new window.ResizeObserver( this.redraw );
				this.style.observe( ruler );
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

	window.cnckaranJoint = { init: init };
}() );
