<?php
namespace Cnckaran_Core\Widgets\Joint;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-jo[data-ck-jo] > .ck-jo__stage
 *     i.ck-jo__plate > svg.ck-jo__passes ×۲      صفحهٔ سرمه‌ای و خط‌های ابزار
 *     i.ck-jo__part > i                          قطعهٔ آبی
 *     .ck-jo__body > .ck-jo__slot ×۲             جای دو کانتینر المنتور
 *
 * content_template ویجت باید همین اسکلت را بسازد.
 */
final class Renderer {

	/** @param string[] $children HTML دو کانتینر: [قطعهٔ آبی، صفحهٔ سرمه‌ای] */
	public static function render( Config $c, array $children, bool $edit = false ): string {
		$class = 'ck-jo' . ( $c->entrance && ! $edit ? ' ck-jo--enter' : '' ) . ( $c->trace ? ' ck-jo--trace' : '' ) . ( $c->light ? ' ck-jo--light' : '' );

		return '<section class="' . $class . '" data-ck-jo' . ( '' !== $c->label ? ' aria-label="' . esc_attr( $c->label ) . '"' : '' ) . '><div class="ck-jo__stage">'
			. self::shapes( $c->passes )
			. '<div class="ck-jo__body"><div class="ck-jo__slot ck-jo__slot--part">' . ( $children[0] ?? '' ) . '</div><div class="ck-jo__slot ck-jo__slot--plate">' . ( $children[1] ?? '' ) . '</div></div>'
			. '</div></section>';
	}

	public static function shapes( bool $passes ): string {
		return '<i class="ck-jo__plate" aria-hidden="true">' . ( $passes ? '<svg class="ck-jo__passes"></svg><svg class="ck-jo__passes is-lit"></svg>' : '' ) . '</i><i class="ck-jo__part" aria-hidden="true"><i></i></i>';
	}
}
