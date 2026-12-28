/**
 * ساعت کاری به وقت تهران، هرجای دنیا که بازدیدکننده باشد. در مرورگر حساب می‌شود تا کش صفحه کهنه‌اش نکند.
 *
 *   hours  هفت روز از شنبه: [ دقیقهٔ شروع، دقیقهٔ پایان ] یا null
 */
( function () {
	'use strict';

	const WEEK = [ 'Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri' ];
	const NAMES = [ 'شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه' ];
	const fa = ( t ) => String( t ).replace( /\d/g, ( d ) => '۰۱۲۳۴۵۶۷۸۹'[ d ] );
	const time = ( m ) => fa( Math.floor( m / 60 ) + ( m % 60 ? ':' + String( m % 60 ).padStart( 2, '0' ) : '' ) );

	function state( hours, date = new Date() ) {
		const t = {};
		new Intl.DateTimeFormat( 'en-GB', { timeZone: 'Asia/Tehran', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' } ).formatToParts( date ).forEach( ( p ) => {
			t[ p.type ] = p.value;
		} );
		const day = WEEK.indexOf( t.weekday ), now = +t.hour * 60 + +t.minute, row = hours[ day ];
		const open = !! row && now >= row[ 0 ] && now < row[ 1 ];
		let wait = row && now < row[ 0 ] ? 0 : 1;
		while ( wait < 8 && ! hours[ ( day + wait ) % 7 ] ) {
			wait++;
		}
		const next = hours[ ( day + wait ) % 7 ];
		return {
			day,
			open,
			passed: row ? Math.min( 1, Math.max( 0, ( now - row[ 0 ] ) / ( row[ 1 ] - row[ 0 ] ) ) ) : 0,
			text: open ? `دفتر باز است، تا ساعت ${ time( row[ 1 ] ) }` : next ? `دفتر الان بسته است؛ ${ [ 'امروز', 'فردا' ][ wait ] || NAMES[ ( day + wait ) % 7 ] } از ساعت ${ time( next[ 0 ] ) }` : '',
		};
	}

	/** حالا و هر دقیقه */
	function watch( json, draw ) {
		const hours = JSON.parse( json );
		const tick = () => draw( state( hours ) );
		tick();
		setInterval( tick, 60000 );
	}

	window.cnckaranClock = { state, watch, fa };
}() );
