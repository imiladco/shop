<?php
namespace Cnckaran_Core\Widgets\Links;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر فهرست لینک. */
final class Config {

	public const MANUAL     = 'manual';
	public const MENU       = 'menu';
	public const CATEGORIES = 'categories';

	/** @var string */
	public $source = self::MANUAL;

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h3';

	/** @var array[] */
	public $rows = [];

	/** @var int */
	public $menu = 0;

	/** @var int[] */
	public $categories = [];

	/** @var string all|parents */
	public $level = 'parents';

	/** @var int */
	public $limit = 12;

	/** @var bool */
	public $hide_empty = true;

	/** @var bool */
	public $show_count = false;

	/** @var bool */
	public $category_image = false;

	/** @var string none|mobile|tablet */
	public $fold = 'mobile';

	/** @var bool */
	public $original_colors = false;

	public static function from_settings( array $s ): self {
		$c             = new self();
		$c->source     = in_array( $s['source'] ?? '', [ self::MENU, self::CATEGORIES ], true ) ? $s['source'] : self::MANUAL;
		$c->title      = trim( (string) ( $s['title'] ?? '' ) );
		$c->title_tag  = in_array( $s['title_tag'] ?? '', [ 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h3';
		$c->rows       = array_values( array_filter( (array) ( $s['links'] ?? [] ), 'is_array' ) );
		$c->menu       = absint( $s['menu'] ?? 0 );
		$c->categories = array_values( array_unique( array_filter( array_map( 'absint', (array) ( $s['categories'] ?? [] ) ) ) ) );
		$c->level      = 'all' === ( $s['level'] ?? '' ) ? 'all' : 'parents';
		$c->limit      = min( 60, max( 1, absint( $s['limit'] ?? 12 ) ?: 12 ) );
		$c->hide_empty = 'yes' === ( $s['hide_empty'] ?? 'yes' );
		$c->show_count = 'yes' === ( $s['show_count'] ?? '' );
		$c->category_image  = 'yes' === ( $s['category_image'] ?? '' );
		$c->fold            = in_array( $s['fold'] ?? '', [ 'none', 'tablet' ], true ) ? $s['fold'] : 'mobile';
		$c->original_colors = 'yes' === ( $s['icons_original_colors'] ?? '' );

		return $c;
	}
}
