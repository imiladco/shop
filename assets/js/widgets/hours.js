/** ساعت کاری: امروز و نشانهٔ همین لحظه، به وقت تهران. */
( function () {
	'use strict';

	window.cnckaranHours = window.cnckaranShape.widget( 'hours', '[data-ck-hr]', ( el ) => {
		const days = [ ...el.querySelectorAll( 'li' ) ];
		window.cnckaranClock.watch( el.dataset.hours, ( { day, passed, open } ) => {
			days.forEach( ( li, i ) => {
				li.classList.toggle( 'is-today', i === day );
				li.classList.toggle( 'is-open', i === day && open );
				li.style.setProperty( '--h', passed );
			} );
		} );
	} );
}() );
