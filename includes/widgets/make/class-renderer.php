<?php
namespace Cnckaran_Core\Widgets\Make;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ساخت سفارشی: قطعهٔ کهربایی با زبانهٔ گرد، نشسته در صفحهٔ آبی کم‌رنگ. شکل‌ها را make.js می‌بُرد.
 *
 *   .ck-ma[data-ck-ma]
 *     i.ck-ma__plate > svg.ck-ma__passes · i.ck-ma__part > i · .ck-ma__key
 *     .ck-ma__say     .ck-ma__title · .ck-ma__text · .ck-ma__acts > a.ck-ma__button.is-primary|.is-ghost
 *     ul.ck-ma__rows  li > a.ck-ma__row[data-start] > .ck-ma__art · span( b · small ) · em
 */
final class Renderer {

	/** قطعه‌ای که هر سه نقاشی از آن ساخته می‌شوند */
	private const PART = 'M22 22H34V30H98V54H34V62H22Z';

	/** @param array{key:string,buttons:array<string,array{icon:string,attrs:array}>,rows:array<int,array{attrs:array,image:string}>} $parts */
	public static function render( Config $c, array $parts, string $id ): string {
		$acts = '';
		foreach ( $c->buttons as $key => $button ) {
			if ( '' === $button['text'] ) {
				continue;
			}
			$attrs = $parts['buttons'][ $key ]['attrs'];
			$tag   = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'span';
			$text  = '<span>' . esc_html( $button['text'] ) . '</span>';
			$acts .= '<' . $tag . ' class="ck-ma__button is-' . $key . ( 'primary' === $key && $c->rows && ! $c->primary_small ? ' is-wide' : '' ) . '"' . Attrs::html( $attrs ) . '>'
				. ( 'primary' === $key ? $text . $parts['buttons'][ $key ]['icon'] : $parts['buttons'][ $key ]['icon'] . $text ) . '</' . $tag . '>';
		}

		$rows = '';
		foreach ( $c->rows as $i => $row ) {
			$attrs = $parts['rows'][ $i ]['attrs'];
			$tag   = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'div';
			$art   = '' !== $parts['rows'][ $i ]['image'] ? $parts['rows'][ $i ]['image'] : self::art( $row['start'], $id );
			$rows .= '<li><' . $tag . ' class="ck-ma__row"' . Attrs::html( $attrs ) . ( '' !== $row['start'] ? ' data-start="' . $row['start'] . '"' : '' ) . '><span class="ck-ma__art" aria-hidden="true">' . $art . '</span>'
				. '<span class="ck-ma__what"><b>' . esc_html( $row['title'] ) . '</b>' . ( '' !== $row['text'] ? '<small>' . self::mixed( $row['text'] ) . '</small>' : '' ) . '</span>'
				. ( '' !== $row['button'] ? '<em class="ck-ma__go"><span>' . esc_html( $row['button'] ) . '</span>' . Icons::wrap( Icons::design( 'chevron-left' ), 'ck-ma__go-icon' ) . '</em>' : '' )
				. '</' . $tag . '></li>';
		}

		$say = ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-ma__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->text ? '<p class="ck-ma__text">' . esc_html( $c->text ) . '</p>' : '' )
			. ( '' !== $acts ? '<div class="ck-ma__acts">' . $acts . '</div>' : '' );

		return '<div class="ck-ma' . ( '' === $rows ? ' is-alone' : '' ) . '" data-ck-ma>'
			. ( '' !== $rows ? '<i class="ck-ma__plate"><svg class="ck-ma__passes" aria-hidden="true" focusable="false"></svg></i>' : '' )
			. '<i class="ck-ma__part"><i></i></i>' . ( '' !== $rows ? $parts['key'] : '' )
			. '<div class="ck-ma__say">' . $say . '</div>' . ( '' !== $rows ? '<ul class="ck-ma__rows">' . $rows . '</ul>' : '' ) . '</div>';
	}

	/** «DWG، DXF، STEP»: هر واژهٔ لاتین جدا، وگرنه ترتیبشان در متن فارسی برعکس می‌شود */
	private static function mixed( string $text ): string {
		$html = '';
		foreach ( (array) preg_split( '/([A-Za-z][A-Za-z0-9.+-]*)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE ) as $i => $piece ) {
			$html .= $i % 2 ? '<bdi>' . esc_html( $piece ) . '</bdi>' : esc_html( $piece );
		}

		return $html;
	}

	/** نقشه، عکس یا ایدهٔ همان قطعه */
	private static function art( string $start, string $id ): string {
		$part = self::PART;
		switch ( $start ) {
			case 'photo':
				$draw = '<defs><linearGradient id="' . $id . '" x2="0" y2="1"><stop stop-color="#D98400"/><stop offset=".12" stop-color="#FFBE3B"/><stop offset=".3" stop-color="#FFE9B8"/><stop offset=".6" stop-color="#FFB21A"/><stop offset=".9" stop-color="#C87400"/><stop offset="1" stop-color="#E89A14"/></linearGradient></defs>'
					. '<path d="' . $part . '" class="is-shade" transform="translate(0 4)"/><path d="' . $part . '" fill="url(#' . $id . ')" class="is-metal"/><path d="M34 30V54" class="is-metal"/><path d="M10 20V12H18M102 12H110V20M110 64V72H102M18 72H10V64" class="is-thin"/>';
				break;
			case 'text':
				$draw = '<path d="' . $part . '" class="is-dots"/><path d="M88 60 104 44 110 50 94 66 86 68Z" class="is-pen"/>';
				break;
			default:
				$draw = '<path d="' . $part . '"/><path d="M22 36H98M22 48H98" class="is-hidden"/><path d="M14 42H106" class="is-axis"/><path d="M22 70H98M22 66V74M98 66V74" class="is-thin"/>';
		}

		return '<svg viewBox="0 0 120 84" focusable="false">' . $draw . '</svg>';
	}
}
