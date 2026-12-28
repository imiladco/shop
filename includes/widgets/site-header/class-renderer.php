<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Number_Formatter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *   .ck-hd[data-ck-hd]
 *     .ck-hd__band                       نوار سرمه‌ای بالا
 *     .ck-hd__bar
 *       .ck-hd__top > .ck-hd__row        لوگو، منو، جستجو، دکمه‌ها
 *       .ck-hd__rail > .ck-hd__plate     ریل دسته‌ها + پنل انبار (دسکتاپ)
 *     dialog.ck-q                        پنجرهٔ استعلام (Quote)
 *     dialog.ck-q--make                  پنجرهٔ سفارش ساخت (Craft)
 *     .ck-hd__veil · .ck-hd__depot · .ck-hd__pod   پرده، انبار و ناو (موبایل)
 *
 * عددها و لینک‌ها از سرور می‌آیند؛ site-header.js فقط حرکت و باز و بسته شدن را
 * اضافه می‌کند.
 */
final class Renderer {

	/** @var Config */
	private $c;

	/** @var array آماده‌شده در ویجت: logo، band، photo، items، pages، depot_pages، buttons، all، home، tally */
	private $p;

	/** @var string */
	private $id;

	private function __construct( Config $c, array $parts, string $id ) {
		$this->c  = $c;
		$this->p  = $parts;
		$this->id = $id;
	}

	public static function render( Config $c, array $parts, string $id, array $data ): string {
		$r     = new self( $c, $parts, $id );
		$class = 'ck-hd' . ( $c->sticky ? ' ck-hd--sticky' : '' ) . ( $c->dock ? ' ck-hd--dock' : '' ) . ( $c->says ? '' : ' ck-hd--no-band' );

		return '<div class="' . $class . '" data-ck-hd="' . esc_attr( (string) wp_json_encode( $data ) ) . '">'
			. $r->band()
			. '<div class="ck-hd__bar"><div class="ck-hd__top"><div class="ck-hd__row">'
			. $parts['logo'] . $r->recall() . $r->pages( $parts['pages'], 'ck-hd__pages' ) . $r->search() . $r->end()
			. '</div></div>' . $r->rail() . '</div>'
			. ( $c->dock ? '<div class="ck-hd__veil"></div>' . $r->depot() . $r->pod() : '' )
			. ( $c->quote ? Quote::render( $c, $parts['quote'], $id ) : '' )
			. ( $c->craft ? Craft::render( $c, $id ) : '' )
			. '</div>';
	}

	/* ---------- نوار بالا و ردیف اصلی ---------- */

	private function band(): string {
		if ( ! $this->c->says ) {
			return '';
		}
		$n    = count( $this->c->says );
		$html = '';
		foreach ( $this->p['band'] as $i => $image ) {
			$html .= '' !== $image ? '<span class="ck-hd__band-img is-' . ( $i + 1 ) . '" aria-hidden="true">' . $image . '</span>' : '';
		}
		$html .= '<ul class="ck-hd__says">';
		foreach ( $this->c->says as $i => $say ) {
			$html .= '<li style="--i:' . $i . '">' . esc_html( $say ) . '</li>';
		}

		return '<div class="ck-hd__band" role="region" aria-label="' . esc_attr__( 'مزایای خرید', 'cnckaran-core' ) . '" style="--n:' . $n . ( $n > 1 ? ';--say:ck-hd-say-' . $n : '' ) . '">' . $html . '</ul></div>';
	}

	private function recall(): string {
		return $this->c->items ? '<button type="button" class="ck-hd__recall" aria-label="' . esc_attr( $this->c->all_text ) . '" aria-expanded="false" aria-controls="' . $this->id . '-store">' . self::icon( 'nav-hall' ) . self::icon( 'chevron-down', 'ck-hd__chev' ) . '</button>' : '';
	}

	/** @param array<int,array{text:string,attrs:array,icon:string}> $links */
	private function pages( array $links, string $class ): string {
		$html = '';
		foreach ( $links as $link ) {
			$html .= '<a' . self::href( $link['attrs'] ) . '>' . $link['icon'] . ( '' !== $link['icon'] ? '<span>' . esc_html( $link['text'] ) . '</span>' : esc_html( $link['text'] ) ) . '</a>';
		}

		return '' !== $html ? '<nav class="' . $class . '" aria-label="' . esc_attr__( 'صفحه‌های سایت', 'cnckaran-core' ) . '">' . $html . '</nav>' : '';
	}

	private function search(): string {
		if ( ! $this->c->search ) {
			return '';
		}
		$list = $this->id . '-sugg';

		return '<form class="ck-hd__search" id="' . $this->id . '-search" role="search" action="' . esc_url( home_url( '/' ) ) . '" method="get">'
			. '<input type="search" name="s" class="ck-hd__q" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="' . $list . '" aria-label="' . esc_attr__( 'جستجوی محصول', 'cnckaran-core' ) . '" placeholder="' . esc_attr( '' !== $this->c->placeholder ? $this->c->placeholder : ' ' ) . '" autocomplete="off">'
			. '<input type="hidden" name="post_type" value="product">'
			. '<button type="submit" class="ck-hd__go" aria-label="' . esc_attr__( 'جستجو', 'cnckaran-core' ) . '">' . self::icon( 'search' ) . '</button>'
			. '<kbd class="ck-hd__kbd" aria-hidden="true">/</kbd>'
			. '<button type="button" class="ck-hd__wipe" aria-label="' . esc_attr__( 'پاک کردن جستجو', 'cnckaran-core' ) . '">' . self::icon( 'close' ) . '</button>'
			. '<button type="button" class="ck-hd__back" aria-label="' . esc_attr__( 'بستن جستجو', 'cnckaran-core' ) . '">' . self::icon( 'chevron-right' ) . '</button>'
			. '<div class="ck-hd__sugg" id="' . $list . '" role="listbox" aria-label="' . esc_attr__( 'پیشنهادهای جستجو', 'cnckaran-core' ) . '"></div></form>';
	}

	private function end(): string {
		$html = $this->button( 'call', 'ck-hd__call' ) . $this->tools();

		return '' !== $html ? '<div class="ck-hd__end">' . $html . '</div>' : '';
	}

	/** موبایل: منو و جستجو، دو تکهٔ جاافتاده در هم؛ جستجو تا زده نشود فقط همین آیکون است */
	private function tools(): string {
		$menu = $this->c->dock && $this->c->items;
		$html = ( $menu ? '<button type="button" class="ck-hd__menu" aria-label="' . esc_attr__( 'منو و انبار', 'cnckaran-core' ) . '" aria-expanded="false" aria-controls="' . $this->id . '-depot"><i></i></button>' : '' )
			. ( $this->c->search ? '<button type="button" class="ck-hd__find" aria-label="' . esc_attr__( 'جستجو', 'cnckaran-core' ) . '" aria-expanded="false" aria-controls="' . $this->id . '-search">' . self::icon( 'search' ) . '</button>' : '' );

		return '' !== $html ? '<div class="ck-hd__tools' . ( $menu && $this->c->search ? ' is-pair' : '' ) . '">' . $html . '</div>' : '';
	}

	private function button( string $key, string $class ): string {
		$b = $this->p['buttons'][ $key ];

		$quote = 'call' === $key && $this->c->quote;

		return '' !== $b['text'] ? '<a class="' . $class . '"' . self::href( $b['attrs'] ) . ( $quote ? ' aria-haspopup="dialog"' : '' ) . '>' . $b['icon'] . '<span>' . esc_html( $b['text'] ) . '</span>' . ( $quote ? self::badge() : '' ) . '</a>' : '';
	}

	/* ---------- ریل و پنل انبار ---------- */

	private function rail(): string {
		if ( ! $this->c->items ) {
			return '';
		}
		$id   = $this->id;
		$list = '';
		foreach ( $this->p['items'] as $i => $item ) {
			$list .= '<li><a class="ck-hd__st" data-st="' . $i . '"' . self::href( $item['attrs'] ) . ( (string) $i === $this->p['home'] ? ' aria-current="page"' : '' ) . '>' . $item['icon'] . '<span>' . esc_html( $item['text'] ) . '</span></a></li>';
		}
		$make = $this->p['buttons']['make'];

		return '<nav class="ck-hd__rail' . ( '' === $make['text'] ? ' is-plain' : '' ) . '" aria-label="' . esc_attr__( 'دسته‌های محصول', 'cnckaran-core' ) . '"><div class="ck-hd__plate">'
			. '<svg class="ck-hd__puck" aria-hidden="true" focusable="false"><defs><linearGradient id="' . $id . '-pk" x1="0" y1="0" x2="1" y2="1"><stop class="is-1"/><stop class="is-2" offset=".5"/><stop class="is-3" offset="1"/></linearGradient></defs><path/><path/><path fill="url(#' . $id . '-pk)"/></svg>'
			. $this->store()
			. '<a class="ck-hd__st ck-hd__all" data-st="all"' . self::href( $this->p['all'] ) . ' aria-expanded="false" aria-controls="' . $id . '-store">' . self::icon( 'nav-hall' ) . '<span>' . esc_html( $this->c->all_text ) . '</span>' . self::icon( 'chevron-down', 'ck-hd__chev' ) . '</a>'
			. '<ul class="ck-hd__stations">' . $list . '</ul>'
			. ( '' !== $make['text'] ? '<a class="ck-hd__make"' . self::href( $make['attrs'] ) . $this->craft_attr() . '><svg class="ck-hd__key" aria-hidden="true" focusable="false"><path/><path/></svg>' . $make['icon'] . '<span>' . esc_html( $make['text'] ) . '</span></a>' : '' )
			. '</div></nav>';
	}

	private function store(): string {
		$most = $this->most();
		$html = '';
		foreach ( $this->p['items'] as $i => $item ) {
			[ $all ] = $item['tally'];
			$html .= '<a class="ck-hd__cell" data-cell="' . $i . '" style="--i:' . $i . '"' . self::href( $item['attrs'] ) . '>'
				. ( $all ? '<b class="ck-hd__num" data-roll>' . self::number( $all ) . '</b><span>' . esc_html( $item['text'] ) . '</span>' . self::gauge( $item['tally'], $most ) : '<b class="ck-hd__zero">' . esc_html( $item['text'] ) . '</b><span>' . esc_html__( 'با استعلام', 'cnckaran-core' ) . '</span>' )
				. '</a>';
		}
		[ $all, $new, $used ] = $this->p['tally'];
		$few = $all < $this->c->few;

		return '<div class="ck-hd__store" id="' . $this->id . '-store" style="--rows:' . max( 2, (int) ceil( count( $this->p['items'] ) / 3 ) ) . '" inert><i class="ck-hd__pin"></i>' . $html
			. '<a class="ck-hd__cell ck-hd__sum' . ( $few ? ' is-few' : '' ) . '"' . self::href( $this->p['all'] ) . '>' . $this->p['photo']
			. '<b class="ck-hd__num"' . ( $few ? '' : ' data-roll' ) . '>' . ( $few ? esc_html__( 'همهٔ قطعات', 'cnckaran-core' ) : self::number( $all ) ) . '</b>'
			. '<span>' . ( $few ? esc_html__( 'نو و استوک', 'cnckaran-core' ) : esc_html__( 'قلم کالا در انبار', 'cnckaran-core' ) ) . '</span>'
			. ( $new + $used ? '<small><em' . ( $new ? '' : ' hidden' ) . '><i data-roll>' . self::number( $new ) . '</i>' . esc_html__( 'نو', 'cnckaran-core' ) . '</em><em class="is-old"' . ( $used ? '' : ' hidden' ) . '><i data-roll>' . self::number( $used ) . '</i>' . esc_html__( 'استوک', 'cnckaran-core' ) . '</em></small>' : '' )
			. '</a></div>';
	}

	private function most(): int {
		return max( 1, ...array_map( static function ( $item ) {
			return $item['tally'][0];
		}, $this->p['items'] ?: [ [ 'tally' => [ 1 ] ] ] ) );
	}

	/** درازای نوار = سهم دسته از پرترین دسته؛ دو رنگ = نو و استوک */
	private static function gauge( array $tally, int $most ): string {
		[ $all, $new, $used ] = $tally;
		$new = $new + $used ? $new : $all; // وضعیت تعیین نشده: یک نوار ساده

		return '<i class="ck-hd__gauge" style="--full:' . round( $all / $most, 3 ) . '"><i style="--k:' . $new . '"' . ( $new ? '' : ' hidden' ) . '></i><i class="is-old" style="--k:' . $used . '"' . ( $used ? '' : ' hidden' ) . '></i></i>';
	}

	/* ---------- موبایل ---------- */

	private function depot(): string {
		if ( ! $this->c->items ) {
			return '';
		}
		$most = $this->most();
		$list = '';
		foreach ( $this->p['items'] as $i => $item ) {
			[ $all ] = $item['tally'];
			$list   .= '<li style="--i:' . $i . '"><a data-cell="' . $i . '"' . self::href( $item['attrs'] ) . '>' . $item['icon']
				. '<b class="ck-hd__num' . ( $all ? '' : ' is-none' ) . '">' . ( $all ? self::number( $all ) : esc_html__( 'با استعلام', 'cnckaran-core' ) ) . '</b><span>' . esc_html( $item['text'] ) . '</span>'
				. self::gauge( $item['tally'], $most ) . '</a></li>';
		}

		[ $all, $new, $used ] = $this->p['tally'];
		$cond = '';
		if ( $new && $used ) {
			foreach ( [ [ __( 'همه', 'cnckaran-core' ), $all ], [ __( 'نو', 'cnckaran-core' ), $new ], [ __( 'استوک', 'cnckaran-core' ), $used ] ] as $i => $row ) {
				$cond .= '<label><input type="radio" name="' . $this->id . '-cond" value="' . $i . '"' . ( $i ? '' : ' checked' ) . '><span>' . esc_html( $row[0] ) . '<small>' . self::number( $row[1] ) . '</small></span></label>';
			}
			$cond = '<div class="ck-hd__cond" role="radiogroup" aria-label="' . esc_attr__( 'نو یا استوک', 'cnckaran-core' ) . '">' . $cond . '</div>';
		}

		return '<section class="ck-hd__depot" id="' . $this->id . '-depot" aria-label="' . esc_attr( $this->c->all_text ) . '" inert>'
			. '<div class="ck-hd__depot-pic">' . $this->p['photo'] . '</div>'
			. '<button type="button" class="ck-hd__close" aria-label="' . esc_attr__( 'بستن', 'cnckaran-core' ) . '">' . self::icon( 'close' ) . '</button>'
			. ( $this->p['photo'] ? '<div class="ck-hd__depot-part"><div class="ck-hd__depot-glow" aria-hidden="true">' . $this->p['photo'] . '</div>' : '<div class="ck-hd__depot-part">' ) . '<p class="ck-hd__depot-sum"><b class="ck-hd__num">' . self::number( $all ) . '</b>' . esc_html__( 'قلم کالا', 'cnckaran-core' ) . '</p>'
			. $cond . '<ul>' . $list . '</ul>' . $this->pages( $this->p['depot_pages'], 'ck-hd__depot-pages' ) . '</div></section>';
	}

	private function pod(): string {
		$text = $this->c->dock_text;
		$make = $this->p['buttons']['make'];
		$html = '<i class="ck-hd__pod-pin"></i>';
		if ( '' !== $text['home'] ) {
			$html .= '<a class="ck-hd__stop" data-pod="home" href="' . esc_url( home_url( '/' ) ) . '"' . ( 'home' === $this->p['pod'] ? ' aria-current="page"' : '' ) . '>' . self::stop( 'home', $text['home'] ) . '</a>';
		}
		if ( '' !== $text['stock'] && $this->c->items ) {
			$html .= '<button type="button" class="ck-hd__stop" data-pod="stock" aria-expanded="false" aria-controls="' . $this->id . '-depot">' . self::stop( 'hall', $text['stock'] ) . '</button>';
		}
		if ( '' !== $make['text'] ) {
			$html .= '<a class="ck-hd__amber" data-pod="make"' . self::href( $make['attrs'] ) . $this->craft_attr() . '><svg class="ck-hd__key" aria-hidden="true" focusable="false"><defs><linearGradient id="' . $this->id . '-am" x2="0" y2="1"><stop class="is-1"/><stop class="is-2" offset="1"/></linearGradient></defs><path/><path fill="url(#' . $this->id . '-am)"/></svg>' . $make['icon'] . '<span class="ck-hd__label">' . esc_html( $make['text'] ) . '</span>' . ( $this->c->craft ? self::shut() : '' ) . '</a>';
		}
		if ( '' !== $text['quote'] ) {
			$html .= $this->c->quote
				? '<button type="button" class="ck-hd__stop" data-pod="quote" aria-expanded="false">' . self::stop( 'tag', $text['quote'] ) . self::badge() . '</button>'
				: '<a class="ck-hd__stop" data-pod="quote"' . self::href( $this->p['buttons']['call']['attrs'] ) . '>' . self::stop( 'tag', $text['quote'] ) . '</a>';
		}
		$hail = '' !== $text['tel'] ? $this->hail() : '';
		if ( '' !== $hail ) {
			$html .= '<button type="button" class="ck-hd__stop" data-pod="tel" aria-expanded="false" aria-controls="' . $this->id . '-hail">' . self::stop( 'phone', $text['tel'] ) . '</button>';
		}

		return '<nav class="ck-hd__pod" aria-label="' . esc_attr__( 'پیمایش موبایل', 'cnckaran-core' ) . '">' . $hail . '<div class="ck-hd__pod-in">' . $html . '</div></nav>';
	}

	/** سه آیکون روی هم؛ CSS بر پایهٔ حالت یکی را نشان می‌دهد */
	private static function stop( string $icon, string $text ): string {
		return self::icon( 'nav-' . $icon, 'is-off' ) . self::icon( 'nav-' . $icon . '-on', 'is-on' ) . '<span class="ck-hd__label">' . esc_html( $text ) . '</span>' . self::shut();
	}

	/** همان خانه، وقتی پنلش باز است */
	private static function shut(): string {
		return self::icon( 'close', 'is-x' ) . '<span class="ck-hd__label is-x">' . esc_html__( 'بستن', 'cnckaran-core' ) . '</span>';
	}

	private function craft_attr(): string {
		return $this->c->craft ? ' aria-haspopup="dialog"' : '';
	}

	/** تعداد قلم‌های لیست استعلام */
	private static function badge(): string {
		return '<b class="ck-hd__badge" hidden></b>';
	}

	private function hail(): string {
		$form = '';
		if ( '' !== $this->c->call_title ) {
			$form = '<form class="ck-hd__form" novalidate><p class="ck-hd__form-title" role="status">' . esc_html( $this->c->call_title ) . '</p>'
				. '<label class="ck-hd__fld is-wide"><span>' . esc_html__( 'برای چه کاری؟ اگر خواستید بنویسید', 'cnckaran-core' ) . '</span><input type="text" name="about" autocomplete="off" placeholder=" "></label>'
				. '<label class="ck-hd__fld"><span data-label>' . esc_html__( 'شمارهٔ تماس', 'cnckaran-core' ) . '</span><input type="tel" name="phone" inputmode="tel" autocomplete="tel" dir="ltr" placeholder=" ">' . self::icon( 'check' ) . '</label>'
				. '<button type="submit" class="ck-hd__send">' . esc_html__( 'با من تماس بگیرید', 'cnckaran-core' ) . '</button></form>';
		}
		$phones = '';
		foreach ( $this->c->phones as $phone ) {
			$phones .= '<li><a href="' . esc_url( $phone['url'], [ 'tel' ] ) . '">' . self::icon( $phone['mobile'] ? 'nav-mobile' : 'nav-phone' ) . '<bdi dir="ltr">' . esc_html( $phone['text'] ) . '</bdi></a></li>';
		}
		$networks = '';
		foreach ( $this->c->networks as $network ) {
			$networks .= '<a' . self::href( [ 'href' => $network['url'], 'target' => '_blank', 'rel' => 'noopener' ] ) . '>' . self::icon( $network['key'] ) . esc_html( $network['text'] ) . '</a>';
		}
		if ( '' === $form . $phones . $networks ) {
			return '';
		}

		return '<div class="ck-hd__hail" id="' . $this->id . '-hail" inert>' . $form
			. ( '' !== $phones ? '<ul class="ck-hd__phones">' . $phones . '</ul>' : '' )
			. ( '' !== $networks ? '<div class="ck-hd__chats" style="--n:' . min( 4, count( $this->c->networks ) ) . '">' . $networks . '</div>' : '' ) . '</div>';
	}

	/* ---------- ریزکارها ---------- */

	private static function icon( string $name, string $class = '' ): string {
		return Icons::wrap( Icons::design( $name ), $class );
	}

	private static function number( int $n ): string {
		return Number_Formatter::to_persian( (string) $n );
	}

	private static function href( array $attrs ): string {
		return '' !== trim( (string) ( $attrs['href'] ?? '' ) ) ? Attrs::html( $attrs ) : ' href="#"';
	}
}
