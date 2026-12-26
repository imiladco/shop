<?php
namespace Cnckaran_Core\Widgets\Identity;

use Cnckaran_Core\Support\Brand;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-id[data-ck-id] > .ck-id__stage
 *     i.ck-id__plate > svg.ck-id__passes ×۲      صفحهٔ روشن و خط‌های ابزار
 *     i.ck-id__part > i · i.ck-id__halo > svg    قطعهٔ آبی و نقش نشان (فقط روی هم)
 *     .ck-id__body
 *       .ck-id__slot--logo · .ck-id__slot--about
 *       .ck-id__fold > div > .ck-id__slot--story
 *       button.ck-id__more · .ck-id__slot--side
 *
 * content_template ویجت باید همین اسکلت را بسازد. ترتیب اسلات‌ها در DOM
 * همان ترتیب کانتینرهاست.
 */
final class Renderer {

	/**
	 * @param string[] $children HTML چهار کانتینر: [لوگو، درباره، ادامه، کنار]
	 * @param string   $id       شناسهٔ یکتای نمونه
	 */
	public static function render( Config $c, array $children, string $id, bool $edit = false ): string {
		$class = 'ck-id'
			. ( $c->entrance && ! $edit ? ' ck-id--enter' : '' )
			. ( $c->trace ? ' ck-id--trace' : '' )
			. ( $c->light ? ' ck-id--light' : '' )
			. ( Config::OPEN === $c->fold || ( $edit && $c->preview ) ? ' is-open' : '' );
		$slot  = static function ( string $name, int $i ) use ( $children ): string {
			return '<div class="ck-id__slot ck-id__slot--' . $name . '">' . ( $children[ $i ] ?? '' ) . '</div>';
		};
		$id    = esc_attr( $id );

		$fold = '';
		if ( Config::NONE !== $c->fold ) {
			$fold = '<div class="ck-id__fold" id="ck-id-fold-' . $id . '"><div>' . $slot( 'story', 2 ) . '</div></div>'
				. ( Config::CLOSED === $c->fold ? self::button( esc_html( $c->more ), esc_attr( $c->less ), $id ) : '' );
		}

		return '<section class="' . $class . '" data-ck-id' . ( '' !== $c->label ? ' aria-label="' . esc_attr( $c->label ) . '"' : '' ) . '><div class="ck-id__stage">'
			. self::shapes( $c->passes, $c->halo, $id )
			. '<div class="ck-id__body">' . $slot( 'logo', 0 ) . $slot( 'about', 1 ) . $fold . $slot( 'side', 3 ) . '</div>'
			. '</div></section>';
	}

	public static function shapes( bool $passes, bool $halo, string $id ): string {
		return '<i class="ck-id__plate" aria-hidden="true">' . ( $passes ? self::passes() : '' ) . '</i><i class="ck-id__part" aria-hidden="true"><i></i></i>'
			. ( $halo ? self::halo( $id ) : '' );
	}

	public static function passes(): string {
		return '<svg class="ck-id__passes"></svg><svg class="ck-id__passes is-lit"></svg>';
	}

	public static function halo( string $id ): string {
		return '<i class="ck-id__halo" aria-hidden="true">' . Brand::halo( 'ck-id-face-' . $id ) . '</i>';
	}

	/** ورودی‌ها از قبل escape شده‌اند؛ قالب ویرایشگر هم همین را با متغیرهای خودش صدا می‌زند */
	public static function button( string $more, string $less, string $id ): string {
		return '<button class="ck-id__more" type="button" aria-expanded="false" aria-controls="ck-id-fold-' . $id . '" data-less="' . $less . '"><span>' . $more . '</span>' . Icons::wrap( Icons::design( 'chevron-down' ), 'ck-id__chevron' ) . '</button>';
	}
}
