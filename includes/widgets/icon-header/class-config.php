<?php
namespace Cnckaran_Core\Widgets\Icon_Header;

use Cnckaran_Core\Widgets\Header\Base_Config;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * تنظیمات خام المنتور → پیکربندی معتبر سربرگ آیکون.
 */
final class Config extends Base_Config {

	/** سربرگ بخش: آیکون، عنوان، توضیح و لینک کنار هم */
	public const SECTION = 'section';
	/** تیتر دوسطری، مثل «کدام قطعه / مناسب CNC شماست؟» */
	public const HEADLINE = 'headline';
	/** دکمهٔ آیکون‌دار، مثل «کانال تلگرام» */
	public const BUTTON = 'button';
	/** شمارهٔ تماس: آیکون بالای متن */
	public const DIAL = 'dial';
	/** شمارهٔ تماس اصلی: بزرگ، آیکون کنار متن */
	public const DIAL_LG = 'dial-lg';

	/** ظاهرهایی که کلشان یک قاب و یک لینک است */
	public const BOXES = [ self::BUTTON, self::DIAL, self::DIAL_LG ];

	/** @var string */
	public $look = self::SECTION;

	/** @var string سطر کوچک بالای تیتر */
	public $kicker = '';

	/** @var array لینک کل قاب */
	public $box_link = [];

	/** @var bool */
	public $copy_tel = true;

	/** @var bool */
	public $entrance = false;

	public static function from_settings( array $s ): self {
		$c = new self();
		self::fill_header( $c, $s );

		$c->look     = in_array( $s['look'] ?? '', [ self::HEADLINE, self::BUTTON, self::DIAL, self::DIAL_LG ], true ) ? $s['look'] : self::SECTION;
		$c->kicker   = self::text( $s['kicker'] ?? '' );
		$c->box_link = is_array( $s['box_link'] ?? null ) && '' !== self::text( $s['box_link']['url'] ?? '' ) ? $s['box_link'] : [];
		$c->copy_tel = self::on( $s['copy_tel'] ?? 'yes' );

		$c->entrance = ! $c->is_box() && self::on( $s['entrance'] ?? '' );

		return $c;
	}

	public function is_box(): bool {
		return in_array( $this->look, self::BOXES, true );
	}
}
