<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Products\Query_Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سکشن استوک. */
final class Config extends Query_Options {

	/** کارت‌هایی که برای کشورها آماده می‌ماند؛ فقط show تای اول دیده می‌شود */
	public const POOL = 24;

	/** @var int تعداد کارت روی صفحه */
	public $show = 6;

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $description = '';

	/** @var string طبقه‌بندیِ زبانه‌ها؛ خالی = بدون زبانه و برچسب */
	public $taxonomy = 'pa_origin';

	/** @var bool */
	public $tabs = true;

	/** @var string */
	public $all_tab = '';

	/** @var string «ساخت» پیش از نام کشور */
	public $prefix = '';

	/** @var string */
	public $button = '';

	/** @var array */
	public $button_link = [];

	/** @var string */
	public $ask_text = '';

	/** @var array */
	public $ask_link = [];

	public static function from_settings( array $s ): self {
		$c = new self();
		self::fill_query( $c, $s );
		$c->show        = min( 12, $c->count );
		$c->count       = max( self::POOL, $c->show );
		$c->title       = self::text( $s['title'] ?? '' );
		$c->title_tag   = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->description = self::text( $s['description'] ?? '' );
		$c->taxonomy    = sanitize_key( (string) ( $s['tab_taxonomy'] ?? '' ) );
		$c->tabs        = '' !== $c->taxonomy && self::on( $s['show_tabs'] ?? 'yes' );
		$c->all_tab     = self::text( $s['all_tab'] ?? '' );
		$c->prefix      = self::text( $s['badge_prefix'] ?? '' );
		$c->button      = self::text( $s['button_text'] ?? '' );
		$c->button_link = is_array( $s['button_link'] ?? null ) ? $s['button_link'] : [];
		$c->ask_text    = self::text( $s['ask_text'] ?? '' );
		$c->ask_link    = is_array( $s['ask_link'] ?? null ) ? $s['ask_link'] : [];

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
