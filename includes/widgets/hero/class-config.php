<?php
namespace Cnckaran_Core\Widgets\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر هیرو. */
final class Config {

	/** زبانهٔ دم‌چلچله‌ای، صفحهٔ کامل آبی، هشت‌ضلعی لوگو، فلنج سوراخ‌دار */
	public const FORMS = [ 'dovetail', 'plate', 'octagon', 'flange' ];

	/** @var array<int,array{form:string,title:string,image:int,image_url:string,position:string}> محتوای هر اسلاید کانتینر هم‌شماره است */
	public $slides = [];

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

		$c->skeleton         = self::on( $s['skeleton'] ?? 'yes' );
		$c->skeleton_preview = self::on( $s['skeleton_preview'] ?? '' );

		return $c;
	}

	private static function slide( array $row ): array {
		$image = is_array( $row['image'] ?? null ) ? $row['image'] : [];
		$url   = (string) ( $image['url'] ?? '' );

		return [
			'form'      => in_array( $row['form'] ?? '', self::FORMS, true ) ? $row['form'] : 'dovetail',
			'title'     => self::text( $row['slide_title'] ?? '' ),
			'image'     => absint( $image['id'] ?? 0 ),
			'image_url' => false === strpos( $url, 'placeholder.png' ) ? $url : '',
			'position'  => self::percent( $row['focus_x'] ?? '' ) . ' ' . self::percent( $row['focus_y'] ?? '' ),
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
