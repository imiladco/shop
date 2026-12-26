<?php
namespace Cnckaran_Core\Widgets\Icon_Header;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Widgets\Header\Header_Renderer;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * مارکاپ سربرگ آیکون؛ کلاس‌ها همان سربرگ فیلتر است (.ck-sh) تا کنترل‌های
 * استایل مشترک بمانند.
 *
 *   .ck-sh.ck-sh--section  > .ck-sh__head > icon · title · divider · desc · link
 *   .ck-sh.ck-sh--headline > .ck-sh__head > icon · title( kicker + main ) · desc
 *   .ck-sh.ck-sh--box.ck-sh--{button|dial|dial-lg} > a.ck-sh__head > icon · .ck-sh__text( title · desc )
 */
final class Renderer {

	/**
	 * @param array{icon:string,link_icon:string} $icons
	 * @param array<string,string> $link_attrs لینک «مشاهدهٔ همه» یا لینک کل قاب
	 */
	public static function render( Config $c, array $icons, array $link_attrs ): string {
		if ( '' === $c->title && '' === $c->kicker && '' === $c->description && '' === $icons['icon'] ) {
			return '';
		}

		if ( $c->is_box() ) {
			return self::box( $c, $icons['icon'], $link_attrs );
		}

		$enter = $c->entrance ? ' data-ck-enter' : '';
		if ( Config::HEADLINE === $c->look ) {
			$title = '';
			if ( '' !== $c->kicker ) {
				$title .= '<span class="ck-sh__kicker">' . esc_html( $c->kicker ) . '</span> ';
			}
			if ( '' !== $c->title ) {
				$title .= '<span class="ck-sh__main">' . esc_html( $c->title ) . '</span>';
			}

			return '<div class="ck-sh ck-sh--headline"' . $enter . '><div class="ck-sh__head">' . $icons['icon']
				. ( '' !== $title ? '<' . $c->title_tag . ' class="ck-sh__title">' . $title . '</' . $c->title_tag . '>' : '' )
				. self::desc( $c ) . '</div></div>';
		}

		return '<div class="ck-sh ck-sh--section"' . $enter . '><div class="ck-sh__head">'
			. Header_Renderer::heading( $c, $icons['icon'] ) . Header_Renderer::link( $c, $icons['link_icon'], $link_attrs )
			. '</div></div>';
	}

	private static function box( Config $c, string $icon, array $attrs ): string {
		$tag  = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'div';
		$copy = 'a' === $tag && $c->copy_tel && 0 === stripos( $attrs['href'], 'tel:' );
		$text = '' !== $c->title ? '<' . $c->title_tag . ' class="ck-sh__title">' . self::number( $c->title ) . '</' . $c->title_tag . '>' : '';
		$text .= self::desc( $c );

		if ( 'a' === $tag && '' === $text && '' === ( $attrs['aria-label'] ?? '' ) ) {
			$attrs['aria-label'] = $attrs['href']; // دکمهٔ بی‌متن هم باید نام داشته باشد
		}

		return '<div class="ck-sh ck-sh--box ck-sh--' . $c->look . '">'
			. '<' . $tag . ' class="ck-sh__head"' . Attrs::html( $attrs ) . ( $copy ? ' data-ck-copy="' . esc_attr__( 'کپی شد', 'cnckaran-core' ) . '" title="' . esc_attr__( 'کپی شماره', 'cnckaran-core' ) . '"' : '' ) . '>'
			. $icon . ( '' !== $text ? '<div class="ck-sh__text">' . $text . '</div>' : '' )
			. '</' . $tag . '></div>';
	}

	/** شماره همیشه چپ‌به‌راست خوانده می‌شود، حتی وسط متن فارسی */
	private static function number( string $text ): string {
		return preg_match( '/^[\d۰-۹٠-٩\s+()\/-]+$/u', $text ) ? '<bdi dir="ltr">' . esc_html( $text ) . '</bdi>' : esc_html( $text );
	}

	private static function desc( Config $c ): string {
		return '' !== $c->description ? '<span class="ck-sh__desc">' . nl2br( esc_html( $c->description ) ) . '</span>' : '';
	}
}
