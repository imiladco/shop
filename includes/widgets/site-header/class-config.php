<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Widgets\Social\Networks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر هدر. */
final class Config {

	/** @var bool */
	public $sticky = true;

	/** @var string[] */
	public $says = [];

	/** @var int[] شناسهٔ تصویرهای نوار بالا؛ همیشه چهار خانه */
	public $band_images = [];

	/** @var array<int,array{text:string,link:array}> */
	public $pages = [];

	/** @var array<int,array{text:string,link:array}> */
	public $depot_pages = [];

	/** @var bool */
	public $search = true;

	/** @var string */
	public $placeholder = '';

	/** @var array<int,array{text:string,category:int,link:array,raw:array}> */
	public $items = [];

	/** @var string */
	public $all_text = '';

	/** @var array */
	public $all_link = [];

	/** @var int ترمِ «نو» و «استوک» */
	public $new_term = 0;

	/** @var int */
	public $used_term = 0;

	/** @var int جمعِ کمتر از این به‌جای عدد «همهٔ قطعات» می‌شود */
	public $few = 10;

	/** @var int */
	public $photo = 0;

	/** @var array<string,array{text:string,link:array}> call، make */
	public $buttons = [];

	/** @var string شمارهٔ واتساپ به‌صورت لینک، یا خالی */
	public $whatsapp = '';

	/** @var bool */
	public $dock = true;

	/** @var array<string,string> */
	public $dock_text = [];

	/** @var string عنوان فرم «زنگ می‌زنیم»؛ خالی = بدون فرم */
	public $call_title = '';

	/** @var array<int,array{text:string,url:string,mobile:bool}> */
	public $phones = [];

	/** @var array<int,array{key:string,text:string,url:string}> */
	public $networks = [];

	/** @var array<string,string>|null متن‌های پنجرهٔ استعلام؛ null = پنجره‌ای نیست */
	public $quote = null;

	/** @var array<string,string>|null متن‌های پنجرهٔ سفارش ساخت؛ null = پنجره‌ای نیست */
	public $craft = null;

	/** @var string[] */
	public $samples = [];

	/** @var int */
	public $quote_photo = 0;

	/** @var array<int,array{0:string,1:string[]}> */
	public $makes = [];

	public static function from_settings( array $s ): self {
		$c              = new self();
		$c->sticky      = self::on( $s, 'stick_top' );
		$c->search      = self::on( $s, 'show_search' );
		$c->dock        = self::on( $s, 'show_dock' );
		$c->placeholder = self::text( $s['search_placeholder'] ?? '' );
		$c->all_text    = self::text( $s['all_text'] ?? '' );
		$c->all_link    = self::link( $s['all_link'] ?? [] );
		$c->new_term    = absint( $s['new_term'] ?? 0 );
		$c->used_term   = absint( $s['used_term'] ?? 0 );
		$c->few         = absint( $s['few'] ?? 10 );
		$c->photo       = absint( $s['stock_photo']['id'] ?? 0 );
		$c->whatsapp    = Networks::url( 'whatsapp', self::text( $s['whatsapp'] ?? '' ) );
		$c->call_title  = self::on( $s, 'show_call_form' ) && '' !== $c->whatsapp ? self::text( $s['call_title'] ?? '' ) : '';

		if ( self::on( $s, 'show_quote' ) && '' !== $c->whatsapp ) {
			$c->quote_photo = absint( $s['quote_photo']['id'] ?? 0 );
			$c->makes       = Quote::makes( self::text( $s['quote_makes'] ?? Quote::MAKES ) );
			foreach ( [ 'title', 'text', 'hint', 'drop', 'drop_note' ] as $key ) {
				$c->quote[ $key ] = self::text( $s[ 'quote_' . $key ] ?? '' );
			}
		}

		if ( self::on( $s, 'show_craft' ) && '' !== $c->whatsapp ) {
			$c->samples = Craft::samples( self::text( $s['craft_samples'] ?? Craft::SAMPLES ) );
			foreach ( [ 'title', 'text', 'label', 'drop', 'drop_note' ] as $key ) {
				$c->craft[ $key ] = self::text( $s[ 'craft_' . $key ] ?? '' );
			}
		}

		if ( self::on( $s, 'show_band' ) ) {
			foreach ( self::rows( $s, 'band_texts' ) as $row ) {
				$c->says[] = self::text( $row['band_text'] ?? '' );
			}
			$c->says = array_slice( array_values( array_filter( $c->says, 'strlen' ) ), 0, 6 ); // CSS تا شش جمله را می‌چرخاند
			for ( $i = 1; $i <= 4; $i++ ) {
				$c->band_images[] = absint( $s[ 'band_image_' . $i ]['id'] ?? 0 );
			}
		}

		$c->pages       = self::links( $s, 'pages', 'page' );
		$c->depot_pages = self::links( $s, 'depot_pages', 'depot_page' );

		foreach ( self::rows( $s, 'items' ) as $row ) {
			$item = [
				'text'     => self::text( $row['item_text'] ?? '' ),
				'category' => absint( $row['item_category'] ?? 0 ),
				'link'     => self::link( $row['item_link'] ?? [] ),
				'raw'      => $row,
			];
			if ( '' !== $item['text'] || $item['category'] ) {
				$c->items[] = $item;
			}
		}

		foreach ( [ 'call', 'make' ] as $key ) {
			$c->buttons[ $key ] = [ 'text' => self::text( $s[ $key . '_text' ] ?? '' ), 'link' => self::link( $s[ $key . '_link' ] ?? [] ) ];
		}

		foreach ( [ 'home', 'stock', 'quote', 'tel' ] as $key ) {
			$c->dock_text[ $key ] = self::text( $s[ 'dock_' . $key ] ?? '' );
		}

		foreach ( self::rows( $s, 'phones' ) as $row ) {
			$text = self::text( $row['phone_text'] ?? '' );
			if ( '' !== $text ) {
				$number      = self::text( $row['phone_number'] ?? '' );
				$url         = Networks::url( 'phone', '' !== $number ? $number : $text );
				$c->phones[] = [ 'text' => $text, 'url' => $url, 'mobile' => 1 === preg_match( '/^tel:(\+98|0098|0)9/', $url ) ];
			}
		}

		foreach ( self::rows( $s, 'networks' ) as $row ) {
			$key = Networks::key( $row['network'] ?? '' );
			$url = Networks::url( $key, self::text( $row['network_value'] ?? '' ) );
			if ( Networks::CUSTOM !== $key ) {
				$c->networks[] = [ 'key' => $key, 'text' => self::text( $row['network_text'] ?? '' ) ?: Networks::label( $key ), 'url' => '' === $url && 'whatsapp' === $key ? $c->whatsapp : $url ];
			}
		}

		return $c;
	}

	private static function on( array $s, string $key ): bool {
		return 'yes' === ( $s[ $key ] ?? 'yes' );
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}

	private static function link( $value ): array {
		return is_array( $value ) ? $value : [];
	}

	/** @return array<int,array> */
	private static function rows( array $s, string $key ): array {
		return array_values( array_filter( (array) ( $s[ $key ] ?? [] ), 'is_array' ) );
	}

	/** @return array<int,array{text:string,link:array}> */
	private static function links( array $s, string $key, string $prefix ): array {
		$out = [];
		foreach ( self::rows( $s, $key ) as $row ) {
			$text = self::text( $row[ $prefix . '_text' ] ?? '' );
			if ( '' !== $text ) {
				$out[] = [ 'text' => $text, 'link' => self::link( $row[ $prefix . '_link' ] ?? [] ), 'raw' => $row ];
			}
		}

		return $out;
	}
}
