<?php
use Cnckaran_Core\Widgets\Button\Button;
use Cnckaran_Core\Widgets\Hero_Title\Hero_Title;
use Cnckaran_Core\Widgets\Ways\Ways;

test( 'hero title: two lines, one line, tag, escaping', function () {
	T::eq( '<h1 class="ck-ht"><span class="ck-ht__line"><span>یک</span></span> <span class="ck-ht__line"><span>دو</span></span></h1>', widget_html( Hero_Title::class, [ 'line_1' => 'یک', 'line_2' => ' دو ', 'title_tag' => 'h1' ] ) );
	T::contains( '<h2 class="ck-ht is-single">', widget_html( Hero_Title::class, [ 'line_1' => '', 'title_tag' => 'script' ] ) );
	T::eq( '', widget_html( Hero_Title::class, [ 'line_1' => '', 'line_2' => '' ] ) );
	T::not_contains( '<script', widget_html( Hero_Title::class, [ 'line_1' => '<script>' ] ) );
	check_widget_controls( Hero_Title::class, 'hero-title', [ 'hero-title/class-config.php' ] );
} );

test( 'button: looks, link, icon', function () {
	$html = widget_html( Button::class );
	T::contains( '<div class="ck-bt ck-bt--solid"><span class="ck-bt__box">', $html, 'no link yet: not a dead anchor' );
	T::not_contains( 'ck-bt__icon', $html );
	$html = widget_html( Button::class, [ 'look' => 'ghost', 'link' => [ 'url' => 'https://x.test/' ], 'icon_type' => 'design' ] );
	T::contains( 'ck-bt--ghost"><a class="ck-bt__box" href="https://x.test/">', $html );
	T::contains( 'ck-bt__icon', $html );
	$first = widget_html( Button::class, [ 'text' => 'x', 'icon_type' => 'design', 'icon_position' => 'before' ] );
	T::true( strpos( $first, 'ck-bt__icon' ) < strpos( $first, '<span>x</span>' ), 'icon before the text' );
	T::true( strpos( $html, 'ck-bt__icon' ) > strpos( $html, '</span>' ), 'icon after the text by default' );
	T::contains( 'aria-label="https://x.test/"', widget_html( Button::class, [ 'text' => '', 'link' => [ 'url' => 'https://x.test/' ], 'icon_type' => 'design' ] ) );
	T::contains( 'ck-bt--outline', widget_html( Button::class, [ 'look' => 'outline' ] ) );
	T::contains( 'ck-bt--solid', widget_html( Button::class, [ 'look' => 'x"y' ] ) );
	T::eq( '', widget_html( Button::class, [ 'text' => '' ] ) );
	T::not_contains( '<script', widget_html( Button::class, [ 'text' => '<script>' ] ) );
	check_widget_controls( Button::class, 'button', [ 'button/class-config.php' ] );
} );

test( 'ways: rows, links, escaping', function () {
	$html = widget_html( Ways::class );
	T::eq( 3, substr_count( $html, '<div class="ck-wy__way">' ) );
	T::not_contains( 'ck-wy__arrow', $html, 'no arrow without a link' );
	$html = widget_html( Ways::class, [ 'list' => [ [ 'list_title' => '<script>', 'list_link' => [ 'url' => 'https://x.test/' ] ], [ 'list_title' => '' ], 'bad' ] ] );
	T::eq( 1, substr_count( $html, '<a class="ck-wy__way" href="https://x.test/">' ) );
	T::contains( 'ck-wy__arrow', $html );
	T::not_contains( '<script', $html );
	T::eq( '', widget_html( Ways::class, [ 'list' => [] ] ) );
	check_widget_controls( Ways::class, 'ways', [ 'ways/class-config.php' ] );
} );
