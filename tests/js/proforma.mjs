/**
 * تست رفتاری دکمهٔ پیش‌فاکتور:  node tests/js/proforma.mjs
 */
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import assert from 'node:assert/strict';

const { JSDOM } = createRequire( import.meta.url )( 'jsdom' );
const source = readFileSync( new URL( '../../assets/js/proforma.js', import.meta.url ), 'utf8' );
const TEXT = 'سلام\nکولت\n[متغیرهای انتخابی]\nتعداد: [تعداد]\nپایان';

function page( button, qty = 1 ) {
	const w = new JSDOM( `<form class="cart"><table class="variations"><tr><th><label for="size">سایز :</label></th><td><select id="size"><option value="">انتخاب</option><option value="6">۶ میلی‌متر</option></select></td></tr></table><input class="qty" value="${ qty }"><a class="ck-pf" ${ button }><b>دکمه</b></a></form><a class="ck-pf" id="list" href="https://wa.me/98?text=x" data-text="${ TEXT }">فهرست</a>`, { runScripts: 'outside-only' } ).window;
	w.CSS = { escape: ( s ) => s };
	w.eval( source );
	w.document.addEventListener( 'click', ( e ) => e.preventDefault() );
	return { w, a: w.document.querySelector( 'form a' ), size: w.document.querySelector( 'select' ), click: ( el ) => el.dispatchEvent( new w.MouseEvent( 'click', { bubbles: true, cancelable: true } ) ) };
}
const text = ( a ) => decodeURIComponent( a.href.split( '?text=' )[ 1 ] );
const WA = `href="https://wa.me/98912?text=x" data-text="${ TEXT }"`;

const tests = {
	'nothing chosen: the options line disappears'() {
		const { a, click } = page( WA );
		click( a.firstChild );
		assert.equal( text( a ), 'سلام\nکولت\nتعداد: ۱\nپایان' );
		assert.ok( a.href.startsWith( 'https://wa.me/98912?text=' ) );
	},
	'the chosen option and quantity travel in the message, and follow a change'() {
		const { a, size, click } = page( WA, 3 );
		size.value = '6';
		click( a );
		assert.equal( text( a ), 'سلام\nکولت\nسایز: ۶ میلی‌متر\nتعداد: ۳\nپایان' );
		size.value = '';
		click( a );
		assert.equal( text( a ), 'سلام\nکولت\nتعداد: ۳\nپایان' );
	},
	'a list button keeps the link the server made'() {
		const { w, click } = page( WA );
		const list = w.document.getElementById( 'list' );
		click( list );
		assert.equal( list.href, 'https://wa.me/98?text=x' );
	},
	'without a number the quote dialog gets the same item, once'() {
		const { a, size, click } = page( 'href="#quote" data-want="کولت ER32"', 2 );
		size.value = '6';
		click( a );
		click( a );
		assert.equal( a.dataset.want, 'کولت ER32 ۶ میلی‌متر، ۲ عدد' );
	},
};

let failed = 0;
for ( const [ name, fn ] of Object.entries( tests ) ) {
	try {
		await fn();
	} catch ( e ) {
		failed++;
		console.error( 'FAIL', name, '\n', e.message );
	}
}
console.log( `${ Object.keys( tests ).length - failed } passed, ${ failed } failed` );
process.exit( failed ? 1 : 0 );
