<?php
namespace Cnckaran_Core\Support;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** پرچم کشور سازنده از روی نام فارسی. ایموجی پرچم در ویندوز دیده نمی‌شود، پس SVG. */
final class Flags {

	/** نام‌ها => [ جهت نوارها h|v، رنگ‌ها، شکل روی نوارها ]؛ قاب ۳۰×۲۰ */
	private const LIST = [
		'ژاپن'        => [ 'h', [ '#fff' ], '<circle cx="15" cy="10" r="6" fill="#bc002d"/>' ],
		'آلمان'       => [ 'h', [ '#111', '#d00', '#ffce00' ], '' ],
		'تایوان'      => [ 'h', [ '#fe0000' ], '<path fill="#000095" d="M0 0h15v10H0z"/><circle cx="7.500" cy="5" r="2.600" fill="#fff"/>' ],
		'کره'         => [ 'h', [ '#fff' ], '<path fill="#cd2e3a" d="M10 10a5 5 0 0 1 10 0z"/><path fill="#0047a0" d="M10 10a5 5 0 0 0 10 0z"/><path stroke="#111" stroke-width="1.200" d="m4 5 2.500-2M4.900 6.200l2.500-2M22.600 15.800l2.500-2M23.500 17l2.500-2M4 15l2.500 2M4.900 13.800l2.500 2M22.600 4.200l2.500 2M23.500 3 26 5"/>' ],
		'چین'         => [ 'h', [ '#de2910' ], '<path fill="#ffde00" d="m6 3 .9 2.700h2.800L7.400 7.400l.9 2.700L6 8.400l-2.300 1.700.9-2.700-2.300-1.700h2.800z"/><g fill="#ffde00"><circle cx="11.500" cy="3" r=".8"/><circle cx="13" cy="5" r=".8"/><circle cx="13" cy="7.500" r=".8"/><circle cx="11.500" cy="9.500" r=".8"/></g>' ],
		'ایران'       => [ 'h', [ '#239f40', '#fff', '#da0000' ], '<path fill="none" stroke="#da0000" stroke-width="1.100" d="M15 7.600v4.800M13.400 8.200c-1.400 1.400-1 3.500.8 4.100M16.600 8.200c1.400 1.400 1 3.500-.8 4.100"/>' ],
		'سوئیس'       => [ 'h', [ '#d52b1e' ], '<path fill="#fff" d="M13 4h4v4h4v4h-4v4h-4v-4H9V8h4z"/>' ],
		'ایتالیا'     => [ 'v', [ '#009246', '#fff', '#ce2b37' ], '' ],
		'فرانسه'      => [ 'v', [ '#002395', '#fff', '#ed2939' ], '' ],
		'اسپانیا'     => [ 'h', [ '#aa151b', '#f1bf00', '#f1bf00', '#aa151b' ], '' ],
		'اتریش'       => [ 'h', [ '#ed2939', '#fff', '#ed2939' ], '' ],
		'هلند'        => [ 'h', [ '#ae1c28', '#fff', '#21468b' ], '' ],
		'روسیه'       => [ 'h', [ '#fff', '#0039a6', '#d52b1e' ], '' ],
		'لهستان'      => [ 'h', [ '#fff', '#dc143c' ], '' ],
		'بلژیک'       => [ 'v', [ '#111', '#fae042', '#ed2939' ], '' ],
		'چک'          => [ 'h', [ '#fff', '#d7141a' ], '<path fill="#11457e" d="M0 0l15 10L0 20z"/>' ],
		'سوئد'        => [ 'h', [ '#006aa7' ], '<path fill="#fecc00" d="M8 0h4v8h18v4H12v8H8v-8H0V8h8z"/>' ],
		'ترکیه'       => [ 'h', [ '#e30a17' ], '<circle cx="11" cy="10" r="5" fill="#fff"/><circle cx="12.300" cy="10" r="4" fill="#e30a17"/><path fill="#fff" d="m15.200 10 3.600-1.200-2.200 3.100V8.100l2.200 3.100z"/>' ],
		'هند'         => [ 'h', [ '#ff9933', '#fff', '#138808' ], '<circle cx="15" cy="10" r="2.300" fill="none" stroke="#000080" stroke-width=".8"/>' ],
		'آمریکا'      => [ 'h', [ '#b22234', '#fff', '#b22234', '#fff', '#b22234', '#fff', '#b22234' ], '<path fill="#3c3b6e" d="M0 0h13v11.400H0z"/><path stroke="#fff" stroke-width="1" stroke-dasharray="1 1.800" d="M1.500 2.500h10M2.900 5.500h8M1.500 8.500h10"/>' ],
		'انگل'        => [ 'h', [ '#012169' ], '<path stroke="#fff" stroke-width="4" d="m0 0 30 20M30 0 0 20"/><path stroke="#c8102e" stroke-width="1.500" d="m0 0 30 20M30 0 0 20"/><path stroke="#fff" stroke-width="6" d="M15 0v20M0 10h30"/><path stroke="#c8102e" stroke-width="3.400" d="M15 0v20M0 10h30"/>' ],
	];

	private const SAME = [ 'بریتانیا' => 'انگل', 'امریکا' => 'آمریکا', 'ایالات متحده' => 'آمریکا', 'المان' => 'آلمان' ];

	/** SVG پرچم، یا خالی برای نام ناشناس */
	public static function svg( string $country ): string {
		$country = strtr( $country, [ 'ي' => 'ی', 'ك' => 'ک' ] );
		foreach ( self::SAME as $word => $key ) {
			if ( false !== strpos( $country, $word ) ) {
				$country = $key;
			}
		}
		foreach ( self::LIST as $name => [ $way, $colors, $extra ] ) {
			if ( 0 !== strpos( trim( $country ), $name ) ) {
				continue;
			}
			$bands = '';
			$count = count( $colors );
			foreach ( $colors as $i => $color ) {
				$at     = round( ( 'h' === $way ? 20 : 30 ) * $i / $count, 2 );
				$bands .= '<path fill="' . $color . '" d="' . ( 'h' === $way ? 'M0 ' . $at . 'h30V20H0z' : 'M' . $at . ' 0H30v20H' . $at . 'z' ) . '"/>';
			}

			return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 20" fill="none" aria-hidden="true" focusable="false">' . $bands . $extra . '</svg>';
		}

		return '';
	}
}
