<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Widgets\Element_Builder;
use Cnckaran_Core\Widgets\Ways\Ways;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * محتوای پیش‌فرض اسلایدها به شکل عنصرهای واقعی المنتور.
 *
 *   کانتینر اسلاید
 *     کانتینر .ck-he-part   روی قطعهٔ آبی: ویجت «عنوان هیرو»
 *     کانتینر .ck-he-side   ستون کناری (فقط اسلاید فهرست‌دار): ویجت «فهرست راه‌ها»
 *     کانتینر .ck-he-foot   پایین قاب: متن + کانتینر .ck-he-buttons با دکمه‌ها
 *
 * جای هر بخش از همین کلاس‌ها در hero.css می‌آید، نه از تنظیم کانتینر؛ پس در
 * همهٔ اندازه‌ها با قطعه جابه‌جا می‌شود و کاربر هم هر کدام را می‌تواند عوض کند.
 *
 * نسخهٔ ۰.۳ و قبل، متن‌ها را در خود ردیف‌های «اسلایدها» داشت. upgrade() همان
 * داده را هنگام خواندن به کانتینر تبدیل می‌کند؛ هم در سایت و هم در ویرایشگر.
 */
final class Slide_Content {

	use Element_Builder;

	/** اسلایدهای طرح، با همان نام فیلدهای نسخه‌های قبل */
	public static function design(): array {
		$row = static function ( string $form, array $title, array $text, array $buttons, array $more = [] ): array {
			return $more + [
				'form'           => $form,
				'line_1'         => $title[0],
				'line_2'         => $title[1],
				'heading'        => $text[0],
				'text'           => $text[1],
				'primary_text'   => $buttons[0],
				'secondary_text' => $buttons[1],
			];
		};
		$parts  = __( 'مشاهدهٔ قطعات', 'cnckaran-core' );
		$custom = __( 'سفارش ساخت', 'cnckaran-core' );

		return [
			$row( 'dovetail', [ __( 'قطعهٔ CNC', 'cnckaran-core' ), __( 'برای دستگاه شما', 'cnckaran-core' ) ], [ __( 'هولدر، بیس تارت، بوش و کولت', 'cnckaran-core' ), __( 'در انتخاب اندازهٔ درست کمکتان می‌کنیم.', 'cnckaran-core' ) ], [ $parts, $custom ] ),
			$row( 'plate', [ __( 'نو، استوک', 'cnckaran-core' ), __( 'یا سفارشی؟', 'cnckaran-core' ) ], [ __( 'قطعه را از سه راه تهیه کنید', 'cnckaran-core' ), __( 'برای انتخاب، راهنمایی‌تان می‌کنیم.', 'cnckaran-core' ) ], [ $parts, __( 'مشاورهٔ خرید', 'cnckaran-core' ) ], [ 'show_list' => 'yes' ] ),
			$row( 'octagon', [ __( 'ارسال قطعه', 'cnckaran-core' ), __( 'تا یک روز کاری', 'cnckaran-core' ) ], [ __( 'با پست پیشتاز و کد رهگیری', 'cnckaran-core' ), __( 'پس از تسویهٔ فاکتور، با ضمانت تعویض.', 'cnckaran-core' ) ], [ $parts, __( 'شرایط خرید', 'cnckaran-core' ) ], [ 'focus_y' => [ 'unit' => '%', 'size' => 88 ] ] ),
			$row( 'flange', [ __( 'قطعه پیدا نشد؟', 'cnckaran-core' ), __( 'ما می‌سازیم', 'cnckaran-core' ) ], [ __( 'نمونه، نقشه یا عکسش را بفرستید', 'cnckaran-core' ), __( 'طراحی، نقشه‌کشی و ساخت با ماست.', 'cnckaran-core' ) ], [ $custom, __( 'تماس با ما', 'cnckaran-core' ) ], [ 'focus_y' => [ 'unit' => '%', 'size' => 62 ] ] ),
		];
	}

	/** کانتینرهای پیش‌فرض ویجت تازه */
	public static function defaults(): array {
		$out = [];
		foreach ( self::design() as $i => $row ) {
			$out[] = self::build( $row, $i );
		}

		return $out;
	}

	/** کانتینری که با «افزودن اسلاید» ساخته می‌شود */
	public static function blank(): array {
		return self::build( [
			'line_1'       => __( 'سطر اول،', 'cnckaran-core' ),
			'line_2'       => __( 'عنوان اسلاید', 'cnckaran-core' ),
			'heading'      => __( 'تیتر پایین', 'cnckaran-core' ),
			'text'         => __( 'یک توضیح کوتاه.', 'cnckaran-core' ),
			'primary_text' => __( 'مشاهدهٔ قطعات', 'cnckaran-core' ),
		], 1 );
	}

	/** بخش‌هایی از ردیف قدیمی که در خود ویجت می‌ماند */
	public static function frame( array $row ): array {
		$title = trim( self::text( $row, 'line_1' ) . ' ' . self::text( $row, 'line_2' ) );

		$frame = [ 'slide_title' => '' !== $title ? $title : __( 'اسلاید', 'cnckaran-core' ) ] + array_intersect_key( $row, array_flip( [ '_id', 'form', 'image', 'focus_x', 'focus_y' ] ) );
		if ( ! empty( $row['__dynamic__']['image'] ) ) {
			$frame['__dynamic__'] = [ 'image' => $row['__dynamic__']['image'] ];
		}

		return $frame;
	}

	/**
	 * @param array $row  یک ردیف با نام فیلدهای نسخهٔ قبل
	 * @param array $base تنظیمات خود ویجت: title_tag، list، button_icon…
	 */
	public static function build( array $row, int $index, array $base = [] ): array {
		$tag   = is_string( $base['title_tag'] ?? null ) ? $base['title_tag'] : 'h1';
		$parts = [];

		if ( self::has( $row, [ 'line_1', 'line_2' ] ) ) {
			$parts[] = self::zone( 'ck-he-part', __( 'روی قطعه', 'cnckaran-core' ), [
				self::widget( 'cnckaran-hero-title', self::map( $row, [ 'line_1' => 'line_1', 'line_2' => 'line_2' ] ) + [ 'title_tag' => $index > 0 && 'h1' === $tag ? 'h2' : $tag ] ),
			] );
		}
		if ( 'yes' === ( $row['show_list'] ?? '' ) ) {
			$parts[] = self::zone( 'ck-he-side', __( 'ستون کناری', 'cnckaran-core' ), [
				self::widget( 'cnckaran-ways', [ 'list' => is_array( $base['list'] ?? null ) ? $base['list'] : self::with_ids( Ways::design_rows(), 'way' ) ] ),
			] );
		}

		$foot = [];
		if ( self::has( $row, [ 'heading', 'text' ] ) ) {
			$foot[] = self::widget( 'cnckaran-icon-header', [ 'look' => 'headline', 'icon_type' => 'none', 'title_tag' => 'div' ] + self::map( $row, [ 'heading' => 'title', 'text' => 'description' ] ) );
		}
		$buttons = [];
		foreach ( [ 'primary', 'secondary' ] as $kind ) {
			if ( ! self::has( $row, [ $kind . '_text' ] ) ) {
				continue;
			}
			$settings = self::map( $row, [ $kind . '_text' => 'text', $kind . '_link' => 'link' ] );
			if ( 'primary' === $kind ) {
				$type      = is_string( $base['button_icon_type'] ?? null ) ? $base['button_icon_type'] : 'design';
				$settings += [ 'look' => 'solid', 'icon_type' => $type, 'icon_design' => 'arrow-left', '_flex_size' => 'grow' ];
				if ( 'custom' === $type && is_array( $base['button_icon'] ?? null ) ) {
					$settings['icon'] = $base['button_icon'];
				}
			} else {
				$settings += [ 'look' => 'ghost' ];
			}
			$buttons[] = self::widget( 'cnckaran-button', $settings );
		}
		if ( $buttons ) {
			$foot[] = self::zone( 'ck-he-buttons', __( 'دکمه‌ها', 'cnckaran-core' ), $buttons, [ 'flex_direction' => 'row' ] );
		}
		if ( $foot ) {
			$parts[] = self::zone( 'ck-he-foot', __( 'متن و دکمه‌ها', 'cnckaran-core' ), $foot );
		}

		/* translators: %d: slide number */
		return self::zone( '', sprintf( __( 'اسلاید %d', 'cnckaran-core' ), $index + 1 ), $parts );
	}

	/**
	 * دادهٔ ذخیره‌شدهٔ نسخهٔ ۰.۳ و قبل → همان هیرو با کانتینر. دادهٔ تازه
	 * دست نمی‌خورد. شناسه‌ها از شناسهٔ ویجت ساخته می‌شوند تا هر بار یکی باشند.
	 */
	public static function upgrade( array $data ): array {
		$s = is_array( $data['settings'] ?? null ) ? $data['settings'] : [];
		if ( ! empty( $data['elements'] ) || ( array_key_exists( 'slides', $s ) && ( ! is_array( $s['slides'] ) || ! $s['slides'] ) ) ) {
			return $data;
		}

		$id       = (string) ( $data['id'] ?? '' );
		$rows     = $s['slides'] ?? self::with_ids( self::design(), $id );
		$slides   = [];
		$elements = [];
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			// المنتور مقدار پیش‌فرض فیلد را ذخیره نمی‌کند
			$row       += [ 'line_2' => __( 'عنوان اسلاید', 'cnckaran-core' ) ];
			$index      = count( $slides );
			$slides[]   = self::frame( $row );
			$elements[] = self::stamp( self::build( $row, $index, $s ), $id . '/' . $index );
		}
		foreach ( $elements as $i => $element ) {
			$elements[ $i ]['isLocked'] = true;
		}

		$data['settings']           = array_diff_key( $s, array_flip( [ 'title_tag', 'list', 'button_icon_type', 'button_icon' ] ) );
		$data['settings']['slides'] = $slides;
		$data['elements']           = $elements;

		return $data;
	}

	/** کانتینر بی‌فاصله؛ فاصله و جایش از کلاسش در hero.css می‌آید */
	private static function zone( string $class, string $title, array $elements, array $settings = [] ): array {
		return [
			'elType'   => 'container',
			'settings' => $settings + [ '_title' => $title, 'content_width' => 'full' ] + ( '' !== $class ? [ 'css_classes' => $class ] : [] ),
			'elements' => $elements,
		];
	}

	private static function stamp( array $element, string $path ): array {
		$element['id']      = substr( md5( $path ), 0, 7 );
		$element['isInner'] = 'container' === $element['elType'] && substr_count( $path, '/' ) > 1;
		foreach ( $element['elements'] as $i => $child ) {
			$element['elements'][ $i ] = self::stamp( $child, $path . '/' . $i );
		}

		return $element;
	}

	private static function with_ids( array $rows, string $seed ): array {
		foreach ( $rows as $i => $row ) {
			$rows[ $i ] = [ '_id' => substr( md5( $seed . $i ), 0, 7 ) ] + $row;
		}

		return $rows;
	}

	/** فیلدهای ردیف با نام تازه؛ برچسب‌های پویا هم همراهشان می‌روند */
	private static function map( array $row, array $names ): array {
		$out = [];
		foreach ( $names as $from => $to ) {
			if ( isset( $row[ $from ] ) || in_array( $to, [ 'title', 'description', 'line_1', 'line_2' ], true ) ) {
				$out[ $to ] = $row[ $from ] ?? '';
			}
			if ( ! empty( $row['__dynamic__'][ $from ] ) ) {
				$out['__dynamic__'][ $to ] = $row['__dynamic__'][ $from ];
			}
		}

		return $out;
	}

	private static function has( array $row, array $keys ): bool {
		foreach ( $keys as $key ) {
			if ( '' !== self::text( $row, $key ) || ! empty( $row['__dynamic__'][ $key ] ) ) {
				return true;
			}
		}

		return false;
	}

	private static function text( array $row, string $key ): string {
		return is_scalar( $row[ $key ] ?? '' ) ? trim( (string) ( $row[ $key ] ?? '' ) ) : '';
	}
}
