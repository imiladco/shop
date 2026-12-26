<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر هیرو. */
final class Config {

	/** زبانهٔ دم‌چلچله‌ای، صفحهٔ کامل آبی، هشت‌ضلعی لوگو، فلنج سوراخ‌دار */
	public const FORMS = [ 'dovetail', 'plate', 'octagon', 'flange' ];

	/** @var array<int,array{form:string,line1:string,line2:string,heading:string,text:string,list:bool,image:int,image_url:string,position:string,buttons:array}> */
	public $slides = [];

	/** @var array<int,array{title:string,text:string,raw:array}> */
	public $list = [];

	/** @var string تگ عنوان اسلاید اول؛ بقیه h2 */
	public $title_tag = 'h1';

	/** @var string */
	public $image_size = 'full';

	/** @var bool */
	public $autoplay = true;

	/** @var int میلی‌ثانیه */
	public $delay = 7000;

	/** @var bool */
	public $pause_hover = true;

	/** @var bool */
	public $swipe = true;

	/** @var bool */
	public $parallax = true;

	/** @var bool */
	public $drift = true;

	/** @var bool */
	public $entrance = true;

	/** @var bool */
	public $leave = true;

	/** @var bool */
	public $lines = true;

	/** @var bool */
	public $arrows = true;

	/** @var bool */
	public $play_button = true;

	/** @var string */
	public $button_icon_type = Icons::DESIGN;

	/** @var array */
	public $button_icon = [];

	/** @var string */
	public $label = '';

	/** @var bool */
	public $skeleton = true;

	/** @var bool */
	public $skeleton_preview = false;

	public static function from_settings( array $s ): self {
		$c = new self();

		foreach ( (array) ( $s['slides'] ?? [] ) as $row ) {
			if ( is_array( $row ) ) {
				$c->slides[] = self::slide( $row );
			}
		}
		foreach ( (array) ( $s['list'] ?? [] ) as $row ) {
			$title = is_array( $row ) ? self::text( $row['list_title'] ?? '' ) : '';
			if ( '' !== $title ) {
				$c->list[] = [ 'title' => $title, 'text' => self::text( $row['list_text'] ?? '' ), 'raw' => $row ];
			}
		}

		$c->title_tag   = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h1';
		$c->image_size  = sanitize_key( (string) ( $s['image_size'] ?? '' ) ) ?: 'full';
		$c->autoplay    = self::on( $s['autoplay'] ?? 'yes' );
		$delay          = $s['autoplay_delay'] ?? 7;
		$delay          = is_array( $delay ) ? ( $delay['size'] ?? 7 ) : $delay;
		$c->delay       = (int) round( 1000 * min( 30, max( 2, is_numeric( $delay ) ? (float) $delay : 7 ) ) );
		$c->pause_hover = self::on( $s['pause_hover'] ?? 'yes' );
		$c->swipe       = self::on( $s['swipe'] ?? 'yes' );
		$c->parallax    = self::on( $s['parallax'] ?? 'yes' );
		$c->drift       = self::on( $s['drift'] ?? 'yes' );
		$c->entrance    = self::on( $s['entrance'] ?? 'yes' );
		$c->leave       = self::on( $s['leave'] ?? 'yes' );
		$c->lines       = self::on( $s['show_lines'] ?? 'yes' );
		$c->arrows      = self::on( $s['show_arrows'] ?? 'yes' );
		$c->play_button = self::on( $s['show_play'] ?? 'yes' );
		$c->label       = self::text( $s['aria_label'] ?? '' );

		$c->button_icon_type = Icons::type( $s['button_icon_type'] ?? '' );
		$c->button_icon      = is_array( $s['button_icon'] ?? null ) ? $s['button_icon'] : [];

		$c->skeleton         = self::on( $s['skeleton'] ?? 'yes' );
		$c->skeleton_preview = self::on( $s['skeleton_preview'] ?? '' );

		return $c;
	}

	private static function slide( array $row ): array {
		$image = is_array( $row['image'] ?? null ) ? $row['image'] : [];
		$url   = (string) ( $image['url'] ?? '' );

		$buttons = [];
		foreach ( [ 'primary', 'secondary' ] as $kind ) {
			$text = self::text( $row[ $kind . '_text' ] ?? '' );
			if ( '' !== $text ) {
				$buttons[ $kind ] = [ 'text' => $text, 'link' => is_array( $row[ $kind . '_link' ] ?? null ) ? $row[ $kind . '_link' ] : [] ];
			}
		}

		return [
			'form'      => in_array( $row['form'] ?? '', self::FORMS, true ) ? $row['form'] : 'dovetail',
			'line1'     => self::text( $row['line_1'] ?? '' ),
			'line2'     => self::text( $row['line_2'] ?? '' ),
			'heading'   => self::text( $row['heading'] ?? '' ),
			'text'      => self::text( $row['text'] ?? '' ),
			'list'      => self::on( $row['show_list'] ?? '' ),
			'image'     => absint( $image['id'] ?? 0 ),
			'image_url' => false === strpos( $url, 'placeholder.png' ) ? $url : '',
			'position'  => self::percent( $row['focus_x'] ?? '' ) . ' ' . self::percent( $row['focus_y'] ?? '' ),
			'buttons'   => $buttons,
		];
	}

	private static function percent( $value ): string {
		$value = is_array( $value ) ? ( $value['size'] ?? '' ) : $value;

		return ( is_numeric( $value ) ? min( 100, max( 0, (float) $value ) ) : 50 ) . '%';
	}

	private static function on( $value ): bool {
		return 'yes' === $value;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
