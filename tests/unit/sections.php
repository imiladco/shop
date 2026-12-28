<?php
use Cnckaran_Core\Widgets\Sections\Sections;

function sections_items(): array {
	return [
		[ 'item_title' => 'چطور قیمت بگیرم؟', 'item_group' => 'خرید', 'item_text' => '<p>با استعلام.</p>' ],
		[ 'item_title' => 'چطور می‌رسد؟', 'item_group' => 'ارسال', 'item_text' => 'با پست.' ],
		[ 'item_title' => 'کی می‌رسد؟', 'item_group' => 'ارسال', 'item_text' => 'زود.' ],
		[ 'item_title' => '', 'item_text' => 'بی‌عنوان' ],
	];
}

test( 'sections: questions by group, first one open, told to google', function () {
	$html = widget_html( Sections::class, [ 'items' => sections_items() ] );
	T::eq( 3, substr_count( $html, '<details' ) );
	T::eq( 1, substr_count( $html, ' open>' ) );
	T::contains( 'data-group="ارسال" aria-pressed="false">ارسال<small>۲</small>', $html );
	T::contains( 'data-group="" aria-pressed="true">همه<small>۳</small>', $html );
	T::contains( '"@type":"FAQPage"', $html );
	T::not_contains( 'FAQPage', widget_html( Sections::class, [ 'items' => sections_items(), 'schema' => '' ] ) );
	T::not_contains( 'ck-qa__tabs', widget_html( Sections::class, [ 'items' => sections_items(), 'all_tab' => '' ] ) );
	T::eq( '', widget_html( Sections::class, [ 'items' => [] ] ) );
} );

test( 'sections: a document has numbers and an index that points at them', function () {
	$html = widget_html( Sections::class, [ 'look' => 'doc', 'items' => sections_items(), 'stamp' => 'دی ۱۴۰۵' ] );
	T::eq( 3, substr_count( $html, '<section' ) );
	preg_match_all( '/href="#([^"]+)"/', $html, $links );
	foreach ( $links[1] as $id ) {
		T::contains( 'id="' . $id . '"', $html );
	}
	T::eq( 3, count( $links[1] ) );
	T::contains( 'دی ۱۴۰۵', $html );
	T::not_contains( 'FAQPage', $html );
	T::not_contains( '<details', $html );
} );

test( 'sections: escaping and controls', function () {
	foreach ( [ 'faq', 'doc' ] as $look ) {
		$html = widget_html( Sections::class, [ 'look' => $look, 'schema' => '', 'all_tab' => '<b>x', 'stamp' => '<script>', 'index_title' => '<script>', 'items' => [ [ 'item_title' => '<script>', 'item_group' => '"><script>' ], [ 'item_title' => 'ب', 'item_group' => 'ج' ] ] ] );
		T::not_contains( '<script', $html );
	}
	check_widget_controls( Sections::class, 'sections', [ 'sections/class-config.php' ] );
} );
