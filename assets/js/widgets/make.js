/**
 * ساخت سفارشی: قطعهٔ کهربایی به اندازهٔ متنش بُریده می‌شود و زبانهٔ گردش در
 * صفحهٔ آبی می‌نشیند؛ روی هم که باشند، زبانه رو به پایین است.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;

	window.cnckaranMake = S.widget( 'make', '[data-ck-ma]', ( el ) => S.dock( el, 'ma' ) );
}() );
