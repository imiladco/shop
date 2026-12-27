<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پنجرهٔ سفارش ساخت، روی همان پوستهٔ استعلام؛ رفتارش در craft.js است.
 *
 *   dialog.ck-q.ck-q--make
 *     .ck-q__pic.ck-mk__sheet   کاغذ نقشه: .ck-mk__drop · .ck-mk__draw · .ck-mk__files · .ck-mk__more · .ck-mk__qr
 *     .ck-q__part               قطعهٔ نارنجی، مثل استعلام
 */
final class Craft {

	/** نمونه‌هایی که در خانهٔ خالی نوشته می‌شوند، پیش‌فرض کنترل craft_samples */
	public const SAMPLES = "۲ عدد بوش برنجی، قطر ۶۰، طول ۱۴۰\nچرخ‌دندهٔ فولادی، ۲۴ دندانه، قطر ۱۲۰\nفلنج آلومینیومی، قطر ۱۶۰، ۶ سوراخ";

	/** @return string[] */
	public static function samples( string $text ): array {
		return array_values( array_filter( array_map( 'trim', (array) preg_split( '/\R/u', $text ) ), 'strlen' ) );
	}

	public static function render( Config $c, string $id ): string {
		$title = $id . '-craft';
		$file  = $id . '-plan';

		return '<dialog class="ck-q ck-q--make" aria-labelledby="' . $title . '">'
			. '<button type="button" class="ck-q__x" aria-label="' . esc_attr__( 'بستن', 'cnckaran-core' ) . '">' . Quote::icon( 'close' ) . '</button>'
			. self::sheet( $c, $file )
			. '<div class="ck-q__part"><div class="ck-q__in">' . self::form( $c, $title, $file ) . Quote::done( __( 'سفارش تازه', 'cnckaran-core' ) ) . Quote::ways( $c, false ) . '</div>'
			. '<div class="ck-q__sign" aria-hidden="true">' . Quote::icon( 'nav-compass' ) . '<p><b></b><span></span></p></div></div>'
			. '<template class="ck-q__icons">' . Quote::spares( [ 'close' ] ) . '</template></dialog>';
	}

	private static function sheet( Config $c, string $file ): string {
		return '<div class="ck-q__pic ck-mk__sheet">'
			. '<label class="ck-mk__drop" for="' . $file . '">' . Quote::icon( 'camera' ) . '<b>' . esc_html( $c->craft['drop'] ) . '</b><small>' . esc_html( $c->craft['drop_note'] ) . '</small></label>'
			. '<input type="file" class="ck-mk__file" id="' . $file . '" accept="image/*,.pdf,.dwg,.dxf,.step,.stp" multiple aria-label="' . esc_attr__( 'نقشه یا عکس قطعه', 'cnckaran-core' ) . '">'
			. '<svg class="ck-mk__draw" viewBox="0 0 340 330" role="img" aria-label="' . esc_attr__( 'طرح قطعه‌ای که نوشتید', 'cnckaran-core' ) . '"></svg>'
			. '<ul class="ck-mk__files" aria-label="' . esc_attr__( 'فایل‌های این سفارش', 'cnckaran-core' ) . '"></ul>'
			. '<label class="ck-mk__more" for="' . $file . '">' . Quote::icon( 'plus' ) . '<span></span></label>'
			. '<div class="ck-mk__qr" aria-hidden="true"><svg viewBox="0 0 41 41"><path/></svg><b>' . esc_html__( 'با گوشی اسکن کنید', 'cnckaran-core' ) . '</b><small></small></div></div>';
	}

	private static function form( Config $c, string $title, string $file ): string {
		return '<form class="ck-q__form" novalidate>'
			. '<h2 class="ck-q__title" id="' . $title . '" tabindex="-1">' . esc_html( $c->craft['title'] ) . '</h2>'
			. ( '' !== $c->craft['text'] ? '<p class="ck-q__lead">' . esc_html( $c->craft['text'] ) . '</p>' : '' )
			. '<div class="ck-hd__fld ck-mk__what"><span id="' . $title . '-what">' . esc_html( $c->craft['label'] ) . '</span><div class="ck-mk__ink" aria-hidden="true"></div>'
			. '<label class="ck-mk__cam" for="' . $file . '" title="' . esc_attr__( 'عکس یا نقشه', 'cnckaran-core' ) . '">' . Quote::icon( 'camera' ) . '</label>'
			. '<textarea name="what" aria-labelledby="' . $title . '-what"></textarea></div>'
			. Quote::phone( __( 'با من تماس بگیرید', 'cnckaran-core' ) ) . '</form>';
	}
}
