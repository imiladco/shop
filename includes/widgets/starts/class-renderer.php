<?php
namespace Cnckaran_Core\Widgets\Starts;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  .ck-gt > .ck-gt__title · .ck-gt__text · ul.ck-gt__list > li > a.ck-gt__item > .ck-gt__art · .ck-gt__name · .ck-gt__about · .ck-gt__more  */
final class Renderer {

	private const ART = [
		'part'   => '<path class="ck-gt-s1" d="M70 30H168A11 44 0 0 1 168 118H70Z"/><ellipse class="ck-gt-s2" cx="70" cy="74" rx="13" ry="44"/><path class="ck-gt-s1" d="M44 12H70A17 62 0 0 1 70 136H44Z"/><ellipse class="ck-gt-s2" cx="44" cy="74" rx="17" ry="62"/><ellipse class="ck-gt-s3" cx="44" cy="74" rx="8" ry="29"/>',
		'draft'  => '<g class="ck-gt-l1"><path d="M70 30H168A11 44 0 0 1 168 118H70Z"/><ellipse cx="70" cy="74" rx="13" ry="44"/><path d="M44 12H70A17 62 0 0 1 70 136H44Z"/><ellipse cx="44" cy="74" rx="17" ry="62"/><ellipse cx="44" cy="74" rx="8" ry="29"/></g><path class="ck-gt-l2" d="M12 74H196M44 146H168M44 141V150M168 141V150"/>',
		'parcel' => '<path class="ck-gt-k1" d="M30 48L104 22L176 46L102 76Z"/><path class="ck-gt-k2" d="M30 48L102 76V140L30 108Z"/><path class="ck-gt-k3" d="M176 46L102 76V140L176 106Z"/><path class="ck-gt-k4" d="M66 35.300L139 61V84.500L128 80L117 93V70L44 42.800Z"/>',
	];

	/**
	 * @param array<int,array{attrs:array<string,string>,image:string}> $parts هم‌شمارهٔ ردیف‌ها
	 * @param string $id شناسهٔ یکتا و امن
	 */
	public static function render( Config $c, array $parts, string $id ): string {
		$name = [ 'h1' => 'h2', 'h2' => 'h3', 'h3' => 'h4' ][ $c->title_tag ] ?? 'h3';
		$list = '';
		foreach ( $c->items as $i => $item ) {
			$tag   = '' !== ( $parts[ $i ]['attrs']['href'] ?? '' ) ? 'a' : 'div';
			$art   = '' !== $parts[ $i ]['image'] ? $parts[ $i ]['image'] : ( isset( self::ART[ $item['art'] ] ) ? '<svg viewBox="0 0 200 150" focusable="false">' . self::ART[ $item['art'] ] . '</svg>' : '' );
			$list .= '<li><' . $tag . ' class="ck-gt__item"' . Attrs::html( $parts[ $i ]['attrs'] ) . '>' . ( '' !== $art ? '<span class="ck-gt__art" aria-hidden="true">' . $art . '</span>' : '' )
				. '<' . $name . ' class="ck-gt__name">' . esc_html( $item['title'] ) . '</' . $name . '>' . ( '' !== $item['text'] ? '<span class="ck-gt__about">' . esc_html( $item['text'] ) . '</span>' : '' )
				. ( '' !== $item['button'] ? '<span class="ck-gt__more"><span>' . esc_html( $item['button'] ) . '</span>' . Icons::wrap( Icons::design( 'chevron-left' ), 'ck-gt__arrow' ) . '</span>' : '' ) . '</' . $tag . '></li>';
		}
		$steel = '<svg class="ck-gt__defs" width="0" height="0" aria-hidden="true" focusable="false"><defs><linearGradient id="' . $id . '-a" x2="0" y2="1"><stop stop-color="#7888b0"/><stop offset=".18" stop-color="#d5def1"/><stop offset=".32" stop-color="#f7f9fe"/><stop offset=".56" stop-color="#a3b1d2"/><stop offset=".84" stop-color="#56668f"/><stop offset="1" stop-color="#8493b9"/></linearGradient><linearGradient id="' . $id . '-b" x2=".6" y2="1"><stop stop-color="#fdfeff"/><stop offset=".5" stop-color="#becae4"/><stop offset="1" stop-color="#8493b9"/></linearGradient></defs></svg>';

		return '<div class="ck-gt" style="--ck-gt-a:url(#' . $id . '-a);--ck-gt-b:url(#' . $id . '-b)">' . ( in_array( 'part', array_column( $c->items, 'art' ), true ) ? $steel : '' )
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-gt__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' ) . ( '' !== $c->text ? '<p class="ck-gt__text">' . esc_html( $c->text ) . '</p>' : '' )
			. ( '' !== $list ? '<ul class="ck-gt__list" style="--n:' . count( $c->items ) . '">' . $list . '</ul>' : '' ) . '</div>';
	}
}
