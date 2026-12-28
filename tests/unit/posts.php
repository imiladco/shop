<?php
use Cnckaran_Core\Widgets\Posts\Posts;
use Cnckaran_Core\Widgets\Posts\Source;

function blog(): void {
	test_term( 51, 'کولت &amp; بوش' );
	foreach ( [ 1, 2, 3 ] as $id ) {
		$post                       = new WP_Post( $id, 'post' );
		$post->post_title           = 'مطلب ' . $id;
		$post->post_content         = '<p>' . str_repeat( 'واژه ', 201 ) . '</p>';
		$post->post_excerpt         = 1 === $id ? 'خلاصه' : '';
		$GLOBALS['wp_posts'][ $id ] = $post;
		$GLOBALS['wp_post_terms'][ $id ]['category'] = [ 51 ];
	}
	$GLOBALS['wp_meta'][1]['_thumbnail_id'] = 9;
}

test( 'posts: title, summary, category and reading time', function () {
	T::eq( 1, Source::minutes( 'یک دو' ) );
	T::eq( 2, Source::minutes( str_repeat( 'واژه ', 201 ) ) );
	blog();
	$html = widget_html( Posts::class );
	T::eq( 3, substr_count( $html, '<li class="ck-po__item' ) );
	T::contains( 'is-at is-still is-top" data-min="2" data-kind="کولت &amp; بوش"', $html );
	T::contains( 'خلاصه', $html );
	T::contains( '۲ دقیقه مطالعه', $html );
	T::eq( 1, substr_count( $html, 'ck-po__img' ) );
	T::contains( '--ck-po-n:3', $html );
	$html = widget_html( Posts::class, [ 'show_minutes' => '', 'show_summary' => '' ] );
	T::contains( 'data-min=""', $html );
	T::not_contains( 'ck-po__sum', $html );
} );

test( 'posts: nothing published, escaping, controls', function () {
	T::eq( '', widget_html( Posts::class ) );
	blog();
	$GLOBALS['wp_posts'][1]->post_title = '<script>';
	T::not_contains( '<script', widget_html( Posts::class, [ 'minutes_text' => '<script>' ] ) );
	check_widget_controls( Posts::class, 'posts', [ 'posts/class-config.php' ] );
} );
