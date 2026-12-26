<?php
namespace Cnckaran_Core\Widgets\Links;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   nav.ck-ln[data-fold="767"]
 *     details[open].ck-ln__group            (بدون تا شدن: div)
 *       summary.ck-ln__head > h3.ck-ln__title( icon + متن ) · chevron
 *       ul.ck-ln__list > li.ck-ln__item > a.ck-ln__link > icon · .ck-ln__text · .ck-ln__count
 *
 * سرور همیشه باز می‌فرستد؛ بستن روی صفحهٔ کوچک کار اسکریپت است. پس بدون
 * جاوااسکریپت و برای موتور جست‌وجو همهٔ لینک‌ها در دسترس‌اند.
 */
final class Renderer {

	/**
	 * @param array[] $items
	 * @param array<int,array{icon:string,attrs:array<string,string>}> $parts هم‌شمارهٔ items
	 * @param int $fold_max بیشینهٔ عرضی که فهرست تا می‌شود؛ ۰ = هرگز
	 */
	public static function render( Config $c, array $items, array $parts, string $title_icon, string $id, int $fold_max ): string {
		if ( ! $items ) {
			return '';
		}

		$list = '';
		foreach ( $items as $i => $item ) {
			$attrs = $parts[ $i ]['attrs'];
			$tag   = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'span';
			if ( $item['current'] ) {
				$attrs['aria-current'] = 'page';
			}
			$list .= '<li class="ck-ln__item"><' . $tag . ' class="ck-ln__link"' . Attrs::html( $attrs ) . '>' . $parts[ $i ]['icon']
				. '<span class="ck-ln__text">' . esc_html( $item['text'] ) . '</span>'
				. ( null !== $item['count'] ? '<span class="ck-ln__count">' . esc_html( number_format_i18n( $item['count'] ) ) . '</span>' : '' )
				. '</' . $tag . '></li>';
		}
		$list = '<ul class="ck-ln__list">' . $list . '</ul>';

		$has_title = '' !== $c->title;
		$fold      = $has_title && $fold_max > 0;
		$head      = $has_title ? '<' . $c->title_tag . ' class="ck-ln__title" id="' . esc_attr( $id ) . '">' . $title_icon . '<span>' . esc_html( $c->title ) . '</span></' . $c->title_tag . '>' : '';

		$body = $fold
			? '<details class="ck-ln__group" open><summary class="ck-ln__head">' . $head . Icons::wrap( Icons::design( 'chevron-down' ), 'ck-ln__chevron' ) . '</summary>' . $list . '</details>'
			: ( $has_title ? '<div class="ck-ln__head">' . $head . '</div>' : '' ) . $list;

		return '<nav class="ck-ln' . ( '' !== $title_icon ? ' has-title-icon' : '' ) . '"' . ( $fold ? ' data-fold="' . $fold_max . '"' : '' )
			. ( $has_title ? ' aria-labelledby="' . esc_attr( $id ) . '"' : ' aria-label="' . esc_attr__( 'لینک‌ها', 'cnckaran-core' ) . '"' )
			. ' style="--ck-ln-half:' . (int) ceil( count( $items ) / 2 ) . '">' . $body . '</nav>';
	}
}
