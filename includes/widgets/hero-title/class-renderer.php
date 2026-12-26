<?php
namespace Cnckaran_Core\Widgets\Hero_Title;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  (h1|h2|…).ck-ht[.is-single] > .ck-ht__line > span ؛ hero.js پهنای span را می‌سنجد  */
final class Renderer {

	public static function render( Config $c ): string {
		if ( ! $c->lines ) {
			return '';
		}

		$html = '';
		foreach ( $c->lines as $line ) {
			$html .= ( '' !== $html ? ' ' : '' ) . '<span class="ck-ht__line"><span>' . esc_html( $line ) . '</span></span>';
		}

		return '<' . $c->title_tag . ' class="ck-ht' . ( 1 === count( $c->lines ) ? ' is-single' : '' ) . '">' . $html . '</' . $c->title_tag . '>';
	}
}
