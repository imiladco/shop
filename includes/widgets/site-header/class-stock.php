<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Support\Terms;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * شمارش انبار برای پنل: هر دسته چند قلم موجود دارد، چندتایش نو و چندتایش
 * استوک. یک بار خوانده و کش می‌شود؛ با هر تغییر محصول یا موجودی، نسخهٔ کش
 * محصولِ ووکامرس عوض می‌شود و شمارش از نو.
 */
final class Stock {

	private const TTL = 21600; // شش ساعت؛ برای محصولی که زمان انتشارش می‌رسد

	/**
	 * @param int[] $categories
	 * @return array<int,array{0:int,1:int,2:int}> شناسهٔ دسته (۰ = همه) => [کل، نو، استوک]
	 */
	public static function tally( array $categories, int $new_term, int $used_term ): array {
		$version = class_exists( '\WC_Cache_Helper' ) ? (string) \WC_Cache_Helper::get_transient_version( 'product' ) : '';
		$key     = 'ck_stock_' . md5( implode( ',', $categories ) . "|$new_term|$used_term" );
		$cached  = get_transient( $key );
		if ( is_array( $cached ) && ( $cached['v'] ?? null ) === $version ) {
			return $cached['n'];
		}

		$ids  = self::available();
		$new  = self::in_term( $new_term, $ids );
		$used = self::in_term( $used_term, $ids );
		$out  = [ 0 => [ count( $ids ), count( $new ), count( $used ) ] ];
		foreach ( array_unique( $categories ) as $category ) {
			$own              = self::in_category( $category, $ids );
			$out[ $category ] = [ count( $own ), count( array_intersect_key( $own, $new ) ), count( array_intersect_key( $own, $used ) ) ];
		}
		set_transient( $key, [ 'v' => $version, 'n' => $out ], self::TTL );

		return $out;
	}

	/** @return array<int,int> محصول‌های منتشرشده، موجود و قابل دیدن در فروشگاه؛ شناسه کلید است */
	private static function available(): array {
		$query = new \WP_Query( [
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'tax_query'              => [ [ // phpcs:ignore WordPress.DB.SlowDBQuery
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => [ 'exclude-from-catalog', 'outofstock' ],
				'operator' => 'NOT IN',
			] ],
		] );

		return array_flip( array_map( 'intval', $query->posts ) );
	}

	private static function in_category( int $id, array $ids ): array {
		$children = get_term_children( $id, 'product_cat' );

		return self::objects( array_merge( [ $id ], is_array( $children ) ? $children : [] ), 'product_cat', $ids );
	}

	private static function in_term( int $id, array $ids ): array {
		$term = Terms::product_term( $id );

		return $term ? self::objects( [ $id ], $term->taxonomy, $ids ) : [];
	}

	private static function objects( array $terms, string $taxonomy, array $ids ): array {
		$found = get_objects_in_term( $terms, $taxonomy );

		return is_array( $found ) ? array_intersect_key( $ids, array_flip( array_map( 'intval', $found ) ) ) : [];
	}

	/** پارامتری که صفحهٔ دسته را به «نو» یا «استوک» محدود می‌کند، یا رشتهٔ خالی */
	public static function filter_query( int $id ): string {
		$term = Terms::product_term( $id );
		if ( ! $term ) {
			return '';
		}
		// ویژگی‌های ووکامرس فیلتر آمادهٔ خودشان را دارند؛ بقیه پارامتر طبقه‌بندی
		$name = 0 === strpos( $term->taxonomy, 'pa_' ) ? 'filter_' . substr( $term->taxonomy, 3 ) : $term->taxonomy;

		// نامک فارسی در پایگاه‌داده از قبل کدشده است
		return rawurlencode( $name ) . '=' . rawurlencode( rawurldecode( $term->slug ) );
	}
}
