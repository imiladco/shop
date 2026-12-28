<?php
namespace Cnckaran_Core\Widgets\Blueprint;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-bp[data-ck-bp]
 *     .ck-bp__say > .ck-bp__kicker · .ck-bp__title · .ck-bp__text
 *     svg.ck-bp__sheet
 *     ul.ck-bp__points > li > .ck-bp__point · p
 */
final class Renderer {

	/** @param string $id شناسهٔ یکتا و امن */
	public static function render( Config $c, string $id, string $photo ): string {
		$tag    = $c->point_tag();
		$points = '';
		foreach ( $c->points as $point ) {
			$points .= '<li><' . $tag . ' class="ck-bp__point">' . esc_html( $point['title'] ) . '</' . $tag . '>' . ( '' !== $point['text'] ? '<p>' . esc_html( $point['text'] ) . '</p>' : '' ) . '</li>';
		}

		return '<div class="ck-bp" data-ck-bp><div class="ck-bp__say">'
			. ( '' !== $c->kicker ? '<p class="ck-bp__kicker">' . esc_html( $c->kicker ) . '</p>' : '' )
			. ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-bp__title">' . nl2br( esc_html( $c->title ) ) . '</' . $c->title_tag . '>' : '' )
			. ( '' !== $c->text ? '<p class="ck-bp__text">' . nl2br( esc_html( $c->text ) ) . '</p>' : '' )
			. '</div>' . Drawing::svg( $id, $photo ) . ( '' !== $points ? '<ul class="ck-bp__points">' . $points . '</ul>' : '' ) . '</div>';
	}
}
