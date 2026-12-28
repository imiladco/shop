<?php
namespace Cnckaran_Core\Widgets\Trust;

use Cnckaran_Core\Support\Attrs;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * مارکاپ آیتم‌های خرید مطمئن.
 *
 *   ul.ck-tr__list
 *     li.ck-tr__item[.is-main][.is-start][.is-end][.is-step]
 *       i.ck-tr__cell · .ck-tr__icon · h3.ck-tr__head( .ck-tr__label · .ck-tr__value ) · .ck-tr__text · a.ck-tr__button
 *
 * is-start و is-end دو سرِ هر دستهٔ پشت‌سرهم از آیتم‌های عادی‌اند؛ در چیدمان
 * «فهرست» آن دسته یک قاب پیوسته می‌شود و فقط دو سرش گرد است.
 * با has-joints قاب‌ها در هم قفل می‌شوند: زمینه لایهٔ جداست (ck-tr__cell) تا
 * trust.js آن را ببُرد؛ is-step همانی است که در فهرست با یک پله به شاخص می‌رسد.
 */
final class Renderer {

	/**
	 * @param array<int,array{icon:string,button_icon:string,attrs:array<string,string>}> $parts هم‌شمارهٔ آیتم‌ها
	 */
	public static function render( Config $c, array $parts ): string {
		if ( ! $c->items ) {
			return '';
		}

		$count  = count( $c->items );
		$tracks = [];
		$html   = '';

		foreach ( $c->items as $i => $item ) {
			$main     = $item['main'];
			$tracks[] = $main ? 'minmax(0,var(--ck-tr-main-width))' : 'minmax(0,1fr)';
			$class    = 'ck-tr__item' . ( $main ? ' is-main' : '' )
				. ( 0 === $i || $main || $c->items[ $i - 1 ]['main'] ? ' is-start' : '' )
				. ( $count - 1 === $i || $main || $c->items[ $i + 1 ]['main'] ? ' is-end' : '' )
				. ( ! $main && $count - 1 > $i && $c->items[ $i + 1 ]['main'] ? ' is-step' : '' );

			$head = ( '' !== $item['label'] ? '<span class="ck-tr__label">' . esc_html( $item['label'] ) . '</span>' : '' )
				. ( '' !== $item['value'] ? ' <b class="ck-tr__value">' . esc_html( $item['value'] ) . '</b>' : '' );

			$html .= '<li class="' . $class . '" style="--i:' . $i . '"><i class="ck-tr__cell"></i>' . $parts[ $i ]['icon']
				. ( '' !== $head ? '<' . $c->title_tag . ' class="ck-tr__head">' . $head . '</' . $c->title_tag . '>' : '' )
				. ( '' !== $item['text'] ? '<p class="ck-tr__text">' . esc_html( $item['text'] ) . '</p>' : '' )
				. self::button( $item['button'], $parts[ $i ] ) . '</li>';
		}

		return '<div class="ck-tr' . ( $c->joints ? ' has-joints' : '' ) . '" data-ck-tr' . ( $c->entrance ? ' data-entrance' : '' ) . ' style="--ck-tr-tracks:' . implode( ' ', $tracks ) . '"><ul class="ck-tr__list">' . $html . '</ul></div>';
	}

	private static function button( string $text, array $part ): string {
		if ( '' === $text ) {
			return '';
		}
		$tag = '' !== ( $part['attrs']['href'] ?? '' ) ? 'a' : 'span';

		return '<' . $tag . ' class="ck-tr__button"' . Attrs::html( $part['attrs'] ) . '>' . $part['button_icon'] . '<span>' . esc_html( $text ) . '</span></' . $tag . '>';
	}
}
