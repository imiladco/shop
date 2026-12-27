/**
 * گزینه‌ها و تعدادی که مشتری در فرم محصول انتخاب کرده، لحظهٔ کلیک در پیام
 * «درخواست پیش‌فاکتور» می‌نشیند. چون هیچ حالتی نگه نمی‌دارد، در نمایش سریع و
 * هر فرمی که بعداً به صفحه بیاید هم بی‌راه‌اندازی کار می‌کند.
 */
( function () {
	'use strict';

	const OPTIONS = '[متغیرهای انتخابی]', QUANTITY = '[تعداد]';

	/** خطی که جای‌نگهدارش مقدار ندارد حذف می‌شود؛ همتای Proforma::fill */
	const fill = ( template, values ) => template.split( '\n' )
		.filter( ( line ) => ! Object.keys( values ).some( ( token ) => ! values[ token ] && line.includes( token ) ) )
		.map( ( line ) => Object.keys( values ).reduce( ( s, token ) => s.split( token ).join( values[ token ] ), line ) )
		.join( '\n' );

	const update = ( e ) => {
		const a = e.target.closest && e.target.closest( 'a.ck-pf' );
		const form = a && a.closest( 'form.cart' );
		if ( ! form ) {
			return;
		}
		const options = [ ...form.querySelectorAll( '.variations select' ) ].filter( ( s ) => s.value ).map( ( s ) => {
			const label = s.id && form.querySelector( `label[for="${ CSS.escape( s.id ) }"]` );
			const text = s.options[ s.selectedIndex ].text.trim();
			return { text, line: ( label ? label.textContent.trim().replace( /\s*:$/, '' ) + ': ' : '' ) + text };
		} );
		const input = form.querySelector( 'input.qty' );
		const count = input ? Math.max( 1, parseInt( input.value, 10 ) || 1 ).toLocaleString( 'fa-IR', { useGrouping: false } ) : '';

		if ( a.dataset.text ) {
			const text = fill( a.dataset.text, { [ OPTIONS ]: options.map( ( o ) => o.line ).join( '\n' ), [ QUANTITY ]: count } );
			a.href = a.href.split( '?' )[ 0 ] + '?text=' + encodeURIComponent( text );
			return;
		}
		// بدون شمارهٔ واتساپ: همین قطعه در پنجرهٔ استعلام
		a.dataset.name = a.dataset.name || a.dataset.want;
		a.dataset.want = [ a.dataset.name, ...options.map( ( o ) => o.text ) ].join( ' ' ) + ( count ? `، ${ count } عدد` : '' );
	};

	// راست‌کلیک هم، تا «کپی پیوند» همان پیام را بدهد
	[ 'click', 'auxclick', 'contextmenu' ].forEach( ( type ) => document.addEventListener( type, update, true ) );
}() );
