<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Products\Card;
use Cnckaran_Core\Support\Element_Settings;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پیشنهادهای جستجو:  GET /wp-json/cnckaran/v1/search?q=…
 *
 * نام، کد (SKU) و توضیح محصول‌ها. رقم فارسی و لاتین یکی حساب می‌شود، چون نام
 * قطعه‌ها هر دو را دارد («کولت ER32 سایز ۱۶»). با has[]=HAAS فقط محصول‌هایی که
 * این مقدار میان ویژگی‌هایشان هست.
 */
final class Search {

	public const ROUTE = '/search';
	private const MAX  = 5;

	public static function hook(): void {
		add_action( 'rest_api_init', [ self::class, 'register' ] );
	}

	public static function register(): void {
		register_rest_route( 'cnckaran/v1', self::ROUTE, [
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => [ self::class, 'handle' ],
			'args'                => [
				'q'   => [ 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ],
				'has' => [ 'type' => 'array', 'items' => [ 'type' => 'string' ], 'maxItems' => 3, 'default' => [] ],
			],
		] );
	}

	public static function url(): string {
		return rest_url( 'cnckaran/v1' . self::ROUTE );
	}

	/** @return \WP_REST_Response|\WP_Error */
	public static function handle( \WP_REST_Request $request ) {
		if ( Element_Settings::rate_limited( 'search' ) ) {
			return new \WP_Error( 'too_many_requests', __( 'درخواست‌های بیش از حد؛ کمی بعد دوباره تلاش کنید.', 'cnckaran-core' ), [ 'status' => 429 ] );
		}
		$response = rest_ensure_response( [ 'items' => self::find( (string) $request->get_param( 'q' ), array_map( 'strval', (array) $request->get_param( 'has' ) ) ) ] );
		$response->header( 'Cache-Control', 'private, max-age=60' ); // قیمت می‌تواند به کاربر وابسته باشد

		return $response;
	}

	/**
	 * @param string[] $having مقدار ویژگی‌هایی که محصول باید داشته باشد
	 * @return array<int,array{name:string,url:string,image:string,note:string,price:string}>
	 */
	public static function find( string $text, array $having = [] ): array {
		$out = [];
		foreach ( self::ids( $text ) as $id ) {
			$product = wc_get_product( $id );
			if ( $product && 'publish' === $product->get_status() && $product->is_visible() && self::has( $product, $having ) ) {
				$out[] = self::row( $product );
			}
			if ( count( $out ) >= self::MAX ) {
				break;
			}
		}

		return $out;
	}

	/** همهٔ نام‌ها میان مقدار ویژگی‌های محصول هست؟ */
	private static function has( \WC_Product $product, array $having ): bool {
		$names = [];
		foreach ( $having ? array_keys( $product->get_attributes() ) : [] as $key ) {
			$names = array_merge( $names, (array) preg_split( '/\s*[,|]\s*/u', mb_strtolower( $product->get_attribute( (string) $key ) ) ) );
		}

		return ! array_diff( array_map( 'mb_strtolower', $having ), $names );
	}

	/** نوشتار کاربر با رقم لاتین و با رقم فارسی @return string[] */
	public static function variants( string $text ): array {
		$text = trim( mb_substr( $text, 0, 80 ) );
		if ( '' === $text ) {
			return [];
		}
		$latin = strtr( $text, [
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
			'ي' => 'ی', 'ك' => 'ک',
		] );

		return array_values( array_unique( [ $text, $latin, Number_Formatter::to_persian( $latin ) ] ) );
	}

	/** @return int[] */
	private static function ids( string $text ): array {
		$store = \WC_Data_Store::load( 'product' );
		$ids   = [];
		foreach ( self::variants( $text ) as $variant ) {
			// چند تا بیشتر، تا پنهان‌ها جای پیشنهادها را نگیرند
			$ids = array_merge( $ids, (array) $store->search_products( $variant, '', false, false, self::MAX * 4 ) );
		}

		return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	}

	/** price فقط برای محصولی که همین حالا خریدنی است @return array{name:string,url:string,image:string,note:string,price:string} */
	private static function row( \WC_Product $product ): array {
		$mode  = Card::mode( $product );
		$note  = 'out' === $mode ? __( 'ناموجود', 'cnckaran-core' ) : __( 'قیمت با استعلام', 'cnckaran-core' );
		$cost  = '';
		$image = (int) $product->get_image_id();
		if ( 'buy' === $mode ) {
			$price = $product->is_type( 'variable' ) ? $product->get_variation_price( 'min', true ) : wc_get_price_to_display( $product );
			$cost  = Number_Formatter::from_woocommerce( '٬' )->format( $price ) . ' ' . html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' );
			$note  = $cost;
		}
		// RLM: بعد از نام لاتین دسته (هولدر BT و SK) عدد قیمت سر جایش بماند
		$category = Card::category_name( (int) $product->get_id() );

		return [
			'name'  => html_entity_decode( (string) $product->get_name(), ENT_QUOTES, 'UTF-8' ),
			'url'   => (string) $product->get_permalink(),
			'image' => $image ? (string) wp_get_attachment_image_url( $image, 'thumbnail' ) : '',
			'note'  => ( '' !== $category ? $category . "\u{200F}، " : '' ) . $note,
			'price' => $cost,
		];
	}
}
