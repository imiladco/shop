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
	T::eq( 2, substr_count( $html, 'class="ck-qa__group"' ) );
	T::contains( '<span>ارسال</span><small>۲</small>', $html );
	T::contains( '<h2 class="ck-qa__heading">ارسال</h2>', $html );
	T::contains( '<h3 class="ck-qa__title">', $html, 'one step below its group' );
	T::not_contains( ' name="', $html, 'search may open two at once' );
	T::contains( '"@type":"FAQPage"', $html );
	T::not_contains( 'FAQPage', widget_html( Sections::class, [ 'items' => sections_items(), 'schema' => '' ] ) );
	$html = widget_html( Sections::class, [ 'head' => 'پیش از تماس', 'more_text' => 'همه', 'more_link' => [ 'url' => '/faq/' ], 'items' => [ [ 'item_title' => 'الف' ], [ 'item_title' => 'ب' ] ] ] );
	T::not_contains( 'ck-qa__topics', $html, 'no groups' );
	T::contains( '<a class="ck-qa__more" href="/faq/">', $html );
	T::eq( 2, substr_count( $html, ' name="' ) );
	T::eq( '', widget_html( Sections::class, [ 'items' => [] ] ) );
} );

test( 'sections: a document has numbers and an index that points at them', function () {
	$items = sections_items();
	$items[1] += [ 'item_anchor' => 'c2', 'item_memory' => 'yes' ];
	$items[2] += [ 'item_anchor' => '"x y' ];
	$html = widget_html( Sections::class, [ 'look' => 'doc', 'items' => $items ] );
	T::contains( '<section class="ck-qa__item" id="c2">', $html );
	T::eq( 1, substr_count( $html, 'class="ck-qa__memory"' ) );
	T::not_contains( 'x y', $html );
	T::eq( 3, substr_count( $html, '<section' ) );
	preg_match_all( '/href="#([^"]+)"/', $html, $links );
	foreach ( $links[1] as $id ) {
		T::contains( 'id="' . $id . '"', $html );
	}
	T::eq( 6, count( $links[1] ), 'index and the link of each clause' );
	T::not_contains( 'FAQPage', $html );
	T::not_contains( '<details', $html );
} );

test( 'sections: escaping and controls', function () {
	foreach ( [ 'faq', 'doc' ] as $look ) {
		$html = widget_html( Sections::class, [ 'look' => $look, 'schema' => '', 'head' => '<script>', 'head_text' => '<script>', 'more_text' => '<script>', 'items' => [ [ 'item_title' => '<script>', 'item_group' => '"><script>' ], [ 'item_title' => 'ب', 'item_group' => 'ج' ] ] ] );
		T::not_contains( '<script', $html );
	}
	check_widget_controls( Sections::class, 'sections', [ 'sections/class-config.php' ] );
} );
