<?php
namespace Cnckaran_Core\Widgets\Social;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پیام‌رسان‌ها و شبکه‌ها: نام و ساختن لینک از شناسه، شماره یا لینک کامل.
 * آیکون‌ها با همین کلیدها در Support\Icons هستند.
 */
final class Networks {

	public const CUSTOM = 'custom';

	/** key => [نام, الگوی لینک ({v} = شناسه)] */
	private const LIST = [
		'whatsapp'  => [ 'واتساپ', 'https://wa.me/{v}' ],
		'telegram'  => [ 'تلگرام', 'https://t.me/{v}' ],
		'rubika'    => [ 'روبیکا', 'https://rubika.ir/{v}' ],
		'bale'      => [ 'بله', 'https://ble.ir/{v}' ],
		'eitaa'     => [ 'ایتا', 'https://eitaa.com/{v}' ],
		'instagram' => [ 'اینستاگرام', 'https://instagram.com/{v}' ],
		'aparat'    => [ 'آپارات', 'https://aparat.com/{v}' ],
		'youtube'   => [ 'یوتیوب', 'https://youtube.com/@{v}' ],
		'linkedin'  => [ 'لینکدین', 'https://linkedin.com/in/{v}' ],
		'x'         => [ 'ایکس', 'https://x.com/{v}' ],
		'phone'     => [ 'تلفن', 'tel:{v}' ],
		'email'     => [ 'ایمیل', 'mailto:{v}' ],
	];

	/** @return array<string,string> */
	public static function options(): array {
		return array_map( static function ( $row ) {
			return $row[0];
		}, self::LIST ) + [ self::CUSTOM => 'سفارشی' ];
	}

	public static function key( $value ): string {
		return is_string( $value ) && isset( self::LIST[ $value ] ) ? $value : self::CUSTOM;
	}

	public static function label( string $key ): string {
		return self::LIST[ $key ][0] ?? '';
	}

	public static function pattern( string $key ): string {
		return self::LIST[ $key ][1] ?? '';
	}

	/**
	 * از این مقدار لینک درستی ساخته می‌شود؟ طبق راهنمای خود شبکه‌ها:
	 *
	 *   واتساپ   فقط شماره:  wa.me/989…           faq.whatsapp.com/5913398998672934
	 *   تلگرام   شناسه، یا شماره با +:  t.me/+989…   core.telegram.org/api/links
	 *   بله      فقط شناسه:  ble.ir/name           docs.bale.ai/links
	 *   روبیکا، ایتا و بقیه فقط شناسه؛ لینک با شماره ندارند
	 */
	public static function valid( string $key, string $value ): bool {
		$value = trim( $value );
		if ( in_array( $key, [ self::CUSTOM, 'phone', 'email' ], true ) || '' === $value ) {
			return '' !== $value;
		}
		// لینک کامل: چیزی بعد از دامنه لازم است
		if ( preg_match( '~^(https?:)?//|^[\w-]+(\.[\w-]+)*\.[a-z]{2,}/~i', $value ) ) {
			return 1 === preg_match( '~^(?:(?:https?:)?//)?[^/]+/[^/?#]~i', $value );
		}
		if ( 'whatsapp' === $key ) {
			return 1 === preg_match( '/^\d{8,15}$/', self::phone( $value, true ) );
		}

		return ( 'telegram' === $key && self::is_phone( $value ) ) || 1 === preg_match( '~^@?(?=.*[a-z])[\w.\-]+(/[\w.\-@]+)*$~i', $value );
	}

	private static function is_phone( string $value ): bool {
		return 1 === preg_match( '/^[\d۰-۹٠-٩\s+()\-]+$/u', $value ) && 1 === preg_match( '/^\d{10,15}$/', self::phone( $value, true ) );
	}

	/** @param string $message پیام آمادهٔ واتساپ */
	public static function url( string $key, string $value, string $message = '' ): string {
		$value = trim( $value );
		if ( '' === $value || preg_match( '~^((tel|mailto|sms|geo):|#|/(?!/))~i', $value ) ) {
			return $value;
		}
		if ( ! self::valid( $key, $value ) ) {
			return '';
		}
		if ( preg_match( '~^(https?:)?//~i', $value ) ) {
			return $value;
		}

		// «t.me/cnckaran» هم لینک کامل است، فقط بی‌پروتکل
		if ( preg_match( '~^[\w-]+(\.[\w-]+)*\.[a-z]{2,}/~i', $value ) || ( self::CUSTOM === $key && preg_match( '~^[\w-]+(\.[\w-]+)*\.[a-z]{2,}$~i', $value ) ) ) {
			return 'https://' . $value;
		}

		switch ( $key ) {
			case self::CUSTOM:
				return $value;
			case 'whatsapp':
				return 'https://wa.me/' . self::phone( $value, true ) . ( '' !== $message ? '?text=' . rawurlencode( $message ) : '' );
			case 'telegram':
				if ( self::is_phone( $value ) ) {
					return 'https://t.me/+' . self::phone( $value, true );
				}
				break;
			case 'phone':
				return 'tel:' . self::phone( $value, false );
			case 'email':
				return 'mailto:' . $value;
			case 'linkedin':
				$value = ltrim( $value, '@/' );
				if ( preg_match( '~^(company|in)/~', $value ) ) {
					return 'https://linkedin.com/' . $value;
				}
		}

		return str_replace( '{v}', rawurlencode( ltrim( $value, '@' ) ), self::LIST[ $key ][1] );
	}

	/**
	 * ارقام فارسی/عربی → لاتین، فقط رقم و +؛ برای واتساپ بدون + و شمارهٔ
	 * ایرانی ۰۹… → ۹۸۹…
	 */
	public static function phone( string $value, bool $international ): string {
		$value = strtr( $value, [
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
		] );
		$value = (string) preg_replace( '/[^\d+]/', '', $value );
		if ( ! $international ) {
			return $value;
		}

		$value = ltrim( $value, '+' );
		if ( 0 === strpos( $value, '00' ) ) {
			return substr( $value, 2 );
		}

		return preg_match( '/^09\d{9}$/', $value ) ? '98' . substr( $value, 1 ) : $value;
	}
}
