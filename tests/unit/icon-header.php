<?php
use Cnckaran_Core\Widgets\Icon_Header\Icon_Header;

test( 'icon header: section look, defaults', function () {
	$html = widget_html( Icon_Header::class );
	T::contains( '<div class="ck-sh ck-sh--section">', $html );
	T::contains( '>استوک وارداتی</h2>', $html );
	T::contains( 'قطعهٔ اصل دست‌دوم، با ضمانت تعویض', $html );
	T::contains( '<a class="ck-sh__link"', $html );
	T::not_contains( 'role="tab', $html );
} );

test( 'icon header: headline is one heading with two lines', function () {
	$html = widget_html( Icon_Header::class, [ 'look' => 'headline', 'kicker' => 'کدام قطعه', 'title' => 'مناسب CNC شماست؟', 'icon_type' => 'none', 'description' => "یک\nدو" ] );
	T::contains( '<h2 class="ck-sh__title"><span class="ck-sh__kicker">کدام قطعه</span> <span class="ck-sh__main">مناسب CNC شماست؟</span></h2>', $html );
	T::contains( "یک<br />\nدو", $html );
	T::not_contains( 'ck-sh__icon', $html );
} );

test( 'icon header: boxes are one link', function () {
	$dial = widget_html( Icon_Header::class, [ 'look' => 'dial-lg', 'title' => '۰۲۱ ۰۰۰۰ ۰۰۰۱', 'title_tag' => 'span', 'description' => '', 'box_link' => [ 'url' => 'tel:+982100000001' ] ] );
	T::contains( '<a class="ck-sh__head" href="tel:+982100000001" data-ck-copy=', $dial );
	T::contains( '<bdi dir="ltr">۰۲۱ ۰۰۰۰ ۰۰۰۱</bdi>', $dial );

	$channel = widget_html( Icon_Header::class, [ 'look' => 'button', 'title' => 'کانال تلگرام', 'title_tag' => 'span', 'description' => '', 'icon_design' => 'telegram', 'box_link' => [ 'url' => 'https://t.me/x' ] ] );
	T::contains( 'ck-sh--box ck-sh--button', $channel );
	T::contains( '<a class="ck-sh__head" href="https://t.me/x">', $channel );
	T::not_contains( 'data-ck-copy', $channel );
	T::contains( '<div class="ck-sh__head">', widget_html( Icon_Header::class, [ 'look' => 'button' ] ), 'no link: not a dead anchor' );
} );

test( 'icon header: escaping and controls', function () {
	T::not_contains( '<script', widget_html( Icon_Header::class, [ 'title' => '<script>', 'kicker' => '<script>', 'look' => 'headline', 'title_tag' => 'script' ] ) );
	check_widget_controls( Icon_Header::class, 'icon-header', [ 'icon-header/class-config.php' ] );
} );

test( 'icon header: a picture in place of the icon', function () {
	$html = widget_html( Icon_Header::class, [ 'look' => 'button', 'icon_type' => 'image', 'icon_image' => [ 'id' => 7 ] ] );
	T::contains( '<span class="ck-icon ck-sh__icon is-image" aria-hidden="true"><img src="https://shop.test/logo-7-', $html );
	T::not_contains( 'ck-sh__icon', widget_html( Icon_Header::class, [ 'icon_type' => 'image' ] ), 'no picture yet: no empty frame' );
} );

test( 'icons: an uploaded svg without viewBox still scales', function () {
	$framed = [ Cnckaran_Core\Support\Icons::class, 'framed' ];
	T::eq( '<svg viewBox="0 0 480 60" width="480" height="60"><path/></svg>', $framed( '<svg width="480" height="60"><path/></svg>' ) );
	foreach ( [ '<svg viewBox="0 0 9 9" width="4" height="4"></svg>', '<svg width="100%" height="100%"></svg>', '<i class="x"></i>' ] as $same ) {
		T::eq( $same, $framed( $same ) );
	}
} );
