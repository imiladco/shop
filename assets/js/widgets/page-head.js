/** سربرگ برگه: زبانهٔ قطعهٔ آبی در فهرست برگه‌ها (یا عکس) می‌نشیند */
( function () {
	'use strict';

	const S = window.cnckaranShape;

	window.cnckaranPageHead = S.widget( 'page-head', '[data-ck-pg]', ( el ) => S.dock( el, 'pg' ) );
}() );
