<?php
namespace Cnckaran_Core\Widgets\Button;

use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر دکمه. */
final class Config {

	/** سفید روی زمینهٔ تیره (دکمهٔ اصلی هیرو) */
	public const SOLID = 'solid';
	/** شیشه‌ای با خط دور، روی زمینهٔ تیره (دکمهٔ دوم هیرو) */
	public const GHOST = 'ghost';
	/** آبی برند روی زمینهٔ روشن */
	public const BRAND = 'brand';
	/** سفید با خط دور، روی زمینهٔ روشن */
	public const OUTLINE = 'outline';

	/** @var string */
	public $look = self::SOLID;

	/** @var string */
	public $text = '';

	/** @var array */
	public $link = [];

	/** @var string */
	public $icon_type = Icons::NONE;

	/** @var string */
	public $icon_design = 'arrow-left';

	/** @var array */
	public $icon = [];

	/** @var bool آیکون پیش از متن */
	public $icon_first = false;

	public static function from_settings( array $s ): self {
		$c              = new self();
		$c->look        = in_array( $s['look'] ?? '', [ self::GHOST, self::BRAND, self::OUTLINE ], true ) ? $s['look'] : self::SOLID;
		$c->text        = is_scalar( $s['text'] ?? '' ) ? trim( (string) ( $s['text'] ?? '' ) ) : '';
		$c->link        = is_array( $s['link'] ?? null ) ? $s['link'] : [];
		$c->icon_type   = Icons::type( $s['icon_type'] ?? 'none' );
		$c->icon_design = is_string( $s['icon_design'] ?? null ) ? $s['icon_design'] : 'arrow-left';
		$c->icon        = is_array( $s['icon'] ?? null ) ? $s['icon'] : [];
		$c->icon_first  = 'before' === ( $s['icon_position'] ?? '' );

		return $c;
	}
}
