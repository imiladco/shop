<?php
use Cnckaran_Core\Widgets\Social\Networks;
use Cnckaran_Core\Widgets\Social\Social;

test( 'social: links from a handle, a number or a full address', function () {
	T::eq( 'https://t.me/cnckaran', Networks::url( 'telegram', '@cnckaran' ) );
	T::eq( 'https://t.me/+abc', Networks::url( 'telegram', 'https://t.me/+abc' ) );
	T::eq( 'https://t.me/cnckaran', Networks::url( 'telegram', 't.me/cnckaran' ) );
	T::eq( 'https://instagram.com/cnc.karan', Networks::url( 'instagram', 'cnc.karan' ), 'a dot is part of the handle' );
	T::eq( 'https://wa.me/989121234567', Networks::url( 'whatsapp', '۰۹۱۲ ۱۲۳ ۴۵۶۷' ) );
	T::eq( 'https://wa.me/989121234567?text=%D8%B3', Networks::url( 'whatsapp', '+98 912 123 4567', 'س' ) );
	T::eq( 'tel:02100000001', Networks::url( 'phone', '۰۲۱-۰۰۰۰۰۰۰۱' ) );
	T::eq( 'mailto:a@b.test', Networks::url( 'email', 'a@b.test' ) );
	T::eq( 'https://linkedin.com/company/x', Networks::url( 'linkedin', 'company/x' ) );
	T::eq( 'https://example.com', Networks::url( 'custom', 'example.com' ) );
	T::eq( '', Networks::url( 'telegram', ' ' ) );
} );

test( 'social: a phone number only where the network documents it', function () {
	T::eq( 'https://t.me/+989121234567', Networks::url( 'telegram', '۰۹۱۲ ۱۲۳ ۴۵۶۷' ) );
	foreach ( [ 'bale', 'rubika', 'eitaa', 'instagram' ] as $key ) {
		T::eq( '', Networks::url( $key, '09121234567' ), $key );
	}
	T::eq( '', Networks::url( 'bale', 'شناسه' ), 'not a handle' );
	T::eq( '', Networks::url( 'telegram', 'https://t.me/' ) );
	T::eq( '', Networks::url( 'whatsapp', 'karan' ), 'WhatsApp has no handles' );
	T::eq( 'https://ble.ir/Cnc_karan1', Networks::url( 'bale', '@Cnc_karan1' ) );
	T::eq( 'https://youtube.com/@karan', Networks::url( 'youtube', 'karan' ) );
} );

test( 'social: rendering', function () {
	T::eq( '', widget_html( Social::class ), 'nothing to link to yet: nothing on the site' );
	$items = [ [ 'network' => 'telegram', 'item_value' => 'cnckaran' ], [ 'network' => 'bale' ], [ 'network' => 'instagram', 'item_value' => 'x', 'item_text' => 'پیج ما' ] ];
	$html  = widget_html( Social::class, [ 'items' => $items ] );
	T::contains( '<ul class="ck-so ck-so--tiles" style="--ck-so-count:2"', $html );
	T::contains( '<a class="ck-so__link" href="https://t.me/cnckaran" target="_blank" rel="noopener">', $html );
	T::contains( '<span class="ck-so__text">تلگرام</span>', $html );
	T::contains( '>پیج ما<', $html );
	$icons = widget_html( Social::class, [ 'items' => $items, 'look' => 'icons', 'new_tab' => '' ] );
	T::contains( 'aria-label="تلگرام" title="تلگرام"', $icons );
	T::not_contains( '_blank', $icons );
	T::not_contains( 'ck-so__text', $icons );
} );

test( 'social: escaping and controls', function () {
	$html = widget_html( Social::class, [ 'items' => [ [ 'network' => 'custom', 'item_value' => 'javascript:alert(1)', 'item_text' => '<script>' ] ] ] );
	T::not_contains( 'javascript:', $html );
	T::not_contains( '<script', $html );
	check_widget_controls( Social::class, 'social', [ 'social/class-config.php' ] );
} );
