<?php
namespace Cnckaran_Core\Widgets\Intro;

use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-in[data-ck-in].is-(door|question|square|lock)
 *     .ck-in__say     .ck-in__now[data-hours] · .ck-in__title · .ck-in__text
 *       contact       a.ck-in__big · .ck-in__note · .ck-in__cells > a · .ck-in__chat > .ck-in__text · ul > li > a
 *       search        form.ck-in__find > input · a.ck-in__ask  · .ck-in__told
 *       doc           button.ck-in__button[data-ck-print] · .ck-in__stamp
 *       .ck-in__acts > a.ck-in__button
 *     svg.ck-in__sheet
 */
final class Renderer {

	/**
	 * @param string $id شناسهٔ یکتا و امن
	 * @param array<string,array<string,string>> $links ویژگی‌های لینک دکمه‌ها
	 * @param array{phones:array,chats:array,hours:array} $site از تنظیمات سایت
	 */
	public static function render( Config $c, string $id, array $links, array $site ): string {
		$title = '' !== $c->title ? '<' . $c->title_tag . ' class="ck-in__title">' . esc_html( $c->title ) . '</' . $c->title_tag . '>' : '';
		$text  = '' !== $c->text ? '<p class="ck-in__text">' . nl2br( esc_html( $c->text ) ) . '</p>' : '';
		$acts  = '';
		if ( 'doc' === $c->kind ) {
			$acts .= '' !== $c->print ? '<button type="button" class="ck-in__button is-line" data-ck-print>' . Icons::wrap( Icons::design( 'print' ), 'ck-in__icon' ) . '<span>' . esc_html( $c->print ) . '</span></button>' : '';
			$acts .= '' !== $c->stamp ? '<span class="ck-in__stamp">' . esc_html( $c->stamp ) . '</span>' : '';
		}
		foreach ( $c->buttons as $key => $button ) {
			$tag   = '' !== ( $links[ $key ]['href'] ?? '' ) ? 'a' : 'span';
			$acts .= '<' . $tag . ' class="ck-in__button is-' . ( 'ghost' === $key ? 'line' : $key ) . '"' . Attrs::html( $links[ $key ] ?? [] ) . '><span>' . esc_html( $button['text'] ) . '</span></' . $tag . '>';
		}
		$acts = '' !== $acts ? '<div class="ck-in__acts">' . $acts . '</div>' : '';

		if ( 'contact' === $c->kind ) {
			$say = ( $c->status && $site['hours'] ? '<p class="ck-in__now" data-hours="' . esc_attr( (string) wp_json_encode( $site['hours'] ) ) . '" hidden><i></i><span></span></p>' : '' )
				. $title . self::phones( $c, $site['phones'] ) . self::chats( $text, $site['chats'] );
		} else {
			$say = $title . $text . ( 'search' === $c->kind ? self::search( $c, $id ) : '' );
		}

		return '<div class="ck-in is-' . $c->object . ( 'none' !== $c->kind ? ' is-' . $c->kind : '' ) . '" data-ck-in><div class="ck-in__say">' . $say . $acts . '</div>' . Drawing::svg( $c->object, $id ) . '</div>';
	}

	private static function phones( Config $c, array $rows ): string {
		$link = static function ( array $row, string $class, string $icon ): string {
			return '<a class="' . $class . '" href="' . esc_url( Store::url( $row ) ) . '" data-ck-copy="' . esc_attr( $row['number'] ) . '" data-ck-said="' . esc_attr__( 'شماره کپی شد', 'cnckaran-core' ) . '">' . $icon . '<bdi dir="ltr">' . esc_html( Store::display( $row['number'] ) ) . '</bdi></a>';
		};
		$cells = '';
		foreach ( array_slice( $rows, 1 ) as $row ) {
			$cells .= $link( $row, 'ck-in__cell', Icons::wrap( Icons::design( preg_match( '/^9/', Store::bare( $row['number'] ) ) ? 'mobile' : 'phone' ), 'ck-in__icon' ) );
		}

		return $rows ? $link( $rows[0], 'ck-in__big', '' ) . ( '' !== $c->phone_note ? '<p class="ck-in__note">' . esc_html( $c->phone_note ) . '</p>' : '' ) . ( '' !== $cells ? '<div class="ck-in__cells">' . $cells . '</div>' : '' ) : '';
	}

	private static function chats( string $text, array $rows ): string {
		$list = '';
		foreach ( $rows as $row ) {
			$list .= '<li><a href="' . esc_url( Store::url( $row, Store::message( 'chat' ) ) ) . '" target="_blank" rel="noopener">' . Icons::wrap( Icons::design( $row['network'] ), 'ck-in__icon' ) . '<span>' . esc_html( Store::label( $row ) ) . '</span></a></li>';
		}

		return '' !== $text . $list ? '<div class="ck-in__chat">' . $text . ( '' !== $list ? '<ul>' . $list . '</ul>' : '' ) . '</div>' : '';
	}

	private static function search( Config $c, string $id ): string {
		$chat = Store::chat_url();

		return '<form class="ck-in__find" role="search"><label class="screen-reader-text" for="' . $id . '-q">' . esc_html( $c->placeholder ) . '</label>'
			. Icons::wrap( Icons::design( 'search' ), 'ck-in__icon' ) . '<input type="search" id="' . $id . '-q" placeholder="' . esc_attr( $c->placeholder ) . '" autocomplete="off">'
			. ( '' !== $chat && '' !== $c->ask ? '<a class="ck-in__button is-primary ck-in__ask" href="' . esc_url( $chat ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $c->ask . '، ' . __( 'در واتساپ', 'cnckaran-core' ) ) . '">' . Icons::wrap( Icons::design( 'whatsapp' ), 'ck-in__icon' ) . '<span>' . esc_html( $c->ask ) . '</span></a>' : '' )
			. '</form><p class="ck-in__told" role="status"></p>';
	}
}
