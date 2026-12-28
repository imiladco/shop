<?php
namespace Cnckaran_Core\Widgets\Sections;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پرسش‌ها و بندها.
 *
 *   .ck-qa[data-ck-qa]                     پرسش‌ها؛ بدون اسکریپت هم باز و بسته می‌شوند
 *     i.ck-qa__strip · i.ck-qa__bed · .ck-qa__tabs > button[data-group]
 *     .ck-qa__list > details.ck-qa__item[data-group] > summary( .ck-qa__title · .ck-qa__sign ) · .ck-qa__text
 *   .ck-qa.is-doc                          سند
 *     nav.ck-qa__index > b · ol > li > a · small
 *     .ck-qa__list > section.ck-qa__item > .ck-qa__no · .ck-qa__title · .ck-qa__text
 */
final class Renderer {

	public static function render( Config $c, string $id ): string {
		if ( ! $c->items ) {
			return '';
		}

		return $c->doc ? self::doc( $c, $id ) : self::questions( $c, $id );
	}

	private static function questions( Config $c, string $id ): string {
		$groups = $c->groups();
		$tabs   = '';
		if ( count( $groups ) > 1 ) {
			foreach ( [ '' => count( $c->items ) ] + $groups as $group => $n ) {
				$tabs .= '<button type="button" data-group="' . esc_attr( (string) $group ) . '" aria-pressed="' . ( '' === $group ? 'true' : 'false' ) . '">'
					. esc_html( '' === $group ? $c->all_tab : (string) $group ) . '<small>' . Number_Formatter::to_persian( (string) $n ) . '</small></button>';
			}
			$tabs = '<div class="ck-qa__tabs" role="group" aria-label="' . esc_attr__( 'موضوع پرسش‌ها', 'cnckaran-core' ) . '">' . $tabs . '</div>';
		}

		$list = $data = [];
		foreach ( $c->items as $i => $item ) {
			$text   = self::text( $item['text'] );
			$list[] = '<details class="ck-qa__item" name="' . esc_attr( $id ) . '" id="' . esc_attr( $id . '-' . ( $i + 1 ) ) . '" data-group="' . esc_attr( $item['group'] ) . '"' . ( 0 === $i && $c->first_open ? ' open' : '' ) . '>'
				. '<summary><' . $c->title_tag . ' class="ck-qa__title">' . esc_html( $item['title'] ) . '</' . $c->title_tag . '><span class="ck-qa__sign" aria-hidden="true"></span></summary>'
				. '<div class="ck-qa__text">' . $text . '</div></details>';
			$data[] = [ '@type' => 'Question', 'name' => $item['title'], 'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $text ] ];
		}

		return '<div class="ck-qa' . ( '' !== $tabs ? ' has-tabs' : '' ) . '" data-ck-qa>' . ( '' !== $tabs ? '<i class="ck-qa__strip"></i>' : '' ) . '<i class="ck-qa__bed"></i>'
			. $tabs . '<div class="ck-qa__list">' . implode( '', $list ) . '</div>'
			. ( $c->schema ? '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $data ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' : '' ) . '</div>';
	}

	private static function doc( Config $c, string $id ): string {
		$index = $list = '';
		foreach ( $c->items as $i => $item ) {
			$at     = $id . '-' . ( $i + 1 );
			$no     = '<span class="ck-qa__no" aria-hidden="true">' . Number_Formatter::to_persian( (string) ( $i + 1 ) ) . '</span>';
			$index .= '<li><a href="#' . esc_attr( $at ) . '">' . $no . '<span>' . esc_html( $item['title'] ) . '</span></a></li>';
			$list  .= '<section class="ck-qa__item" id="' . esc_attr( $at ) . '">' . $no . '<' . $c->title_tag . ' class="ck-qa__title">' . esc_html( $item['title'] ) . '</' . $c->title_tag . '>'
				. '<div class="ck-qa__text">' . self::text( $item['text'] ) . '</div></section>';
		}

		return '<div class="ck-qa is-doc" data-ck-qa><i class="ck-qa__bed"></i>'
			. '<nav class="ck-qa__index" aria-label="' . esc_attr( '' !== $c->index_title ? $c->index_title : __( 'فهرست', 'cnckaran-core' ) ) . '">'
			. ( '' !== $c->index_title ? '<b>' . esc_html( $c->index_title ) . '</b>' : '' ) . '<ol>' . $index . '</ol>'
			. ( '' !== $c->stamp ? '<small>' . Icons::wrap( Icons::design( 'clock' ), 'ck-qa__clock' ) . esc_html( $c->stamp ) . '</small>' : '' ) . '</nav>'
			. '<div class="ck-qa__list">' . $list . '</div></div>';
	}

	private static function text( string $html ): string {
		return wp_kses_post( wpautop( $html ) );
	}
}
