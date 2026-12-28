<?php
namespace Cnckaran_Core\Widgets\Hours;

use Cnckaran_Core\Site\Store;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  .ck-hr[data-ck-hr][data-hours] > .ck-hr__title · ul.ck-hr__days > li.is-off|.is-today > .ck-hr__day · .ck-hr__time · i  */
final class Renderer {

	/**
	 * @param array<int,array{on:bool,from:string,to:string}> $days از شنبه
	 * @param array<int,array{0:int,1:int}|null> $minutes Store::hours_minutes()
	 */
	public static function render( Config $c, array $days, array $minutes ): string {
		if ( ! array_filter( $minutes ) ) {
			return '';
		}
		$list = '';
		foreach ( array_values( Store::DAYS ) as $i => $name ) {
			$list .= '<li' . ( $minutes[ $i ] ? '' : ' class="is-off"' ) . '><b class="ck-hr__day"' . ( '' !== $c->today ? ' data-today="' . esc_attr( $c->today ) . '"' : '' ) . '>' . esc_html( $name ) . '</b><span class="ck-hr__time">'
				. esc_html( $minutes[ $i ] ? Store::hour( $days[ $i ]['from'] ) . ' تا ' . Store::hour( $days[ $i ]['to'] ) : $c->closed ) . '</span><i></i></li>';
		}

		return '<div class="ck-hr" data-ck-hr data-hours="' . esc_attr( (string) wp_json_encode( $minutes ) ) . '">' . ( '' !== $c->title ? '<' . $c->title_tag . ' class="ck-hr__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '' ) . '<ul class="ck-hr__days">' . $list . '</ul></div>';
	}
}
