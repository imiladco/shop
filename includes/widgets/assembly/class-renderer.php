<?php
namespace Cnckaran_Core\Widgets\Assembly;

use Cnckaran_Core\Support\Attrs;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-as[data-ck-as] > .ck-as__title · .ck-as__text
 *     ul.ck-as__row > li > (a|div).ck-as__item > svg.ck-as__part · .ck-as__say > .ck-as__name · p
 *
 * assembly.js قطعه‌ها را روی محور جمع می‌کند (--d) و اسکرول بازشان می‌کند (--p)؛ بدون آن باز هستند.
 */
final class Renderer {

	/** @param array<int,array<string,string>> $links ویژگی‌های لینک، هم‌شمارهٔ items */
	public static function render( Config $c, array $links ): string {
		if ( ! $c->items ) {
			return '';
		}
		$name = $c->item_tag();
		$list = '';
		foreach ( $c->items as $i => $item ) {
			$tag   = '' !== ( $links[ $i ]['href'] ?? '' ) ? 'a' : 'div';
			$list .= '<li><' . $tag . ' class="ck-as__item"' . Attrs::html( $links[ $i ] ?? [] ) . '>' . Parts::svg( $item['part'] )
				. '<div class="ck-as__say"><' . $name . ' class="ck-as__name">' . esc_html( $item['title'] ) . '</' . $name . '>' . ( '' !== $item['text'] ? '<p>' . esc_html( $item['text'] ) . '</p>' : '' ) . '</div></' . $tag . '></li>';
		}

		return '<div class="ck-as" data-ck-as>' . Parts::metal()
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-as__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->text ? '<p class="ck-as__text">' . esc_html( $c->text ) . '</p>' : '' )
			. '<ul class="ck-as__row" style="--n:' . count( $c->items ) . '">' . $list . '</ul></div>';
	}
}
