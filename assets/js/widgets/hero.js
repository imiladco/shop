/**
 * اسلایدر هیرو.
 *
 * قطعهٔ آبی و جایش در عکس از یک فهرست عدد ساخته می‌شوند (shape.js). برای
 * تعویض اسلاید، قطعه یا به صفحهٔ کامل باز می‌شود و پشت آن شکل بعدی جا عوض
 * می‌کند و دوباره بسته می‌شود.
 *
 * زمان‌سنج خود انیمیشن CSS است (.ck-he__clock)؛ پس مکث هاور، تب پنهان و
 * «کاهش حرکت» همه یک جا کنترل می‌شوند و تایمر جدایی نیست.
 */
( function () {
	'use strict';

	var S = window.cnckaranShape;
	var CORNER = 1150; // عرض طرح
	var SMALL = 608;

	function media( query ) {
		return !! ( window.matchMedia && window.matchMedia( query ).matches );
	}

	/* ---------- شکل‌ها ---------- */

	/** بلوک با زبانه روی خط وسطش */
	function dovetail( W, H, k, R, cover ) {
		var x = cover ? -60 : W - 440 * k, cy = 178 * k, b = cover ? H + 60 : 300 * k, tip = x - 170 * k, F = 22 * k + 2;
		return [ [ x, 0, R ], [ W, 0, R ], [ W, b, R ], [ x, b, R ], [ x, cy + 74 * k, F, 1 ], [ tip, cy + 102 * k, 18 * k + 2 ], [ tip, cy - 102 * k, 18 * k + 2 ], [ x, cy - 74 * k, F, 1 ] ];
	}

	/** فلنج: قرصی که از گوشه بیرون زده؛ لبه‌اش پنج کمان است تا مثل زبانه هشت گوشه داشته باشد */
	var DISC = { x: 198, y: -30, r: 380, from: 78, to: -24 };

	function polar( W, k, r, deg ) {
		var a = deg * Math.PI / 180;
		return [ W - DISC.x * k - Math.sin( a ) * r * k, DISC.y * k + Math.cos( a ) * r * k ];
	}

	function flange( W, H, k, R, cover ) {
		var r = cover ? Math.hypot( W, H ) * 1.3 / k : DISC.r, step = ( DISC.from - DISC.to ) / 5, far = r / Math.cos( step * Math.PI / 360 );
		var rim = [ 4, 3, 2, 1, 0 ].map( function ( i ) {
			var p = polar( W, k, far, DISC.from - step * ( i + 0.5 ) );
			return [ p[ 0 ], p[ 1 ], r * k, 0, 1 ];
		} );
		var a = polar( W, k, r, DISC.from ), b = polar( W, k, r, DISC.to ), v = rim[ 4 ], w = rim[ 0 ];
		return [ [ a[ 0 ] + ( a[ 0 ] - v[ 0 ] ) * a[ 1 ] / ( v[ 1 ] - a[ 1 ] ), 0, R * 0.8 ], [ W, 0, R ], [ W, b[ 1 ] + ( b[ 1 ] - w[ 1 ] ) * ( W - b[ 0 ] ) / ( b[ 0 ] - w[ 0 ] ), R * 0.8 ] ].concat( rim );
	}

	function bores( W, k, open ) {
		return [ -14, 26, 66 ].map( function ( d ) {
			var p = polar( W, k, 333, d - ( open ? 0 : 40 ) );
			return [ p[ 0 ], p[ 1 ], open ? 23 * k : 0 ];
		} );
	}

	/** هشت‌ضلعی پخ‌خوردهٔ لوگو؛ [فاصله از راست، عمق، شعاع] */
	var OCTAGON = [ [ 488, 0, 26 ], [ 0, 0, 28 ], [ 0, 300, 28 ], [ 488, 300, 20 ], [ 600, 188, 14 ], [ 600, 163, 0 ], [ 600, 137, 0 ], [ 600, 112, 14 ] ];

	function octagon( W, H, k, R, cover ) {
		var m = k * ( cover ? 5 : 1 );
		return OCTAGON.map( function ( p, i ) {
			return 1 === i ? [ W, 0, R ] : [ W - p[ 0 ] * m, p[ 1 ] * m, p[ 2 ] * m ];
		} );
	}

	/** نواری موازی دماغهٔ هشت‌ضلعی، از فاصلهٔ a تا b */
	function stripe( W, k, a, b ) {
		var side = function ( d ) {
			var s = d * Math.SQRT2;
			return [ [ 488 + s, 0 ], [ 600 + d, 112 + d - s ], [ 600 + d, 188 - d + s ], [ 488 + s, 300 ] ];
		};
		var round = [ 0, 14, 14, 0, 0, 10, 10, 0 ];
		return side( b ).concat( side( a ).reverse() ).map( function ( p, i ) {
			return [ W - p[ 0 ] * k, p[ 1 ] * k, round[ i ] * k ];
		} );
	}

	var FORMS = { dovetail: dovetail, flange: flange, octagon: octagon };

	/** جای هر سطر عنوان در هر شکل، در مقیاس کامل: [سطر اول، سطر دوم] */
	var ROOM = { dovetail: [ 372, 536 ], octagon: [ 460, 520 ], flange: [ 455, 455 ] };

	/* ---------- ویجت ---------- */

	function Hero( el ) {
		this.el = el;
		this.stage = el.querySelector( '.ck-he__stage' );
		this.pic = el.querySelector( '.ck-he__pic' );
		this.seat = el.querySelector( '.ck-he__seat' );
		this.face = this.seat.firstElementChild;
		this.trim = el.querySelectorAll( '.ck-he__trim i' );
		this.box = el.querySelector( '.ck-he__slides' );
		this.probe = el.querySelector( '.ck-he__probe' );
		this.pager = el.querySelector( '.ck-he__pager' );
		this.clock = el.querySelector( '.ck-he__clock' );
		this.play = el.querySelector( '[data-play]' );
		this.dots = Array.from( el.querySelectorAll( '[data-to]' ) );
		this.slides = Array.from( this.box.children );
		this.images = Array.from( el.querySelectorAll( '.ck-he__img' ) );
		try {
			this.cfg = JSON.parse( el.getAttribute( 'data-ck-he' ) );
		} catch ( e ) {
			this.cfg = {};
		}
		this.forms = this.cfg.forms || [ 'dovetail' ];
		this.shots = this.cfg.images || [];
		this.calm = media( '(prefers-reduced-motion: reduce)' );
		this.at = 0;
		this.landed = 0;
		// شکلی که قطعه همین حالا دارد؛ صفحهٔ کامل روی یکی از شکل‌ها باز می‌شود
		this.form = FORMS[ this.forms[ 0 ] ] ? this.forms[ 0 ] : 'dovetail';

		this.setupImage();
		this.redraw();
		this.stage.classList.toggle( 'is-full', this.forms[ 0 ] === 'plate' );
		el.classList.add( 'is-ready' );
		this.watchSize();
		this.setupPointer();
		this.setupPager();
	}

	Hero.prototype.setupImage = function () {
		var el = this.el, img = this.images[ 0 ];
		if ( ! img || img.complete ) {
			return;
		}
		var done = function () {
			el.classList.remove( 'is-loading' );
		};
		el.classList.add( 'is-loading' );
		img.addEventListener( 'load', done, { once: true } );
		img.addEventListener( 'error', done, { once: true } );
	};

	Hero.prototype.number = function ( node, property, fallback ) {
		var value = node && parseFloat( getComputedStyle( node )[ property ] );
		return isFinite( value ) ? value : fallback;
	};

	Hero.prototype.draw = function () {
		var W = this.stage.clientWidth, H = this.stage.clientHeight;
		if ( ! W || ! H ) {
			return; // داخل تب یا پاپ‌آپ بسته؛ ResizeObserver خبر می‌دهد
		}

		var radius = this.number( this.probe, 'width', 28 ), space = this.number( this.probe, 'height', 10 );
		var scale = this.number( this.probe && this.probe.firstElementChild, 'width', 100 ) / 100;
		var small = W <= SMALL;
		var k = Math.min(
			Math.min( 1, small ? W / 800 : W / CORNER + 0.1 ) * scale,
			( W - 12 ) / 625,
			Math.max( 0.2, ( H - this.footSpace( H ) - ( small ? 16 : 20 ) ) / 350 )
		);
		var gap = space / 2 * ( 1 + k ), R = Math.max( Math.min( 18, radius ), radius * k );
		var plate = this.stage.dataset.form === 'plate';
		var form = FORMS[ this.form ], part = form( W, H, k, R ), now = plate ? form( W, H, k, R, true ) : part;
		var o = S.grow( part, gap ), holes = bores( W, k, ! plate && this.form === 'flange' );
		var top = o[ 7 ][ 0 ] + ( o[ 0 ][ 0 ] - o[ 7 ][ 0 ] ) * o[ 7 ][ 1 ] / ( o[ 7 ][ 1 ] - o[ 0 ][ 1 ] );
		var side = o[ 3 ][ 1 ] + ( o[ 2 ][ 1 ] - o[ 3 ][ 1 ] ) * ( W - o[ 3 ][ 0 ] ) / ( o[ 2 ][ 0 ] - o[ 3 ][ 0 ] );
		var ring = function ( extra ) {
			return holes.map( function ( h ) {
				return [ h[ 0 ], h[ 1 ], h[ 2 ] && h[ 2 ] + extra ];
			} );
		};

		this.k = k;
		this.stage.style.setProperty( '--u', k + 'px' );
		this.stage.style.setProperty( '--edge', R + 'px' );
		this.pic.style.clipPath = S.clip( [ [ 0, 0, R ], [ top, 0, R * ( this.form === 'octagon' ? 0.2 : 0.7 ) ], o[ 7 ], o[ 6 ], o[ 5 ], o[ 4 ], o[ 3 ], [ W, side, R * 0.7 ], [ W, H, R ], [ 0, H, R ] ], ring( 0.5 ) );
		this.seat.style.clipPath = S.clip( now, holes );
		this.face.style.clipPath = S.clip( S.grow( now, -1.5 ), ring( 1.5 ) );
		[ [ 23, 32 ], [ 43, 46 ] ].forEach( function ( band, i ) {
			if ( this.trim[ i ] ) {
				this.trim[ i ].style.clipPath = S.clip( stripe( W, k, band[ 0 ], band[ 1 ] ) );
			}
		}, this );
		this.fitTitles( W, k, small );
	};

	/** بلندترین «متن و دکمه‌ها» از پایین قاب؛ قطعه نباید رویش بیفتد */
	Hero.prototype.footSpace = function ( H ) {
		var space = 0;
		this.box.querySelectorAll( '.ck-he-foot' ).forEach( function ( foot ) {
			if ( foot.offsetHeight && getComputedStyle( foot ).position === 'absolute' ) {
				space = Math.max( space, H - foot.offsetTop );
			}
		} );
		return Math.min( space, H * 0.7 );
	};

	/** عنوانی که از قطعه بیرون می‌زند کوچک می‌شود؛ عنوان کوتاه دست نمی‌خورد */
	Hero.prototype.fitTitles = function ( W, k, small ) {
		this.slides.forEach( function ( slide ) {
			var full = W / k - 96;
			var part = slide.querySelector( '.ck-he-part' );
			// قطعهٔ کوچک، فاصلهٔ ثابت: هر چه عنوان بیشتر از ۴۸ واحد طرح تو نشسته از جایش کم می‌شود
			var inset = Math.max( 0, this.number( part, 'right', 0 ) / k - 48 );
			var room = ROOM[ slide.dataset.form ] || [ slide.querySelector( '.ck-he-side' ) && ! small ? full / 2 : full ];
			slide.querySelectorAll( '.ck-ht' ).forEach( function ( title ) {
				title.style.setProperty( '--fit', 1 );
				var lines = title.querySelectorAll( '.ck-ht__line' );
				var fit = 1;
				lines.forEach( function ( line, i ) {
					var width = line.firstElementChild.offsetWidth / k;
					var space = ( 1 === lines.length || room.length < 2 ? room[ room.length - 1 ] : room[ i ] ) - inset;
					if ( width > space ) {
						fit = Math.min( fit, space / width );
					}
				} );
				title.style.setProperty( '--fit', Math.max( 0.3, fit ).toFixed( 3 ) );
			} );
		}, this );
	};

	/** رسم بدون انیمیشن (تغییر اندازه، شروع) */
	Hero.prototype.redraw = function () {
		var stage = this.stage;
		stage.classList.add( 'is-swap' );
		this.draw();
		void getComputedStyle( this.seat ).clipPath;
		( window.requestAnimationFrame || setTimeout )( function () {
			stage.classList.remove( 'is-swap' );
		} );
	};

	Hero.prototype.watchSize = function () {
		var self = this;
		if ( ! window.ResizeObserver ) {
			window.addEventListener( 'resize', function () {
				self.redraw();
			} );
			return;
		}
		// probe هم دیده می‌شود، پس تغییر گردی، شکاف و مقیاس در ویرایشگر فوری است
		this.sizes = new window.ResizeObserver( function () {
			if ( ! self.el.isConnected ) {
				self.sizes.disconnect();
				return;
			}
			self.redraw();
		} );
		[ this.stage, this.probe, this.probe && this.probe.firstElementChild ].forEach( function ( node ) {
			if ( node ) {
				self.sizes.observe( node );
			}
		} );
		this.watchContent();
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( function () {
				self.redraw();
			} );
		}
	};

	/** متن پایین هر اسلاید؛ ویرایشگر با هر تغییر محتوا دوباره صدایش می‌زند و عنوان‌ها را هم می‌خواهد */
	Hero.prototype.watchContent = function ( titles ) {
		var sizes = this.sizes;
		if ( sizes ) {
			this.box.querySelectorAll( '.ck-he-foot' + ( titles ? ', .ck-ht__line > span' : '' ) ).forEach( function ( node ) {
				sizes.observe( node );
			} );
		}
	};

	Hero.prototype.setForm = function ( form ) {
		if ( FORMS[ form ] && form !== this.form ) {
			this.form = form;
			this.stage.classList.add( 'is-swap' );
			this.draw();
			[ this.pic, this.seat, this.face ].forEach( function ( node ) {
				void getComputedStyle( node ).clipPath;
			} );
			this.stage.classList.remove( 'is-swap' );
		}
		this.stage.dataset.form = form;
		this.draw();
	};

	/* ---------- تعویض اسلاید ---------- */

	Hero.prototype.show = function ( n ) {
		var total = this.slides.length, self = this;
		n = ( n + total ) % total;
		if ( n === this.at ) {
			return;
		}
		var direct = ! this.calm && this.forms[ this.at ] !== 'plate' && this.forms[ n ] !== 'plate';
		this.at = n;
		clearTimeout( this.turning );
		this.dots.forEach( function ( dot, i ) {
			if ( i === n ) {
				dot.setAttribute( 'aria-current', 'true' );
			} else {
				dot.removeAttribute( 'aria-current' );
			}
		} );
		this.slides.forEach( function ( node ) {
			node.classList.remove( 'is-on' );
		} );
		this.restartClock();
		this.stage.classList.toggle( 'is-quick', direct );
		if ( ! direct ) {
			this.land();
			return;
		}
		this.setForm( 'plate' );
		this.turning = setTimeout( function () {
			self.land();
		}, 520 );
	};

	Hero.prototype.land = function () {
		var shot = this.shots[ this.at ], form = this.forms[ this.at ];
		this.landed = performance.now();
		this.stage.classList.remove( 'is-aim', 'is-quick' );
		this.stage.classList.toggle( 'is-full', form === 'plate' );
		this.setForm( form );
		if ( null !== shot && undefined !== shot ) {
			this.images.forEach( function ( img, i ) {
				img.classList.toggle( 'is-on', i === shot );
			} );
		}
		this.slides[ this.at ].classList.add( 'is-on' );
	};

	/* ---------- پخش ---------- */

	Hero.prototype.restartClock = function () {
		if ( this.clock ) {
			this.clock.classList.remove( 'is-run' );
			void this.clock.offsetWidth;
			this.clock.classList.add( 'is-run' );
		}
	};

	Hero.prototype.hold = function ( held ) {
		this.el.classList.toggle( 'is-held', held );
		this.box.setAttribute( 'aria-live', held ? 'polite' : 'off' );
		if ( this.play ) {
			this.play.setAttribute( 'aria-label', this.play.getAttribute( held ? 'data-start' : 'data-stop' ) );
		}
	};

	Hero.prototype.setupPager = function () {
		var self = this, el = this.el;
		if ( ! this.pager ) {
			return;
		}
		// ورق زدن فقط زمان را از نو می‌شمارد؛ توقف کارِ دکمهٔ توقف است
		var go = function ( n ) {
			self.box.setAttribute( 'aria-live', 'polite' );
			self.show( n );
		};

		this.dots.forEach( function ( dot, i ) {
			dot.addEventListener( 'click', function () {
				go( i );
			} );
		} );
		el.querySelectorAll( '[data-turn]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				go( self.at + Number( button.dataset.turn ) );
			} );
		} );
		this.pager.addEventListener( 'keydown', function ( e ) {
			var step = { ArrowLeft: 1, ArrowRight: -1 }[ e.key ];
			if ( step ) {
				e.preventDefault();
				go( self.at + step );
			}
		} );

		if ( this.cfg.swipe ) {
			var x = 0, y = 0;
			this.stage.addEventListener( 'touchstart', function ( e ) {
				x = e.touches[ 0 ].clientX;
				y = e.touches[ 0 ].clientY;
			}, { passive: true } );
			this.stage.addEventListener( 'touchend', function ( e ) {
				var dx = e.changedTouches[ 0 ].clientX - x, dy = e.changedTouches[ 0 ].clientY - y;
				if ( Math.abs( dx ) > 48 && Math.abs( dx ) > Math.abs( dy ) * 1.5 ) {
					go( self.at + ( dx > 0 ? 1 : -1 ) );
				}
			}, { passive: true } );
		}

		this.hold( ! this.cfg.autoplay || this.calm );
		if ( ! this.cfg.autoplay ) {
			return;
		}
		if ( this.play ) {
			this.play.addEventListener( 'click', function () {
				self.hold( ! el.classList.contains( 'is-held' ) );
			} );
		}
		this.clock.addEventListener( 'animationend', function () {
			self.box.setAttribute( 'aria-live', 'off' );
			self.show( self.at + 1 );
		} );
		this.restartClock();
		if ( window.IntersectionObserver ) {
			new window.IntersectionObserver( function ( entries ) {
				el.classList.toggle( 'is-away', entries[ 0 ].intersectionRatio < 0.5 );
			}, { threshold: 0.5 } ).observe( this.stage );
		}
	};

	/* ---------- ماوس: عکس کمی عقب‌تر از قاب است و نور روی قطعه دنبال ماوس می‌آید ---------- */

	Hero.prototype.setupPointer = function () {
		var self = this, stage = this.stage;
		if ( ! this.cfg.parallax || this.calm || ! media( '(hover: hover)' ) ) {
			return;
		}
		stage.addEventListener( 'pointermove', function ( e ) {
			var box = stage.getBoundingClientRect(), x = e.clientX - box.left, y = e.clientY - box.top;
			stage.classList.toggle( 'is-aim', performance.now() - self.landed > 1600 );
			stage.style.setProperty( '--mx', ( x / box.width - 0.5 ) * -24 + 'px' );
			stage.style.setProperty( '--my', ( y / box.height - 0.5 ) * -18 + 'px' );
			stage.style.setProperty( '--lx', x + 'px' );
			stage.style.setProperty( '--ly', y + 'px' );
		} );
		stage.addEventListener( 'pointerleave', function () {
			[ '--mx', '--my', '--lx', '--ly' ].forEach( function ( name ) {
				stage.style.removeProperty( name );
			} );
		} );
	};

	/* ---------- شروع ---------- */

	function init( root ) {
		var found = [];
		( root || document ).querySelectorAll( '[data-ck-he]' ).forEach( function ( el ) {
			if ( ! el.ckHero ) {
				el.ckHero = new Hero( el );
			}
			found.push( el.ckHero );
		} );
		return found;
	}

	window.addEventListener( 'elementor/frontend/init', function () {
		var front = window.elementorFrontend;
		if ( ! front.isEditMode() || ! window.elementorModules ) {
			front.hooks.addAction( 'frontend/element_ready/cnckaran-hero.default', function ( $scope ) {
				init( $scope[ 0 ] );
			} );
			return;
		}
		// ویرایشگر: اسلایدی که در پنل باز است همان روی صفحه بماند
		front.elementsHandler.attachHandler( 'cnckaran-hero', class extends window.elementorModules.frontend.handlers.Base {
			onInit( ...args ) {
				super.onInit( ...args );
				this.hero = init( this.$element[ 0 ] )[ 0 ];
				this.open();
				this.follow();
			}
			/** کانتینر و ویجت‌های داخل اسلاید بعد از خود هیرو می‌رسند و جدا عوض می‌شوند */
			follow() {
				var hero = this.hero, wait = 0;
				if ( ! hero || ! window.MutationObserver ) {
					return;
				}
				this.watch = new window.MutationObserver( function () {
					clearTimeout( wait );
					wait = setTimeout( function () {
						if ( hero.el.isConnected ) {
							hero.watchContent( true );
							hero.redraw();
						}
					}, 60 );
				} );
				this.watch.observe( hero.box, { childList: true, subtree: true } );
			}
			onDestroy() {
				if ( this.watch ) {
					this.watch.disconnect();
				}
				super.onDestroy();
			}
			onEditSettingsChange( name ) {
				if ( 'activeItemIndex' === name ) {
					this.open();
				}
			}
			open() {
				var n = parseInt( this.getEditSettings( 'activeItemIndex' ), 10 ) - 1;
				if ( this.hero && n >= 0 && n < this.hero.slides.length ) {
					this.hero.show( n );
				}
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

	window.cnckaranHero = { init: init };
}() );
