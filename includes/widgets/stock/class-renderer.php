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
 *     .ck-lt__from    button[data-from] > small
 *     ul.ck-lt__list  li.ck-lt__item[data-land][.is-extra]
 *                       i.ck-lt__face · .ck-lt__media( img · b ) · .ck-lt__body · .ck-lt__get
 *     a.ck-lt__all
 */
final class Renderer {

	/** @param array{icon:string,button_icon:string,button:array<string,string>} $parts */
	public static function render( Config $c, array $items, array $parts ): string {
		if ( ! $items ) {
			return '';
		}

		$head = $parts['icon']
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-lt__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->description ? '<span class="ck-lt__sep" aria-hidden="true"></span><p class="ck-lt__desc">' . esc_html( $c->description ) . '</p>' : '' );

		$cards = '';
		foreach ( $items as $i => $item ) {
			$cards .= self::card( $c, $item, $i >= $c->show );
		}
		$tag = '' !== ( $parts['button']['href'] ?? '' ) ? 'a' : 'span';

		return '<div class="ck-lt" data-ck-lt data-show="' . $c->show . '"><i class="ck-lt__strip"></i><i class="ck-lt__bed"></i>'
			. '<div class="ck-lt__head">' . $head . '</div>'
			. self::tabs( $c, $items )
			. '<ul class="ck-lt__list">' . $cards . '</ul>'
			. ( '' !== $c->button ? '<' . $tag . ' class="ck-lt__all"' . Attrs::html( $parts['button'] ) . '><span>' . esc_html( $c->button ) . '</span>' . $parts['button_icon'] . '</' . $tag . '>' : '' )
			. '</div>';
	}

	private static function tabs( Config $c, array $items ): string {
		$lands = $c->tabs ? Parts::lands( $items ) : [];
		if ( count( $lands ) < 2 ) {
			return '';
		}
		$html = '';
		foreach ( [ '' => count( $items ) ] + $lands as $land => $n ) {
			$html .= '<button type="button" data-from="' . esc_attr( (string) $land ) . '" aria-pressed="' . ( '' === $land ? 'true' : 'false' ) . '">'
				. esc_html( '' === $land ? $c->all_tab : (string) $land ) . '<small>' . Number_Formatter::to_persian( (string) $n ) . '</small></button>';
		}

		return '<div class="ck-lt__from" role="group" aria-label="' . esc_attr__( 'ساخت کدام کشور', 'cnckaran-core' ) . '">' . $html . '</div>';
	}

	private static function card( Config $c, array $item, bool $extra ): string {
		$badge = '' !== $item['land'] ? trim( $c->prefix . ' ' . $item['land'] ) : '';
		$blank = 'on' === ( $c->ask_link['is_external'] ?? '' );
		$get   = 'ask' === $item['mode'] && '' !== $c->ask_text
			? '<a class="ck-lt__get is-ask" data-ck-ask href="' . esc_url( '' !== $item['ask'] ? $item['ask'] : $item['url'] ) . '"' . ( $blank ? ' target="_blank" rel="noopener"' : '' )
				/* translators: 1: button text, 2: product name */
				. ' aria-label="' . esc_attr( sprintf( __( '%1$s: %2$s', 'cnckaran-core' ), $c->ask_text, $item['name'] ) ) . '">' . esc_html( $c->ask_text ) . '</a>'
			: '<span class="ck-lt__get">' . Icons::wrap( Icons::design( 'arrow-left' ), 'ck-lt__get-icon' ) . '</span>'; // کل کارت لینک است

		return '<li class="ck-lt__item is-' . $item['mode'] . ( $extra ? ' is-extra' : '' ) . '" data-land="' . esc_attr( $item['land'] ) . '" data-ck-item><i class="ck-lt__face"></i>'
			. '<div class="ck-lt__media">' . $item['image'] . ( '' !== $badge ? '<b class="ck-lt__badge">' . esc_html( $badge ) . '</b>' : '' ) . '</div>'
			. '<div class="ck-lt__body">' . ( '' !== $item['category'] ? '<p class="ck-lt__cat">' . esc_html( $item['category'] ) . '</p>' : '' )
			. '<h3 class="ck-lt__name"><a data-ck-name href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a></h3>'
			. '<div class="ck-lt__cost">' . $item['price'] . '</div></div>' . $get . '</li>';
	}
}
