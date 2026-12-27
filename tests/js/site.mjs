/**
 * تست رفتاری صفحهٔ «تنظیمات سایت»:  node tests/js/site.mjs
 */
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import assert from 'node:assert/strict';

const { JSDOM } = createRequire( import.meta.url )( 'jsdom' );
const source = readFileSync( new URL( '../../assets/admin/site.js', import.meta.url ), 'utf8' );
const net = ( label, pattern ) => ( { label, pattern, icon: '<svg></svg>' } );
const tick = () => new Promise( ( ok ) => setTimeout( ok, 5 ) );

function page( more = {}, reply, ready = true ) {
	const defaults = { name: 'کاران', phones: [], chats: [], pages: [], email: '', address: '', postcode: '', map: '', schema: true, live: { on: true, label: 'لحظه‌ای', note: '', hours: 24 }, facts: [ 'pa_origin' ], hours: Array.from( { length: 7 }, () => ( { on: false, from: '09:00', to: '17:00' } ) ), messages: { chat: '', ask: 'الف', quote: 'ب', craft: 'پ' }, proforma: { on: true, label: 'پیش‌فاکتور', phone: '', message: 'سلام\n[نام محصول]\nکد: [کد محصول]' } };
	const w = new JSDOM( '<div id="cks"></div>', { runScripts: 'outside-only' } ).window, sent = [];
	w.cnckaranSite = { data: { ...defaults, ...more }, ready, defaults, days: [ 'ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج' ], attributes: { pa_origin: 'کشور سازنده', pa_x: 'ایکس' }, noOrigin: [ { title: 'بوش', edit: '#e' } ], priceAt: 0, sample: { price: '۵ تومان', name: 'کولت', sku: '', options: '', link: 'x' }, networks: { whatsapp: net( 'واتساپ', '' ), telegram: net( 'تلگرام', 'https://t.me/{v}' ), rubika: net( 'روبیکا', 'https://rubika.ir/{v}' ), bale: net( 'بله', 'https://ble.ir/{v}' ), eitaa: net( 'ایتا', 'https://eitaa.com/{v}' ), instagram: net( 'اینستاگرام', 'https://instagram.com/{v}' ) } };
	w.wp = { apiFetch: async ( o ) => {
		sent.push( o );
		return reply ? reply( o ) : o.data;
	} };
	w.eval( source );
	const $ = ( q ) => w.document.querySelector( q );
	return { w, $, sent, all: ( q ) => [ ...w.document.querySelectorAll( q ) ], tab: ( n ) => $( `.cks-nav button:nth-child(${ n })` ).click(), paste: ( t ) => {
		$( '.cks-paste input' ).value = t;
		$( '.cks-paste .cks-btn' ).click();
	}, save: async () => {
		$( '.cks-save .cks-btn' ).click();
		await tick();
	} };
}

const tests = {
	async 'pasting sorts numbers, links and mail into place'() {
		const { paste, save, sent, $ } = page( { chats: [ { id: 'c1', network: 'whatsapp', value: '989120000000', label: '', on: true } ] } );
		paste( '۰۲۱ ۶۶۳۲ ۷۱۳۱، https://wa.me/989121112233?text=a، https://t.me/karan, t.me/karan_news، https://www.instagram.com/karan/?igsh=1، a@b.test، https://neshan.org/maps/1، نامعلوم' );
		assert.equal( $( '.cks-paste input' ).value, 'نامعلوم' );
		await save();
		const d = sent[ 0 ].data, short = ( l ) => l.map( ( r ) => [ r.id, r.network, r.value ].join( ' ' ) );
		assert.equal( d.phones.map( ( r ) => r.number ).join(), '۰۲۱ ۶۶۳۲ ۷۱۳۱' );
		assert.equal( short( d.chats ).join(), 'c1 whatsapp 989121112233,c2 telegram karan', 'the sample number is replaced' );
		assert.equal( short( d.pages ).join(), 's1 telegram karan_news,s2 instagram karan' );
		assert.equal( d.email + d.map, 'a@b.testhttps://neshan.org/maps/1' );
	},
	async 'the same thing twice is added once'() {
		const { paste, all } = page();
		paste( '02166327131' );
		paste( '+98 21 6632 7131' );
		assert.equal( all( '[data-list="phones"] li' ).length, 1 );
	},
	async 'a mobile number becomes the WhatsApp of the site with one click'() {
		const { paste, $, save, sent } = page();
		paste( '02166327131' );
		assert.ok( $( '.cks-wa' ).hidden, 'not for a landline' );
		paste( '09121112233' );
		$( 'li:nth-child(2) .cks-wa' ).click();
		assert.ok( $( 'li:nth-child(2) .cks-wa' ).classList.contains( 'is-on' ) );
		await save();
		assert.equal( sent[ 0 ].data.chats[ 0 ].value, '09121112233' );
	},
	async 'saving: button follows the changes, failure keeps them'() {
		const { $, paste, save } = page( {}, () => {
			throw new Error( 'قطع' );
		} );
		assert.ok( $( '.cks-save .cks-btn' ).disabled );
		paste( '02166327131' );
		assert.ok( ! $( '.cks-save .cks-btn' ).disabled );
		await save();
		assert.equal( $( '.cks-state' ).textContent, 'تغییر ذخیره‌نشده' );
		assert.match( $( '.cks-toast' ).textContent, /قطع/ );
	},
	async 'deleting can be undone'() {
		const { $, paste, all } = page();
		paste( '02166327131' );
		$( '.cks-del' ).click();
		assert.equal( all( '.cks-rows li' ).length, 0 );
		$( '.cks-toast button' ).click();
		assert.equal( all( '.cks-rows li' ).length, 1 );
	},
	async 'the message preview drops empty lines, and shows text, not markup'() {
		const { $, tab, w } = page( { name: '<img src=x>' } );
		tab( 3 );
		assert.equal( $( '.cks-talk p' ).firstChild.data, 'سلام\nکولت' );
		assert.equal( $( '#cks img' ), null );
		const area = $( 'textarea' );
		area.value = 'فقط این';
		area.dispatchEvent( new w.Event( 'input' ) );
		assert.equal( $( '.cks-talk p' ).firstChild.data, 'فقط این' );
	},
	async 'first visit: real numbers already on the site are filled in, sample ones are not'() {
		const item = ( value ) => ( { widget: 'x', value, match: false } );
		const { all, $ } = page( {}, () => [ { post: 1, title: 'فوتر', edit: '#', items: [ item( 'tel:02166327131' ), item( 'tel:+982166327131' ), item( 'https://wa.me/989120000000?text=a' ), item( 'https://t.me/' ) ] } ], false );
		await tick();
		assert.equal( all( '.cks-rows li' ).length, 1 );
		assert.ok( ! $( '.cks-save .cks-btn' ).disabled );
	},
	async 'a phone number where only a handle works is explained, not linked; Telegram takes both'() {
		const row = ( id, network, value ) => ( { id, network, value, label: '', on: true } );
		const { tab, $ } = page( { chats: [ row( 'c1', 'telegram', '۰۹۱۲۱۱۱۲۲۳۳' ), row( 'c2', 'bale', '09121112233' ), row( 'c3', 'bale', 'karan' ) ] } );
		tab( 2 );
		const li = ( n ) => $( `[data-list="chats"] li:nth-child(${ n })` );
		assert.equal( li( 1 ).querySelector( '.cks-go' ).href, 'https://t.me/+989121112233' );
		assert.ok( li( 1 ).querySelector( '.cks-why' ).hidden );
		assert.ok( li( 2 ).querySelector( '.cks-go' ).hidden && ! li( 2 ).querySelector( '.cks-why' ).hidden );
		assert.equal( li( 3 ).querySelector( '.cks-go' ).href, 'https://ble.ir/karan' );
	},
	async 'product page: choosing which facts are shown'() {
		const { tab, all, save, sent } = page();
		tab( 4 );
		assert.equal( all( 'a.cks-chip' ).length, 1, 'products without an origin are listed' );
		const flip = ( i ) => all( '.cks-facts input' )[ i ].click();
		assert.equal( all( '.cks-facts input' ).map( ( i ) => i.checked ).join(), 'true,false' );
		flip( 1 );
		await save();
		assert.equal( sent[ 0 ].data.facts.join(), 'pa_origin,pa_x' );
		flip( 0 );
		flip( 1 );
		await save();
		assert.equal( sent[ 1 ].data.facts.length, 0, 'every item can be switched off' );
	},
	async 'connections: lists what is hand-written and connects it'() {
		const found = [ { post: 1, title: 'فوتر', edit: '#', items: [ { widget: 'x', value: 'tel:1', match: true } ] } ];
		const { tab, $, sent } = page( {}, ( o ) => ( o.method === 'POST' ? [] : found ) );
		tab( 6 );
		await tick();
		$( '.cks-acts .cks-btn' ).click();
		await tick();
		assert.deepEqual( sent.map( ( o ) => o.method ), [ 'GET', 'POST' ] );
		assert.equal( $( '.cks-post' ), null );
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
