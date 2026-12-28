<?php
namespace Cnckaran_Core\Widgets\Sections;

use Cnckaran_Core\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر پرسش‌ها و بندها. */
final class Config {

	/** @var bool سند با بندهای شماره‌دار؛ وگرنه پرسش‌های بازشو */
	public $doc = false;

	/** @var string عنوان گروه یا بند؛ پرسشِ درون گروه یک پله پایین‌تر است */
	public $title_tag = 'h2';

	/** @var bool */
	public $first_open = true;

	/** @var bool داده برای گوگل */
	public $schema = true;

	/** @var string سربرگ کنار پرسش‌ها */
	public $head = '';

	/** @var string */
	public $head_text = '';

	/** @var string */
	public $more = '';

	/** @var array */
	public $more_link = [];

	/** @var array<int,array{group:string,icon:string,anchor:string,memory:bool,title:string,text:string}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c             = new self();
		$c->doc        = 'doc' === ( $s['look'] ?? '' );
		$c->title_tag  = in_array( $s['title_tag'] ?? '', [ 'h2', 'h3', 'h4', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->first_open = 'yes' === ( $s['first_open'] ?? 'yes' );
		$c->schema     = 'yes' === ( $s['schema'] ?? 'yes' );
		$c->head       = self::text( $s['head'] ?? '' );
		$c->head_text  = self::text( $s['head_text'] ?? '' );
		$c->more       = self::text( $s['more_text'] ?? '' );
		$c->more_link  = is_array( $s['more_link'] ?? null ) ? $s['more_link'] : [];
		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			$title = is_array( $item ) ? self::text( $item['item_title'] ?? '' ) : '';
			if ( '' === $title ) {
				continue;
			}
			$icon       = self::text( $item['item_icon'] ?? '' );
			$anchor     = self::text( $item['item_anchor'] ?? '' );
			$c->items[] = [
				'group'  => self::text( $item['item_group'] ?? '' ),
				'icon'   => in_array( $icon, Icons::names(), true ) ? $icon : '',
				'anchor' => preg_match( '/^[a-z][\w-]*$/i', $anchor ) ? $anchor : '',
				'memory' => 'yes' === ( $item['item_memory'] ?? '' ),
				'title'  => $title,
				'text'   => self::text( $item['item_text'] ?? '' ),
			];
		}

		return $c;
	}

	/**
	 * پرسش‌ها زیر گروه خودشان، به ترتیب اولین دیدار؛ پرسش بی‌گروه وقتی گروهی هست بالای همه می‌ماند.
	 *
	 * @return array<string,int[]> نام گروه => شمارهٔ پرسش‌ها؛ خالی = گروه‌بندی لازم نیست
	 */
	public function groups(): array {
		$groups = [];
		foreach ( $this->items as $i => $entry ) {
			$groups[ $entry['group'] ][] = $i;
		}
		if ( $this->doc || count( $groups ) < 2 ) {
			return [];
		}

		return isset( $groups[''] ) ? [ '' => $groups[''] ] + $groups : $groups;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
