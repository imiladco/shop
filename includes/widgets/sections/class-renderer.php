<?php
namespace Cnckaran_Core\Widgets\Sections;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پرسش‌ها و بندها.
 *
 *   .ck-qa[data-ck-qa]                     پرسش‌ها؛ بدون اسکریپت هم باز و بسته می‌شوند
 *     .ck-qa__head > .ck-qa__heading · p · a.ck-qa__more
 *     nav.ck-qa__topics > i · a            فقط وقتی بیش از یک گروه هست
 *     .ck-qa__list > section.ck-qa__group > .ck-qa__heading · details.ck-qa__item > summary( .ck-qa__title · .ck-qa__sign ) · .ck-qa__text
 *   .ck-qa.is-doc                          سند
 *     nav.ck-qa__index > ol > li > a
 *     .ck-qa__list > section.ck-qa__item > .ck-qa__title( .ck-qa__no · span · a.ck-qa__link ) · .ck-qa__text
 */
final class Renderer {

	/** @param array<string,string> $more ویژگی‌های لینک سربرگ */
	public static function render( Config $c, string $id, array $more = [] ): string {
		if ( ! $c->items ) {
			return '';
		}

		return $c->doc ? self::doc( $c, $id ) : self::questions( $c, $id, $more );
	}

	private static function questions( Config $c, string $id, array $more ): string {
		$groups = $c->groups();
		$tag    = $groups || '' !== $c->head ? [ 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' ][ $c->title_tag ] ?? 'div' : $c->title_tag;
		$rows   = $data = [];
		foreach ( $c->items as $i => $item ) {
			$text       = self::text( $item['text'] );
			$rows[ $i ] = '<details class="ck-qa__item"' . ( $groups ? '' : ' name="' . esc_attr( $id ) . '"' ) . ' id="' . esc_attr( self::anchor( $item, $id, $i ) ) . '"' . ( 0 === $i && $c->first_open ? ' open' : '' ) . '>'
				. '<summary><' . $tag . ' class="ck-qa__title">' . esc_html( $item['title'] ) . '</' . $tag . '><span class="ck-qa__sign" aria-hidden="true"></span></summary>'
				. '<div class="ck-qa__text">' . $text . '</div></details>';
			$data[]     = [ '@type' => 'Question', 'name' => $item['title'], 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $text ] ];
		}

		$aside = $list = '';
		$n     = 0;
		foreach ( $groups as $group => $items ) {
			$at    = $id . '-g' . ( ++$n );
			$group = (string) $group;
			$icon  = '' !== $c->items[ $items[0] ]['icon'] ? Icons::wrap( Icons::design( $c->items[ $items[0] ]['icon'] ), 'ck-qa__icon' ) : '';
			$list .= '<section class="ck-qa__group" id="' . esc_attr( $at ) . '">' . ( '' !== $group ? '<' . $c->title_tag . ' class="ck-qa__heading">' . esc_html( $group ) . '</' . $c->title_tag . '>' : '' )
				. implode( '', array_intersect_key( $rows, array_flip( $items ) ) ) . '</section>';
			if ( '' !== $group ) {
				$aside .= '<a href="#' . esc_attr( $at ) . '">' . $icon . '<span>' . esc_html( $group ) . '</span><small>' . Number_Formatter::to_persian( (string) count( $items ) ) . '</small></a>';
			}
		}
		if ( '' !== $aside ) {
			$aside = '<nav class="ck-qa__topics" aria-label="' . esc_attr__( 'موضوع پرسش‌ها', 'cnckaran-core' ) . '"><i></i>' . $aside . '</nav>';
		} elseif ( '' !== $c->head ) {
			$link  = '' !== ( $more['href'] ?? '' ) ? 'a' : 'span';
			$aside = '<div class="ck-qa__head"><' . $c->title_tag . ' class="ck-qa__heading">' . esc_html( $c->head ) . '</' . $c->title_tag . '>' . ( '' !== $c->head_text ? '<p>' . esc_html( $c->head_text ) . '</p>' : '' )
				. ( '' !== $c->more ? '<' . $link . ' class="ck-qa__more"' . Attrs::html( $more ) . '><span>' . esc_html( $c->more ) . '</span>' . Icons::wrap( Icons::design( 'chevron-left' ), 'ck-qa__arrow' ) . '</' . $link . '>' : '' ) . '</div>';
		}

		return '<div class="ck-qa' . ( '' !== $aside ? ' has-aside' : '' ) . '" data-ck-qa>' . $aside . '<div class="ck-qa__list">' . ( '' !== $list ? $list : implode( '', $rows ) ) . '</div>'
			. ( $c->schema ? '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $data ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' : '' ) . '</div>';
	}

	private static function doc( Config $c, string $id ): string {
		$index = $list = '';
		foreach ( $c->items as $i => $item ) {
			$at     = esc_attr( self::anchor( $item, $id, $i ) );
			$no     = '<b class="ck-qa__no">' . Number_Formatter::to_persian( (string) ( $i + 1 ) ) . '</b>';
			$index .= '<li><a href="#' . $at . '">' . $no . '<span>' . esc_html( $item['title'] ) . '</span></a></li>';
			$list  .= '<section class="ck-qa__item" id="' . $at . '"><' . $c->title_tag . ' class="ck-qa__title">' . $no . '<span>' . esc_html( $item['title'] ) . '</span>'
				. '<a class="ck-qa__link" href="#' . $at . '" data-ck-copy data-ck-said="' . esc_attr__( 'لینک این بند کپی شد', 'cnckaran-core' ) . '" aria-label="' . esc_attr__( 'کپی لینک این بند', 'cnckaran-core' ) . '">' . Icons::wrap( Icons::design( 'link' ), 'ck-qa__icon' ) . '</a></' . $c->title_tag . '>'
				. '<div class="ck-qa__text">' . self::text( $item['text'] ) . ( $item['memory'] ? self::memory() : '' ) . '</div></section>';
		}

		return '<div class="ck-qa is-doc" data-ck-qa><nav class="ck-qa__index" aria-label="' . esc_attr__( 'بندهای این برگه', 'cnckaran-core' ) . '"><ol>' . $index . '</ol></nav><div class="ck-qa__list">' . $list . '</div></div>';
	}

	/** آنچه افزونه در مرورگر همین بازدیدکننده نگه داشته؛ sections.js می‌شمارد و پاک می‌کند */
	private static function memory(): string {
		$row = static function ( string $label, string $store, string $key ): string {
			return '<li><span>' . esc_html( $label ) . '</span> <b data-store="' . $store . '" data-key="' . $key . '"></b></li>';
		};

		return '<div class="ck-qa__memory" hidden><div><b>' . esc_html__( 'در مرورگر شما، همین حالا', 'cnckaran-core' ) . '</b><ul>' . $row( __( 'جستجوهای آخر', 'cnckaran-core' ), 'localStorage', 'ck-search' ) . $row( __( 'قطعه‌های فهرست استعلام', 'cnckaran-core' ), 'sessionStorage', 'ck-quote' ) . '</ul></div>'
			. '<button type="button">' . Icons::wrap( Icons::design( 'trash' ), 'ck-qa__icon' ) . '<span></span></button></div>';
	}

	private static function anchor( array $item, string $id, int $i ): string {
		return '' !== $item['anchor'] ? $item['anchor'] : $id . '-' . ( $i + 1 );
	}

	private static function text( string $html ): string {
		return wp_kses_post( wpautop( $html ) );
	}
}
