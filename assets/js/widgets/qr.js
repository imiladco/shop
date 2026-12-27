/** کد QR یک لینک کوتاه (تا ۱۰۶ بایت؛ نسخهٔ ۱ تا ۵، سطح L، ماسک ۰) به‌صورت مسیر SVG در قاب 41×41. لینک بلندتر: خالی. */
( function () {
	'use strict';

	const ROOM = [ 17, 32, 53, 78, 106 ], TOTAL = [ 26, 44, 70, 100, 134 ], CHECK = [ 7, 10, 15, 20, 26 ];

	/** ضرب در GF(256) */
	function mul( a, b ) {
		let z = 0;
		for ( let i = 7; i >= 0; i-- ) {
			z = z << 1 ^ ( z >> 7 ) * 285;
			z ^= ( b >> i & 1 ) * a;
		}
		return z;
	}

	/** بایت‌های داده و بعد تصحیح خطای Reed–Solomon */
	function encode( bytes, room, check ) {
		const bits = [], push = ( n, len ) => {
			for ( let i = len - 1; i >= 0; i-- ) {
				bits.push( n >> i & 1 );
			}
		};
		push( 4, 4 );
		push( bytes.length, 8 );
		bytes.forEach( ( b ) => push( b, 8 ) );
		push( 0, Math.min( 4, room * 8 - bits.length ) );
		while ( bits.length % 8 ) {
			bits.push( 0 );
		}
		const data = Array.from( { length: bits.length / 8 }, ( _, i ) => parseInt( bits.slice( i * 8, i * 8 + 8 ).join( '' ), 2 ) );
		for ( let i = 0; data.length < room; i++ ) {
			data.push( i % 2 ? 17 : 236 );
		}
		let gen = Array( check ).fill( 0 ), root = 1, rem = Array( check ).fill( 0 );
		gen[ check - 1 ] = 1;
		for ( let i = 0; i < check; i++ ) {
			gen = gen.map( ( g, j ) => mul( g, root ) ^ ( gen[ j + 1 ] || 0 ) );
			root = mul( root, 2 );
		}
		data.forEach( ( b ) => {
			const k = b ^ rem.shift();
			rem.push( 0 );
			rem = rem.map( ( x, i ) => x ^ mul( gen[ i ], k ) );
		} );
		return data.concat( rem );
	}

	function path( text ) {
		const bytes = [ ...new window.TextEncoder().encode( text ) ], v = ROOM.findIndex( ( n ) => bytes.length <= n );
		if ( v < 0 ) {
			return '';
		}
		const N = 21 + 4 * v, m = Array.from( { length: N }, () => Array( N ).fill( null ) );
		const set = ( x, y, on ) => {
			if ( m[ y ] && m[ y ][ x ] !== undefined ) {
				m[ y ][ x ] = +on;
			}
		};
		const square = ( cx, cy, r, on ) => {
			for ( let y = -r; y <= r; y++ ) {
				for ( let x = -r; x <= r; x++ ) {
					set( cx + x, cy + y, on( Math.max( Math.abs( x ), Math.abs( y ) ) ) );
				}
			}
		};
		// سه گوشه، نشانهٔ تراز، خط‌های زمان‌بندی
		[ [ 3, 3 ], [ N - 4, 3 ], [ 3, N - 4 ] ].forEach( ( [ x, y ] ) => square( x, y, 4, ( d ) => d !== 2 && d !== 4 ) );
		if ( v ) {
			square( N - 7, N - 7, 2, ( d ) => d !== 1 );
		}
		for ( let i = 8; i < N - 8; i++ ) {
			set( i, 6, i % 2 === 0 );
			set( 6, i, i % 2 === 0 );
		}
		// قالب: سطح L، ماسک ۰
		let r = 8;
		for ( let i = 0; i < 10; i++ ) {
			r = r << 1 ^ ( r >> 9 ) * 1335;
		}
		const format = ( 8 << 10 | r ) ^ 21522, bit = ( i ) => format >> i & 1;
		for ( let i = 0; i < 15; i++ ) {
			if ( i < 8 ) {
				set( 8, i < 6 ? i : i + 1, bit( i ) );
				set( N - 1 - i, 8, bit( i ) );
			} else {
				set( i === 8 ? 7 : 14 - i, 8, bit( i ) );
				set( 8, N - 15 + i, bit( i ) );
			}
		}
		set( 8, N - 8, 1 );
		// داده، ستون‌های دوتایی از راست، یکی بالا و یکی پایین
		const flow = [].concat( ...encode( bytes, TOTAL[ v ] - CHECK[ v ], CHECK[ v ] ).map( ( b ) => [ 7, 6, 5, 4, 3, 2, 1, 0 ].map( ( i ) => b >> i & 1 ) ) );
		let at = 0;
		for ( let right = N - 1; right > 0; right -= 2 ) {
			right = right === 6 ? 5 : right;
			for ( let s = 0; s < N; s++ ) {
				const y = ( right + 1 & 2 ) === 0 ? N - 1 - s : s;
				[ right, right - 1 ].forEach( ( x ) => {
					if ( m[ y ][ x ] === null ) {
						m[ y ][ x ] = ( flow[ at++ ] || 0 ) ^ ( x + y ) % 2 === 0;
					}
				} );
			}
		}
		const k = 37 / N, f = ( n ) => +n.toFixed( 2 );
		return m.map( ( row, y ) => row.map( ( on, x ) => on ? `M${ f( 2 + x * k ) } ${ f( 2 + y * k ) }h${ f( k + 0.04 ) }v${ f( k + 0.04 ) }h${ f( -k - 0.04 ) }z` : '' ).join( '' ) ).join( '' );
	}

	window.cnckaranQr = path;
}() );
