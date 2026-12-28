<?php
namespace Cnckaran_Core\Widgets\Posts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** مطلب‌های بلاگ و آنچه از هرکدام نشان داده می‌شود */
final class Source {

	/** واژه در دقیقه؛ سرعت معمولِ خواندن فارسی روی صفحه */
	private const SPEED = 200;

	/** @return \WP_Post[] */
	public static function posts( Config $c ): array {
		$args = [
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'numberposts'         => $c->count,
			'orderby'             => $c->orderby,
			'order'               => $c->order,
			'ignore_sticky_posts' => true,
			'suppress_filters'    => false,
		];
		if ( $c->picked ) {
			$args = [ 'post__in' => $c->picked, 'orderby' => 'post__in', 'numberposts' => count( $c->picked ) ] + $args;
		} elseif ( $c->categories ) {
			$args['category__in'] = $c->categories;
		}

		return (array) get_posts( $args );
	}

	/** @return array{id:int,url:string,title:string,text:string,image:int,category:string,category_id:int,minutes:int} */
	public static function item( \WP_Post $post ): array {
		$terms = get_the_terms( $post, 'category' );
		$term  = is_array( $terms ) && $terms ? reset( $terms ) : null;
		$body  = wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) );

		return [
			'id'          => (int) $post->ID,
			'url'         => (string) get_permalink( $post ),
			'title'       => html_entity_decode( (string) get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'text'        => html_entity_decode( wp_trim_words( has_excerpt( $post ) ? wp_strip_all_tags( (string) $post->post_excerpt ) : $body, 28 ), ENT_QUOTES, 'UTF-8' ),
			'image'       => (int) get_post_thumbnail_id( $post ),
			'category'    => $term ? html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ) : '',
			'category_id' => $term ? (int) $term->term_id : 0,
			'minutes'     => self::minutes( $body ),
		];
	}

	public static function minutes( string $text ): int {
		return max( 1, (int) ceil( count( (array) preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY ) ) / self::SPEED ) );
	}
}
