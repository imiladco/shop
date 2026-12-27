<?php
namespace Cnckaran_Core\Site;

use Cnckaran_Core\Products\Live_Price;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** صفحهٔ «تنظیمات سایت» در پیشخوان، راه‌های REST آن و تگ‌های پویا */
final class Page {

	public const SLUG = 'cnckaran-site';

	private const CAP = 'manage_options';

	public static function hook(): void {
		add_action( 'admin_menu', [ self::class, 'menu' ] );
		add_action( 'admin_enqueue_scripts', [ self::class, 'enqueue' ] );
		add_action( 'rest_api_init', [ self::class, 'routes' ] );
		add_action( 'elementor/dynamic_tags/register', [ self::class, 'tags' ] );
		add_action( 'wp_head', [ Schema::class, 'print_head' ], 20 );
	}

	public static function url(): string {
		return admin_url( 'admin.php?page=' . self::SLUG );
	}

	public static function menu(): void {
		$title = __( 'تنظیمات سایت', 'cnckaran-core' );
		add_menu_page( $title, $title, self::CAP, self::SLUG, [ self::class, 'render' ], 'dashicons-admin-site-alt3', 3 );
	}

	public static function render(): void {
		echo '<div class="wrap cks-wrap"><h1 class="screen-reader-text">' . esc_html__( 'تنظیمات سایت', 'cnckaran-core' ) . '</h1><hr class="wp-header-end"><div id="cks" class="cks" dir="rtl" aria-busy="true"></div></div>';
	}

	public static function enqueue( $hook ): void {
		if ( 'toplevel_page_' . self::SLUG !== $hook ) {
			return;
		}

		// آگهی افزونه‌های دیگر این صفحه را پایین نیندازد
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );

		wp_enqueue_style( 'cnckaran-site', CNCKARAN_CORE_URL . 'assets/admin/site.css', [], CNCKARAN_CORE_VERSION );
		wp_enqueue_script( 'cnckaran-site', CNCKARAN_CORE_URL . 'assets/admin/site.js', [ 'wp-api-fetch' ], CNCKARAN_CORE_VERSION, true );
		wp_add_inline_script( 'cnckaran-site', 'window.cnckaranSite=' . wp_json_encode( self::boot(), JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );

		// همان قلم سایت، اگر پوستهٔ فرزند آن را دارد
		$font = '/assets/fonts/YekanBakhFaNum-VF.woff2';
		if ( file_exists( get_stylesheet_directory() . $font ) ) {
			wp_add_inline_style( 'cnckaran-site', '@font-face{font-family:cks;src:url("' . esc_url( get_stylesheet_directory_uri() . $font ) . '") format("woff2");font-weight:100 1000;font-display:swap}' );
		}
	}

	private static function boot(): array {
		$networks = [];
		foreach ( Networks::options() as $key => $label ) {
			if ( ! in_array( $key, [ Networks::CUSTOM, 'phone', 'email' ], true ) ) {
				$networks[ $key ] = [ 'label' => $label, 'pattern' => Networks::pattern( $key ), 'icon' => Icons::design( $key ) ];
			}
		}

		return [
			'data'     => Store::all(),
			'ready'    => Store::ready(),
			'defaults' => Store::defaults(),
			'networks' => $networks,
			'days'     => array_values( Store::DAYS ),
			'sample'   => self::sample(),
			'priceAt'  => (int) get_option( Live_Price::OPTION, 0 ),
			'attributes' => self::attributes(),
			'noOrigin' => self::no_origin(),
		];
	}

	private static function attributes(): array {
		$out = [];
		foreach ( function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : [] as $row ) {
			$out[ 'pa_' . $row->attribute_name ] = $row->attribute_label;
		}

		return $out;
	}

	/** محصول‌های منتشرشده‌ای که کشور سازنده ندارند */
	private static function no_origin(): array {
		if ( ! taxonomy_exists( 'pa_origin' ) ) {
			return [];
		}

		return array_map( static function ( $id ) {
			return [ 'title' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ), 'edit' => admin_url( 'post.php?post=' . $id . '&action=edit' ) ];
		}, get_posts( [ 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 50, 'fields' => 'ids', 'tax_query' => [ [ 'taxonomy' => 'pa_origin', 'operator' => 'NOT EXISTS' ] ] ] ) );
	}

	/** محصولی واقعی برای پیش‌نمایش پیام */
	private static function sample(): array {
		$found   = function_exists( 'wc_get_products' ) ? wc_get_products( [ 'limit' => 1, 'type' => 'variable', 'status' => 'publish' ] ) : [];
		$product = $found[0] ?? null;

		return [
			'name'    => $product ? html_entity_decode( $product->get_name(), ENT_QUOTES, 'UTF-8' ) : 'کولت ER32',
			'sku'     => $product && '' !== $product->get_sku() ? $product->get_sku() : 'CK-ER32',
			'price'   => $product && '' !== (string) $product->get_price() ? trim( html_entity_decode( wp_strip_all_tags( wc_price( $product->get_price() ) ), ENT_QUOTES, 'UTF-8' ) ) : '۵۹۰٬۰۰۰ تومان',
			'options' => 'سایز کولت: ۱۰ میلی‌متر',
			'link'    => $product ? (string) wp_get_shortlink( $product->get_id() ) : home_url( '/?p=1' ),
		];
	}

	/* ---------- REST ---------- */

	public static function routes(): void {
		$route = static function ( string $path, string $method, callable $callback ): void {
			register_rest_route( 'cnckaran/v1', $path, [
				'methods'             => $method,
				'callback'            => $callback,
				'permission_callback' => static function (): bool {
					return current_user_can( self::CAP );
				},
			] );
		};

		$route( '/site', 'GET', static function () {
			return rest_ensure_response( Store::all() );
		} );
		$route( '/site', 'POST', static function ( $request ) {
			$data = Store::save( (array) $request->get_json_params() );
			self::purge();

			return rest_ensure_response( $data );
		} );
		$route( '/site/scan', 'GET', static function () {
			return rest_ensure_response( Scan::run() );
		} );
		$route( '/site/scan', 'POST', static function () {
			$left = Scan::run( true );
			self::purge();

			return rest_ensure_response( $left );
		} );
	}

	/** خروجی نگه‌داشته‌شدهٔ ویجت‌ها و صفحه‌ها، تا تغییر همان لحظه دیده شود */
	private static function purge(): void {
		delete_post_meta_by_key( '_elementor_element_cache' );
		do_action( 'litespeed_purge_all' );
	}

	public static function tags( $manager ): void {
		$manager->register_group( Tag_Text::GROUP, [ 'title' => __( 'تنظیمات سایت', 'cnckaran-core' ) ] );
		$manager->register( new Tag_Text() );
		$manager->register( new Tag_Url() );
	}
}
