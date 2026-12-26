<?php
use Cnckaran_Core\Widgets\Trust\Trust;

test( 'trust: design defaults', function () {
	$html = widget_html( Trust::class );
	T::eq( 4, substr_count( $html, '<li class="ck-tr__item' ) );
	T::eq( 1, substr_count( $html, 'is-main' ) );
	T::contains( 'پست پیشتاز', $html );
	T::contains( 'تماس با پشتیبانی', $html );
} );

test( 'trust: button link, empty rows, escaping, controls', function () {
	$html = widget_html( Trust::class, [ 'items' => [ [ 'item_label' => 'الف', 'item_value' => '<script>', 'button_text' => 'تماس', 'button_link' => [ 'url' => 'https://a.test/' ] ], [ 'item_label' => '' ] ] ] );
	T::eq( 1, substr_count( $html, '<li' ) );
	T::contains( 'href="https://a.test/"', $html );
	T::not_contains( '<script', $html );
	T::eq( '', widget_html( Trust::class, [ 'items' => [] ] ) );
	check_widget_controls( Trust::class, 'trust', [ 'trust/class-config.php' ] );
} );
