<?php
namespace Cnckaran_Core\Widgets\Showcase;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Brand;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-sw[data-ck-sw]
 *     .ck-sw__say     .ck-sw__title · .ck-sw__text > p · .ck-sw__acts > a.ck-sw__button
 *     svg.ck-sw__mark .ck-sw-halo · .ck-sw-dial · .ck-sw-body (ضخامت) · .ck-sw-face (عکس، سایه‌روشن، برق) · .ck-sw-edge · .ck-sw-tool
 *     dl.ck-sw__facts > div > dt · dd > small
 */
final class Renderer {

	/** تعداد لایه‌هایی که ضخامت نشان را می‌سازند */
	private const DEPTH = 14;

	/**
	 * @param string $id شناسهٔ یکتا و امن
	 * @param array<string,array<string,string>> $links ویژگی‌های لینک دکمه‌ها
	 */
	public static function render( Config $c, string $id, string $photo, array $links ): string {
		$say = '' !== $c->title ? '<' . $c->title_tag . ' class="ck-sw__title">' . nl2br( esc_html( $c->title ) ) . '</' . $c->title_tag . '>' : '';
		if ( $c->text ) {
			$say .= '<div class="ck-sw__text"><p>' . implode( '</p><p>', array_map( 'esc_html', $c->text ) ) . '</p></div>';
		}
		$acts = '';
		foreach ( $c->buttons as $key => $button ) {
			$tag   = '' !== ( $links[ $key ]['href'] ?? '' ) ? 'a' : 'span';
			$acts .= '<' . $tag . ' class="ck-sw__button is-' . $key . '"' . Attrs::html( $links[ $key ] ?? [] ) . '><span>' . esc_html( $button['text'] ) . '</span>'
				. ( 'ghost' === $key ? Icons::wrap( Icons::design( 'chevron-left' ), 'ck-sw__arrow' ) : '' ) . '</' . $tag . '>';
		}
		$facts = '';
		foreach ( $c->facts as $fact ) {
			$facts .= '<div><dt>' . esc_html( $fact['label'] ) . '</dt><dd>' . esc_html( $fact['value'] ) . ( '' !== $fact['note'] ? '<small>' . esc_html( $fact['note'] ) . '</small>' : '' ) . '</dd></div>';
		}

		return '<div class="ck-sw' . ( $c->motion ? ' is-live' : '' ) . '" data-ck-sw><div class="ck-sw__say">' . $say . ( '' !== $acts ? '<div class="ck-sw__acts">' . $acts . '</div>' : '' ) . '</div>'
			. self::mark( $c, $id, $photo ) . ( '' !== $facts ? '<dl class="ck-sw__facts">' . $facts . '</dl>' : '' ) . '</div>';
	}

	private static function mark( Config $c, string $id, string $photo ): string {
		$use  = '<use href="#' . $id . '-m"';
		$body = '';
		for ( $i = self::DEPTH; $i > 0; $i-- ) {
			$body .= $use . ' style="--i:' . $i . '"/>';
		}
		// ابزار فقط دور بیرونی را می‌رود، نه سوراخ وسط
		$outer = substr( Brand::MARK, 0, (int) strpos( Brand::MARK, 'Z' ) + 1 );

		return '<svg class="ck-sw__mark" viewBox="-78 -78 426 426" aria-hidden="true" focusable="false"><defs><path id="' . $id . '-m" d="' . Brand::MARK . '"/>'
			. '<clipPath id="' . $id . '-c">' . $use . ' clip-rule="evenodd"/></clipPath>'
			. '<linearGradient id="' . $id . '-steel" x2="1" y2="1"><stop stop-color="#eef2fa"/><stop offset=".32" stop-color="#8d9bbb"/><stop offset=".5" stop-color="#d9e1f0"/><stop offset=".72" stop-color="#66759b"/><stop offset="1" stop-color="#a9b6d2"/></linearGradient>'
			. '<linearGradient id="' . $id . '-shade" x2=".8" y2="1"><stop stop-color="#fff" stop-opacity=".3"/><stop offset=".36" stop-color="#fff" stop-opacity="0"/><stop offset=".62" stop-color="#0b1c4d" stop-opacity=".04"/><stop offset="1" stop-color="#0b1c4d" stop-opacity=".62"/></linearGradient>'
			. '<linearGradient id="' . $id . '-edge" x2=".9" y2="1"><stop stop-color="#fff"/><stop offset=".45" stop-color="#fff" stop-opacity=".55"/><stop offset=".7" stop-color="#cfdcff" stop-opacity=".25"/><stop offset="1" stop-color="#8fb0ff" stop-opacity=".9"/></linearGradient>'
			. '<linearGradient id="' . $id . '-shine"><stop stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".75"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>'
			. '<radialGradient id="' . $id . '-spark"><stop stop-color="#fff"/><stop offset=".22" stop-color="#ffd98a"/><stop offset=".5" stop-color="#ffb21a" stop-opacity=".5"/><stop offset="1" stop-color="#ffb21a" stop-opacity="0"/></radialGradient></defs>'
			. '<g class="ck-sw-halo">' . $use . '/>' . $use . '/></g>'
			. ( $c->dial ? '<g class="ck-sw-dial"><circle class="ck-sw-ring" cx="135" cy="135" r="207"/><g class="ck-sw-turn"><circle class="ck-sw-ticks" cx="135" cy="135" r="200" pathLength="360"/><circle class="ck-sw-ticks is-long" cx="135" cy="135" r="196" pathLength="360"/><circle class="ck-sw-arc" cx="135" cy="135" r="207" pathLength="360"/></g><path class="ck-sw-axis" d="M-76 135H346M135 -76V346"/></g>' : '' )
			. '<g class="ck-sw-shadow">' . $use . '/></g><g class="ck-sw-body">' . $body . '</g>'
			. '<g clip-path="url(#' . $id . '-c)"><rect x="-10" y="-40" width="290" height="350" fill="url(#' . $id . '-steel)"/>'
			. ( '' !== $photo ? '<image class="ck-sw-photo" href="' . esc_url( $photo ) . '" x="-132" y="-64" width="524" height="400" preserveAspectRatio="xMidYMid slice"/>' : '' )
			. '<rect x="-10" y="-40" width="290" height="350" fill="url(#' . $id . '-shade)"/><g class="ck-sw-shine"><rect x="-130" y="-120" width="90" height="520" transform="rotate(24 -85 140)" fill="url(#' . $id . '-shine)"/></g>'
			. $use . ' class="ck-sw-edge" stroke="url(#' . $id . '-edge)"/></g>'
			. '<path class="ck-sw-tool" pathLength="1" d="' . $outer . '"/><g class="ck-sw-tip"><circle r="26" fill="url(#' . $id . '-spark)"/><path d="M6 -4L22 -13M8 1L27 3M5 6L17 18M-5 -7L-12 -20"/></g></svg>';
	}
}
