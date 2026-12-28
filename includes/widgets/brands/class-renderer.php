<?php
namespace Cnckaran_Core\Widgets\Brands;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-br[data-ck-br] > ul.ck-br__list > li.ck-br__item > (a|div).ck-br__tile > img.ck-br__logo | .ck-br__name · .ck-br__note · em.ck-br__count
 *                 .ck-br__fits (قطعه‌های برندِ زده‌شده) · template (کارت همهٔ قطعه‌ها، هرکدام یک بار)
 */
final class Renderer {

	/**
	 * @param array[] $items خروجی Source::items
	 * @param array<int,array<string,string>> $links ویژگی‌های لینک، هم‌شمارهٔ items
	 * @param Fits|null $fits قطعه‌های هر برند؛ null = کاشی‌ها فقط لینک‌اند
	 * @param array<string,string> $ask ویژگی‌های لینک استعلام
	 */
	public static function render( Config $c, array $items, array $links, bool $edit = false, ?Fits $fits = null, array $ask = [] ): string {
		if ( ! $items ) {
			return '';
		}

		$panel = $fits && ! $c->to_page;
		$html  = '';
		foreach ( $items as $i => $item ) {
			$logo  = self::logo( $c, $item );
			$tag   = '' !== ( $links[ $i ]['href'] ?? '' ) ? 'a' : ( $panel ? 'button' : 'div' );
			$data  = $panel ? ' data-name="' . esc_attr( $item['name'] ) . '" data-fits="' . implode( ',', array_slice( $fits->of[ $i ], 0, $c->fits_max ) ) . '" data-n="' . count( $fits->of[ $i ] ) . '"' : '';
			$html .= '<li class="ck-br__item' . ( '' !== $logo ? ' has-logo' : '' ) . '"><' . $tag . ' class="ck-br__tile"' . Attrs::html( $links[ $i ] ?? [] ) . ( 'button' === $tag ? ' type="button"' : '' ) . $data . '>'
				. ( '' !== $logo ? $logo : '<span class="ck-br__name" dir="auto">' . esc_html( $item['name'] ) . '</span>' )
				. ( '' !== $item['note'] ? '<small class="ck-br__note" dir="auto">' . esc_html( $item['note'] ) . '</small>' : '' )
				. ( $fits ? '<em class="ck-br__count">' . esc_html( self::count_text( $c, count( $fits->of[ $i ] ) ) ) . '</em>' : '' )
				. '</' . $tag . '></li>';
		}

		$class = 'ck-br' . ( $c->skeleton ? ' ck-br--sk' : '' ) . ( $edit && $c->skeleton_preview ? ' is-sk-preview' : '' ) . ( $fits ? ' has-fits' : '' );

		return '<div class="' . $class . '" data-ck-br><ul class="ck-br__list" aria-label="' . esc_attr( '' !== $c->label ? $c->label : __( 'برندها', 'cnckaran-core' ) ) . '">' . $html . '</ul>' . ( $panel ? self::panel( $c, $fits, $ask ) : '' ) . '</div>';
	}

	private static function count_text( Config $c, int $n ): string {
		return $n ? str_replace( '{n}', Number_Formatter::to_persian( (string) $n ), $c->fits_text['count'] ) : $c->fits_text['none'];
	}

	/** پنلِ زیر فهرست؛ brands.js نام و قطعه‌های برندِ زده‌شده را در آن می‌گذارد */
	private static function panel( Config $c, Fits $fits, array $ask ): string {
		$text = $c->fits_text;
		$href = (string) ( $ask['href'] ?? '' );

		return '<div class="ck-br__fits"><div><section role="region" tabindex="-1"><header class="ck-br__head">'
			. '<h3 class="ck-br__title"><span data-has="' . esc_attr( $text['title'] ) . '" data-none="' . esc_attr( $text['empty'] ) . '"></span> <bdi></bdi></h3>'
			. ( '' !== $text['ask'] && '' !== $href ? '<a class="ck-br__ask"' . Attrs::html( $ask ) . ' data-text="' . esc_attr( $text['want'] ) . '">' . Icons::wrap( Icons::design( 'nav-tag' ), 'ck-br__ask-icon' ) . '<span>' . esc_html( $text['ask'] ) . '</span></a>' : '' )
			. '<button type="button" class="ck-br__close" aria-label="' . esc_attr__( 'بستن', 'cnckaran-core' ) . '">' . Icons::wrap( Icons::design( 'close' ), 'ck-br__close-icon' ) . '</button></header>'
			. '<ul class="ck-br__parts"></ul>' . ( '' !== $text['all'] ? '<a class="ck-br__all" hidden>' . esc_html( $text['all'] ) . '</a>' : '' )
			. '</section></div></div><template>' . implode( '', $fits->cards ) . '</template>';
	}

	private static function logo( Config $c, array $item ): string {
		$style = $item['scale'] > 0 ? 'max-width:' . min( 100, $item['scale'] ) . '%' : '';
		$attrs = [ 'class' => 'ck-br__logo', 'alt' => $item['name'], 'loading' => 'lazy', 'decoding' => 'async' ];

		if ( $item['image'] ) {
			$html = (string) wp_get_attachment_image( $item['image'], $c->image_size, false, $attrs + ( '' !== $style ? [ 'style' => $style ] : [] ) );
			if ( '' !== $html ) {
				return $html;
			}
		}

		return '' !== $item['image_url']
			? '<img class="ck-br__logo" src="' . esc_url( $item['image_url'] ) . '" alt="' . esc_attr( $item['name'] ) . '" loading="lazy" decoding="async"' . ( '' !== $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>'
			: '';
	}
}
