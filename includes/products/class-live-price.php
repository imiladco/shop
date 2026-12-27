<?php
namespace Cnckaran_Core\Products;

use Cnckaran_Core\Site\Store;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * قیمت لحظه‌ای: کی به‌روز شده، هنوز تازه است یا نه، و راهی که مرورگر قیمت تازه
 * را بی‌بارگذاری صفحه (و با وجود کش صفحه) بگیرد.
 *
 * هر افزونهٔ ارزی که در پس‌زمینه (کرون) قیمت‌ها را بازنویسی کند خودبه‌خود شناخته
 * می‌شود و «نوسان» پل خودش را دارد (Navasan). افزونه‌ای که قیمت را هنگام نمایش
 * حساب می‌کند، زمانش را با فیلتر cnckaran_price_time می‌دهد.
 */
final class Live_Price {

	public const META   = '_cnckaran_price_at';
	public const OPTION = 'cnckaran_price_at';

	/** @var array<int,true> در یک اجرا هر محصول یک بار ثبت می‌شود */
	private static $marked = [];

	public static function hook(): void {
		add_action( 'added_post_meta', [ self::class, 'watch' ], 10, 3 );
		add_action( 'updated_post_meta', [ self::class, 'watch' ], 10, 3 );
		add_action( 'rest_api_init', [ self::class, 'route' ] );
	}

	/** قیمت محصولی عوض شد؛ ویرایش دستی مدیر «لحظه‌ای» نیست */
	public static function watch( $meta_id, $post_id, $key ): void {
		if ( '_price' !== $key || ! self::background() ) {
			return;
		}
		$ids = [ (int) $post_id ];
		if ( 'product_variation' === get_post_type( $post_id ) ) {
			$ids[] = (int) wp_get_post_parent_id( $post_id );
		}
		$now = time();
		foreach ( array_filter( $ids ) as $id ) {
			if ( ! isset( self::$marked[ $id ] ) ) {
				self::$marked[ $id ] = true;
				update_post_meta( $id, self::META, $now );
				update_option( self::OPTION, $now, false );
			}
		}
	}

	private static function background(): bool {
		return wp_doing_cron() || doing_action( 'action_scheduler_run_queue' ) || ( defined( 'WP_CLI' ) && WP_CLI );
	}

	/**
	 * زمان آخرین به‌روزرسانی، یا صفر. نوبت پس‌زمینه‌ای که قیمت این محصول را عوض
	 * نکرده هم حساب است: نرخ تازه بوده و قیمت همان مانده.
	 */
	public static function time( \WC_Product $product ): int {
		$at = Navasan::time( $product );
		if ( null === $at ) {
			$own = (int) get_post_meta( $product->get_id(), self::META, true );
			$at  = $own ? max( $own, (int) get_option( self::OPTION, 0 ) ) : 0;
		}

		return (int) apply_filters( 'cnckaran_price_time', $at, $product );
	}

	/** آخرین به‌روزرسانی قیمت‌ها در کل سایت */
	public static function latest(): int {
		return max( (int) get_option( self::OPTION, 0 ), Navasan::latest() );
	}

	/** @return array{html:string,amount:float,at:int,now:int,state:string} state: live | old | خالی */
	public static function data( \WC_Product $product ): array {
		$live  = Store::all()['live'];
		$at    = $live['on'] && '' !== (string) $product->get_price() ? self::time( $product ) : 0;
		$state = $at ? ( time() - $at <= $live['hours'] * HOUR_IN_SECONDS ? 'live' : 'old' ) : '';

		return [
			'html'   => (string) $product->get_price_html(),
			'amount' => '' !== (string) $product->get_price() ? round( (float) wc_get_price_to_display( $product ), wc_get_price_decimals() ) : 0.0,
			'at'     => $at,
			'now'    => time(),
			'state'  => $state,
		];
	}

	/* ---------- REST ---------- */

	public static function route(): void {
		register_rest_route( 'cnckaran/v1', '/price/(?P<id>\d+)', [
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => [ self::class, 'handle' ],
		] );
	}

	public static function handle( $request ) {
		$product = wc_get_product( absint( $request['id'] ) );
		$parent  = $product && $product->is_type( 'variation' ) ? $product->get_parent_id() : 0;
		if ( ! $product || 'publish' !== get_post_status( $product->get_id() ) || ( $parent && 'publish' !== get_post_status( $parent ) ) || post_password_required( $parent ? $parent : $product->get_id() ) ) {
			return new \WP_Error( 'not_found', __( 'محصول پیدا نشد.', 'cnckaran-core' ), [ 'status' => 404 ] );
		}
		if ( Navasan::sync( $product ) ) {
			$product = wc_get_product( $product->get_id() );
		}
		$response = rest_ensure_response( self::data( $product ) );
		$response->header( 'Cache-Control', 'no-store, max-age=0' );
		$response->header( 'X-LiteSpeed-Cache-Control', 'no-cache' );

		return $response;
	}
}
