<?php
namespace Cnckaran_Core\Widgets\Ways;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  ul.ck-wy > li.ck-wy__item > (a|div).ck-wy__way > .ck-wy__icon · عنوان و توضیح · .ck-wy__arrow  */
final class Renderer {

	/** @param array<int,array{icon:string,attrs:array<string,string>}> $parts هم‌شمارهٔ سطرها */
	public static function render( Config $c, array $parts ): string {
		$html = '';
		foreach ( $c->items as $i => $item ) {
			$attrs = $parts[ $i ]['attrs'];
			$tag   = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'div';
			$html .= '<li class="ck-wy__item" style="--i:' . $i . '"><' . $tag . ' class="ck-wy__way"' . Attrs::html( $attrs ) . '>' . $parts[ $i ]['icon']
				. '<div><b class="ck-wy__title">' . esc_html( $item['title'] ) . '</b>' . ( '' !== $item['text'] ? '<small class="ck-wy__text">' . esc_html( $item['text'] ) . '</small>' : '' ) . '</div>'
				. ( 'a' === $tag ? Icons::wrap( Icons::design( 'chevron-left' ), 'ck-wy__arrow' ) : '' ) . '</' . $tag . '></li>';
		}

		return '' !== $html ? '<ul class="ck-wy">' . $html . '</ul>' : '';
	}
}
