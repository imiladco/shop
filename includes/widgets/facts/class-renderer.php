<?php
namespace Cnckaran_Core\Widgets\Facts;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-fc
 *     .ck-fc__head > div( .ck-fc__title · .ck-fc__text ) · .ck-fc__acts > .ck-fc__button
 *     ul.ck-fc__list > li > a|div.ck-fc__item > .ck-fc__label · b.ck-fc__value · .ck-fc__note
 */
final class Renderer {

	/**
	 * @param array<string,array<string,string>> $links ویژگی‌های لینک دکمه‌ها
	 * @param array<int,array<string,string>> $rows ویژگی‌های لینک خانه‌ها
	 */
	public static function render( Config $c, array $links, array $rows ): string {
		$say = ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-fc__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->text ? '<p class="ck-fc__text">' . esc_html( $c->text ) . '</p>' : '' );
		$acts = '';
		foreach ( $c->buttons as $key => $button ) {
			$copy  = 'ghost' === $key && '' !== $c->copy;
			$tag   = $copy ? 'button' : ( '' !== ( $links[ $key ]['href'] ?? '' ) ? 'a' : 'span' );
			$attrs = $copy ? [ 'type' => 'button', 'data-ck-copy' => $c->copy ] : ( $links[ $key ] ?? [] );
			$acts .= '<' . $tag . ' class="ck-fc__button is-' . $key . '"' . Attrs::html( $attrs ) . '>' . Icons::wrap( Icons::design( $copy ? 'copy' : ( 'primary' === $key ? 'route' : 'chevron-left' ) ), 'ck-fc__icon' ) . '<span>' . esc_html( $button['text'] ) . '</span></' . $tag . '>';
		}
		$list = '';
		foreach ( $c->items as $i => $item ) {
			$tag   = '' !== ( $rows[ $i ]['href'] ?? '' ) ? 'a' : 'div';
			$list .= '<li><' . $tag . ' class="ck-fc__item' . ( $item['accent'] ? ' is-accent' : '' ) . '"' . Attrs::html( $rows[ $i ] ?? [] ) . '>'
				. ( '' !== $item['label'] ? '<span class="ck-fc__label">' . esc_html( $item['label'] ) . '</span>' : '' ) . '<b class="ck-fc__value">' . esc_html( $item['value'] ) . '</b>'
				. ( '' !== $item['note'] ? '<span class="ck-fc__note">' . esc_html( $item['note'] ) . '</span>' : '' ) . '</' . $tag . '></li>';
		}

		return '<div class="ck-fc">' . ( '' !== $say . $acts ? '<div class="ck-fc__head"><div>' . $say . '</div>' . ( '' !== $acts ? '<div class="ck-fc__acts">' . $acts . '</div>' : '' ) . '</div>' : '' )
			. ( '' !== $list ? '<ul class="ck-fc__list" style="--n:' . count( $c->items ) . '">' . $list . '</ul>' : '' ) . '</div>';
	}
}
