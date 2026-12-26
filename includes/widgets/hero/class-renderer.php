<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * مارکاپ هیرو. content_template() در Hero همین اسکلت را در ویرایشگر می‌سازد.
 *
 *   .ck-he[data-ck-he]                    ظرف؛ همهٔ اندازه‌ها از عرض همین می‌آید
 *     .ck-he__stage[data-form]
 *       .ck-he__pic > img… · .ck-he__veil · .ck-he__trim
 *       .ck-he__seat > i                  قطعهٔ آبی؛ شکلش را hero.js با clip-path می‌بُرد
 *       .ck-he__slides > .ck-he__slide…   جای کانتینر هر اسلاید
 *       .ck-he__pager
 *     .ck-he__probe                       تنظیم‌های عددی استایل را به اسکریپت می‌رساند
 *
 * پیش از اسکریپت، CSS همان قطعهٔ اسلاید اول را با polygon می‌سازد.
 */
final class Renderer {

	/**
	 * @param array<int,string> $images   HTML تصویر هر اسلاید یا ''
	 * @param array<int,string> $contents HTML کانتینر هر اسلاید
	 */
	public static function render( Config $c, array $images, array $contents, string $id, bool $edit = false ): string {
		if ( ! $c->slides ) {
			return '';
		}

		$total  = count( $c->slides );
		$pics   = '';
		$shown  = [];
		$last   = null;
		$slides = '';
		$pics_n = 0;

		foreach ( $c->slides as $i => $slide ) {
			if ( '' !== $images[ $i ] ) {
				$pics .= $images[ $i ];
				$last  = $pics_n++;
			}
			$shown[] = $last; // اسلاید بی‌تصویر، تصویر قبلی را نگه می‌دارد

			/* translators: 1: slide number, 2: total slides */
			$name    = sprintf( __( '%1$d از %2$d', 'cnckaran-core' ), $i + 1, $total );
			$slides .= '<div class="ck-he__slide' . ( 0 === $i ? ' is-on' : '' ) . '" role="group" aria-roledescription="' . esc_attr__( 'اسلاید', 'cnckaran-core' ) . '" aria-label="' . esc_attr( $name ) . '" data-form="' . $slide['form'] . '">' . $contents[ $i ] . '</div>';
		}

		$data  = [
			'autoplay' => $c->autoplay && ! $edit && $total > 1,
			'swipe'    => $c->swipe,
			'parallax' => $c->parallax,
			'forms'    => array_column( $c->slides, 'form' ),
			'images'   => $shown,
		];
		$class = 'ck-he' . ( $total > 1 ? ' ck-he--paged' : '' ) . ( $c->drift ? ' ck-he--drift' : '' ) . ( $c->entrance && ! $edit ? ' ck-he--enter' : '' ) . ( $c->leave && ! $edit ? ' ck-he--leave' : '' )
			. ( $c->pause_hover ? ' ck-he--hover-pause' : '' ) . ( $c->skeleton ? ' ck-he--sk' : '' ) . ( $edit && $c->skeleton_preview ? ' is-sk-preview' : '' );

		return '<section class="' . $class . '" aria-roledescription="' . esc_attr__( 'اسلایدر', 'cnckaran-core' ) . '" aria-label="' . esc_attr( '' !== $c->label ? $c->label : __( 'معرفی', 'cnckaran-core' ) ) . '"'
			. ' style="--ck-he-delay:' . $c->delay . 'ms" data-ck-he="' . esc_attr( (string) wp_json_encode( $data ) ) . '">'
			. '<div class="ck-he__stage" data-form="' . $c->slides[0]['form'] . '">'
			. '<div class="ck-he__pic">' . $pics . self::cover() . '</div>'
			. '<div class="ck-he__seat"><i></i></div>'
			. '<div class="ck-he__slides" id="' . esc_attr( $id ) . '" aria-live="off">' . $slides . '</div>'
			. ( $total > 1 ? self::pager( $c, $id ) : '' )
			. '</div>' . self::probe() . '</section>';
	}

	public static function cover(): string {
		return '<div class="ck-he__veil"></div><div class="ck-he__trim"><i></i><i></i></div>';
	}

	public static function probe(): string {
		return '<span class="ck-he__probe" aria-hidden="true"><span></span></span>';
	}

	private static function pager( Config $c, string $id ): string {
		$lines = '';
		foreach ( $c->slides as $i => $slide ) {
			/* translators: %d: slide number */
			$name   = '' !== $slide['title'] ? $slide['title'] : sprintf( __( 'اسلاید %d', 'cnckaran-core' ), $i + 1 );
			$lines .= '<button type="button" class="ck-he__dot" data-to="' . $i . '" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr( $name ) . '"' . ( 0 === $i ? ' aria-current="true"' : '' ) . '><i></i></button>';
		}

		$controls = ( $c->arrows ? self::arrows() : '' ) . ( $c->autoplay && $c->play_button ? self::play() : '' );

		return '<div class="ck-he__pager">' . ( $c->lines ? $lines : '' ) . ( '' !== $controls ? '<div class="ck-he__ctls">' . $controls . '</div>' : '' ) . '<span class="ck-he__clock" aria-hidden="true"></span></div>';
	}

	public static function arrows(): string {
		return self::button( 'data-turn="-1"', __( 'اسلاید قبلی', 'cnckaran-core' ), self::icon( 'chevron-right' ) )
			. self::button( 'data-turn="1"', __( 'اسلاید بعدی', 'cnckaran-core' ), self::icon( 'chevron-left' ) );
	}

	public static function play(): string {
		return self::button( 'data-play data-stop="' . esc_attr__( 'توقف نمایش خودکار', 'cnckaran-core' ) . '" data-start="' . esc_attr__( 'پخش خودکار', 'cnckaran-core' ) . '"', __( 'توقف نمایش خودکار', 'cnckaran-core' ), self::icon( 'pause', 'is-stop' ) . self::icon( 'play', 'is-start' ) );
	}

	private static function button( string $attr, string $label, string $icon ): string {
		return '<button type="button" class="ck-he__ctl" ' . $attr . ' aria-label="' . esc_attr( $label ) . '">' . $icon . '</button>';
	}

	private static function icon( string $name, string $class = '' ): string {
		return Icons::wrap( Icons::design( $name ), trim( 'ck-he__ctl-icon ' . $class ) );
	}
}
