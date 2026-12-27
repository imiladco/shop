<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پنجرهٔ استعلام؛ باز و بسته شدن و لیستش در quote.js است.
 *
 *   dialog.ck-q
 *     .ck-q__x
 *     .ck-q__pic    عکس + .ck-q__drop (دعوت به عکس) یا .ck-q__list (قطعه‌ها)
 *     .ck-q__part   قطعهٔ آبی: .ck-q__sign (زبانه) و .ck-q__in > form · .ck-q__done · .ck-q__ways
 */
final class Quote {

	/** برندهای دستگاه و نام‌های فارسی‌شان، پیش‌فرض کنترل quote_makes */
	public const MAKES = "HAAS: هاس\nOKUMA: اوکوما\nMAZAK: مازاک\nDMG MORI: دی ام جی موری، دی ام جی، DMG\nMORI SEIKI: موری سیکی، موری، MORI\nHYUNDAI WIA: هیوندای ویا، هیوندای، هیوندا، HYUNDAI، WIA\nNAKAMURA-TOME: ناکامورا، NAKAMURA\nMAKINO: ماکینو\nFANUC: فانوک\nTAKISAWA: تاکیساوا\nGOODWAY: گودوی\nEMAG: اماگ\nTAKAMAZ: تاکاماز\nTAKANG: تاکانگ\nCITIZEN: سیتیزن\nTORNOS: تورنوس\nHARDINGE: هاردینگ";

	/** «HAAS: هاس، هس» در هر سطر → [ [ 'HAAS', [ 'هاس', 'هس' ] ], … ] */
	public static function makes( string $text ): array {
		$out = [];
		foreach ( (array) preg_split( '/\R/u', $text ) as $line ) {
			[ $id, $names ] = explode( ':', $line, 2 ) + [ '', '' ];
			$id             = trim( $id );
			if ( '' !== $id ) {
				$out[] = [ $id, array_values( array_filter( array_map( 'trim', (array) preg_split( '/[،,]/u', $names ) ), 'strlen' ) ) ];
			}
		}

		return $out;
	}

	public static function render( Config $c, string $photo, string $id ): string {
		$title = $id . '-quote';

		return '<dialog class="ck-q" aria-labelledby="' . $title . '">'
			. '<button type="button" class="ck-q__x" aria-label="' . esc_attr__( 'بستن', 'cnckaran-core' ) . '">' . self::icon( 'close' ) . '</button>'
			. '<div class="ck-q__pic">' . $photo
			. '<label class="ck-q__drop" for="' . $id . '-shots"><b>' . esc_html( $c->quote['drop'] ) . '</b><small>' . esc_html( $c->quote['drop_note'] ) . '</small></label>'
			. '<div class="ck-q__list"><ul aria-label="' . esc_attr__( 'قطعه‌های این استعلام', 'cnckaran-core' ) . '"></ul>'
			. '<input type="file" class="ck-q__one" accept="image/*" tabindex="-1" aria-label="' . esc_attr__( 'عکس این قطعه', 'cnckaran-core' ) . '" hidden></div></div>'
			. '<div class="ck-q__part"><div class="ck-q__in">' . self::form( $c, $id, $title ) . self::done( __( 'استعلام تازه', 'cnckaran-core' ) ) . self::ways( $c ) . '</div>'
			. '<div class="ck-q__sign" aria-hidden="true">' . self::icon( 'camera' ) . '<p><b></b>' . esc_html__( 'قلم', 'cnckaran-core' ) . '</p></div></div>'
			. '<template class="ck-q__icons">' . self::spares( [ 'camera', 'plus', 'minus', 'close' ] ) . '</template></dialog>';
	}

	private static function form( Config $c, string $id, string $title ): string {
		$kinds = '';
		foreach ( [ '' => __( 'فرقی ندارد', 'cnckaran-core' ), 'نو' => __( 'نو', 'cnckaran-core' ), 'استوک' => __( 'استوک', 'cnckaran-core' ) ] as $value => $text ) {
			$kinds .= '<label><input type="radio" name="kind" value="' . esc_attr( $value ) . '"' . ( '' === $value ? ' checked' : '' ) . '><span>' . esc_html( $text ) . '</span></label>';
		}
		$photo = esc_attr__( 'عکس قطعه', 'cnckaran-core' );
		$add   = esc_attr__( 'افزودن به لیست', 'cnckaran-core' );

		return '<form class="ck-q__form" novalidate>'
			. '<h2 class="ck-q__title" id="' . $title . '" tabindex="-1">' . esc_html( $c->quote['title'] ) . '</h2>'
			. ( '' !== $c->quote['text'] ? '<p class="ck-q__lead">' . esc_html( $c->quote['text'] ) . '</p>' : '' )
			. '<div class="ck-q__add"><div class="ck-q__ink" aria-hidden="true"></div>'
			. '<input type="text" name="part" class="ck-q__word" autocomplete="off" aria-label="' . esc_attr__( 'نام یا کد قطعه', 'cnckaran-core' ) . '" placeholder="' . esc_attr( $c->quote['hint'] ) . '">'
			. '<label class="ck-q__cam" title="' . $photo . '"><input type="file" class="ck-q__file" id="' . $id . '-shots" accept="image/*" multiple aria-label="' . $photo . '">' . self::icon( 'camera' ) . '</label>'
			. '<button type="button" class="ck-q__plus" aria-label="' . $add . '" title="' . $add . '">' . self::icon( 'plus' ) . '</button>'
			. '<div class="ck-q__pick" hidden></div></div>'
			. '<label class="ck-hd__fld ck-q__machine"><span>' . esc_html__( 'برند و مدل دستگاه، اگر می‌دانید', 'cnckaran-core' ) . '</span><input type="text" name="machine" autocomplete="off"><b class="ck-q__make" dir="ltr" hidden></b></label>'
			. '<div class="ck-q__kind" role="radiogroup" aria-label="' . esc_attr__( 'نو یا استوک', 'cnckaran-core' ) . '">' . $kinds . '</div>'
			. '<p class="ck-q__hint" role="status"></p>'
			. self::phone( __( 'با من تماس بگیرید', 'cnckaran-core' ) ) . '</form>';
	}

	/* ---------- مشترک با پنجرهٔ سفارش ساخت ---------- */

	/** خانهٔ شماره و دکمهٔ ارسال */
	public static function phone( string $send ): string {
		return '<label class="ck-hd__fld"><span data-label>' . esc_html__( 'شمارهٔ تماس', 'cnckaran-core' ) . '</span><input type="tel" name="phone" inputmode="tel" autocomplete="tel" dir="ltr" placeholder=" ">' . self::icon( 'check' ) . '</label>'
			. '<button type="submit" class="ck-hd__send">' . esc_html( $send ) . '</button>';
	}

	public static function done( string $again ): string {
		return '<div class="ck-q__done" role="status" hidden>' . self::icon( 'check' ) . '<b>' . esc_html__( 'واتساپ باز شد', 'cnckaran-core' ) . '</b><p></p><button type="button">' . esc_html( $again ) . '</button></div>';
	}

	/** @param bool $phones شماره‌ها هم بیایند؟ */
	public static function ways( Config $c, bool $phones = true ): string {
		$chat = '';
		$tel  = '';
		foreach ( $c->networks as $network ) {
			$chat .= '' !== $network['url'] ? '<a' . Attrs::html( [ 'href' => $network['url'], 'data-way' => $network['key'], 'target' => '_blank', 'rel' => 'noopener' ] ) . '>' . self::icon( $network['key'] ) . esc_html( $network['text'] ) . '</a>' : '';
		}
		foreach ( $phones ? $c->phones : [] as $phone ) {
			$tel .= '<a href="' . esc_url( $phone['url'], [ 'tel' ] ) . '">' . self::icon( $phone['mobile'] ? 'nav-mobile' : 'nav-phone' ) . '<bdi dir="ltr">' . esc_html( $phone['text'] ) . '</bdi></a>';
		}

		return '<div class="ck-q__ways"' . ( '' === $chat . $tel ? ' hidden' : '' ) . '><i class="ck-q__pin"></i><p class="ck-q__say" role="status"></p>'
			. ( '' !== $chat ? '<div class="ck-q__chat" style="--n:' . min( 4, substr_count( $chat, '<a' ) ) . '">' . $chat . '</div>' : '' )
			. ( '' !== $tel ? '<div class="ck-q__tel" style="--n:' . min( 3, count( $c->phones ) ) . '">' . $tel . '</div>' : '' ) . '</div>';
	}

	/** آیکون‌هایی که اسکریپت در ردیف‌های لیست می‌گذارد */
	public static function spares( array $names ): string {
		return implode( '', array_map( static function ( $name ) {
			return '<i data-icon="' . $name . '">' . self::icon( $name ) . '</i>';
		}, $names ) );
	}

	public static function icon( string $name ): string {
		return Icons::wrap( Icons::design( $name ), '' );
	}
}
