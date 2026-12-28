<?php
use Cnckaran_Core\Requirements;
use Cnckaran_Core\Widgets\Joint\Joint;

final class Joint_Child {
	private $html;
	public function __construct( string $html ) { $this->html = $html; }
	public function print_element(): void { echo $this->html; }
}

test( 'joint: the two containers sit in their slots', function () {
	$html = widget_html( Joint::class, [], [ new Joint_Child( '<p>A</p>' ), new Joint_Child( '<p>B</p>' ) ] );
	T::contains( '<div class="ck-jo__body"><div class="ck-jo__slot ck-jo__slot--part"><p>A</p></div><div class="ck-jo__slot ck-jo__slot--plate"><p>B</p></div></div>', $html );
	T::contains( 'ck-jo--enter ck-jo--trace ck-jo--light', $html );
	$plain = widget_html( Joint::class, [ 'show_passes' => '', 'show_trace' => '', 'show_light' => '', 'show_entrance' => '', 'aria_label' => '"<b>' ] );
	T::not_contains( '<svg', $plain );
	T::contains( '<section class="ck-jo" data-ck-jo aria-label="&quot;&lt;b&gt;">', $plain );
} );

test( 'joint: ready-made content uses real widgets', function () {
	$m = new ReflectionMethod( Joint::class, 'get_default_children_elements' );
	$m->setAccessible( true );
	$children = $m->invoke( new Joint() );
	T::eq( 2, count( $children ) );
	$types = [];
	$walk  = static function ( array $element ) use ( &$walk, &$types ) {
		if ( isset( $element['widgetType'] ) ) { $types[] = $element['widgetType']; }
		array_map( $walk, $element['elements'] );
	};
	array_map( $walk, $children );
	T::eq( [ 'cnckaran-icon-header' => 4, 'cnckaran-social' => 1 ], array_count_values( $types ) );
} );

test( 'joint: editor template matches the renderer; controls', function () {
	$m = new ReflectionMethod( Joint::class, 'content_template' );
	$m->setAccessible( true );
	ob_start();
	$m->invoke( new Joint() );
	$template = ob_get_clean();
	foreach ( [ 'ck-jo__stage', 'ck-jo__plate', 'ck-jo__part', 'ck-jo__passes is-lit', 'ck-jo__body', 'ck-jo__slot--part', 'ck-jo__slot--plate', 'data-ck-jo' ] as $part ) {
		T::contains( $part, $template );
		T::contains( $part, widget_html( Joint::class ) );
	}
	check_widget_controls( Joint::class, 'joint', [] );
	T::true( '' !== Requirements::label( 'nested-elements' ) );
} );

test( 'joint: stays away from the pages that already say it', function () {
	$GLOBALS['wp_is_page'] = 243;
	T::eq( '', widget_html( Joint::class, [ 'hide_on' => [ '243' ] ] ) );
	$GLOBALS['wp_is_page'] = 245;
	T::contains( 'ck-jo', widget_html( Joint::class, [ 'hide_on' => [ '243' ] ] ) );
	unset( $GLOBALS['wp_is_page'] );
} );
