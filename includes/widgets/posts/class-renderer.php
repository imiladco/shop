<?php
namespace Cnckaran_Core\Widgets\Posts;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * مطالب بلاگ: فهرستی کنار یک عکس؛ مطلبِ باز، قطعه‌ای آبی است که در عکسش جا افتاده.
 *
 *   .ck-po[data-ck-po]
 *     i.ck-po__part > i · svg.ck-po__lit · svg.ck-po__wave
 *     ul.ck-po__list > li.ck-po__item[data-min]
 *       a > .ck-po__shot > .ck-po__roll > img
 *           .ck-po__text( .ck-po__title · .ck-po__sum > span · small > span… ) · .ck-po__go
 *       .ck-po__sign (آیکون دسته، برای برچسب شناور)
 */
final class Renderer {

	/** @param array<int,array> $items خروجی Source::item به‌همراه sign (آیکون دسته) */
	public static function render( Config $c, array $items ): string {
		if ( ! $items ) {
			return '';
		}

		$list = '';
		foreach ( $items as $i => $item ) {
			$list .= self::item( $c, $item, 0 === $i );
		}

		return '<div class="ck-po" data-ck-po data-min-text="' . esc_attr( $c->minutes_text ) . '" style="--ck-po-n:' . count( $items ) . '">'
			. '<i class="ck-po__part" aria-hidden="true"><i></i></i>'
			. '<svg class="ck-po__lit" aria-hidden="true" focusable="false"><path pathLength="100"/></svg><svg class="ck-po__wave" aria-hidden="true" focusable="false"><path/><path/><path/><path/></svg>'
			. '<ul class="ck-po__list">' . $list . '</ul></div>';
	}

	private static function item( Config $c, array $item, bool $first ): string {
		$image = $item['image'] ? (string) wp_get_attachment_image( $item['image'], $c->image_size, false, [ 'class' => 'ck-po__img', 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 767px) 100vw, 736px' ] ) : '';
		$min   = Number_Formatter::to_persian( (string) $item['minutes'] );
		$small = ( $c->category && '' !== $item['category'] ? '<span>' . esc_html( $item['category'] ) . '</span>' : '' )
			. ( $c->minutes ? '<span>' . esc_html( trim( $min . ' ' . $c->minutes_text ) ) . '</span>' : '' );

		return '<li class="ck-po__item' . ( $first ? ' is-at is-still is-top' : '' ) . '" data-min="' . ( $c->minutes ? $item['minutes'] : '' ) . '" data-kind="' . esc_attr( $c->category ? $item['category'] : '' ) . '">'
			. '<a href="' . esc_url( $item['url'] ) . '"><span class="ck-po__shot"><span class="ck-po__roll">' . $image . '</span></span>'
			. '<div class="ck-po__text"><' . $c->title_tag . ' class="ck-po__title">' . esc_html( $item['title'] ) . '</' . $c->title_tag . '>'
			. ( $c->summary && '' !== $item['text'] ? '<div class="ck-po__sum"><span>' . esc_html( $item['text'] ) . '</span></div>' : '' )
			. ( '' !== $small ? '<small class="ck-po__meta">' . $small . '</small>' : '' )
			. '</div>' . Icons::wrap( Icons::design( 'chevron-left' ), 'ck-po__go' ) . '</a>'
			. '<span class="ck-po__sign" hidden>' . $item['sign'] . '</span></li>';
	}
}
