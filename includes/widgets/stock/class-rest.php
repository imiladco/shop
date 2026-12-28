<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Support\Element_Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * قطعه‌های یک کشور:  GET /wp-json/cnckaran/v1/stock?post_id=…&element_id=…&term=…
 *
 * از مرورگر فقط «کدام ویجت» و «کدام کشور» می‌آید؛ بقیه از تنظیمات ذخیره‌شدهٔ ویجت.
 */
final class Rest {

	public const NAMESPACE = 'cnckaran/v1';
	public const ROUTE     = '/stock';

	public static function hook(): void {
		add_action( 'rest_api_init', [ self::class, 'register' ] );
	}

	public static function register(): void {
		register_rest_route( self::NAMESPACE, self::ROUTE, [
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => [ self::class, 'handle' ],
			'args'                => [
				'post_id'    => [ 'required' => true, 'sanitize_callback' => 'absint' ],
				'element_id' => [ 'required' => true, 'sanitize_callback' => 'sanitize_key' ],
				'term'       => [ 'default' => 0, 'sanitize_callback' => 'absint' ],
			],
		] );
	}

	public static function url(): string {
		return rest_url( self::NAMESPACE . self::ROUTE );
	}

	/** @return \WP_REST_Response|\WP_Error */
	public static function handle( \WP_REST_Request $request ) {
		if ( Element_Settings::rate_limited( 'stock' ) ) {
			return new \WP_Error( 'too_many_requests', __( 'درخواست‌های بیش از حد؛ کمی بعد دوباره تلاش کنید.', 'cnckaran-core' ), [ 'status' => 429 ] );
		}
		$settings = Element_Settings::find( (int) $request->get_param( 'post_id' ), (string) $request->get_param( 'element_id' ), 'cnckaran-stock' );
		if ( null === $settings ) {
			return new \WP_Error( 'widget_not_found', __( 'این ویجت پیدا نشد.', 'cnckaran-core' ), [ 'status' => 404 ] );
		}
		$c    = Config::from_settings( $settings );
		$id   = (int) $request->get_param( 'term' );
		$term = $id > 0 ? get_term( $id, $c->taxonomy ) : null;
		// فقط کشورهای همین سکشن؛ وگرنه با هر شناسه‌ای می‌شد فهرست تازه گرفت
		if ( $id > 0 && ( ! $c->tabs || ! $term || is_wp_error( $term ) || $c->taxonomy !== $term->taxonomy ) ) {
			return new \WP_Error( 'term_not_found', __( 'این کشور پیدا نشد.', 'cnckaran-core' ), [ 'status' => 404 ] );
		}
		$items    = Parts::items( $c, $id );
		$response = rest_ensure_response( [ 'html' => Renderer::cards( $c, $items ), 'count' => count( $items ) ] );
		$response->header( 'Cache-Control', 'private, no-store, max-age=0' ); // قیمت می‌تواند به کاربر وابسته باشد

		return $response;
	}
}
