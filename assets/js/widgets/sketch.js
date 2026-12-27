/**
 * نقشهٔ دست‌آزاد «سفارش ساخت»: از چند کلمه، نوع قطعه، جنس، اندازه‌ها و تعداد را
 * می‌خواند ( measure ) و دو نمای آن را به مقیاس می‌کشد ( plot ).
 *   «۲ عدد بوش برنجی، قطر ۶۰، طول ۱۴۰»  یا  «ورق ۹۰ در ۶۰ در ۱۲»
 * آنچه نوشته نشده از نسبت‌های معمول همان قطعه می‌آید و خط اندازه نمی‌گیرد.
 */
( function () {
	'use strict';

	const f = ( n ) => +n.toFixed( 2 );
	const FA = '۰۱۲۳۴۵۶۷۸۹';
	const fa = ( n ) => String( n ).replace( /\d/g, ( d ) => FA[ d ] ).replace( '.', '/' );

	/** نسبت طول، سوراخ، ضخامت یا عرض به قطر یا طول */
	const KIND = [
		[ 'gear', 'چرخ ?دنده|دنده', { L: 0.32, h: 0.28, z: 20 } ],
		[ 'flange', 'فلنج|فلانچ', { L: 0.2, h: 0.36, n: 4 } ],
		[ 'bush', 'بوش|غلاف', { L: 1.7, h: 0.5 } ],
		[ 'nut', 'مهره', { L: 0.7, h: 0.55 } ],
		[ 'ring', 'واشر|رینگ', { L: 0.16, h: 0.55 } ],
		[ 'shaft', 'شفت|محور|میله|پین|میل ?گرد', { L: 3.6, h: 0 } ],
		[ 'bolt', 'پیچ', { L: 3.4, h: 0 } ],
		[ 'block', 'صفحه|ورق|پلیت|بلوک|تسمه', { W: 0.66, T: 0.14 } ],
	];
	/** لبه، میان و سایهٔ هر فلز */
	const METAL = [
		[ 'برنج', '#A97716', '#FFE596', '#8A5F0E' ],
		[ 'مسی?(?=[\\s،,]|$)|برنز', '#A0522A', '#FFC9A3', '#7F3D1C' ],
		[ 'آلومینیوم|آلومینیم', '#A9B4C6', '#FBFCFE', '#95A1B6' ],
		[ 'استیل|استنلس', '#93A0B8', '#F1F5FB', '#7E8BA5' ],
		[ 'فولاد|آهن', '#76849F', '#D3DBE9', '#64718C' ],
		[ 'چدن', '#586174', '#A5AEBE', '#4A5264' ],
		[ 'تفلون|پلاستیک|پلی ?آمید', '#D5DBE6', '#FFFFFF', '#C6CEDB' ],
	];
	const NUM = '\\s*(?:حدودا?|تقریبا)?\\s*(\\d+(?:\\.\\d+)?)';
	const BY = '\\s*(?:[x×*]|در)\\s*(\\d+(?:\\.\\d+)?)';

	/** @param {string} text رقم‌ها لاتین · @param {Function} count خواندن تعداد (Pair.count) */
	function measure( text, count ) {
		const t = text.replace( /(\d)[/٫](\d)/g, '$1.$2' ).replace( /\u200c/g, ' ' ), marks = [];
		// گروه اول هر الگو، آنچه پیش از واژه آمده است (بعضی مرورگرها lookbehind ندارند)
		const see = ( pattern, before ) => {
			const m = t.match( new RegExp( `(${ before || '' })(?:${ pattern })`, 'i' ) );
			if ( m ) {
				marks.push( [ m.index + m[ 1 ].length, m.index + m[ 0 ].length ] );
			}
			return m;
		};
		const word = ( p ) => see( `(?:${ p })[^\\s،,]*`, '^|[\\s،,]' );
		const get = ( p, before ) => {
			const m = see( `(?:${ p })${ NUM }`, before );
			return m ? +m[ 2 ] : 0;
		};
		const [ kind, , base ] = KIND.find( ( [ , p ] ) => word( p ) ) || [], metal = METAL.find( ( [ p ] ) => word( p ) );

		// «۶ سوراخ» تعداد است، ولی «قطر ۶۰ سوراخ ۲۰» نه
		let many = null;
		t.replace( /(^|[^\d.])(\d{1,2})\s*(?:تا|عدد)?\s*سوراخ(?:\s*\d+(?:\.\d+)?)?/g, ( all, lead, n, at ) => {
			if ( ! many && ! /(?:طول|قطر|عرض|ضخامت|ارتفاع|در|[x×*])\s*$/.test( t.slice( 0, at + lead.length ) ) ) {
				many = { n: +n, at: at + lead.length, text: all.slice( lead.length ) };
				marks.push( [ many.at, many.at + many.text.length ] );
			}
		} );
		const teeth = see( '(\\d{1,3})\\s*(?:تا )?(?:دندانه|دنده|پره)' ), z = teeth ? +teeth[ 2 ] : 0, n = many && many.n > 1 ? many.n : 0;
		const h = get( 'سوراخ وسط|قطر داخلی' ) || ( n ? 0 : get( 'سوراخ' ) );
		const D = get( 'قطر(?: خارجی| بیرونی)?|[Øø⌀]' ) || get( 'm(?=\\d)', '^|[^a-z]' ), W = get( 'عرض|پهنا' ), T = get( 'ضخامت|ارتفاع' );
		let L = get( 'طول|بلندی' );
		const run = see( `(\\d+(?:\\.\\d+)?)${ BY }(?:${ BY })?` );
		const all = count( many ? t.replace( many.text, ' '.repeat( many.text.length ) ) : t ), pieces = all ? all.n : 1;
		if ( all ) {
			marks.push( [ all.at, all.at + all.text.length ] );
		}

		const flat = kind === 'block' || ( ! kind && ! D && ( !! run || [ L, W, T ].filter( Boolean ).length > 1 ) );
		if ( ! kind && ! flat && ! D ) {
			return { marks: metal || pieces > 1 ? marks : [], pieces };
		}
		const spec = { kind: flat ? 'block' : kind || ( h ? 'bush' : 'shaft' ), metal, pieces, marks };
		if ( flat ) {
			const [ a, b, c ] = run ? [ +run[ 2 ], +run[ 3 ], +run[ 4 ] || T ] : [ L, W, T ], g = a || b * 1.5 || c * 7 || 100;
			return { ...spec, n, z: 0, know: { L: a, W: b, T: c }, to: { L: g, W: b || g * 0.66, T: c || g * 0.14 } };
		}
		const thick = D && ! L && ! T ? t.match( new RegExp( BY.slice( 3 ), 'i' ) ) : null;
		L = L || T || ( thick ? +thick[ 1 ] : 0 );
		const k = base || { L: 1.8, h: 0 }, g = D || ( L ? L / k.L : 60 ), hole = h < g ? h : 0;
		return { ...spec, z: z || k.z || 0, n: n || k.n || 0, know: { D, L, h: hole, n, z }, to: { D: g, L: L || g * k.L, h: hole || g * k.h } };
	}

	/* ---------- کشیدن ---------- */

	const ring = ( x, y, r ) => `M${ f( x - r ) } ${ f( y ) }a${ f( r ) } ${ f( r ) } 0 1 0 ${ f( 2 * r ) } 0a${ f( r ) } ${ f( r ) } 0 1 0 ${ f( -2 * r ) } 0`;
	const onRim = ( x, y, r, a ) => `${ f( x + r * Math.cos( a ) ) } ${ f( y + r * Math.sin( a ) ) }`;
	const turns = ( n, fn ) => Array.from( { length: n }, ( _, i ) => fn( i * 2 * Math.PI / n - Math.PI / 2 ) );
	const join = ( points ) => 'M' + points.join( 'L' ) + 'Z';

	/** خط اندازه و عددش؛ فقط برای اندازه‌ای که نوشته شده */
	const across = ( v, a, b, y, from ) => v ? `<path class="is-thin" d="M${ f( a ) } ${ f( from ) }V${ f( y + 5 ) }M${ f( b ) } ${ f( from ) }V${ f( y + 5 ) }M${ f( a ) } ${ f( y ) }H${ f( b ) }M${ f( a + 6 ) } ${ f( y - 3.5 ) }L${ f( a ) } ${ f( y ) }l6 3.5M${ f( b - 6 ) } ${ f( y - 3.5 ) }L${ f( b ) } ${ f( y ) }l-6 3.5"/><text x="${ f( ( a + b ) / 2 ) }" y="${ f( y + 22 ) }">${ fa( v ) }</text>` : '';
	const along = ( v, a, b, x, from ) => v ? `<path class="is-thin" d="M${ f( from ) } ${ f( a ) }H${ f( x - 5 ) }M${ f( from ) } ${ f( b ) }H${ f( x - 5 ) }M${ f( x ) } ${ f( a ) }V${ f( b ) }M${ f( x - 3.5 ) } ${ f( a + 6 ) }L${ f( x ) } ${ f( a ) }l3.5 6M${ f( x - 3.5 ) } ${ f( b - 6 ) }L${ f( x ) } ${ f( b ) }l3.5 -6"/><text x="${ f( x - 8 ) }" y="${ f( ( a + b ) / 2 ) }" transform="rotate(-90 ${ f( x - 8 ) } ${ f( ( a + b ) / 2 ) })">${ fa( v ) }</text>` : '';

	/** فلز مثل سطح تراش‌خورده نور می‌گیرد */
	const shine = ( [ , edge, mid, dark ] ) => `<defs><linearGradient id="ck-mk-side" x2="0" y2="1"><stop stop-color="${ edge }"/><stop offset=".34" stop-color="${ mid }"/><stop offset="1" stop-color="${ dark }"/></linearGradient><linearGradient id="ck-mk-end" x2="1" y2="1"><stop stop-color="${ mid }"/><stop offset=".5" stop-color="${ edge }"/><stop offset="1" stop-color="${ mid }"/></linearGradient></defs>`;

	/** صفحه و بلوک: از روبه‌رو و از بالا */
	function block( { n, know }, { L, W, T }, side, end ) {
		const k = Math.min( 250 / L, 180 / ( W + T ) ), soft = ( v ) => Math.max( 14, v * k ), a = soft( L ), b = soft( W ), c = soft( T );
		const x = 56 + ( 270 - a ) / 2, y = ( 290 - c - b - 26 ) / 2, y2 = y + c + 26, r = Math.min( a, b ) * 0.07, cols = n > 3 ? Math.ceil( n / 2 ) : n;
		const holes = Array.from( { length: n }, ( _, i ) => {
			const row = n > 3 ? +( i >= cols ) : 0.5, m = n > 3 && row ? n - cols : cols;
			return ring( x + a * 0.13 + a * 0.74 * ( m > 1 ? i % cols / ( m - 1 ) : 0.5 ), y2 + b * ( 0.2 + 0.6 * row ), r );
		} ).join( '' );
		return `<rect class="is-fill"${ side } x="${ f( x ) }" y="${ f( y ) }" width="${ f( a ) }" height="${ f( c ) }" rx="3"/>`
			+ `<path class="is-fill"${ end } fill-rule="evenodd" d="M${ f( x + 3 ) } ${ f( y2 ) }h${ f( a - 6 ) }q3 0 3 3v${ f( b - 6 ) }q0 3 -3 3h${ f( 6 - a ) }q-3 0 -3 -3v${ f( 6 - b ) }q0 -3 3 -3z${ holes }"/>`
			+ ( n ? '' : `<path class="is-axis" d="M${ f( x + a / 2 ) } ${ f( y - 10 ) }V${ f( y2 + b + 10 ) }M${ f( x - 10 ) } ${ f( y2 + b / 2 ) }H${ f( x + a + 10 ) }"/>` )
			+ across( know.L, x, x + a, y2 + b + 22, y2 + b + 4 ) + along( know.W, y2, y2 + b, x - 20, x - 4 ) + along( know.T, y, y + c, x - 20, x - 4 );
	}

	/** قطعهٔ گرد: از پهلو و از سر؛ spin نمای سر را می‌چرخاند */
	function turned( { kind, n, z, know }, { D, L, h }, side, end, spin ) {
		const bolt = kind === 'bolt', gear = kind === 'gear', nut = kind === 'nut', tall = bolt ? D * 1.75 : D, head = bolt ? D * 0.66 : 0;
		const k = Math.min( 214 / ( L + head + tall ), 196 / tall ), d = Math.max( 14, D * k ), l = Math.max( 14, L * k ), top = bolt ? d * 1.75 : d, hl = head * k, R = top / 2;
		const o = h ? Math.min( d - 6, Math.max( 6, h * k ) ) : 0, x = 48 + ( 284 - l - hl - 34 - top ) / 2, y = 140, e = x + l + hl + 34 + R, up = y - d / 2, low = y + d / 2;
		const m = gear ? 1 : Math.min( 5, d / 8, l / 8 ), hex = bolt || nut, teeth = z || 20, root = R * ( 1 - 2.2 / ( teeth + 2 ) ), w = 2 * Math.PI / teeth;

		let html = `<path class="is-fill"${ side } d="M${ f( x + m ) } ${ f( up ) }H${ f( x + l - m ) }l${ f( m ) } ${ f( m ) }V${ f( low - m ) }l${ f( -m ) } ${ f( m ) }H${ f( x + m ) }l${ f( -m ) } ${ f( -m ) }V${ f( up + m ) }z"/>`;
		let edge = '';
		if ( bolt ) {
			html += `<path class="is-fill"${ side } d="M${ f( x + l ) } ${ f( y - R ) }h${ f( hl ) }v${ f( top ) }h${ f( -hl ) }z"/>`;
			edge = `M${ f( x + l ) } ${ f( y - R / 2 ) }h${ f( hl ) }M${ f( x + l ) } ${ f( y + R / 2 ) }h${ f( hl ) }` + Array.from( { length: Math.floor( l * 0.6 / 5 ) }, ( _, i ) => `M${ f( x + 4 + i * 5 ) } ${ f( up + 2 ) }l3 ${ f( d - 4 ) }` ).join( '' );
		} else if ( gear ) {
			edge = turns( teeth, ( a ) => Math.cos( a ) > 0 ? `M${ f( x ) } ${ f( y + R * Math.sin( a ) ) }h${ f( l ) }` : '' ).join( '' );
		} else if ( nut ) {
			edge = `M${ f( x ) } ${ f( y - R / 2 ) }h${ f( l ) }M${ f( x ) } ${ f( y + R / 2 ) }h${ f( l ) }`;
		}
		html += ( edge ? `<path class="is-edge" d="${ edge }"/>` : '' ) + ( o ? `<path class="is-hid" d="M${ f( x ) } ${ f( y - o / 2 ) }h${ f( l ) }M${ f( x ) } ${ f( y + o / 2 ) }h${ f( l ) }"/>` : '' );

		const rim = gear ? join( turns( teeth, ( a ) => [ [ root, -0.27 ], [ R, -0.14 ], [ R, 0.14 ], [ root, 0.27 ] ].map( ( [ r, s ] ) => onRim( e, y, r, a + s * w ) ).join( 'L' ) ) ) : hex ? join( turns( 6, ( a ) => onRim( e, y, R, a ) ) ) : ring( e, y, R );
		const mid = ( R + o / 2 ) / 2, holes = ! hex && ! gear && n ? turns( n, ( a ) => ring( e + mid * Math.cos( a ), y + mid * Math.sin( a ), Math.max( 3, Math.min( R * 0.1, ( R - o / 2 ) * 0.28 ) ) ) ).join( '' ) : '';
		return html + `<g transform="rotate(${ f( spin ) } ${ f( e ) } ${ y })"><path class="is-fill"${ end } fill-rule="evenodd" d="${ rim }${ o ? ring( e, y, o / 2 ) : '' }${ holes }"/>${ hex ? `<circle class="is-edge" cx="${ f( e ) }" cy="${ y }" r="${ f( R * 0.84 ) }"/>` : '' }</g>`
			+ `<path class="is-axis" d="M${ f( x - 10 ) } ${ y }H${ f( e + R + 10 ) }M${ f( e ) } ${ f( y - R - 10 ) }V${ f( y + R + 10 ) }"/>`
			+ along( know.D, up, low, x - 20, x - 4 ) + across( know.L, x, x + l, low + 22, low + 4 ) + across( know.h, e - o / 2, e + o / 2, y + R + 22, y )
			+ ( know.z || know.n ? `<text x="${ f( e ) }" y="${ f( y - R - 20 ) }">${ know.z ? fa( know.z ) + ' دندانه' : fa( know.n ) + ' سوراخ' }</text>` : '' );
	}

	/** @return {string} محتوای یک svg با قاب 340×330 */
	function plot( part, size, spin ) {
		const lit = ( name ) => part.metal ? ` style="fill:url(#ck-mk-${ name })"` : '';
		return ( part.metal ? shine( part.metal ) : '' ) + ( part.kind === 'block' ? block( part, size, lit( 'side' ), lit( 'end' ) ) : turned( part, size, lit( 'side' ), lit( 'end' ), spin || 0 ) );
	}

	window.cnckaranSketch = { measure, plot };
}() );
