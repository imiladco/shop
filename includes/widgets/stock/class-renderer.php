<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * سکشن استوک: نواری با عنوان و کشورها، و بستری که با یک زبانه زیر کشورِ
 * انتخاب‌شده در آن جا افتاده. شکل‌ها را stock.js می‌بُرد؛ بدون آن بستر یک قاب ساده است.
 *
 *   .ck-lt[data-ck-lt]
 *     i.ck-lt__strip · i.ck-lt__bed
 *     .ck-lt__head    .ck-lt__icon · .ck-lt__title · .ck-lt__sep · .ck-lt__desc
 *     .ck-lt__from    button[data-term] > small
 *     ul.ck-lt__list  li.ck-lt__item
 *                       i.ck-lt__face · .ck-lt__media( img · b ) · .ck-lt__body · .ck-lt__get
 *     template.ck-lt__wait · .ck-lt__say
 *     a.ck-lt__all
 */
final class Renderer {

	/**
	 * @param array{icon:string,button_icon:string,button:array<string,string>} $parts
	 * @param array{total:int,lands:array<int,array{name:string,count:int}>}    $lands
	 * @param array{rest:string,post:int,element:string}                        $source
	 */
	public static function render( Config $c, array $items, array $parts, array $lands, array $source ): string {
		if ( ! $items ) {
			return '';
		}

		$head = $parts['icon']
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-lt__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->description ? '<span class="ck-lt__sep" aria-hidden="true"></span><p class="ck-lt__desc">' . esc_html( $c->description ) . '</p>' : '' );

		$tabs = count( $lands['lands'] ) > 1 ? self::tabs( $c, $lands ) : '';
		$tag  = '' !== ( $parts['button']['href'] ?? '' ) ? 'a' : 'span';

		return '<div class="ck-lt" data-ck-lt' . ( '' !== $tabs ? ' data-show="' . $c->count . '" data-source="' . esc_attr( (string) wp_json_encode( $source ) ) . '"' : '' ) . '><i class="ck-lt__strip"></i><i class="ck-lt__bed"></i>'
			. '<div class="ck-lt__head">' . $head . '</div>'
			. $tabs
			. '<ul class="ck-lt__list">' . self::cards( $c, $items ) . '</ul>' . ( '' !== $tabs ? self::skeleton() : '' )
			. ( '' !== $c->button ? '<' . $tag . ' class="ck-lt__all"' . Attrs::html( $parts['button'] ) . '><span>' . esc_html( $c->button ) . '</span>' . $parts['button_icon'] . '</' . $tag . '>' : '' )
			. '</div>';
	}

	public static function cards( Config $c, array $items ): string {
		$html = '';
		foreach ( $items as $item ) {
			$html .= self::card( $c, $item );
		}

		return $html;
	}

	/** کارتِ در حال بارگذاری؛ stock.js به تعدادی که قرار است برسد از رویش می‌سازد */
	private static function skeleton(): string {
		return '<template class="ck-lt__wait"><li class="ck-lt__item is-wait" aria-hidden="true"><i class="ck-lt__face"></i><div class="ck-lt__media ck-sk__part"></div>'
			. '<div class="ck-lt__body"><i class="ck-sk__part"></i><i class="ck-sk__part"></i><i class="ck-sk__part"></i></div><span class="ck-lt__get ck-sk__part"></span></li></template>'
			. '<p class="ck-lt__say" role="status"></p>';
	}

	private static function tabs( Config $c, array $lands ): string {
		$html = '';
		foreach ( [ 0 => [ 'name' => $c->all_tab, 'count' => $lands['total'] ] ] + $lands['lands'] as $id => $land ) {
			$html .= '<button type="button" data-term="' . $id . '" data-n="' . $land['count'] . '" aria-pressed="' . ( 0 === $id ? 'true' : 'false' ) . '">'
				. esc_html( $land['name'] ) . '<small>' . Number_Formatter::to_persian( (string) $land['count'] ) . '</small></button>';
		}

		return '<div class="ck-lt__from" role="group" aria-label="' . esc_attr__( 'ساخت کدام کشور', 'cnckaran-core' ) . '">' . $html . '</div>';
	}

	private static function card( Config $c, array $item ): string {
		$badge = '' !== $item['land'] ? trim( $c->prefix . ' ' . $item['land'] ) : '';
		$blank = 'on' === ( $c->ask_link['is_external'] ?? '' );
		$get   = 'ask' === $item['mode'] && '' !== $c->ask_text
			? '<a class="ck-lt__get is-ask" data-ck-ask href="' . esc_url( '' !== $item['ask'] ? $item['ask'] : $item['url'] ) . '"' . ( $blank ? ' target="_blank" rel="noopener"' : '' )
				/* translators: 1: button text, 2: product name */
				. ' aria-label="' . esc_attr( sprintf( __( '%1$s: %2$s', 'cnckaran-core' ), $c->ask_text, $item['name'] ) ) . '">' . esc_html( $c->ask_text ) . '</a>'
			: '<span class="ck-lt__get">' . Icons::wrap( Icons::design( 'arrow-left' ), 'ck-lt__get-icon' ) . '</span>'; // کل کارت لینک است

		return '<li class="ck-lt__item is-' . $item['mode'] . '" data-ck-item><i class="ck-lt__face"></i>'
			. '<div class="ck-lt__media">' . $item['image'] . ( '' !== $badge ? '<b class="ck-lt__badge">' . esc_html( $badge ) . '</b>' : '' ) . '</div>'
			. '<div class="ck-lt__body">' . ( '' !== $item['category'] ? '<p class="ck-lt__cat">' . esc_html( $item['category'] ) . '</p>' : '' )
			. '<h3 class="ck-lt__name"><a data-ck-name href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a></h3>'
			. '<div class="ck-lt__cost">' . $item['price'] . '</div></div>' . $get . '</li>';
	}
}
