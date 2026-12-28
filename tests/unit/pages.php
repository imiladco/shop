<?php
use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Widgets\Facts\Facts;
use Cnckaran_Core\Widgets\Hours\Hours;
use Cnckaran_Core\Widgets\Intro\Drawing;
use Cnckaran_Core\Widgets\Intro\Intro;
use Cnckaran_Core\Widgets\Starts\Starts;

function pages_store(): void {
	$day = [ 'on' => true, 'from' => '09:00', 'to' => '17:30' ];
	Store::save( [
		'phones' => [ [ 'number' => '02166327131' ], [ 'number' => '09354910111' ] ],
		'chats'  => [ [ 'network' => 'whatsapp', 'value' => '09399602055' ] ],
		'hours'  => [ $day, $day, $day, $day, $day, [], [] ],
	] );
}

test( 'intro: every object has its picture and its ids', function () {
	foreach ( Drawing::names() as $name ) {
		$html = widget_html( Intro::class, [ 'object' => $name ] );
		T::true( is_file( CNCKARAN_CORE_PATH . 'assets/img/objects/' . $name . '.webp' ), $name );
		T::contains( 'objects/' . $name . '.webp"', $html );
		preg_match_all( '/url\(#([\w-]+)/', $html, $refs );
		foreach ( $refs[1] as $id ) {
			T::contains( 'id="' . $id . '"', $html );
		}
	}
} );

test( 'intro: contact reads the site settings', function () {
	pages_store();
	$html = widget_html( Intro::class, [ 'kind' => 'contact' ] );
	T::match( '~class="ck-in__big" href="tel:\+?\d+" data-ck-copy="02166327131"[^>]*><bdi dir="ltr">021 6632 7131<~', $html );
	T::eq( 1, substr_count( $html, 'class="ck-in__cell"' ) );
	T::contains( 'data-hours="[[540,1050],[540,1050],[540,1050],[540,1050],[540,1050],null,null]"', $html );
	T::contains( '<span>واتساپ</span>', $html );
	T::not_contains( 'data-hours', widget_html( Intro::class, [ 'kind' => 'contact', 'status' => '' ] ) );
	T::contains( 'ck-in__ask" href="https://wa.me/989399602055"', widget_html( Intro::class, [ 'kind' => 'search' ] ) );
	Store::save( [] );
	$html = widget_html( Intro::class, [ 'kind' => 'contact' ] );
	T::not_contains( 'ck-in__big', $html );
	T::not_contains( 'data-hours', $html );
	T::not_contains( 'ck-in__ask', widget_html( Intro::class, [ 'kind' => 'search' ] ) );
} );

test( 'hours: the week of the site settings', function () {
	pages_store();
	$html = widget_html( Hours::class );
	T::eq( 7, substr_count( $html, '<li' ) );
	T::eq( 2, substr_count( $html, 'is-off' ) );
	T::contains( '۹ تا ۱۷:۳۰', $html );
	Store::save( [] );
	T::eq( '', widget_html( Hours::class ), 'nothing to show' );
} );

test( 'facts: copy button and linked cells', function () {
	$html = widget_html( Facts::class, [ 'primary_text' => 'نقشه', 'primary_link' => [ 'url' => 'https://x.test/' ], 'ghost_text' => 'کپی', 'ghost_link' => [ 'url' => '/no/' ], 'ghost_copy' => 'یافت‌آباد "۷۶"', 'items' => [ [ 'item_value' => 'الف', 'item_link' => [ 'url' => '#c6' ] ], [ 'item_value' => 'ب', 'item_accent' => 'yes' ], [ 'item_label' => 'خالی' ] ] ] );
	T::contains( '<button class="ck-fc__button is-ghost" type="button" data-ck-copy="یافت‌آباد &quot;۷۶&quot;">', $html );
	T::not_contains( '/no/', $html );
	T::contains( '<a class="ck-fc__item" href="#c6">', $html );
	T::contains( '--n:2', $html );
} );

test( 'starts: a picture of its own or a drawing', function () {
	$html = widget_html( Starts::class );
	T::eq( 3, substr_count( $html, '<svg viewBox="0 0 200 150"' ) );
	T::contains( 'href="#craft"', $html );
	T::eq( 0, substr_count( widget_html( Starts::class, [ 'items' => [ [ 'item_art' => 'none', 'item_title' => 'الف' ] ] ] ), '<svg' ) );
} );

test( 'page widgets: escaping and controls', function () {
	pages_store();
	$x = '"><script>';
	foreach ( [ 'contact', 'search', 'doc' ] as $kind ) {
		T::not_contains( '<script', widget_html( Intro::class, [ 'kind' => $kind ] + array_fill_keys( [ 'title', 'text', 'phone_note', 'placeholder', 'ask', 'print', 'stamp', 'primary_text', 'ghost_text' ], $x ) ) );
	}
	T::not_contains( '<script', widget_html( Facts::class, array_fill_keys( [ 'title', 'text', 'primary_text', 'ghost_text', 'ghost_copy' ], $x ) + [ 'items' => [ [ 'item_label' => $x, 'item_value' => $x, 'item_note' => $x ] ] ] ) );
	T::not_contains( '<script', widget_html( Hours::class, [ 'title' => $x, 'closed' => $x, 'today' => $x ] ) );
	T::not_contains( '<script', widget_html( Starts::class, [ 'title' => $x, 'text' => $x, 'items' => [ [ 'item_title' => $x, 'item_text' => $x, 'item_button' => $x ] ] ] ) );
	foreach ( [ 'intro' => Intro::class, 'facts' => Facts::class, 'hours' => Hours::class, 'starts' => Starts::class ] as $slug => $class ) {
		check_widget_controls( $class, $slug, [ $slug . '/class-config.php' ] );
	}
	Store::save( [] );
} );
