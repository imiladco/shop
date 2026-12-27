<?php
namespace Cnckaran_Core\Products;

use Cnckaran_Core\Site\Store;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * «درخواست پیش‌فاکتور» به‌جای سبد خرید، در کل فروشگاه.
 *
 * دکمه یک پیوند واتساپ با پیام آماده است: نام و کد محصول، گزینه‌های
 * انتخاب‌شده، تعداد و لینک کوتاه. گزینه و تعداد را مشتری در صفحه انتخاب
 * می‌کند، پس proforma.js همان لحظهٔ کلیک آن‌ها را در پیام می‌گذارد.
 *
 * شماره، متن دکمه و متن پیام در «تنظیمات سایت» است؛ با خاموش‌کردنش سبد خرید
 * همان‌طور که بود برمی‌گردد.
 */
final class Proforma {

	public const HANDLE = 'cnckaran-proforma';

	/** جای‌نگهدارهایی که فقط مرورگر مقدارشان را می‌داند */
	private const OPTIONS  = '[متغیرهای انتخابی]';
	private const QUANTITY = '[تعداد]';
	private const PRICE    = '[قیمت]';

	/** قالب‌هایی از ووکامرس که دکمهٔ افزودن به سبد را چاپ می‌کنند */
	private const TEMPLATES = [ 'single-product/add-to-cart/simple.php', 'single-product/add-to-cart/variation-add-to-cart-button.php' ];

	public static function hook(): void {
		// قیمت «از …» به سبد خرید ربطی ندارد
		add_filter( 'woocommerce_variable_price_html', [ self::class, 'lowest_price' ], 20, 2 );

		if ( ! self::on() ) {
			return;
		}
		add_filter( 'woocommerce_product_add_to_cart_text', [ self::class, 'loop_text' ], 20, 2 );
		add_filter( 'woocommerce_loop_add_to_cart_link', [ self::class, 'loop_link' ], 20, 2 );
		add_filter( 'wc_get_template', [ self::class, 'template' ], 20, 2 );
		add_action( 'wp_enqueue_scripts', [ self::class, 'enqueue' ] );
	}

	public static function on(): bool {
		return Store::all()['proforma']['on'];
	}

	public static function label(): string {
		return Store::all()['proforma']['label'];
	}

	/** در فهرست‌ها فقط محصول سادهٔ قیمت‌دار؛ متغیر اول باید در صفحهٔ خودش انتخاب شود */
	public static function in_list( \WC_Product $product ): bool {
		return self::on() && $product->is_type( 'simple' ) && $product->is_purchasable() && 'buy' === Card::mode( $product );
	}

	/** ویژگی‌های پیوند درخواست، بدون class؛ آمادهٔ چاپ. بی‌واتساپ، تماس تلفنی */
	public static function attributes( \WC_Product $product ): string {
		$proforma = Store::all()['proforma'];
		$template = self::fill( $proforma['message'], [
			'[نام محصول]'  => html_entity_decode( (string) $product->get_name(), ENT_QUOTES, 'UTF-8' ),
			'[کد محصول]'   => (string) $product->get_sku(),
			'[لینک محصول]' => (string) wp_get_shortlink( $product->get_id() ),
		] );
		$url      = Store::chat_url( self::fill( $template, [ self::OPTIONS => '', self::QUANTITY => '', self::PRICE => self::price_text( $product ) ] ), $proforma['phone'] );

		if ( '' === $url ) {
			$phones = Store::rows( 'phones' );

			return ' href="' . esc_attr( $phones ? Store::url( $phones[0] ) : (string) $product->get_permalink() ) . '" rel="nofollow"';
		}

		// esc_url خط‌های تازهٔ پیام (‎%0A‎) را حذف می‌کند؛ اینجا همه‌چیز یا رقم است یا کدگذاری‌شده
		return ' href="' . esc_attr( $url ) . '" target="_blank" rel="noopener nofollow" data-text="' . esc_attr( $template ) . '"';
	}

	/** قیمت به‌صورت متن؛ در صفحهٔ محصول proforma.js قیمت همان لحظه و ساعتش را می‌گذارد */
	private static function price_text( \WC_Product $product ): string {
		$price = $product->get_price();

		return '' !== (string) $price && ! $product->is_type( 'variable' ) ? trim( html_entity_decode( wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' ) ) : '';
	}

	/** خطی که جای‌نگهدارش مقدار ندارد کامل حذف می‌شود؛ همتای fill در proforma.js */
	public static function fill( string $template, array $values ): string {
		$lines = [];
		foreach ( explode( "\n", str_replace( "\r", '', $template ) ) as $line ) {
			foreach ( $values as $token => $value ) {
				if ( '' === $value && false !== strpos( $line, $token ) ) {
					continue 2;
				}
			}
			$lines[] = strtr( $line, $values );
		}

		return implode( "\n", $lines );
	}

	/* ---------- فهرست‌ها ---------- */

	public static function loop_text( $text, $product ) {
		if ( ! $product instanceof \WC_Product || $product->is_type( 'external' ) ) {
			return $text;
		}

		return self::in_list( $product ) ? self::label() : __( 'مشاهده محصول', 'cnckaran-core' );
	}

	/** فقط تگ باز عوض می‌شود؛ کلاس‌ها و درون دکمه مال پوسته است */
	public static function loop_link( $html, $product ) {
		if ( ! $product instanceof \WC_Product || ! self::in_list( $product ) ) {
			return $html;
		}

		return preg_replace_callback( '/<a\b[^>]*>/i', static function ( array $m ) use ( $product ): string {
			$class = preg_match( '/\sclass="([^"]*)"/', $m[0], $c ) ? html_entity_decode( $c[1], ENT_QUOTES, 'UTF-8' ) : 'button';
			$class = array_diff( preg_split( '/\s+/', trim( $class ) ), [ 'add_to_cart_button', 'ajax_add_to_cart' ] );

			return '<a class="' . esc_attr( implode( ' ', $class ) ) . ' ck-pf"' . self::attributes( $product ) . ' aria-label="' . esc_attr( self::aria( $product ) ) . '">';
		}, (string) $html, 1 );
	}

	public static function aria( \WC_Product $product ): string {
		/* translators: 1: button text, 2: product name */
		return sprintf( __( '%1$s: %2$s', 'cnckaran-core' ), self::label(), $product->get_name() );
	}

	/** کمترین قیمت به‌جای بازه؛ «از» فقط وقتی قیمت‌ها واقعاً فرق دارند */
	public static function lowest_price( $html, $product ) {
		$min = $product->get_variation_price( 'min', true );
		if ( '' === (string) $min ) {
			return $html;
		}
		$from = (float) $product->get_variation_price( 'max', true ) > (float) $min;

		return ( $from ? '<small class="ck-from">' . esc_html__( 'از', 'cnckaran-core' ) . '</small> ' : '' ) . wc_price( $min ) . $product->get_price_suffix();
	}

	/* ---------- صفحهٔ محصول و نمایش سریع ---------- */

	public static function template( $file, $name ) {
		return in_array( $name, self::TEMPLATES, true ) ? CNCKARAN_CORE_PATH . 'templates/proforma.php' : $file;
	}

	public static function enqueue(): void {
		wp_enqueue_script( self::HANDLE, CNCKARAN_CORE_URL . 'assets/js/proforma.js', [], CNCKARAN_CORE_VERSION, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	}
}
