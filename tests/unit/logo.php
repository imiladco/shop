<?php
use Cnckaran_Core\Widgets\Logo\Logo;

test( 'logo: drawn logo, tagline, link', function () {
	$html = widget_html( Logo::class );
	T::contains( '<span class="ck-lg__box"><span class="ck-lg__name">CNC KARAN</span><svg class="ck-lg__mark"', $html );
	T::contains( '<span class="ck-lg__tagline">تخصص ما، اطمینان شما</span>', $html );
	T::contains( '<a class="ck-lg__box" href="https://shop.test/">', widget_html( Logo::class, [ 'link' => [ 'url' => 'https://shop.test/' ] ] ) );
	T::not_contains( 'ck-lg__mark', widget_html( Logo::class, [ 'show_mark' => '' ] ) );
	T::eq( '', widget_html( Logo::class, [ 'show_mark' => '', 'show_word' => '', 'tagline' => '' ] ) );
} );

test( 'logo: uploaded image, fallback, escaping, controls', function () {
	$html = widget_html( Logo::class, [ 'source' => 'image', 'image' => [ 'id' => 5, 'url' => 'x' ] ] );
	T::contains( 'class="ck-lg__img"', $html );
	T::not_contains( '<svg', $html );
	T::contains( 'ck-lg__mark', widget_html( Logo::class, [ 'source' => 'image', 'image' => [ 'id' => '', 'url' => 'placeholder.png' ] ] ), 'no image yet: the drawn logo' );
	T::not_contains( '<script', widget_html( Logo::class, [ 'tagline' => '<script>' ] ) );
	check_widget_controls( Logo::class, 'logo', [ 'logo/class-config.php' ] );
} );
