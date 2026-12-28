<?php
namespace Cnckaran_Core\Widgets\Hours;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر ساعت کاری. */
final class Config {

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $closed = '';

	/** @var string */
	public $today = '';

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->closed    = self::text( $s['closed'] ?? '' );
		$c->today     = self::text( $s['today'] ?? '' );

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
