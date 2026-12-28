<?php
namespace Cnckaran_Core\Widgets\Brands;

use Cnckaran_Core\Products\Card;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * قطعه‌های سازگار با هر برند. برند با نامش به ویژگی محصول وصل می‌شود؛ نوشتهٔ
 * زیر لوگو هم نام دوم همان برند است (DMG MORI = MORI SEIKI).
 */
final class Fits {

	/** بیشتر از این، فهرست همهٔ محصولات است نه «قطعه‌های این برند» */
	private const LIMIT = 200;

	/** @var array<int,int[]> شناسهٔ محصول‌ها، هم‌شمارهٔ برندها */
	public $of = [];

	/** @var array<int,string> شناسهٔ محصول => کارت کوچکش */
	public $cards = [];

	/** @return self|null null = این نما خاموش است یا داده‌ای برایش نیست */
	public static function find( Config $c, array $items ): ?self {
		if ( ! $c->fits || ! $items || ! function_exists( 'wc_get_product' ) || '' === $c->fits_taxonomy || ! taxonomy_exists( $c->fits_taxonomy ) ) {
			return null;
		}

		$terms = get_terms( [ 'taxonomy' => $c->fits_taxonomy, 'hide_empty' => true ] );
		$known = [];
		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			$known[ self::key( html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ) ) ] = (int) $term->term_id;
		}

		$want = array_map( static function ( array $item ) use ( $known ): array {
			return array_values( array_unique( array_filter( [ $known[ self::key( $item['name'] ) ] ?? 0, $known[ self::key( $item['note'] ) ] ?? 0 ] ) ) );
		}, $items );

		$fits     = new self();
		$fits->of = array_fill( 0, count( $items ), [] );
		$all      = array_values( array_unique( array_merge( [], ...array_values( $want ) ) ) );
		if ( ! $all ) {
			return $fits;
		}

		$query = new \WP_Query( [
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => self::LIMIT,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'tax_query'           => [ // phpcs:ignore WordPress.DB.SlowDBQuery -- یک پرسش برای همهٔ برندها.
				'relation' => 'AND',
				[ 'taxonomy' => $c->fits_taxonomy, 'field' => 'term_id', 'terms' => $all ],
				[ 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => [ 'exclude-from-catalog' ], 'operator' => 'NOT IN' ],
			],
		] );
		foreach ( $query->posts as $post ) {
			$has = array_column( (array) ( get_the_terms( $post, $c->fits_taxonomy ) ?: [] ), 'term_id' );
			foreach ( $want as $i => $ids ) {
				if ( array_intersect( $ids, $has ) ) {
					$fits->of[ $i ][] = (int) $post->ID;
				}
			}
		}

		$card = new Card( [ 'show_old_price' => '', 'image_size' => 'woocommerce_thumbnail' ] );
		foreach ( $c->to_page ? [] : $fits->of as $ids ) {
			foreach ( array_slice( $ids, 0, $c->fits_max ) as $id ) {
				$product = isset( $fits->cards[ $id ] ) ? null : wc_get_product( $id );
				if ( $product instanceof \WC_Product ) {
					$fits->cards[ $id ] = self::card( $card, $product );
				}
			}
		}

		return $fits;
	}

	private static function card( Card $card, \WC_Product $product ): string {
		$name = (string) $product->get_name();

		return '<li data-id="' . (int) $product->get_id() . '"><a class="ck-br__fit" href="' . esc_url( (string) $product->get_permalink() ) . '"><span class="ck-br__media">' . $card->image( $product, '' ) . '</span>'
			. '<span><b class="ck-br__part">' . esc_html( $name ) . '</b><span class="ck-br__cost">' . $card->price( $product, Card::mode( $product ) ) . '</span></span></a></li>';
	}

	/** «Mori-Seiki» و «MORI SEIKI» یکی‌اند */
	private static function key( string $name ): string {
		$key = (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', $name );

		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $key ) : strtolower( $key );
	}
}
