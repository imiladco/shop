<?php
namespace Cnckaran_Core\Widgets\Sections;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر پرسش‌ها و بندها. */
final class Config {

	/** @var bool سند با بندهای شماره‌دار؛ وگرنه پرسش‌های بازشو */
	public $doc = false;

	/** @var string */
	public $title_tag = 'h2';

	/** @var bool */
	public $first_open = true;

	/** @var string متن زبانهٔ همه؛ خالی = بدون زبانه‌ها */
	public $all_tab = '';

	/** @var bool داده برای گوگل */
	public $schema = true;

	/** @var string عنوان فهرست سند */
	public $index_title = '';

	/** @var string */
	public $stamp = '';

	/** @var array<int,array{group:string,title:string,text:string}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c              = new self();
		$c->doc         = 'doc' === ( $s['look'] ?? '' );
		$c->title_tag   = in_array( $s['title_tag'] ?? '', [ 'h2', 'h3', 'h4', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->first_open  = 'yes' === ( $s['first_open'] ?? 'yes' );
		$c->all_tab     = self::text( $s['all_tab'] ?? '' );
		$c->schema      = 'yes' === ( $s['schema'] ?? 'yes' );
		$c->index_title = self::text( $s['index_title'] ?? '' );
		$c->stamp       = self::text( $s['stamp'] ?? '' );
		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			$entry = is_array( $item ) ? [ 'group' => self::text( $item['item_group'] ?? '' ), 'title' => self::text( $item['item_title'] ?? '' ), 'text' => self::text( $item['item_text'] ?? '' ) ] : [ 'title' => '' ];
			if ( '' !== $entry['title'] ) {
				$c->items[] = $entry;
			}
		}

		return $c;
	}

	/** @return array<string,int> گروه => تعداد، به ترتیب پرسش‌ها */
	public function groups(): array {
		return $this->doc || '' === $this->all_tab ? [] : array_count_values( array_filter( array_column( $this->items, 'group' ), 'strlen' ) );
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
