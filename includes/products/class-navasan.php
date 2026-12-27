<?php
namespace Cnckaran_Core\Products;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پل به افزونهٔ «نوسان» (MNS): قیمت ارزی محصول و زمان نرخ.
 *
 * نوسان قیمت تومانی را وقتی می‌نویسد که کسی صفحه را باز کرده باشد، نه در کران؛
 * پس زمان از خود ارز خوانده می‌شود و قیمت پیش از پاسخ به مرورگر تازه می‌شود.
 * هستهٔ آن رمزگذاری شده؛ هر ناسازگاری در نسخه‌های بعدی فقط نوار را خاموش می‌کند.
 */
final class Navasan {

	private const ACTIVE   = '_mnswmc_active';
	private const CURRENCY = '_mnswmc_currency_id';

	/** زمان آخرین بررسی نرخ ارزِ این محصول؛ null یعنی قیمتش ارزی نیست */
	public static function time( \WC_Product $product ): ?int {
		$ids = self::dependents( $product );
		if ( ! $ids ) {
			return null;
		}
		$at = [];
		foreach ( $ids as $id ) {
			$at[] = self::rate_time( (int) get_post_meta( $id, self::CURRENCY, true ) );
		}

		return min( $at );
	}

	/** تازه‌ترین نرخ در کل سایت، برای صفحهٔ تنظیمات */
	public static function latest(): int {
		$at = 0;
		self::run( static function ( $mns ) use ( &$at ) {
			foreach ( $mns->get_currencies() as $currency ) {
				$at = max( $at, self::stamp( $currency ) );
			}
		} );

		return $at;
	}

	/** قیمت تومانی را با نرخ همین لحظه هم‌خوان می‌کند */
	public static function sync( \WC_Product $product ): bool {
		$ids = self::dependents( $product );
		if ( ! $ids ) {
			return false;
		}
		self::run( static function ( $mns ) use ( $ids, $product ) {
			foreach ( $ids as $id ) {
				$mns->get_product( $id )->check_product_price();
			}
			if ( $product->is_type( 'variable' ) ) {
				$mns->get_product( $product->get_id() )->regenerate_prices_transient();
			}
		} );

		return true;
	}

	/** @return int[] خود محصول، یا گزینه‌هایش، هر کدام که قیمت ارزی دارد */
	private static function dependents( \WC_Product $product ): array {
		if ( ! function_exists( 'mns_navasan' ) ) {
			return [];
		}

		return array_values( array_filter( $product->is_type( 'variable' ) ? $product->get_children() : [ $product->get_id() ], static function ( $id ) {
			return 'yes' === get_post_meta( $id, self::ACTIVE, true );
		} ) );
	}

	/** بدون ارز مشخص (فرمول پیشرفته) تازه‌ترین نرخ سایت حساب است */
	private static function rate_time( int $currency_id ): int {
		static $times = [];
		if ( ! $currency_id ) {
			return self::latest();
		}
		if ( ! isset( $times[ $currency_id ] ) ) {
			$times[ $currency_id ] = 0;
			self::run( static function ( $mns ) use ( $currency_id, &$times ) {
				$currency              = $mns->get_currency( $currency_id );
				$times[ $currency_id ] = $currency ? self::stamp( $currency ) : 0;
			} );
		}

		return $times[ $currency_id ];
	}

	private static function stamp( $currency ): int {
		return max( (int) $currency->get_check_time(), (int) $currency->get_update_time() );
	}

	private static function run( callable $task ): void {
		if ( ! function_exists( 'mns_navasan' ) ) {
			return;
		}
		try {
			$task( mns_navasan() );
		} catch ( \Throwable $e ) {
			wc_get_logger()->warning( 'Navasan: ' . $e->getMessage(), [ 'source' => 'cnckaran-core' ] );
		}
	}
}
