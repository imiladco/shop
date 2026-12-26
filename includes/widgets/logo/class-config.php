<?php
namespace Cnckaran_Core\Widgets\Logo;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر لوگو. */
final class Config {

	/** @var bool لوگوی بارگذاری‌شده به‌جای لوگوی طرح */
	public $custom = false;

	/** @var array مقدار کنترل رسانه */
	public $image = [];

	/** @var bool */
	public $mark = true;

	/** @var bool */
	public $word = true;

	/** @var string */
	public $tagline = '';

	/** @var array */
	public $link = [];

	public static function from_settings( array $s ): self {
		$c          = new self();
		$c->custom  = 'image' === ( $s['source'] ?? '' );
		$c->image   = is_array( $s['image'] ?? null ) ? $s['image'] : [];
		$c->mark    = 'yes' === ( $s['show_mark'] ?? 'yes' );
		$c->word    = 'yes' === ( $s['show_word'] ?? 'yes' );
		$c->tagline = is_scalar( $s['tagline'] ?? '' ) ? trim( (string) ( $s['tagline'] ?? '' ) ) : '';
		$c->link    = is_array( $s['link'] ?? null ) ? $s['link'] : [];

		return $c;
	}
}
