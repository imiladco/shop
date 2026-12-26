<?php
namespace Cnckaran_Core\Widgets\Button;

use Cnckaran_Core\Support\Attrs;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  .ck-bt.ck-bt--{solid|ghost|brand|outline} > (a|span).ck-bt__box > متن · .ck-bt__icon  */
final class Renderer {

	/** @param array<string,string> $link خالی = دکمه‌ای که به جایی نمی‌رود، پس لینک هم نیست */
	public static function render( Config $c, string $icon, array $link ): string {
		if ( '' === $c->text && '' === $icon ) {
			return '';
		}
		$tag = '' !== ( $link['href'] ?? '' ) ? 'a' : 'span';
		if ( 'a' === $tag && '' === $c->text && '' === ( $link['aria-label'] ?? '' ) ) {
			$link['aria-label'] = $link['href']; // دکمهٔ بی‌متن هم باید نام داشته باشد
		}

		$text = '' !== $c->text ? '<span>' . esc_html( $c->text ) . '</span>' : '';

		return '<div class="ck-bt ck-bt--' . $c->look . '"><' . $tag . ' class="ck-bt__box"' . Attrs::html( $link ) . '>'
			. ( $c->icon_first ? $icon . $text : $text . $icon ) . '</' . $tag . '></div>';
	}
}
