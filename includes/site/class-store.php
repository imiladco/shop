<?php
namespace Cnckaran_Core\Site;

use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * یک‌بار تعریف، همه‌جا مصرف: شماره‌ها، پیام‌رسان‌ها، صفحه‌ها، نشانی، ساعت کاری
 * و متن پیام‌ها. صفحهٔ «تنظیمات سایت» این‌ها را می‌نویسد؛ هدر، فوتر، پنجره‌های
 * استعلام و سفارش ساخت، دکمهٔ پیش‌فاکتور و تگ‌های پویای المنتور می‌خوانند.
 *
 *   phones  [ { id, label, number, on } ]
 *   chats   [ { id, network, value, label, on } ]   راه‌های گفتگو
 *   pages   [ { id, network, value, label, on } ]   کانال‌ها و صفحه‌ها
 */
final class Store {

	public const OPTION = 'cnckaran_site';

	/** روزها از شنبه؛ نام انگلیسی برای schema.org */
	public const DAYS = [ 'Saturday' => 'شنبه', 'Sunday' => 'یکشنبه', 'Monday' => 'دوشنبه', 'Tuesday' => 'سه‌شنبه', 'Wednesday' => 'چهارشنبه', 'Thursday' => 'پنج‌شنبه', 'Friday' => 'جمعه' ];

	/** @var array|null */
	private static $data = null;

	/** تا یک بار ذخیره نشده، ویجت‌ها مقدارهای دستی خودشان را نشان می‌دهند */
	public static function ready(): bool {
		return is_array( get_option( self::OPTION, null ) );
	}

	public static function all(): array {
		if ( null === self::$data ) {
			$saved      = get_option( self::OPTION, null );
			self::$data = self::clean( is_array( $saved ) ? $saved : self::legacy() );
		}

		return self::$data;
	}

	public static function save( array $raw ): array {
		self::$data = self::clean( $raw );
		update_option( self::OPTION, self::$data );

		return self::$data;
	}

	/** فقط برای تست‌ها و پس از نوشتن مستقیم گزینه */
	public static function flush(): void {
		self::$data = null;
	}

	/** @return array<int,array> ردیف‌های روشن و درست؛ شمارهٔ نمونه و لینک بی‌شناسه به سایت نمی‌رسد */
	public static function rows( string $list ): array {
		return array_values( array_filter( self::all()[ $list ] ?? [], static function ( $row ) {
			return $row['on'] && self::valid( $row );
		} ) );
	}

	/** همتای valid() و goodPhone() در assets/admin/site.js */
	public static function valid( array $row ): bool {
		$value = $row['number'] ?? $row['value'];
		if ( isset( $row['number'] ) || 'whatsapp' === $row['network'] ) {
			return ! self::sample( $value ) && 1 === preg_match( '/^\d{8,15}$/', Networks::phone( $value, true ) );
		}

		return Networks::valid( $row['network'], $value );
	}

	/** ۰۹۱۲۰۰۰۰۰۰۰ و ۰۲۱۰۰۰۰۰۰۰۱ و مانندشان، که در طرح جای شمارهٔ واقعی نشسته بود */
	public static function sample( string $value ): bool {
		return 1 === preg_match( '/^(912|21)0{6,7}\d$/', self::bare( $value ) );
	}

	/** ۰۹۱۲…، ‎+98912…‎ و 0098912… یکی‌اند */
	public static function bare( string $number ): string {
		return (string) preg_replace( '/^((\+|00)?98|0)/', '', Networks::phone( $number, false ) );
	}

	/** شمارهٔ سرهم خوانا می‌شود: 021 6632 7131، 0912 111 2233؛ اگر خودتان فاصله گذاشته‌اید همان می‌ماند */
	public static function display( string $number ): string {
		return (string) preg_replace( [ '/^(09\d\d)(\d{3})(\d{4})$/', '/^(0\d\d)(\d{4})(\d{4})$/' ], '$1 $2 $3', $number );
	}

	public static function url( array $row, string $message = '' ): string {
		return isset( $row['number'] ) ? Networks::url( 'phone', $row['number'] ) : Networks::url( $row['network'], $row['value'], $message );
	}

	public static function label( array $row ): string {
		return '' !== $row['label'] ? $row['label'] : Networks::label( $row['network'] ?? 'phone' );
	}

	/** شمارهٔ اولین واتساپ روشن، فقط رقم */
	public static function whatsapp(): string {
		foreach ( self::rows( 'chats' ) as $row ) {
			if ( 'whatsapp' === $row['network'] ) {
				return Networks::phone( $row['value'], true );
			}
		}

		return '';
	}

	public static function chat_url( string $message = '', string $number = '' ): string {
		$number = '' !== $number ? Networks::phone( $number, true ) : self::whatsapp();

		return '' !== $number ? Networks::url( 'whatsapp', $number, $message ) : '';
	}

	public static function message( string $key ): string {
		return self::all()['messages'][ $key ] ?? '';
	}

	/** «شنبه تا چهارشنبه ۹ تا ۱۷، پنج‌شنبه ۹ تا ۱۳» */
	public static function hours_text(): string {
		$names = array_values( self::DAYS );
		$runs  = [];
		foreach ( self::all()['hours'] as $i => $day ) {
			$time = $day['on'] ? self::hour( $day['from'] ) . ' تا ' . self::hour( $day['to'] ) : '';
			$last = count( $runs ) - 1;
			if ( $last >= 0 && $runs[ $last ]['time'] === $time ) {
				$runs[ $last ]['to'] = $names[ $i ];
			} else {
				$runs[] = [ 'from' => $names[ $i ], 'to' => '', 'time' => $time ];
			}
		}

		return implode( '، ', array_map( static function ( $run ) {
			return $run['from'] . ( '' !== $run['to'] ? ' تا ' . $run['to'] : '' ) . ' ' . $run['time'];
		}, array_filter( $runs, static function ( $run ) {
			return '' !== $run['time'];
		} ) ) );
	}

	/** @return array<int,array{0:int,1:int}|null> از شنبه؛ دقیقهٔ شروع و پایان، روز تعطیل null. برای clock.js */
	public static function hours_minutes(): array {
		return array_map( static function ( $day ) {
			return $day['on'] && $day['from'] < $day['to'] ? array_map( static function ( $time ) {
				return (int) substr( $time, 0, 2 ) * 60 + (int) substr( $time, 3 );
			}, [ $day['from'], $day['to'] ] ) : null;
		}, array_values( self::all()['hours'] ) );
	}

	public static function hour( string $time ): string {
		[ $h, $m ] = explode( ':', $time );

		return strtr( (int) $h . ( '00' !== $m ? ':' . $m : '' ), [ '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ] );
	}

	/* ---------- پاک‌سازی ---------- */

	public static function defaults(): array {
		return [
			'name'     => 'سی‌ان‌سی کاران',
			'phones'   => [],
			'chats'    => [],
			'pages'    => [],
			'email'    => '',
			'address'  => '',
			'postcode' => '',
			'map'      => '',
			'schema'   => true,
			'live'     => [ 'on' => true, 'label' => 'قیمت لحظه‌ای', 'note' => 'قیمت با نرخ روز ارز خودکار به‌روز می‌شود.', 'hours' => 24 ],
			'facts'    => [ 'pa_origin', 'pa_condition', 'pa_standard', 'pa_machine-brand' ],
			'hours'    => array_map( static function ( $i ) {
				return [ 'on' => false, 'from' => '09:00', 'to' => 5 === $i ? '13:00' : '17:00' ];
			}, range( 0, 6 ) ),
			'messages' => [
				'chat'  => '',
				'ask'   => 'سلام، برای استعلام قیمت یک قطعه پیام می‌دهم.',
				'quote' => 'سلام، قیمت این قطعه‌ها را می‌خواهم:',
				'craft' => 'سلام، سفارش ساخت قطعه دارم.',
			],
			'proforma' => [
				'on'      => true,
				'label'   => 'درخواست پیش‌فاکتور',
				'phone'   => '',
				'message' => "سلام وقت بخیر\n\nدرخواست دریافت پیش‌فاکتور برای محصول زیر را دارم. لطفاً قیمت نهایی و شرایط را بفرستید.\n\n[نام محصول]\nکد: [کد محصول]\n[متغیرهای انتخابی]\nتعداد: [تعداد]\nقیمت روی سایت: [قیمت]\n[لینک محصول]",
			],
		];
	}

	/** گزینه‌هایی که نسخهٔ ۰٫۸٫۰ در پیکربندی ووکامرس داشت */
	private static function legacy(): array {
		$phone = (string) get_option( 'cnckaran_proforma_phone', '' );

		return [
			'chats'    => '' !== $phone ? [ [ 'network' => 'whatsapp', 'value' => $phone ] ] : [],
			'proforma' => [
				'on'      => 'no' !== get_option( 'cnckaran_proforma', 'yes' ),
				'label'   => (string) get_option( 'cnckaran_proforma_label', '' ),
				'message' => (string) get_option( 'cnckaran_proforma_message', '' ),
			],
		];
	}

	public static function clean( array $raw ): array {
		$d   = self::defaults();
		$out = [
			'name'     => self::text( $raw['name'] ?? '' ),
			'phones'   => self::list( $raw['phones'] ?? [], 'p' ),
			'chats'    => self::list( $raw['chats'] ?? [], 'c' ),
			'pages'    => self::list( $raw['pages'] ?? [], 's' ),
			'email'    => sanitize_email( self::text( $raw['email'] ?? '' ) ),
			'address'  => sanitize_textarea_field( self::text( $raw['address'] ?? '', true ) ),
			'postcode' => self::text( $raw['postcode'] ?? '' ),
			'map'      => esc_url_raw( self::text( $raw['map'] ?? '' ), [ 'http', 'https' ] ),
			'schema'   => (bool) ( $raw['schema'] ?? $d['schema'] ),
		];
		$live         = is_array( $raw['live'] ?? null ) ? $raw['live'] : [];
		$label        = self::text( $live['label'] ?? '' );
		$out['live']  = [
			'on'    => (bool) ( $live['on'] ?? true ),
			'label' => '' !== $label ? $label : $d['live']['label'],
			'note'  => self::text( $live['note'] ?? $d['live']['note'] ),
			'hours' => min( 720, max( 1, (int) ( $live['hours'] ?? $d['live']['hours'] ) ) ),
		];
		$out['facts'] = array_values( array_unique( array_filter( array_map( static function ( $name ) {
			return sanitize_title( self::text( $name ) );
		}, is_array( $raw['facts'] ?? null ) ? $raw['facts'] : $d['facts'] ) ) ) );

		$out['name'] = '' !== $out['name'] ? $out['name'] : $d['name'];

		foreach ( $d['hours'] as $i => $day ) {
			$row              = is_array( $raw['hours'][ $i ] ?? null ) ? $raw['hours'][ $i ] : [];
			$out['hours'][ $i ] = [
				'on'   => ! empty( $row['on'] ),
				'from' => self::time( $row['from'] ?? '', $day['from'] ),
				'to'   => self::time( $row['to'] ?? '', $day['to'] ),
			];
		}

		foreach ( $d['messages'] as $key => $default ) {
			$text                    = trim( sanitize_textarea_field( self::text( $raw['messages'][ $key ] ?? '', true ) ) );
			$out['messages'][ $key ] = '' !== $text ? $text : $default;
		}

		$p               = is_array( $raw['proforma'] ?? null ) ? $raw['proforma'] : [];
		$label           = self::text( $p['label'] ?? '' );
		$message         = trim( sanitize_textarea_field( self::text( $p['message'] ?? '', true ) ) );
		$out['proforma'] = [
			'on'      => (bool) ( $p['on'] ?? true ),
			'label'   => '' !== $label ? $label : $d['proforma']['label'],
			'phone'   => self::text( $p['phone'] ?? '' ),
			'message' => '' !== $message ? $message : $d['proforma']['message'],
		];

		return $out;
	}

	/** شناسهٔ ردیف ثابت می‌ماند تا تگ پویا با جابه‌جایی ردیف‌ها گم نشود */
	private static function list( $rows, string $prefix ): array {
		$out  = [];
		$used = [];
		foreach ( is_array( $rows ) ? array_slice( $rows, 0, 30 ) : [] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$value = self::text( $row[ 'p' === $prefix ? 'number' : 'value' ] ?? '' );
			$key   = Networks::key( $row['network'] ?? '' );
			if ( '' === $value || ( 'p' !== $prefix && Networks::CUSTOM === $key ) ) {
				continue;
			}
			$id = sanitize_key( self::text( $row['id'] ?? '' ) );
			for ( $n = 1; '' === $id || isset( $used[ $id ] ); $n++ ) {
				$id = isset( $used[ $prefix . $n ] ) || in_array( $prefix . $n, array_column( $rows, 'id' ), true ) ? '' : $prefix . $n;
			}
			$used[ $id ] = true;
			$item        = [ 'id' => $id, 'label' => self::text( $row['label'] ?? '' ), 'on' => (bool) ( $row['on'] ?? true ) ];
			$out[]       = $item + ( 'p' === $prefix ? [ 'number' => $value ] : [ 'network' => $key, 'value' => 'whatsapp' === $key ? self::whatsapp_number( $value ) : $value ] );
		}

		return $out;
	}

	/** لینک واتساپ → شماره؛ برای ساختن پیام به خود شماره نیاز است */
	private static function whatsapp_number( string $value ): string {
		return preg_match( '~(?:wa\.me/|[?&]phone=)\+?(\d{8,15})~', $value, $m ) ? $m[1] : $value;
	}

	private static function time( $value, string $default ): string {
		return is_string( $value ) && preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $value ) ? $value : $default;
	}

	private static function text( $value, bool $lines = false ): string {
		$value = is_scalar( $value ) ? (string) $value : '';

		return $lines ? $value : sanitize_text_field( $value );
	}
}
