<?php
use Cnckaran_Core\Widgets\Identity\Identity;

final class Identity_Child {
	private $html;
	public function __construct( string $html ) { $this->html = $html; }
	public function print_element(): void { echo $this->html; }
}

function identity_children(): array {
	return array_map( static function ( $x ) { return new Identity_Child( "<p>{$x}</p>" ); }, [ 'LOGO', 'ABOUT', 'STORY', 'SIDE' ] );
}

test( 'identity: four containers in their slots, story closed', function () {
	$html = widget_html( Identity::class, [], identity_children() );
	T::contains( '<div class="ck-id__slot ck-id__slot--logo"><p>LOGO</p></div><div class="ck-id__slot ck-id__slot--about"><p>ABOUT</p></div><div class="ck-id__fold" id="ck-id-fold-w123"><div><div class="ck-id__slot ck-id__slot--story"><p>STORY</p></div></div></div><button', $html );
	T::contains( '</button><div class="ck-id__slot ck-id__slot--side"><p>SIDE</p></div>', $html );
	T::contains( 'aria-expanded="false" aria-controls="ck-id-fold-w123" data-less="بستن"><span>مشاهدهٔ بیشتر</span>', $html );
	T::contains( 'class="ck-id ck-id--enter ck-id--trace ck-id--light"', $html );
	T::contains( 'url(#ck-id-face-w123)', $html );
} );

test( 'identity: story modes and switches', function () {
	$open = widget_html( Identity::class, [ 'fold' => 'open' ], identity_children() );
	T::contains( 'is-open', $open );
	T::contains( 'STORY', $open );
	T::not_contains( '<button', $open );
	$none = widget_html( Identity::class, [ 'fold' => 'none', 'show_halo' => '', 'show_passes' => '' ], identity_children() );
	T::not_contains( 'STORY', $none );
	T::not_contains( '<svg', $none );
	$html = widget_html( Identity::class, [ 'more_text' => '<script>', 'less_text' => '"<b>', 'aria_label' => '"<b>' ], identity_children() );
	T::not_contains( '<script', $html );
	T::contains( 'data-less="&quot;&lt;b&gt;"', $html );
	T::contains( '<span>مشاهدهٔ بیشتر</span>', widget_html( Identity::class, [ 'more_text' => ' ' ] ), 'a button is never nameless' );
} );

test( 'identity: ready-made content, editor template, controls', function () {
	$m = new ReflectionMethod( Identity::class, 'get_default_children_elements' );
	$m->setAccessible( true );
	$children = $m->invoke( new Identity() );
	T::eq( 4, count( $children ) );
	$types = [];
	$walk  = static function ( array $element ) use ( &$walk, &$types ) {
		if ( isset( $element['widgetType'] ) ) { $types[] = $element['widgetType']; }
		array_map( $walk, $element['elements'] );
	};
	array_map( $walk, $children );
	T::eq( [ 'cnckaran-logo' => 1, 'cnckaran-icon-header' => 5, 'text-editor' => 2, 'cnckaran-social' => 1 ], array_count_values( $types ) );

	$m = new ReflectionMethod( Identity::class, 'content_template' );
	$m->setAccessible( true );
	ob_start();
	$m->invoke( new Identity() );
	$template = ob_get_clean();
	preg_match_all( '/ck-id__slot--\w+/', $template, $order );
	T::eq( [ 'ck-id__slot--logo', 'ck-id__slot--about', 'ck-id__slot--story', 'ck-id__slot--side' ], $order[0], 'containers land by index' );
	foreach ( [ 'ck-id__stage', 'ck-id__plate', 'ck-id__part', 'ck-id__passes is-lit', 'ck-id__halo', 'ck-id__body', 'ck-id__fold', 'ck-id__more', 'data-ck-id' ] as $part ) {
		T::contains( $part, $template );
		T::contains( $part, widget_html( Identity::class ) );
	}
	check_widget_controls( Identity::class, 'identity', [ 'identity/class-config.php' ] );
} );
