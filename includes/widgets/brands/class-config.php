<?php
namespace Cnckaran_Core\Widgets\Brands;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر برندها. */
final class Config {

	public const MANUAL   = 'manual';
	public const GALLERY  = 'gallery';
	public const TAXONOMY = 'taxonomy';

	/** @var string */
	public $source = self::MANUAL;

	/** @var array[] ردیف‌های خام */
	public $rows = [];

	/** @var int[] */
	public $gallery = [];

	/** @var string */
	public $taxonomy = 'product_brand';

	/** @var int */
	public $limit = 16;

	/** @var bool */
	public $hide_empty = true;

	/** @var string */
	public $image_size = 'medium';

	/** @var string نام فهرست برای صفحه‌خوان */
	public $label = '';

	/** @var bool با زدن برند، قطعه‌هایش زیر فهرست باز شوند */
	public $fits = true;

	/** @var bool کلیک صفحهٔ برند را باز می‌کند، نه پنل قطعه‌ها را */
	public $to_page = false;

	/** @var string */
	public $fits_taxonomy = 'pa_machine-brand';

	/** @var int */
	public $fits_max = 8;

	/** @var array<string,string> count، none، title، empty، ask، want، all */
	public $fits_text = [];

	/** @var array */
	public $ask_link = [];

	/** @var bool */
	public $skeleton = true;

	/** @var bool */
	public $skeleton_preview = false;

	public static function from_settings( array $s ): self {
		$c             = new self();
		$c->source     = in_array( $s['source'] ?? '', [ self::GALLERY, self::TAXONOMY ], true ) ? $s['source'] : self::MANUAL;
		$c->rows       = array_values( array_filter( (array) ( $s['brands'] ?? [] ), 'is_array' ) );
		$c->gallery    = array_values( array_filter( array_map( static function ( $image ) {
			return absint( is_array( $image ) ? ( $image['id'] ?? 0 ) : 0 );
		}, (array) ( $s['gallery'] ?? [] ) ) ) );
		$c->taxonomy   = sanitize_key( (string) ( $s['taxonomy'] ?? '' ) ) ?: 'product_brand';
		$c->limit      = min( 60, max( 1, absint( $s['limit'] ?? 16 ) ?: 16 ) );
		$c->hide_empty = 'yes' === ( $s['hide_empty'] ?? 'yes' );
		$c->image_size = sanitize_key( (string) ( $s['image_size'] ?? '' ) ) ?: 'medium';
		$c->label      = trim( (string) ( $s['aria_label'] ?? '' ) );

		$c->fits          = 'yes' === ( $s['fits'] ?? 'yes' );
		$c->to_page       = 'page' === ( $s['tap'] ?? '' );
		$c->fits_taxonomy = sanitize_key( (string) ( $s['fits_taxonomy'] ?? 'pa_machine-brand' ) );
		$c->fits_max      = min( 24, max( 1, absint( $s['fits_max'] ?? 8 ) ?: 8 ) );
		$c->ask_link      = is_array( $s['ask_link'] ?? null ) ? $s['ask_link'] : [];
		$c->fits_text     = array_map( static function ( $text ): string {
			return is_scalar( $text ) ? trim( (string) $text ) : '';
		}, [
			'count' => $s['count_text'] ?? '',
			'none'  => $s['none_text'] ?? '',
			'title' => $s['fits_title'] ?? '',
			'empty' => $s['fits_empty'] ?? '',
			'ask'   => $s['ask_text'] ?? '',
			'want'  => $s['ask_want'] ?? '',
			'all'   => $s['all_text'] ?? '',
		] );

		$c->skeleton         = 'yes' === ( $s['skeleton'] ?? 'yes' );
		$c->skeleton_preview = 'yes' === ( $s['skeleton_preview'] ?? '' );

		return $c;
	}
}
