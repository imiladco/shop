<?php
use Cnckaran_Core\Widgets\Assembly\Assembly;
use Cnckaran_Core\Widgets\Blueprint\Blueprint;
use Cnckaran_Core\Widgets\Brands\Brands;
use Cnckaran_Core\Widgets\Showcase\Showcase;

test( 'showcase: the mark is a window onto the photo', function () {
	$html = widget_html( Showcase::class, [ 'photo' => [ 'id' => 7 ], 'text' => "بند یک\n\nبند دو" ] );
	T::contains( '<h1 class="ck-sw__title">تخصص در صنعت،<br />', $html );
	T::contains( '<p>بند یک</p><p>بند دو</p>', $html );
	T::contains( '<image class="ck-sw-photo" href="https://shop.test/', $html );
	T::contains( 'class="ck-sw__button is-primary" href="/shop/"', $html );
	T::eq( 4, substr_count( $html, '<dt>' ) );
	T::contains( 'data-ck-sw', $html );
	T::not_contains( 'ck-sw-axis', $html, 'no centre lines over the mark' );
	preg_match_all( '/(?:url\(|href=")#([\w-]+)/', $html, $refs );
	foreach ( array_unique( $refs[1] ) as $id ) {
		T::contains( 'id="' . $id . '"', $html );
	}
} );

test( 'showcase: plain steel without a photo; still when asked', function () {
	$html = widget_html( Showcase::class, [ 'motion' => '', 'dial' => '', 'facts' => [], 'primary_text' => '', 'ghost_text' => '' ] );
	foreach ( [ '<image', 'is-live', 'ck-sw-dial', '<dl', 'ck-sw__acts' ] as $none ) {
		T::not_contains( $none, $html );
	}
} );

test( 'assembly: every field is a part on the axis', function () {
	$html = widget_html( Assembly::class );
	T::eq( 6, substr_count( $html, 'class="ck-as__part"' ) );
	T::contains( '--n:6', $html );
	T::contains( '<h3 class="ck-as__name">ساخت قطعه</h3>', $html );
	T::not_contains( '<a ', $html );
	$html = widget_html( Assembly::class, [ 'title_tag' => 'h3', 'items' => [ [ 'item_part' => 'nope', 'item_title' => 'الف', 'item_link' => [ 'url' => '/x/' ] ], [ 'item_title' => '' ] ] ] );
	T::contains( '<a class="ck-as__item" href="/x/"><svg', $html );
	T::contains( '<h4 class="ck-as__name">', $html );
	T::eq( 1, substr_count( $html, '<li>' ) );
	T::eq( '', widget_html( Assembly::class, [ 'items' => [] ] ) );
} );

test( 'blueprint: drawing on one side, metal on the other', function () {
	$html = widget_html( Blueprint::class, [ 'photo' => [ 'id' => 7 ] ] );
	T::contains( '<image href="https://shop.test/', $html );
	T::eq( 3, substr_count( $html, 'ck-bp__point"' ) );
	T::not_contains( '<image', widget_html( Blueprint::class ) );
} );

test( 'brands: a click can go to the page of the brand', function () {
	$GLOBALS['wp_object_taxonomies']['product'] = [ 'pa_machine-brand' => (object) [ 'label' => 'برند دستگاه' ] ];
	$html = widget_html( Brands::class, [ 'tap' => 'page', 'brands' => [ [ 'brand_name' => 'Mazak', 'brand_link' => [ 'url' => '/machine-brand/mazak/' ] ], [ 'brand_name' => 'X' ] ] ] );
	T::contains( '<a class="ck-br__tile" href="/machine-brand/mazak/">', $html );
	T::contains( 'has-fits', $html, 'same tiles as the panel' );
	T::contains( 'ck-br__count', $html );
	foreach ( [ 'ck-br__fits', '<template', 'data-fits', '<button' ] as $none ) {
		T::not_contains( $none, $html );
	}
} );

test( 'about widgets: escaping and controls', function () {
	$x = '"><script>';
	T::not_contains( '<script', widget_html( Showcase::class, [ 'title' => $x, 'text' => $x, 'primary_text' => $x, 'facts' => [ [ 'fact_label' => $x, 'fact_value' => $x, 'fact_note' => $x ] ] ] ) );
	T::not_contains( '<script', widget_html( Assembly::class, [ 'title' => $x, 'text' => $x, 'items' => [ [ 'item_title' => $x, 'item_text' => $x ] ] ] ) );
	T::not_contains( '<script', widget_html( Blueprint::class, [ 'kicker' => $x, 'title' => $x, 'text' => $x, 'points' => [ [ 'point_title' => $x, 'point_text' => $x ] ] ] ) );
	foreach ( [ 'showcase' => Showcase::class, 'assembly' => Assembly::class, 'blueprint' => Blueprint::class ] as $slug => $class ) {
		check_widget_controls( $class, $slug, [ $slug . '/class-config.php' ] );
	}
} );
