<?php
use Cnckaran_Core\Widgets\Trust\Trust;

test( 'trust: design defaults', function () {
	$html = widget_html( Trust::class );
	T::eq( 4, substr_count( $html, '<li class="ck-tr__item' ) );
	T::eq( 1, substr_count( $html, 'is-main' ) );
	T::contains( 'پست پیشتاز', $html );
	T::contains( 'تماس با پشتیبانی', $html );
	T::eq( 4, substr_count( $html, '<i class="ck-tr__cell">' ) );
	T::contains( 'is-step" style="--i:2"', $html, 'the step is above the main item' );
	T::contains( 'has-joints" data-ck-tr data-entrance', $html );
	T::not_contains( 'has-joints', widget_html( Trust::class, [ 'joints' => '' ] ) );
} );

test( 'trust: button link, empty rows, escaping, controls', function () {
	$html = widget_html( Trust::class, [ 'items' => [ [ 'item_label' => 'الف', 'item_value' => '<script>', 'button_text' => 'تماس', 'button_link' => [ 'url' => 'https://a.test/' ] ], [ 'item_label' => '' ] ] ] );
	T::eq( 1, substr_count( $html, '<li' ) );
	T::contains( 'href="https://a.test/"', $html );
	T::not_contains( '<script', $html );
	T::eq( '', widget_html( Trust::class, [ 'items' => [] ] ) );
	check_widget_controls( Trust::class, 'trust', [ 'trust/class-config.php' ] );
} );
