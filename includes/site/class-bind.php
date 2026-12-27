<?php
namespace Cnckaran_Core\Site;

use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تنظیمات سایت را جای ردیف‌های دستی ویجت می‌نشاند؛ به همان شکلی که کنترل‌ها
 * ذخیره می‌کنند، تا Config هیچ ویجتی از این موضوع خبر نداشته باشد.
 */
final class Bind {

	public const MANUAL = 'manual';

	/** نام دو تگ پویا */
	public const TEXT = 'ck-site-text';
	public const URL  = 'ck-site-url';

	public static function on( array $s ): bool {
		return Store::ready() && self::MANUAL !== ( $s['source'] ?? '' );
	}

	/** گزینه‌های کنترل source */
	public static function control( array $options ): array {
		return [
			'label'       => esc_html__( 'اطلاعات از کجا بیاید؟', 'cnckaran-core' ),
			'type'        => \Elementor\Controls_Manager::SELECT,
			'label_block' => true,
			'default'     => (string) array_key_first( $options ),
			'options'     => $options + [ self::MANUAL => esc_html__( 'دستی، همین‌جا', 'cnckaran-core' ) ],
			'description' => sprintf(
				/* translators: %s: settings page url */
				__( 'یک بار در <a href="%s" target="_blank">تنظیمات سایت</a> بنویسید؛ همه‌جا به‌روز می‌شود.', 'cnckaran-core' ),
				esc_url( Page::url() )
			),
		];
	}

	/**
	 * شرط نمایش کنترل‌های دستی. المنتور مقدار کنترل پنهان را خالی می‌کند، پس تا
	 * تنظیمات سایت ذخیره نشده و ویجت هنوز به ردیف‌های دستی تکیه دارد، شرطی نیست.
	 */
	public static function manual(): array {
		return Store::ready() ? [ 'source' => self::MANUAL ] : [];
	}

	/** هدر: واتساپ، شماره‌ها، پیام‌رسان‌ها و لینک دکمهٔ استعلام */
	public static function header( array $s ): array {
		if ( ! self::on( $s ) ) {
			return $s;
		}

		$s['whatsapp'] = Store::whatsapp();
		$s['phones']   = array_map( static function ( $row ) {
			return [ 'phone_text' => Store::display( $row['number'] ), 'phone_number' => $row['number'] ];
		}, Store::rows( 'phones' ) );
		$s['networks'] = array_map( static function ( $row ) {
			return [ 'network' => $row['network'], 'network_value' => $row['value'], 'network_text' => $row['label'] ];
		}, Store::rows( 'chats' ) );

		// لینکی که خودتان به صفحه‌ای داده‌اید می‌ماند؛ فقط لینک تماس عوض می‌شود
		$url = (string) ( $s['call_link']['url'] ?? '' );
		if ( '' === $url || preg_match( '~^(tel:|https?://(wa\.me|api\.whatsapp\.com)/)~i', $url ) ) {
			$chat           = Store::chat_url( Store::message( 'ask' ) );
			$phones         = Store::rows( 'phones' );
			$s['call_link'] = [ 'url' => '' !== $chat ? $chat : ( $phones ? Store::url( $phones[0] ) : '' ), 'is_external' => '' !== $chat ? 'on' : '' ];
		}

		return $s;
	}

	/** ویجت شبکه‌ها: source = chats | pages */
	public static function social( array $s ): array {
		if ( ! self::on( $s ) ) {
			return $s;
		}

		$s['whatsapp_message'] = Store::message( 'chat' );
		$s['items']            = array_map( static function ( $row ) {
			return [
				'network'    => $row['network'],
				'item_value' => $row['value'],
				'item_text'  => Store::label( $row ),
			];
		}, Store::rows( 'pages' === ( $s['source'] ?? '' ) ? 'pages' : 'chats' ) );

		return $s;
	}

	/**
	 * گزینه‌های تگ پویا.
	 *
	 * @return array<string,string> کلید => نام
	 */
	public static function options( bool $url ): array {
		$out = [];
		foreach ( Store::all()['phones'] as $row ) {
			$out[ 'phone:' . $row['id'] ] = Store::label( $row ) . ' ' . $row['number'];
		}
		if ( $url ) {
			foreach ( [ 'chats', 'pages' ] as $list ) {
				foreach ( Store::all()[ $list ] as $row ) {
					$out[ 'net:' . $row['id'] ] = Store::label( $row );
				}
			}

			return $out + [ 'email' => 'ایمیل', 'map' => 'نقشه' ];
		}

		return $out + [ 'email' => 'ایمیل', 'address' => 'نشانی', 'postcode' => 'کد پستی', 'hours' => 'ساعت کاری', 'name' => 'نام کسب‌وکار' ];
	}

	/**
	 * مقدار یک کلیدِ options()؛ ردیف خاموش یا حذف‌شده = خالی.
	 *
	 * @param string $message پیام آمادهٔ همین لینک، به‌جای پیام عمومی واتساپ
	 */
	public static function value( string $key, bool $url, string $message = '' ): string {
		[ $type, $id ] = explode( ':', $key, 2 ) + [ '', '' ];

		if ( 'phone' === $type || 'net' === $type ) {
			foreach ( 'phone' === $type ? [ 'phones' ] : [ 'chats', 'pages' ] as $list ) {
				foreach ( Store::rows( $list ) as $row ) {
					if ( $id === $row['id'] ) {
						if ( ! $url ) {
							// در متن راست‌به‌چپ، گروه‌های شماره جابه‌جا نشوند
							return isset( $row['number'] ) ? "\u{2066}" . Store::display( $row['number'] ) . "\u{2069}" : Store::label( $row );
						}

						// {name} و {sku} کارت محصول باید همان‌طور بمانند
						return strtr( Store::url( $row, '' !== $message ? $message : Store::message( 'chat' ) ), [ '%7B' => '{', '%7D' => '}' ] );
					}
				}
			}

			return '';
		}

		$all = Store::all();
		if ( $url ) {
			return 'email' === $type && '' !== $all['email'] ? Networks::url( 'email', $all['email'] ) : ( 'map' === $type ? $all['map'] : '' );
		}
		if ( 'hours' === $type ) {
			return Store::hours_text();
		}

		return in_array( $type, [ 'email', 'address', 'postcode', 'name' ], true ) ? $all[ $type ] : '';
	}
}
