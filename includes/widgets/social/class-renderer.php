<?php
namespace Cnckaran_Core\Widgets\Social;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  ul.ck-so.ck-so--{tiles|pills|icons} > li.ck-so__item > a.ck-so__link > .ck-so__icon · .ck-so__text  */
final class Renderer {

	/**
	 * @param string[] $icons هم‌شمارهٔ آیتم‌ها
	 * @param bool     $edit  ویرایشگر: موردهای بی‌لینک هم دیده شوند
	 */
	public static function render( Config $c, array $icons, bool $edit = false ): string {
		$html  = '';
		$count = 0;
		foreach ( $c->items as $i => $item ) {
			// آیکونی که به جایی نمی‌رود روی سایت بازدیدکننده را سردرگم می‌کند
			if ( '' === $item['url'] && ! $edit ) {
				continue;
			}
			if ( '' === $item['text'] && '' === $icons[ $i ] ) {
				continue;
			}

			$count++;
			$href   = esc_url( $item['url'], [ 'http', 'https', 'tel', 'mailto', 'sms', 'geo', 'tg', 'whatsapp' ] );
			$web    = (bool) preg_match( '~^(https?:)?//~i', $href );
			$target = $c->new_tab && $web ? ' target="_blank" rel="noopener"' : '';
			$hidden = Config::ICONS === $c->look;
			$html  .= '<li class="ck-so__item"><a class="ck-so__link"' . ( '' !== $href ? ' href="' . $href . '"' : '' ) . $target
				. ( $hidden && '' !== $item['text'] ? ' aria-label="' . esc_attr( $item['text'] ) . '" title="' . esc_attr( $item['text'] ) . '"' : '' ) . '>'
				. $icons[ $i ] . ( ! $hidden && '' !== $item['text'] ? '<span class="ck-so__text">' . esc_html( $item['text'] ) . '</span>' : '' )
				. '</a></li>';
		}

		return '' !== $html
			? '<ul class="ck-so ck-so--' . $c->look . '" style="--ck-so-count:' . $count . '" aria-label="' . esc_attr( '' !== $c->label ? $c->label : __( 'شبکه‌های اجتماعی', 'cnckaran-core' ) ) . '">' . $html . '</ul>'
			: '';
	}
}
