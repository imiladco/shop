<?php
namespace Cnckaran_Core\Widgets\Brands;

use Cnckaran_Core\Support\Attrs;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-br[data-ck-br] > ul.ck-br__list > li.ck-br__item > (a|div).ck-br__tile > img.ck-br__logo | .ck-br__name · .ck-br__note
 */
final class Renderer {

	/**
	 * @param array[] $items خروجی Source::items
	 * @param array<int,array<string,string>> $links ویژگی‌های لینک، هم‌شمارهٔ items
	 */
	public static function render( Config $c, array $items, array $links, bool $edit = false ): string {
		if ( ! $items ) {
			return '';
		}

		$html = '';
		foreach ( $items as $i => $item ) {
			$logo  = self::logo( $c, $item );
			$tag   = '' !== ( $links[ $i ]['href'] ?? '' ) ? 'a' : 'div';
			$html .= '<li class="ck-br__item' . ( '' !== $logo ? ' has-logo' : '' ) . '"><' . $tag . ' class="ck-br__tile"' . Attrs::html( $links[ $i ] ?? [] ) . '>'
				. ( '' !== $logo ? $logo : '<span class="ck-br__name" dir="auto">' . esc_html( $item['name'] ) . '</span>' )
				. ( '' !== $item['note'] ? '<small class="ck-br__note" dir="auto">' . esc_html( $item['note'] ) . '</small>' : '' )
				. '</' . $tag . '></li>';
		}

		$class = 'ck-br' . ( $c->skeleton ? ' ck-br--sk' : '' ) . ( $edit && $c->skeleton_preview ? ' is-sk-preview' : '' );

		return '<div class="' . $class . '" data-ck-br><ul class="ck-br__list" aria-label="' . esc_attr( '' !== $c->label ? $c->label : __( 'برندها', 'cnckaran-core' ) ) . '">' . $html . '</ul></div>';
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
