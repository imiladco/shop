<?php
namespace Cnckaran_Core\Widgets\Blueprint;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر رویکرد با نقشه. */
final class Config {

	/** @var string */
	public $kicker = '';

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $text = '';

	/** @var int شناسهٔ عکس نیمهٔ فلزی؛ 0 = فولاد ساده */
	public $photo = 0;

	/** @var array<int,array{title:string,text:string}> */
	public $points = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->kicker    = self::text( $s['kicker'] ?? '' );
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->text      = self::text( $s['text'] ?? '' );
		$c->photo     = absint( $s['photo']['id'] ?? 0 );
		foreach ( (array) ( $s['points'] ?? [] ) as $item ) {
			$title = is_array( $item ) ? self::text( $item['point_title'] ?? '' ) : '';
			if ( '' !== $title ) {
				$c->points[] = [ 'title' => $title, 'text' => self::text( $item['point_text'] ?? '' ) ];
			}
		}

		return $c;
	}

	/** یک پله پایین‌تر از تیتر */
	public function point_tag(): string {
		return [ 'h1' => 'h2', 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' ][ $this->title_tag ] ?? 'h3';
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
