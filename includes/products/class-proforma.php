<?php
namespace Cnckaran_Core\Products;

use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * «درخواست پیش‌فاکتور» به‌جای سبد خرید، در کل فروشگاه.
 *
 * دکمه یک پیوند واتساپ با پیام آماده است: نام و کد محصول، گزینه‌های
 * انتخاب‌شده، تعداد و لینک کوتاه. گزینه و تعداد را مشتری در صفحه انتخاب
 * می‌کند، پس proforma.js همان لحظهٔ کلیک آن‌ها را در پیام می‌گذارد. تا وقتی
 * شمارهٔ واتساپ ثبت نشده، دکمه پنجرهٔ استعلام سربرگ را با همین قطعه باز می‌کند.
 *
 * تنظیمات: ووکامرس ← پیکربندی ← محصولات ← پیش‌فاکتور. با خاموش‌کردنش سبد
 * خرید همان‌طور که بود برمی‌گردد.
 */
final class Proforma {

	public const HANDLE = 'cnckaran-proforma';

	private const SECTION = 'cnckaran_proforma';

	/** جای‌نگهدارهایی که فقط مرورگر مقدارشان را می‌داند */
	private const OPTIONS  = '[متغیرهای انتخابی]';
	private const QUANTITY = '[تعداد]';

	/** قالب‌هایی از ووکامرس که دکمهٔ افزودن به سبد را چاپ می‌کنند */
	private const TEMPLATES = [ 'single-product/add-to-cart/simple.php', 'single-product/add-to-cart/variation-add-to-cart-button.php' ];

	public static function hook(): void {
		add_filter( 'woocommerce_get_sections_products', [ self::class, 'section' ] );
		add_filter( 'woocommerce_get_settings_products', [ self::class, 'settings' ], 10, 2 );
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
		return 'no' !== get_option( 'cnckaran_proforma', 'yes' );
	}

	public static function label(): string {
		return self::option( 'cnckaran_proforma_label', __( 'درخواست پیش‌فاکتور', 'cnckaran-core' ) );
	}

	/** در فهرست‌ها فقط محصول سادهٔ قیمت‌دار؛ متغیر اول باید در صفحهٔ خودش انتخاب شود */
	public static function in_list( \WC_Product $product ): bool {
		return self::on() && $product->is_type( 'simple' ) && $product->is_purchasable() && 'buy' === Card::mode( $product );
	}

	/** ویژگی‌های پیوند درخواست، بدون class؛ آمادهٔ چاپ */
	public static function attributes( \WC_Product $product ): string {
		$template = self::fill( self::option( 'cnckaran_proforma_message', self::message() ), [
			'[نام محصول]'  => html_entity_decode( (string) $product->get_name(), ENT_QUOTES, 'UTF-8' ),
			'[کد محصول]'   => (string) $product->get_sku(),
			'[لینک محصول]' => (string) wp_get_shortlink( $product->get_id() ),
		] );
		$phone    = Networks::phone( self::option( 'cnckaran_proforma_phone' ), true );

		if ( '' === $phone ) {
			return ' href="#quote" data-want="' . esc_attr( $product->get_name() ) . '"';
		}

		$text = self::fill( $template, [ self::OPTIONS => '', self::QUANTITY => '' ] );

		// esc_url خط‌های تازهٔ پیام (‎%0A‎) را حذف می‌کند؛ اینجا همه‌چیز یا رقم است یا کدگذاری‌شده
		return ' href="' . esc_attr( 'https://wa.me/' . $phone . '?text=' . rawurlencode( $text ) ) . '" target="_blank" rel="noopener nofollow" data-text="' . esc_attr( $template ) . '"';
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

	private static function message(): string {
		return __( "سلام وقت بخیر\n\nدرخواست دریافت پیش‌فاکتور برای محصول زیر را دارم. لطفاً قیمت نهایی و شرایط را بفرستید.\n\n[نام محصول]\nکد: [کد محصول]\n[متغیرهای انتخابی]\nتعداد: [تعداد]\n[لینک محصول]", 'cnckaran-core' );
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

	/* ---------- تنظیمات ---------- */

	public static function section( $sections ) {
		return (array) $sections + [ self::SECTION => __( 'پیش‌فاکتور', 'cnckaran-core' ) ];
	}

	public static function settings( $settings, $section = '' ) {
		if ( self::SECTION !== $section ) {
			return $settings;
		}

		return [
			[
				'type'  => 'title',
				'id'    => self::SECTION . '_start',
				'title' => __( 'درخواست پیش‌فاکتور', 'cnckaran-core' ),
				'desc'  => __( 'دکمهٔ «افزودن به سبد خرید» جای خود را به دکمه‌ای می‌دهد که مشخصات محصول را در واتساپ برای شما می‌فرستد.', 'cnckaran-core' ),
			],
			[
				'type'    => 'checkbox',
				'id'      => 'cnckaran_proforma',
				'title'   => __( 'به‌جای سبد خرید', 'cnckaran-core' ),
				'desc'    => __( 'دکمهٔ درخواست پیش‌فاکتور نشان داده شود', 'cnckaran-core' ),
				'default' => 'yes',
			],
			[
				'type'        => 'text',
				'id'          => 'cnckaran_proforma_phone',
				'title'       => __( 'شمارهٔ واتساپ', 'cnckaran-core' ),
				'desc'        => __( 'تا وقتی خالی است، دکمه پنجرهٔ استعلام قیمت سربرگ را باز می‌کند.', 'cnckaran-core' ),
				'placeholder' => '09…',
				'css'         => 'direction:ltr',
				'default'     => '',
			],
			[
				'type'    => 'text',
				'id'      => 'cnckaran_proforma_label',
				'title'   => __( 'متن دکمه', 'cnckaran-core' ),
				'default' => __( 'درخواست پیش‌فاکتور', 'cnckaran-core' ),
			],
			[
				'type'    => 'textarea',
				'id'      => 'cnckaran_proforma_message',
				'title'   => __( 'متن پیام', 'cnckaran-core' ),
				'desc'    => __( 'جای‌نگهدارها: [نام محصول] [کد محصول] [متغیرهای انتخابی] [تعداد] [لینک محصول]. خطی که مقدارش خالی باشد در پیام نمی‌آید.', 'cnckaran-core' ),
				'css'     => 'width:100%;max-width:560px;height:220px',
				'default' => self::message(),
			],
			[ 'type' => 'sectionend', 'id' => self::SECTION . '_end' ],
		];
	}

	private static function option( string $id, string $default = '' ): string {
		$value = get_option( $id, '' );
		$value = is_string( $value ) ? trim( $value ) : '';

		return '' !== $value ? $value : $default;
	}
}
