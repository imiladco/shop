/**
 * هندسهٔ مشترک قطعه‌ها (هیرو، سکشن «کدام قطعه» و سکشن برند).
 *
 * هر شکل فهرستی از گوشه‌هاست: [x, y, شعاع, تورفته؟, کمان؟]. قطعه و جای خالی
 * دورش از یک فهرست ساخته می‌شوند، پس شکاف در هر اندازه یکنواخت است.
 */
( function () {
	'use strict';

	function fix( v ) {
		return v.toFixed( 2 );
	}

	/** چندضلعی با گوشهٔ گرد، فقط از خط و منحنی، تا دو شکل بتوانند به هم تبدیل شوند */
	function path( pts, holes ) {
		var n = pts.length;
		return pts.map( function ( p, i ) {
			var x = p[ 0 ], y = p[ 1 ], r = p[ 2 ];
			var a = pts[ ( i + n - 1 ) % n ], b = pts[ ( i + 1 ) % n ];
			var u = [ a[ 0 ] - x, a[ 1 ] - y ], v = [ b[ 0 ] - x, b[ 1 ] - y ];
			var lu = Math.hypot( u[ 0 ], u[ 1 ] ) || 1, lv = Math.hypot( v[ 0 ], v[ 1 ] ) || 1;
			var turn = Math.PI - Math.acos( Math.max( -1, Math.min( 1, ( u[ 0 ] * v[ 0 ] + u[ 1 ] * v[ 1 ] ) / lu / lv ) ) );
			var t = p[ 4 ] ? r * Math.tan( turn / 2 ) : Math.min( r * Math.tan( turn / 2 ), lu / 2, lv / 2 );
			var h = t - 4 / 3 * Math.tan( turn / 4 ) * t / ( Math.tan( turn / 2 ) || 1 );
			var at = function ( d, w, l ) {
				return fix( x + w[ 0 ] / l * d ) + ' ' + fix( y + w[ 1 ] / l * d );
			};
			return ( i ? 'L' : 'M' ) + at( t, u, lu ) + 'C' + at( h, u, lu ) + ' ' + at( h, v, lv ) + ' ' + at( t, v, lv );
		} ).join( '' ) + 'Z' + ( holes || [] ).map( function ( c ) {
			var x = c[ 0 ], y = c[ 1 ], r = c[ 2 ], q = r * 0.5523;
			var arc = function () {
				return 'C' + Array.prototype.map.call( arguments, function ( v, i ) {
					return fix( v + ( i % 2 ? y : x ) );
				} ).join( ' ' );
			};
			return 'M' + fix( x + r ) + ' ' + fix( y ) + arc( r, q, q, r, 0, r ) + arc( -q, r, -r, q, -r, 0 ) + arc( -r, -q, -q, -r, 0, -r ) + arc( q, -r, r, -q, r, 0 ) + 'Z';
		} ).join( '' );
	}

	function clip( pts, holes ) {
		return 'path(evenodd,"' + path( pts, holes ) + '")';
	}

	/** همهٔ لبه‌ها g پیکسل به بیرون؛ شعاع‌ها هم تا شکاف دور گوشه‌ها یکنواخت بماند */
	function grow( pts, g ) {
		var n = pts.length;
		var edge = function ( i ) {
			var a = pts[ i ], b = pts[ ( i + 1 ) % n ], l = Math.hypot( b[ 0 ] - a[ 0 ], b[ 1 ] - a[ 1 ] ) || 1;
			var d = [ ( b[ 0 ] - a[ 0 ] ) / l, ( b[ 1 ] - a[ 1 ] ) / l ];
			return [ a[ 0 ] + d[ 1 ] * g, a[ 1 ] - d[ 0 ] * g, d[ 0 ], d[ 1 ] ];
		};
		return pts.map( function ( pt, i ) {
			var p = edge( ( i || n ) - 1 ), q = edge( i ), c = p[ 2 ] * q[ 3 ] - p[ 3 ] * q[ 2 ];
			if ( Math.abs( c ) < 1e-6 ) {
				return [ q[ 0 ], q[ 1 ], pt[ 2 ], pt[ 3 ], pt[ 4 ] ];
			}
			var t = ( ( q[ 0 ] - p[ 0 ] ) * q[ 3 ] - ( q[ 1 ] - p[ 1 ] ) * q[ 2 ] ) / c;
			return [ p[ 0 ] + p[ 2 ] * t, p[ 1 ] + p[ 3 ] * t, Math.max( 0, pt[ 3 ] ? pt[ 2 ] - g : pt[ 2 ] + g ), pt[ 3 ], pt[ 4 ] ];
		} );
	}

	/** قطعه‌ای در راست که زبانه‌اش از x تا tip می‌رود، و صفحه‌ای که آن را می‌گیرد */
	function sideKey( o ) {
		var part = [ [ o.x, 0, o.R ], [ o.W, 0, o.R ], [ o.W, o.H, o.R ], [ o.x, o.H, o.R ], [ o.x, o.cy + o.a, o.F, 1 ], [ o.tip, o.cy + o.b, o.r ], [ o.tip, o.cy - o.b, o.r ], [ o.x, o.cy - o.a, o.F, 1 ] ];
		var g = grow( part, o.gap );
		return [ part, [ [ 0, 0, o.R ], [ g[ 0 ][ 0 ], 0, o.R * 0.7 ], g[ 7 ], g[ 6 ], g[ 5 ], g[ 4 ], [ g[ 3 ][ 0 ], o.H, o.R * 0.7 ], [ 0, o.H, o.R ] ] ];
	}

	/** شکلی که خوابیده حساب شده، ایستاده: زبانه رو به پایین */
	function stand( pts, H ) {
		return pts.map( function ( p ) {
			return [ p[ 1 ], H - p[ 0 ] ].concat( p.slice( 2 ) );
		} );
	}

	/** همان، ولی زبانه رو به بالا */
	function lie( pts ) {
		return pts.map( function ( p ) {
			return [ p[ 1 ], p[ 0 ] ].concat( p.slice( 2 ) );
		} ).reverse();
	}

	function mirror( pts, W ) {
		return pts.map( function ( p ) {
			return [ W - p[ 0 ] ].concat( p.slice( 1 ) );
		} ).reverse();
	}

	/** زبانه‌ها، از ریشه تا ریشه روی خط x و دور مرکز c؛ k بزرگ‌نمایی */
	var tongues = {
		nose: function ( x, c, k ) {
			return [ [ x, c + 58 * k, 10 * k, 1 ], [ x - 30 * k, c + 29 * k, 9 * k ], [ x - 30 * k, c - 29 * k, 9 * k ], [ x, c - 58 * k, 10 * k, 1 ] ];
		},
		boss: function ( x, c, k ) {
			return [ [ x, c + 64 * k, 18 * k, 1 ], [ x - 78 * k, c + 64 * k, 63 * k ], [ x - 78 * k, c - 64 * k, 63 * k ], [ x, c - 64 * k, 18 * k, 1 ] ];
		},
		pin: function ( x, c, k ) {
			return [ [ x, c + 13 * k, 4, 1 ], [ x - 17 * k, c + 13 * k, 12.5 * k ], [ x - 17 * k, c - 13 * k, 12.5 * k ], [ x, c - 13 * k, 4, 1 ] ];
		},
		tail: function ( x, c, k ) {
			return [ [ x, c + 13 * k, 6 * k, 1 ], [ x - 17 * k, c + 19 * k, 6 * k ], [ x - 17 * k, c - 19 * k, 6 * k ], [ x, c - 13 * k, 6 * k, 1 ] ];
		},
	};

	/** یک صفحهٔ W×H که از x دو تکه می‌شود: [ قطعهٔ راست با زبانه، صفحهٔ چپ با جای آن ] */
	function split( W, H, x, tongue, R, gap ) {
		var part = [ [ x, 0, R ], [ W, 0, R ], [ W, H, R ], [ x, H, R ] ].concat( tongue ), g = grow( part, gap );
		return [ part, [ [ 0, 0, R ], [ g[ 0 ][ 0 ], 0, R * 0.7 ], g[ 7 ], g[ 6 ], g[ 5 ], g[ 4 ], [ g[ 3 ][ 0 ], H, R * 0.7 ], [ 0, H, R ] ] ];
	}

	/** آیا چیدمان موبایل برقرار است؟ مرزش را استایل موبایلِ ویجت می‌گوید، نه عدد ثابت */
	function small( el ) {
		return getComputedStyle( el ).getPropertyValue( '--ck-small' ).trim() === '1';
	}

	/** متغیر عددی CSS */
	function num( el, name, fallback ) {
		var value = parseFloat( getComputedStyle( el ).getPropertyValue( name ) );
		return isFinite( value ) ? value : fallback;
	}

	/** حالا، بعد از رسیدن فونت، و با هر تغییر اندازه؛ خروجی = ناظر، برای قطع کردن */
	function seat( el, fn ) {
		var ro = window.ResizeObserver ? new window.ResizeObserver( function () {
			requestAnimationFrame( fn );
		} ) : null;
		fn();
		if ( ro ) {
			ro.observe( el );
		}
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( fn );
		}
		return ro;
	}

	/** راه‌اندازی ویجت: صفحهٔ عادی و ویرایشگر المنتور؛ make( el ) برای هر المان یک بار */
	function widget( name, selector, make ) {
		function init( root ) {
			( root || document ).querySelectorAll( selector ).forEach( function ( el ) {
				if ( ! el.ckReady ) {
					el.ckReady = true;
					make( el );
				}
			} );
		}
		window.addEventListener( 'elementor/frontend/init', function () {
			window.elementorFrontend.hooks.addAction( 'frontend/element_ready/cnckaran-' + name + '.default', function ( $scope ) {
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
		return { init: init };
	}

	/** خط‌های موازی دور قطعه که دورتر کم‌رنگ‌تر می‌شوند */
	function rings( part, gap, step, count, strength ) {
		var html = '';
		for ( var n = 0; n < count; n++ ) {
			html += '<path style="--n:' + n + ';--a:' + ( strength * Math.pow( 1 - n / count, 1.5 ) ).toFixed( 3 ) + '" d="' + path( grow( part, gap + step * ( n + 1 ) ) ) + '"/>';
		}
		return html;
	}

	function length( pts ) {
		return pts.reduce( function ( sum, p, i ) {
			return sum + ( i ? Math.hypot( p[ 0 ] - pts[ i - 1 ][ 0 ], p[ 1 ] - pts[ i - 1 ][ 1 ] ) : 0 );
		}, 0 );
	}

	/** نوری که از گوشهٔ چهارم خط راه می‌افتد (خطِ یک sideKey) */
	function spark( line, name ) {
		return '<path class="' + name + '" pathLength="100" style="--s:' + ( length( line.slice( 0, 4 ) ) / length( line.concat( [ line[ 0 ] ] ) ) * 100 ).toFixed( 1 ) + '" d="' + path( line ) + '"/>';
	}

	function media( query ) {
		return !! ( window.matchMedia && window.matchMedia( query ).matches );
	}

	/** یک دور نور؛ تا تمام نشده دوباره شروع نمی‌شود */
	function trace( el ) {
		if ( el.classList.contains( 'is-trace' ) ) {
			return;
		}
		el.classList.add( 'is-trace' );
		setTimeout( function () {
			el.classList.remove( 'is-trace' );
		}, 1950 );
	}

	/** نوری که داخل صحنه دنبال ماوس می‌آید و با رفتنش به جای اول برمی‌گردد */
	function light( stage ) {
		stage.addEventListener( 'pointermove', function ( e ) {
			var box = stage.getBoundingClientRect(), x = e.clientX - box.left + 'px', y = e.clientY - box.top + 'px';
			stage.style.setProperty( '--mx', x );
			stage.style.setProperty( '--my', y );
			stage.style.setProperty( '--lx', x );
			stage.style.setProperty( '--ly', y );
			stage.classList.add( 'is-lit' );
		} );
		stage.addEventListener( 'pointerleave', function () {
			stage.style.removeProperty( '--lx' );
			stage.style.removeProperty( '--ly' );
			stage.classList.remove( 'is-lit' );
		} );
	}

	/**
	 * قطعه‌ای با زبانهٔ گرد کنار صفحه‌ای که آن را می‌گیرد؛ در موبایل روی هم و زبانه رو به پایین.
	 * p نام کوتاه ویجت است: عناصر .ck-p__{part,plate,passes,say} و متغیرهای --ck-p-{slot,r}.
	 */
	function dock( el, p ) {
		var q = function ( s ) {
			return el.querySelector( '.ck-' + p + '__' + s );
		};
		var part = q( 'part' ), plate = q( 'plate' ), passes = q( 'passes' ), say = q( 'say' );
		if ( ! plate ) {
			return;
		}
		seat( el, function () {
			var W = el.clientWidth, H = el.clientHeight;
			if ( ! W ) {
				return;
			}
			var side = ! small( el ), gap = num( el, '--ck-' + p + '-slot', 10 ), R = num( el, '--ck-' + p + '-r', 28 );
			var flip = side && say.offsetLeft + say.offsetWidth / 2 < W / 2; // صفحهٔ چپ‌به‌راست: آینه
			var x = side ? W - say.offsetWidth : H - say.offsetTop - say.offsetHeight;
			var shapes = side ? split( W, H, x, tongues.boss( x, H / 2, 1 ), R, gap ) : split( H, W, x, tongues.boss( x, W / 2, 0.56 ), R, gap ).map( function ( pts ) {
				return stand( pts, H );
			} );
			if ( flip ) {
				shapes = shapes.map( function ( pts ) {
					return mirror( pts, W );
				} );
			}
			part.style.clipPath = clip( shapes[ 0 ] );
			part.firstElementChild.style.clipPath = clip( grow( shapes[ 0 ], -1.5 ) );
			plate.style.clipPath = clip( shapes[ 1 ] );
			if ( passes ) {
				passes.innerHTML = rings( shapes[ 0 ], gap, side ? 12 : 9, side ? 4 : 3, 0.5 );
			}
			el.style.setProperty( '--kx', ( side ? ( flip ? W - x + 28 : x - 28 ) : W / 2 ) + 'px' );
			el.style.setProperty( '--ky', ( side ? H / 2 : H - x + 16 ) + 'px' );
			el.classList.add( 'is-ready' );
		} );
	}

	window.cnckaranShape = { dock: dock, path: path, clip: clip, grow: grow, sideKey: sideKey, rings: rings, spark: spark, media: media, trace: trace, light: light, stand: stand, lie: lie, mirror: mirror, tongues: tongues, split: split, small: small, num: num, seat: seat, widget: widget };
}() );
