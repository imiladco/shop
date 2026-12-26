<?php
use Cnckaran_Core\Widgets\Hero\Config;
use Cnckaran_Core\Widgets\Hero\Hero;

function he_slides( array $rows ): array {
	return array_map( static function ( $row ) {
		return $row + [ 'form' => 'dovetail', 'line_1' => 'یک', 'line_2' => 'دو' ];
	}, $rows );
}

test( 'hero: design defaults', function () {
	$html = widget_html( Hero::class );
	T::eq( 4, substr_count( $html, 'role="group"' ) );
	T::eq( 1, substr_count( $html, '<h1' ) );
	T::eq( 3, substr_count( $html, '<h2' ) );
	T::contains( '&quot;forms&quot;:[&quot;dovetail&quot;,&quot;plate&quot;,&quot;octagon&quot;,&quot;flange&quot;]', $html );
	T::eq( 3, substr_count( $html, 'class="ck-he__way"' ), 'the list belongs to one slide' );
	T::contains( '--ck-he-delay:7000ms', $html );
	T::contains( '<span class="ck-he__button ck-he__button--primary">', $html, 'no link yet: not a dead anchor' );
	T::eq( 4, substr_count( $html, 'data-to=' ) );
} );

test( 'hero: a slide without a photo keeps the previous one', function () {
	$html = widget_html( Hero::class, [ 'slides' => he_slides( [ [ 'image' => [ 'id' => 5, 'url' => 'x' ] ], [ 'form' => 'plate' ], [ 'image' => [ 'id' => 6, 'url' => 'x' ], 'focus_y' => [ 'size' => 88 ] ] ] ) ] );
	T::contains( '&quot;images&quot;:[0,0,1]', $html );
	T::eq( 1, substr_count( $html, 'fetchpriority="high"' ), 'only the first photo is urgent' );
	T::contains( 'logo-5-full.png" class="ck-he__img skip-lazy is-on"', $html );
	T::contains( 'object-position:50% 88%', $html );
	T::contains( '&quot;images&quot;:[null,0]', widget_html( Hero::class, [ 'slides' => he_slides( [ [ 'form' => 'plate' ], [ 'image' => [ 'id' => 6, 'url' => 'x' ] ] ] ) ] ) );
} );

test( 'hero: options', function () {
	$one = widget_html( Hero::class, [ 'slides' => he_slides( [ [ 'line_1' => '' ] ] ) ] );
	T::not_contains( 'ck-he__pager', $one, 'one slide: nothing to page through' );
	T::contains( '&quot;autoplay&quot;:false', $one );
	T::contains( 'ck-he__title is-single', $one );
	T::not_contains( 'data-play', widget_html( Hero::class, [ 'autoplay' => '' ] ) );
	T::not_contains( 'data-turn', widget_html( Hero::class, [ 'show_arrows' => '' ] ) );
	T::eq( '', widget_html( Hero::class, [ 'slides' => [] ] ) );

	$c = Config::from_settings( [ 'slides' => [ [ 'form' => 'x"y', 'focus_x' => [ 'size' => 900 ] ], 'bad' ], 'autoplay_delay' => [ 'size' => 0.1 ], 'title_tag' => 'script' ] );
	T::eq( 1, count( $c->slides ) );
	T::eq( 'dovetail', $c->slides[0]['form'] );
	T::eq( '100% 50%', $c->slides[0]['position'] );
	T::eq( 2000, $c->delay );
	T::eq( 'h1', $c->title_tag );
} );

test( 'hero: escaping and controls', function () {
	T::not_contains( '<script', widget_html( Hero::class, [ 'slides' => he_slides( [ [ 'line_1' => '<script>', 'heading' => '<script>', 'text' => '<script>', 'primary_text' => '<script>' ], [] ] ) ] ) );
	check_widget_controls( Hero::class, 'hero', [ 'hero/class-config.php' ] );
} );
