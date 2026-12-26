/**
 * هندسهٔ مشترک قطعه‌ها (هیرو و سکشن «کدام قطعه»).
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

	window.cnckaranShape = { path: path, clip: clip, grow: grow };
}() );
