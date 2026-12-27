<?php
namespace Cnckaran_Core\Site;

use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * شماره و لینک‌هایی را که در طراحی‌های المنتور دستی نوشته شده‌اند پیدا می‌کند و
 * آن‌هایی را که در تنظیمات سایت هستند به همان‌جا وصل می‌کند.
 */
final class Scan {

	/** ویجت‌هایی که با کنترل source یک‌جا وصل می‌شوند، و کنترل‌هایی که Bind پر می‌کند */
	private const BOUND = [
		'cnckaran-site-header' => [ 'whatsapp', 'phones', 'networks', 'call_link' ],
		'cnckaran-social'      => [ 'items' ],
	];

	private const LINK = '~^(tel:|mailto:|https?://(www\.)?(wa\.me|api\.whatsapp\.com|t\.me|telegram\.me|instagram\.com|rubika\.ir|ble\.ir|eitaa\.com|aparat\.com|youtube\.com|linkedin\.com|x\.com|twitter\.com)/)~i';

	/** @return array<int,array{post:int,title:string,edit:string,items:array}> */
	public static function run( bool $link = false ): array {
		$out = [];
		foreach ( self::posts() as $id ) {
			$data = json_decode( (string) get_post_meta( $id, '_elementor_data', true ), true );
			if ( ! is_array( $data ) ) {
				continue;
			}
			$items = [];
			$fixed = self::walk( $data, $items );
			if ( $link && $fixed !== $data && current_user_can( 'edit_post', $id ) && self::store( $id, $fixed ) ) {
				$items = array_values( array_filter( $items, static function ( $item ) {
					return ! $item['match'];
				} ) );
			}
			if ( $items ) {
				$out[] = [
					'post'  => $id,
					'title' => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
					'edit'  => admin_url( 'post.php?post=' . $id . '&action=elementor' ),
					'items' => $items,
				];
			}
		}

		return $out;
	}

	/** @return int[] */
	private static function posts(): array {
		return get_posts( [
			'post_type'      => array_merge( array_values( get_post_types( [ 'public' => true ] ) ), [ 'elementor_library' ] ),
			'post_status'    => [ 'publish', 'draft', 'private' ],
			'posts_per_page' => 300,
			'fields'         => 'ids',
			'meta_query'     => [ [ 'key' => '_elementor_data', 'value' => 'tel:|wa\\.me|t\\.me|instagram|rubika|ble\\.ir|eitaa|aparat|youtube|linkedin|cnckaran-social|cnckaran-site-header', 'compare' => 'REGEXP' ] ],
		] );
	}

	/** پیش‌نمایش و ذخیره با خود المنتور، تا نسخهٔ قبلی در تاریخچه بماند */
	private static function store( int $id, array $data ): bool {
		$document = \Elementor\Plugin::$instance->documents->get( $id );

		return $document && false !== $document->save( [ 'elements' => $data ] );
	}

	/** @param array $items یافته‌ها @return array داده با اتصال‌ها */
	public static function walk( array $elements, array &$items ): array {
		foreach ( $elements as &$element ) {
			$name = (string) ( $element['widgetType'] ?? '' );
			if ( isset( self::BOUND[ $name ] ) ) {
				if ( Bind::MANUAL === ( $element['settings']['source'] ?? '' ) ) {
					$items[] = [ 'widget' => $name, 'value' => __( 'اطلاعات دستی', 'cnckaran-core' ), 'match' => true ];
					unset( $element['settings']['source'] );
				}
			}
			if ( ! empty( $element['settings'] ) && is_array( $element['settings'] ) ) {
				$element['settings'] = self::settings( $element['settings'], $name, $items );
			}
			if ( ! empty( $element['elements'] ) ) {
				$element['elements'] = self::walk( $element['elements'], $items );
			}
		}

		return $elements;
	}

	/** یک سطح از تنظیمات؛ ردیف‌های تکرارشونده هم __dynamic__ خودشان را دارند */
	private static function settings( array $s, string $widget, array &$items ): array {
		foreach ( $s as $key => $value ) {
			if ( '__dynamic__' === $key || in_array( $key, self::BOUND[ $widget ] ?? [], true ) || isset( $s['__dynamic__'][ $key ] ) ) {
				continue;
			}
			if ( is_array( $value ) && isset( $value['url'] ) && is_string( $value['url'] ) ) {
				if ( preg_match( self::LINK, $value['url'] ) ) {
					$match   = self::find( $value['url'], true );
					$items[] = [ 'widget' => $widget, 'value' => $value['url'], 'match' => '' !== $match ];
					if ( '' !== $match ) {
						$s['__dynamic__'][ $key ] = self::tag( Bind::URL, $match, self::message( $value['url'] ) );
					}
				}
			} elseif ( is_array( $value ) && isset( $value[0] ) && is_array( $value[0] ) ) {
				foreach ( $value as $i => $row ) {
					$s[ $key ][ $i ] = is_array( $row ) ? self::settings( $row, $widget, $items ) : $row;
				}
			} elseif ( is_string( $value ) && '' !== $value ) {
				$match = self::find( $value, false );
				if ( '' !== $match ) {
					$items[]                  = [ 'widget' => $widget, 'value' => $value, 'match' => true ];
					$s['__dynamic__'][ $key ] = self::tag( Bind::TEXT, $match );
				}
			}
		}

		return $s;
	}

	/** پیامی که خود لینک واتساپ داشت، تا با اتصال از دست نرود */
	private static function message( string $url ): string {
		return preg_match( '/[?&]text=([^&#]*)/', $url, $m ) ? sanitize_textarea_field( rawurldecode( str_replace( '+', ' ', $m[1] ) ) ) : '';
	}

	/** کلید Bind برای این مقدار، یا خالی */
	private static function find( string $value, bool $url ): string {
		if ( ! $url || 0 === stripos( $value, 'tel:' ) ) {
			if ( $url || preg_match( '/^[\d۰-۹\s+()\-]{8,20}$/u', trim( $value ) ) ) {
				foreach ( Store::rows( 'phones' ) as $row ) {
					if ( Store::bare( $value ) === Store::bare( $row['number'] ) ) {
						return 'phone:' . $row['id'];
					}
				}
			}
			// شمارهٔ نمونهٔ طرح → شمارهٔ اصلی
			if ( $url && Store::sample( $value ) && Store::rows( 'phones' ) ) {
				return 'phone:' . Store::rows( 'phones' )[0]['id'];
			}

			return '';
		}
		if ( 0 === stripos( $value, 'mailto:' ) ) {
			return substr( $value, 7 ) === Store::all()['email'] ? 'email' : '';
		}

		$rows = array_merge( Store::rows( 'chats' ), Store::rows( 'pages' ) );
		foreach ( $rows as $row ) {
			if ( self::address( $value ) === self::address( Store::url( $row ) ) ) {
				return 'net:' . $row['id'];
			}
		}

		// لینک‌های نمونهٔ طرح: واتساپ با شمارهٔ ساختگی یا https://t.me/ خالی
		$blank = preg_match( '~wa\.me/(\d+)~i', $value, $m ) ? Store::sample( '+' . $m[1] ) : ! Store::valid( [ 'network' => '', 'value' => $value ] );
		foreach ( $blank ? $rows : [] as $row ) {
			if ( strtok( self::address( $value ), '/' ) === strtok( self::address( Store::url( $row ) ), '/' ) ) {
				return 'net:' . $row['id'];
			}
		}

		return '';
	}

	private static function address( string $url ): string {
		return strtolower( rtrim( (string) preg_replace( '~^https?://(www\.)?|\?.*$~i', '', $url ), '/' ) );
	}

	private static function tag( string $name, string $key, string $text = '' ): string {
		$settings = [ 'key' => $key ] + ( '' !== $text ? [ 'text' => $text ] : [] );

		return sprintf( '[elementor-tag id="%s" name="%s" settings="%s"]', substr( md5( $name . $key . $text ), 0, 7 ), $name, rawurlencode( (string) wp_json_encode( $settings ) ) );
	}
}
