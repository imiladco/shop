<?php
namespace Cnckaran_Core\Widgets\Page_Head;

use Cnckaran_Core\Support\Attrs;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * سربرگ برگه؛ شکل دو تکه را page-head.js می‌بُرد.
 *
 *   .ck-pg[data-ck-pg]
 *     .ck-pg__plate > svg.ck-pg__passes | img.ck-pg__photo
 *     i.ck-pg__part > i · .ck-pg__key
 *     .ck-pg__say    .ck-pg__kicker · .ck-pg__title · .ck-pg__text · .ck-pg__acts > a.ck-pg__button
 *     nav.ck-pg__nav > ul > li > a.ck-pg__link[aria-current]
 */
final class Renderer {

	/** @param array{key:string,image:string,buttons:array,links:array} $parts */
	public static function render( Config $c, array $parts, string $here = '' ): string {
		$say = ( '' !== $c->kicker ? '<p class="ck-pg__kicker">' . esc_html( $c->kicker ) . '</p>' : '' )
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-pg__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->text ? '<p class="ck-pg__text">' . nl2br( esc_html( $c->text ) ) . '</p>' : '' );

		$acts = '';
		foreach ( $c->buttons as $key => $button ) {
			$acts .= self::link( 'ck-pg__button is-' . $key, $parts['buttons'][ $key ]['attrs'], $parts['buttons'][ $key ]['icon'], $button['text'] );
		}

		$nav = '';
		foreach ( $c->links as $i => $link ) {
			$attrs = $parts['links'][ $i ]['attrs'];
			if ( '' !== $here && self::path( $here ) === self::path( (string) ( $attrs['href'] ?? '' ) ) ) {
				$attrs['aria-current'] = 'page';
			}
			$nav .= '<li>' . self::link( 'ck-pg__link', $attrs, $parts['links'][ $i ]['icon'], $link['text'] ) . '</li>';
		}
		$alone = '' === $nav && '' === $parts['image'];

		return '<div class="ck-pg' . ( $alone ? ' is-alone' : '' ) . ( '' !== $parts['image'] ? ' has-photo' : '' ) . '" data-ck-pg>'
			. ( $alone ? '' : '<div class="ck-pg__plate">' . ( '' !== $parts['image'] ? $parts['image'] : '<svg class="ck-pg__passes" aria-hidden="true" focusable="false"></svg>' ) . '</div>' )
			. '<i class="ck-pg__part"><i></i></i>' . ( $alone ? '' : $parts['key'] )
			. '<div class="ck-pg__say">' . $say . ( '' !== $acts ? '<div class="ck-pg__acts">' . $acts . '</div>' : '' ) . '</div>'
			. ( '' !== $nav ? '<nav class="ck-pg__nav" aria-label="' . esc_attr( $c->nav_label ) . '"><ul>' . $nav . '</ul></nav>' : '' ) . '</div>';
	}

	private static function link( string $class, array $attrs, string $icon, string $text ): string {
		$tag = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'span';

		return '<' . $tag . ' class="' . $class . '"' . Attrs::html( $attrs ) . '>' . $icon . '<span>' . esc_html( $text ) . '</span></' . $tag . '>';
	}

	private static function path( string $url ): string {
		return trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	}
}
