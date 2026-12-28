<?php
namespace Cnckaran_Core\Widgets\Posts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر مطالب بلاگ. */
final class Config {

	/** @var int */
	public $count = 4;

	/** @var int[] */
	public $categories = [];

	/** @var string */
	public $orderby = 'date';

	/** @var string */
	public $order = 'DESC';

	/** @var int[] مطلب‌های انتخاب‌شده؛ خالی = جدیدترین‌ها */
	public $picked = [];

	/** @var string */
	public $image_size = 'large';

	/** @var string */
	public $title_tag = 'h3';

	/** @var bool */
	public $summary = true;

	/** @var bool */
	public $category = true;

	/** @var bool */
	public $minutes = true;

	/** @var string */
	public $minutes_text = '';

	/** @var array<int,array> دسته => تنظیم آیکون */
	public $icons = [];

	public static function from_settings( array $s ): self {
		$c               = new self();
		$c->count        = max( 2, min( 6, absint( $s['count'] ?? 4 ) ?: 4 ) );
		$c->categories   = self::ids( $s['categories'] ?? [] );
		$c->picked       = 'picked' === ( $s['pick'] ?? '' ) ? array_slice( self::ids( $s['picked'] ?? [] ), 0, 6 ) : [];
		$c->orderby      = in_array( $s['orderby'] ?? '', [ 'date', 'modified', 'title', 'comment_count', 'rand' ], true ) ? $s['orderby'] : 'date';
		$c->order        = 'ASC' === ( $s['order'] ?? '' ) ? 'ASC' : 'DESC';
		$c->image_size   = sanitize_key( (string) ( $s['image_size'] ?? '' ) ) ?: 'large';
		$c->title_tag    = in_array( $s['title_tag'] ?? '', [ 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h3';
		$c->summary      = 'yes' === ( $s['show_summary'] ?? 'yes' );
		$c->category     = 'yes' === ( $s['show_category'] ?? 'yes' );
		$c->minutes      = 'yes' === ( $s['show_minutes'] ?? 'yes' );
		$c->minutes_text = is_scalar( $s['minutes_text'] ?? '' ) ? trim( (string) ( $s['minutes_text'] ?? '' ) ) : '';

		foreach ( (array) ( $s['icons'] ?? [] ) as $row ) {
			$id = is_array( $row ) ? absint( $row['icon_category'] ?? 0 ) : 0;
			if ( $id ) {
				$c->icons[ $id ] = $row;
			}
		}

		return $c;
	}

	/** @return int[] */
	private static function ids( $value ): array {
		return array_values( array_unique( array_filter( array_map( 'absint', (array) $value ) ) ) );
	}
}
