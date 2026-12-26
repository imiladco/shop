<?php
use Cnckaran_Core\Widgets\Hero\Config;
use Cnckaran_Core\Widgets\Hero\Hero;
use Cnckaran_Core\Widgets\Hero\Slide_Content;

function he_child( string $html ): object {
	return new class( $html ) {
		private $html;
		public function __construct( $html ) { $this->html = $html; }
		public function print_element() { echo $this->html; }
	};
}

/** همهٔ ویجت‌های داخل یک عنصر به ترتیب: [نوع، تنظیمات] */
function he_widgets( array $element ): array {
	$out = 'widget' === $element['elType'] ? [ [ $element['widgetType'], $element['settings'] ] ] : [];
	foreach ( $element['elements'] as $child ) {
		$out = array_merge( $out, he_widgets( $child ) );
	}

	return $out;
}

function he_ids( array $element ): array {
	return array_merge( [ $element['id'] ], ...array_map( 'he_ids', $element['elements'] ) );
}

test( 'hero: design defaults, each slide holds its own container', function () {
	$html = widget_html( Hero::class, [], [ he_child( '<p>A</p>' ), he_child( '<p>B</p>' ), he_child( '<p>C</p>' ) ] );
	T::eq( 4, substr_count( $html, 'role="group"' ) );
	T::contains( '&quot;forms&quot;:[&quot;dovetail&quot;,&quot;plate&quot;,&quot;octagon&quot;,&quot;flange&quot;]', $html );
	T::match( '/data-form="dovetail"><p>A<\/p><\/div><div class="ck-he__slide"[^>]+data-form="plate"><p>B<\/p><\/div>/', $html );
	T::contains( 'data-form="flange"></div></div>', $html, 'a slide without a container is just empty' );
	T::contains( '--ck-he-delay:7000ms', $html );
	T::eq( 4, substr_count( $html, 'data-to=' ) );
	T::contains( 'aria-label="قطعهٔ CNC، دقیقاً سر جایش"', $html, 'dots carry the slide name' );
} );

test( 'hero: ready-made slide content', function () {
	$defaults = ( new Hero() )->config_public()['defaults'];
	T::eq( 'slide_title', $defaults['repeater_title_setting'] );
	T::eq( 4, count( $defaults['elements'] ) );
	$first = he_widgets( $defaults['elements'][0] );
	T::eq( [ 'cnckaran-hero-title', 'cnckaran-icon-header', 'cnckaran-button', 'cnckaran-button' ], array_column( $first, 0 ) );
	T::eq( 'h1', $first[0][1]['title_tag'] );
	T::eq( [ 'solid', 'ghost' ], [ $first[2][1]['look'], $first[3][1]['look'] ] );
	$second = he_widgets( $defaults['elements'][1] );
	T::eq( 'h2', $second[0][1]['title_tag'], 'only one h1 on the page' );
	T::eq( 'cnckaran-ways', $second[1][0], 'the list belongs to one slide' );
	T::eq( 'ck-he-part', $defaults['elements'][0]['elements'][0]['settings']['css_classes'] );
	T::eq( 3, count( he_widgets( $defaults['ck_blank'] ) ), '«افزودن اسلاید» starts filled' );
} );

test( 'hero: data saved by 0.3 becomes containers', function () {
	$old = [
		'id'       => 'abc1234',
		'elType'   => 'widget',
		'settings' => [
			'slides'           => [
				[ '_id' => 's1', 'form' => 'octagon', 'line_1' => 'یک', 'line_2' => 'دو', 'heading' => 'تیتر', 'primary_text' => 'برو', 'primary_link' => [ 'url' => 'https://x.test/' ], 'image' => [ 'id' => 5, 'url' => 'x' ], 'focus_y' => [ 'size' => 88 ], '__dynamic__' => [ 'line_1' => '[tag]', 'image' => '[img]' ] ],
				[ '_id' => 's2', 'form' => 'plate', 'line_2' => '', 'show_list' => 'yes', 'secondary_text' => 'تماس' ],
			],
			'list'             => [ [ '_id' => 'l1', 'list_title' => 'سطر' ] ],
			'title_tag'        => 'h3',
			'button_icon_type' => 'none',
			'title_color'      => '#ffcc00',
		],
		'elements' => [],
	];
	$new = Slide_Content::upgrade( $old );
	T::eq( [ 'slide_title' => 'یک دو', '_id' => 's1', 'form' => 'octagon', 'image' => [ 'id' => 5, 'url' => 'x' ], 'focus_y' => [ 'size' => 88 ], '__dynamic__' => [ 'image' => '[img]' ] ], array_replace( [ 'slide_title' => '', '_id' => '', 'form' => '', 'image' => '', 'focus_y' => '' ], $new['settings']['slides'][0] ) );
	T::eq( [ 'slides', 'title_color' ], array_values( array_intersect( [ 'slides', 'title_color', 'list', 'title_tag', 'button_icon_type' ], array_keys( $new['settings'] ) ) ), 'styles stay, moved settings go' );

	$one = he_widgets( $new['elements'][0] );
	T::eq( [ 'line_1' => 'یک', '__dynamic__' => [ 'line_1' => '[tag]' ], 'line_2' => 'دو', 'title_tag' => 'h3' ], $one[0][1] );
	T::eq( [ 'تیتر', '' ], [ $one[1][1]['title'], $one[1][1]['description'] ], 'an empty text stays empty, not the widget default' );
	T::eq( [ 'برو', [ 'url' => 'https://x.test/' ], 'none' ], [ $one[2][1]['text'], $one[2][1]['link'], $one[2][1]['icon_type'] ] );
	$two = he_widgets( $new['elements'][1] );
	T::eq( [ 'cnckaran-ways', 'cnckaran-button' ], array_column( $two, 0 ), 'nothing is made for empty fields' );
	T::eq( $old['settings']['list'], $two[0][1]['list'] );

	$ids = array_merge( he_ids( $new['elements'][0] ), he_ids( $new['elements'][1] ) );
	T::eq( count( $ids ), count( array_unique( $ids ) ) );
	T::true( $new['elements'][1]['isLocked'] );
	T::eq( $new, Slide_Content::upgrade( $old ), 'same ids every time' );
	T::eq( $new, Slide_Content::upgrade( $new ), 'runs once' );
	T::eq( $new, ( new Hero( $old, [] ) )->data, 'the widget itself upgrades what it is given' );
} );

test( 'hero: what upgrade leaves alone', function () {
	$untouched = Slide_Content::upgrade( [ 'id' => 'abc1234', 'elType' => 'widget', 'settings' => [], 'elements' => [] ] );
	T::eq( 4, count( $untouched['elements'] ), 'untouched 0.3 defaults are not stored by Elementor' );
	$empty = [ 'id' => 'x', 'settings' => [ 'slides' => [] ], 'elements' => [] ];
	T::eq( $empty, Slide_Content::upgrade( $empty ) );
	T::eq( [], ( new Hero() )->data );
	T::eq( 0, count( Slide_Content::upgrade( [ 'id' => 'x', 'settings' => [ 'slides' => [ 'bad' ] ] ] )['elements'] ) );
} );

test( 'hero: a slide without a photo keeps the previous one', function () {
	$html = widget_html( Hero::class, [ 'slides' => [ [ 'image' => [ 'id' => 5, 'url' => 'x' ] ], [ 'form' => 'plate' ], [ 'image' => [ 'id' => 6, 'url' => 'x' ], 'focus_y' => [ 'size' => 88 ] ] ] ] );
	T::contains( '&quot;images&quot;:[0,0,1]', $html );
	T::eq( 1, substr_count( $html, 'fetchpriority="high"' ), 'only the first photo is urgent' );
	T::contains( 'logo-5-full.png" class="ck-he__img skip-lazy is-on"', $html );
	T::contains( 'object-position:50% 88%', $html );
	T::contains( '&quot;images&quot;:[null,0]', widget_html( Hero::class, [ 'slides' => [ [ 'form' => 'plate' ], [ 'image' => [ 'id' => 6, 'url' => 'x' ] ] ] ] ) );
} );

test( 'hero: options', function () {
	$one = widget_html( Hero::class, [ 'slides' => [ [ 'form' => 'plate' ] ] ] );
	T::not_contains( 'ck-he__pager', $one, 'one slide: nothing to page through' );
	T::not_contains( 'ck-he--paged', $one );
	T::contains( '&quot;autoplay&quot;:false', $one );
	T::not_contains( 'data-play', widget_html( Hero::class, [ 'autoplay' => '' ] ) );
	T::not_contains( 'data-turn', widget_html( Hero::class, [ 'show_arrows' => '' ] ) );
	T::eq( '', widget_html( Hero::class, [ 'slides' => [] ] ) );

	$c = Config::from_settings( [ 'slides' => [ [ 'form' => 'x"y', 'focus_x' => [ 'size' => 900 ] ], 'bad' ], 'autoplay_delay' => [ 'size' => 0.1 ] ] );
	T::eq( 1, count( $c->slides ) );
	T::eq( 'dovetail', $c->slides[0]['form'] );
	T::eq( '100% 50%', $c->slides[0]['position'] );
	T::eq( 2000, $c->delay );
} );

test( 'hero: escaping, controls, editor template', function () {
	T::not_contains( '<script', widget_html( Hero::class, [ 'aria_label' => '<script>', 'slides' => [ [ 'slide_title' => '<script>' ], [] ] ] ) );
	check_widget_controls( Hero::class, 'hero', [ 'hero/class-config.php' ] );

	$m = new ReflectionMethod( Hero::class, 'content_template' );
	$m->setAccessible( true );
	ob_start();
	$m->invoke( new Hero() );
	$template = (string) ob_get_clean();
	preg_match_all( '/ck-he__[a-z]+/', $template, $in_editor );
	preg_match_all( '/ck-he__[a-z]+/', widget_html( Hero::class, [ 'slides' => [ [ 'image' => [ 'id' => 5, 'url' => 'x' ] ], [] ] ] ), $on_site );
	T::eq( [], array_values( array_diff( array_unique( $on_site[0] ), $in_editor[0] ) ), 'the editor draws the same parts' );
} );
