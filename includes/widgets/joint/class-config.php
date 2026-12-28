<?php
namespace Cnckaran_Core\Widgets\Joint;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سکشن دوتکه. */
final class Config {

	/** @var bool */
	public $entrance = true;

	/** @var bool */
	public $passes = true;

	/** @var bool */
	public $trace = true;

	/** @var bool */
	public $light = true;

	/** @var string */
	public $label = '';

	/** @var int[] برگه‌هایی که این سکشن در آن‌ها تکراری است */
	public $hide_on = [];

	public static function from_settings( array $s ): self {
		$c = new self();
		foreach ( [ 'entrance', 'passes', 'trace', 'light' ] as $key ) {
			$c->$key = 'yes' === ( $s[ 'show_' . $key ] ?? 'yes' );
		}
		$c->label = trim( (string) ( $s['aria_label'] ?? '' ) );

		$c->hide_on = array_values( array_filter( array_map( 'absint', (array) ( $s['hide_on'] ?? [] ) ) ) );

		return $c;
	}
}
