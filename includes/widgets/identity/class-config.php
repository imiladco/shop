<?php
namespace Cnckaran_Core\Widgets\Identity;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سکشن برند. */
final class Config {

	/** ادامه بسته است و با دکمه باز می‌شود */
	public const CLOSED = 'closed';
	/** ادامه همیشه باز است و دکمه ندارد */
	public const OPEN = 'open';
	/** بخش ادامه وجود ندارد */
	public const NONE = 'none';

	/** @var string */
	public $fold = self::CLOSED;

	/** @var string */
	public $more = '';

	/** @var string */
	public $less = '';

	/** @var bool در ویرایشگر باز باشد تا بتوان محتوایش را ویرایش کرد */
	public $preview = true;

	/** @var bool */
	public $entrance = true;

	/** @var bool */
	public $passes = true;

	/** @var bool */
	public $trace = true;

	/** @var bool */
	public $light = true;

	/** @var bool */
	public $halo = true;

	/** @var string */
	public $label = '';

	public static function from_settings( array $s ): self {
		$c          = new self();
		$c->fold    = in_array( $s['fold'] ?? '', [ self::OPEN, self::NONE ], true ) ? $s['fold'] : self::CLOSED;
		$c->more    = self::text( $s['more_text'] ?? '', __( 'مشاهدهٔ بیشتر', 'cnckaran-core' ) );
		$c->less    = self::text( $s['less_text'] ?? '', __( 'بستن', 'cnckaran-core' ) );
		$c->label   = self::text( $s['aria_label'] ?? '' );
		$c->preview = 'yes' === ( $s['preview_fold'] ?? 'yes' );
		foreach ( [ 'entrance', 'passes', 'trace', 'light', 'halo' ] as $key ) {
			$c->$key = 'yes' === ( $s[ 'show_' . $key ] ?? 'yes' );
		}

		return $c;
	}

	private static function text( $value, string $fallback = '' ): string {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		return '' !== $value ? $value : $fallback;
	}
}
