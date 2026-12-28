<?php
use Cnckaran_Core\Widgets\Make\Make;

test( 'make: design defaults', function () {
	$html = widget_html( Make::class );
	T::eq( 3, substr_count( $html, 'class="ck-ma__row"' ) );
	foreach ( [ 'file', 'photo', 'text' ] as $start ) {
		T::contains( 'href="#craft" data-start="' . $start . '"', $html );
	}
	T::contains( '<bdi>DWG</bdi>', $html, 'latin names keep their order' );
	T::contains( 'is-primary is-wide', $html );
	T::contains( '<span class="ck-ma__button is-ghost"', $html, 'no link yet' );
} );

test( 'make: without rows the amber part stands alone', function () {
	$html = widget_html( Make::class, [ 'rows' => [ [ 'row_title' => '' ] ] ] );
	T::contains( 'ck-ma is-alone', $html );
	T::not_contains( 'ck-ma__plate', $html );
	T::not_contains( 'is-wide', $html, 'then the first button is needed on phones too' );
} );

test( 'make: own picture, escaping, controls', function () {
	$html = widget_html( Make::class, [ 'title' => '<script>', 'text' => '<script>', 'rows' => [ [ 'row_title' => '<script>', 'row_text' => 'STEP <script>', 'row_button' => '<script>', 'row_image' => [ 'id' => 7 ] ] ] ] );
	T::contains( '<img', $html );
	T::not_contains( '<script', $html );
	check_widget_controls( Make::class, 'make', [ 'make/class-config.php' ] );
} );
