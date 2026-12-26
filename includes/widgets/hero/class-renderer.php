<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * مارکاپ هیرو.
 *
 *   .ck-he[data-ck-he]                    ظرف؛ همهٔ اندازه‌ها از عرض همین می‌آید
 *     .ck-he__stage[data-form]
 *       .ck-he__pic > img… · .ck-he__veil · .ck-he__trim
 *       .ck-he__seat > i                  قطعهٔ آبی؛ شکلش را hero.js با clip-path می‌بُرد
 *       .ck-he__slide… > عنوان · .ck-he__list
 *       .ck-he__dock > .ck-he__say… · .ck-he__pager
 *     .ck-he__probe                       تنظیم‌های عددی استایل را به اسکریپت می‌رساند
 *
 * پیش از اسکریپت، CSS همان قطعهٔ اسلاید اول را با polygon می‌سازد.
 */
final class Renderer {

	/**
	 * @param array<int,string> $images HTML تصویر هر اسلاید یا ''
	 * @param array<int,array<string,array<string,string>>> $links ویژگی‌های لینک دکمه‌ها
	 * @param array<int,array{icon:string,attrs:array<string,string>}> $list هم‌شمارهٔ فهرست
	 */
	public static function render( Config $c, array $images, array $links, array $list, string $button_icon, string $id, bool $edit = false ): string {
		if ( ! $c->slides ) {
			return '';
		}

		$total  = count( $c->slides );
		$pics   = '';
		$shown  = [];
		$last   = null;
		$slides = '';
		$says   = '';
		$pics_n = 0;

		foreach ( $c->slides as $i => $slide ) {
			if ( '' !== $images[ $i ] ) {
				$pics .= $images[ $i ];
				$last  = $pics_n++;
			}
			$shown[] = $last; // اسلاید بی‌تصویر، تصویر قبلی را نگه می‌دارد

			/* translators: 1: slide number, 2: total slides */
			$name    = sprintf( __( '%1$d از %2$d', 'cnckaran-core' ), $i + 1, $total );
			$on      = 0 === $i ? ' is-on' : '';
			$slides .= '<div class="ck-he__slide' . $on . '" role="group" aria-roledescription="' . esc_attr__( 'اسلاید', 'cnckaran-core' ) . '" aria-label="' . esc_attr( $name ) . '" data-form="' . $slide['form'] . '">'
				. self::title( $slide, 0 === $i ? $c->title_tag : ( 'h1' === $c->title_tag ? 'h2' : $c->title_tag ) )
				. ( $slide['list'] ? self::items( $c, $list ) : '' ) . '</div>';
			$says   .= '<div class="ck-he__say' . $on . '">' . self::say( $slide, $links[ $i ], $button_icon ) . '</div>';
		}

		$data  = [
			'autoplay' => $c->autoplay && ! $edit && $total > 1,
			'swipe'    => $c->swipe,
			'parallax' => $c->parallax,
			'forms'    => array_column( $c->slides, 'form' ),
			'images'   => $shown,
		];
		$class = 'ck-he' . ( $c->drift ? ' ck-he--drift' : '' ) . ( $c->entrance && ! $edit ? ' ck-he--enter' : '' ) . ( $c->leave && ! $edit ? ' ck-he--leave' : '' )
			. ( $c->pause_hover ? ' ck-he--hover-pause' : '' ) . ( $c->skeleton ? ' ck-he--sk' : '' ) . ( $edit && $c->skeleton_preview ? ' is-sk-preview' : '' );

		return '<section class="' . $class . '" aria-roledescription="' . esc_attr__( 'اسلایدر', 'cnckaran-core' ) . '" aria-label="' . esc_attr( '' !== $c->label ? $c->label : __( 'معرفی', 'cnckaran-core' ) ) . '"'
			. ' style="--ck-he-delay:' . $c->delay . 'ms" data-ck-he="' . esc_attr( (string) wp_json_encode( $data ) ) . '">'
			. '<div class="ck-he__stage" data-form="' . $c->slides[0]['form'] . '">'
			. '<div class="ck-he__pic">' . $pics . '<div class="ck-he__veil"></div><div class="ck-he__trim"><i></i><i></i></div></div>'
			. '<div class="ck-he__seat"><i></i></div>'
			. $slides
			. '<div class="ck-he__dock" id="' . esc_attr( $id ) . '" aria-live="off">' . $says . ( $total > 1 ? self::pager( $c, $id ) : '' ) . '</div>'
			. '</div><span class="ck-he__probe" aria-hidden="true"><span></span></span></section>';
	}

	private static function title( array $slide, string $tag ): string {
		$lines = array_filter( [ $slide['line1'], $slide['line2'] ], 'strlen' );
		if ( ! $lines ) {
			return '';
		}

		$html = '';
		foreach ( $lines as $line ) {
			$html .= ( '' !== $html ? ' ' : '' ) . '<span class="ck-he__line"><span>' . esc_html( $line ) . '</span></span>';
		}

		return '<' . $tag . ' class="ck-he__title' . ( 1 === count( $lines ) ? ' is-single' : '' ) . '">' . $html . '</' . $tag . '>';
	}

	private static function say( array $slide, array $links, string $icon ): string {
		$html = '' !== $slide['heading'] ? '<b class="ck-he__heading">' . esc_html( $slide['heading'] ) . '</b>' : '';
		$html .= '' !== $slide['text'] ? '<p class="ck-he__text">' . esc_html( $slide['text'] ) . '</p>' : '';
		$html = '' !== $html ? '<div>' . $html . '</div>' : '';

		$buttons = '';
		foreach ( $slide['buttons'] as $kind => $button ) {
			$attrs    = $links[ $kind ] ?? [];
			$tag      = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'span';
			$buttons .= '<' . $tag . ' class="ck-he__button ck-he__button--' . $kind . '"' . Attrs::html( $attrs ) . '><span>' . esc_html( $button['text'] ) . '</span>' . ( 'primary' === $kind ? $icon : '' ) . '</' . $tag . '>';
		}

		return $html . ( '' !== $buttons ? '<div class="ck-he__buttons">' . $buttons . '</div>' : '' );
	}

	private static function items( Config $c, array $parts ): string {
		$html = '';
		foreach ( $c->list as $i => $item ) {
			$attrs = $parts[ $i ]['attrs'];
			$tag   = '' !== ( $attrs['href'] ?? '' ) ? 'a' : 'div';
			$html .= '<li style="--i:' . $i . '"><' . $tag . ' class="ck-he__way"' . Attrs::html( $attrs ) . '>' . $parts[ $i ]['icon']
				. '<div><b class="ck-he__way-title">' . esc_html( $item['title'] ) . '</b>' . ( '' !== $item['text'] ? '<small class="ck-he__way-text">' . esc_html( $item['text'] ) . '</small>' : '' ) . '</div>'
				. ( 'a' === $tag ? Icons::wrap( Icons::design( 'chevron-left' ), 'ck-he__way-arrow' ) : '' ) . '</' . $tag . '></li>';
		}

		return '' !== $html ? '<ul class="ck-he__list">' . $html . '</ul>' : '';
	}

	private static function pager( Config $c, string $id ): string {
		$lines = '';
		foreach ( $c->slides as $i => $slide ) {
			$name = trim( $slide['line1'] . ' ' . $slide['line2'] );
			/* translators: %d: slide number */
			$name   = '' !== $name ? $name : sprintf( __( 'اسلاید %d', 'cnckaran-core' ), $i + 1 );
			$lines .= '<button type="button" class="ck-he__dot" data-to="' . $i . '" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $name ) . '"' . ( 0 === $i ? ' aria-current="true"' : '' ) . '><i></i></button>';
		}

		$button = static function ( string $attr, string $label, string $icon ): string {
			return '<button type="button" class="ck-he__ctl" ' . $attr . ' aria-label="' . esc_attr( $label ) . '">' . $icon . '</button>';
		};
		$icon = static function ( string $name, string $class = '' ): string {
			return Icons::wrap( Icons::design( $name ), trim( 'ck-he__ctl-icon ' . $class ) );
		};

		$controls = $c->arrows
			? $button( 'data-turn="-1"', __( 'اسلاید قبلی', 'cnckaran-core' ), $icon( 'chevron-right' ) ) . $button( 'data-turn="1"', __( 'اسلاید بعدی', 'cnckaran-core' ), $icon( 'chevron-left' ) )
			: '';
		if ( $c->autoplay && $c->play_button ) {
			$controls .= $button( 'data-play data-stop="' . esc_attr__( 'توقف نمایش خودکار', 'cnckaran-core' ) . '" data-start="' . esc_attr__( 'پخش خودکار', 'cnckaran-core' ) . '"', __( 'توقف نمایش خودکار', 'cnckaran-core' ), $icon( 'pause', 'is-stop' ) . $icon( 'play', 'is-start' ) );
		}

		return '<div class="ck-he__pager">' . ( $c->lines ? $lines : '' ) . ( '' !== $controls ? '<div class="ck-he__ctls">' . $controls . '</div>' : '' ) . '<span class="ck-he__clock" aria-hidden="true"></span></div>';
	}
}
