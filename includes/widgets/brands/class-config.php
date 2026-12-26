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

		$c->skeleton         = 'yes' === ( $s['skeleton'] ?? 'yes' );
		$c->skeleton_preview = 'yes' === ( $s['skeleton_preview'] ?? '' );

		return $c;
	}
}
