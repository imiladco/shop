/** رویکرد با نقشه: کشیدن نقشه و خط برشِ دنبال نشانگر در cut.js است. */
( function () {
	'use strict';

	window.cnckaranBlueprint = window.cnckaranShape.widget( 'blueprint', '[data-ck-bp]', ( el ) => {
		window.cnckaranCut( el.querySelector( '.ck-bp__sheet' ), { p: 'ck-bp', size: 400, reach: 330, time: 1500 } );
	} );
}() );
