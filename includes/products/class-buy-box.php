<?php
namespace Cnckaran_Core\Products;

use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Support\Flags;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * بالای صفحهٔ محصول و نمایش سریع:
 *
 *   ul.ck-facts      شناسنامهٔ قطعه: کشور سازنده با پرچم، وضعیت، استاندارد، سازگاری
 *   .ck-buy          جعبهٔ خرید: قیمت و زمانش، سپس گزینه‌ها، تعداد و دکمه
 *
 * زنده‌ماندن قیمت، گزینهٔ انتخاب‌شده و جمع تعداد در assets/js/buy-box.js است.
 */
final class Buy_Box {

	/** آیکون هر ویژگی؛ کشور سازنده پرچم دارد */
	private const ICONS  = [ 'pa_condition' => 'shield-check', 'pa_standard' => 'licence', 'pa_machine-brand' => 'cog' ];
	private const ORIGIN = 'pa_origin';

	public static function hook(): void {
		add_action( 'woocommerce_single_product_summary', [ self::class, 'arrange' ], 1 );
		add_action( 'wp_enqueue_scripts', [ self::class, 'enqueue' ] );
		add_filter( 'woocommerce_structured_data_product', [ self::class, 'structured' ], 10, 2 );
	}

	/**
	 * قیمت از زیر عنوان به جعبهٔ خرید می‌رود و توضیح کوتاه زیر جعبه، تا قیمت و
	 * دکمه زودتر دیده شوند. همین‌جا، تا بعد از چیدمان پوسته باشد.
	 */
	public static function arrange(): void {
		$hook = 'woocommerce_single_product_summary';
		remove_action( $hook, 'woocommerce_template_single_price', 10 );
		remove_action( $hook, 'woocommerce_template_single_excerpt', 20 );
		add_action( $hook, 'woocommerce_template_single_excerpt', 35 );
		add_action( $hook, [ self::class, 'facts' ], 8 );
		add_action( $hook, [ self::class, 'open' ], 29 );
		add_action( $hook, [ self::class, 'close' ], 31 );
	}

	public static function facts(): void {
		global $product;
		if ( ! $product instanceof \WC_Product ) {
			return;
		}
		$items = '';
		foreach ( Store::all()['facts'] as $name ) {
			$values = array_values( array_filter( array_map( 'trim', explode( ',', html_entity_decode( (string) $product->get_attribute( $name ), ENT_QUOTES, 'UTF-8' ) ) ), 'strlen' ) );
			if ( ! $values ) {
				continue;
			}
			// چندمقداری (برندهای سازگار) یک ردیف کامل می‌گیرد
			$flag   = self::ORIGIN === $name ? Flags::svg( $values[0] ) : '';
			$class  = '' !== $flag ? 'ck-facts__flag' : ( count( $values ) > 2 ? 'ck-facts__wide' : '' );
			$items .= '<li' . ( '' !== $class ? ' class="' . $class . '"' : '' ) . '><i>' . ( '' !== $flag ? $flag : Icons::design( self::ORIGIN === $name ? 'globe' : ( self::ICONS[ $name ] ?? 'check' ) ) ) . '</i>'
				. '<span>' . esc_html( wc_attribute_label( $name, $product ) ) . '</span><b>' . esc_html( implode( '، ', $values ) ) . '</b></li>';
		}
		echo '' !== $items ? '<ul class="ck-facts" aria-label="' . esc_attr__( 'شناسنامهٔ قطعه', 'cnckaran-core' ) . '">' . $items . '</ul>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- بالا escape شده
	}

	public static function open(): void {
		global $product;
		echo '<div class="ck-buy">' . ( $product instanceof \WC_Product ? self::price( $product ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput -- در price
	}

	public static function close(): void {
		echo '</div>';
	}

	public static function price( \WC_Product $product ): string {
		$data = Live_Price::data( $product );
		$live = Store::all()['live'];
		if ( '' === $data['html'] ) {
			return '<div class="ck-buy__price ck-buy__price--ask"><strong class="ck-buy__now">' . esc_html__( 'قیمت با استعلام', 'cnckaran-core' ) . '</strong></div>';
		}

		// متن زمان را مرورگر می‌نویسد؛ صفحه ممکن است ساعت‌ها در کش مانده باشد
		$badge = '<p class="ck-live" data-state="' . esc_attr( $data['state'] ) . '"' . ( '' === $data['state'] ? ' hidden' : '' ) . '>'
			. '<i aria-hidden="true"></i><b>' . esc_html( $live['label'] ) . '</b><time datetime="' . esc_attr( gmdate( 'c', $data['at'] ) ) . '"></time></p>';

		return '<div class="ck-buy__price" data-ck-price="' . absint( $product->get_id() ) . '" data-url="' . esc_url( rest_url( 'cnckaran/v1/price/' ) ) . '" data-at="' . $data['at'] . '" data-amount="' . esc_attr( (string) $data['amount'] ) . '">'
			. $badge
			. '<p class="ck-buy__row"><span class="ck-buy__label">' . esc_html__( 'قیمت هر عدد', 'cnckaran-core' ) . '</span><strong class="ck-buy__now" aria-live="polite">' . $data['html'] . '</strong></p>'
			. '<p class="ck-buy__sum" hidden></p>'
			. ( '' !== $live['note'] ? '<p class="ck-buy__note"' . ( 'live' === $data['state'] ? '' : ' hidden' ) . '>' . esc_html( $live['note'] ) . '</p>' : '' ) . '</div>';
	}

	public static function enqueue(): void {
		if ( ! is_product() && ! is_shop() && ! is_product_taxonomy() && ! is_front_page() ) {
			return;
		}
		wp_enqueue_style( 'cnckaran-buy-box', CNCKARAN_CORE_URL . 'assets/css/buy-box.css', [], CNCKARAN_CORE_VERSION );
		wp_enqueue_script( 'cnckaran-buy-box', CNCKARAN_CORE_URL . 'assets/js/buy-box.js', [], CNCKARAN_CORE_VERSION, [ 'strategy' => 'defer', 'in_footer' => true ] );
	}

	/** کشور سازنده برای گوگل */
	public static function structured( $data, $product ) {
		$origin = $product instanceof \WC_Product ? (string) $product->get_attribute( self::ORIGIN ) : '';
		if ( '' !== $origin && is_array( $data ) ) {
			$data['countryOfOrigin'] = [ '@type' => 'Country', 'name' => $origin ];
		}

		return $data;
	}
}
