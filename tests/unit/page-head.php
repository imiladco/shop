<?php
use Cnckaran_Core\Widgets\Page_Head\Page_Head;

test( 'page head: title over the family of pages', function () {
	$html = widget_html( Page_Head::class, [ 'title' => 'تماس با ما', 'text' => "خط اول\nخط دوم" ] );
	T::contains( '<h1 class="ck-pg__title">تماس با ما</h1>', $html );
	T::contains( '<br />', $html );
	T::eq( 5, substr_count( $html, 'class="ck-pg__link"' ) );
	T::contains( 'href="/privacy/"', $html );
	T::contains( 'ck-pg__passes', $html );
	T::not_contains( 'ck-pg__acts', $html, 'a button without words is no button' );
} );

test( 'page head: a photo instead of the pages, or neither', function () {
	$html = widget_html( Page_Head::class, [ 'side' => 'image', 'image' => [ 'id' => 7 ], 'primary_text' => 'تماس', 'primary_link' => [ 'url' => '/contact-us/' ] ] );
	T::contains( 'has-photo', $html );
	T::not_contains( '<nav', $html );
	T::contains( 'class="ck-pg__button is-primary" href="/contact-us/"', $html );
	T::contains( 'is-alone', widget_html( Page_Head::class, [ 'side' => 'image' ] ) );
} );

test( 'page head: this page is marked, whatever its host', function () {
	$c = Cnckaran_Core\Widgets\Page_Head\Config::from_settings( [ 'links' => [ [ 'link_text' => 'الف' ], [ 'link_text' => 'ب' ] ] ] );
	$parts = [ 'key' => '', 'image' => '', 'buttons' => [], 'links' => [ [ 'icon' => '', 'attrs' => [ 'href' => '/faq/' ] ], [ 'icon' => '', 'attrs' => [ 'href' => '/terms/' ] ] ] ];
	$html = Cnckaran_Core\Widgets\Page_Head\Renderer::render( $c, $parts, 'https://shop.test/terms/' );
	T::eq( 1, substr_count( $html, 'aria-current="page"' ) );
	T::contains( 'href="/terms/" aria-current="page"', $html );
} );

test( 'page head: escaping and controls', function () {
	T::not_contains( '<script', widget_html( Page_Head::class, [ 'kicker' => '<script>', 'title' => '<script>', 'text' => '<script>', 'primary_text' => '<script>', 'nav_label' => '"><script>', 'links' => [ [ 'link_text' => '<script>' ] ] ] ) );
	check_widget_controls( Page_Head::class, 'page-head', [ 'page-head/class-config.php' ] );
} );
