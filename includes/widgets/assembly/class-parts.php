<?php
namespace Cnckaran_Core\Widgets\Assembly;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** قطعه‌های مجموعهٔ بازشده؛ همه روی یک محور افقی (y = 120) کشیده شده‌اند. */
final class Parts {

	private const PARTS = [
		'base' => '<g><path d="M150 86L192 86A9.2 34 0 0 1 192 154L150 154Z" class="ck-as-sb"/><ellipse cx="150" cy="120" rx="9.2" ry="34" class="ck-as-sf"/><path d="M154 96H196M154 106H196M154 116H196M154 126H196M154 136H196M154 146H196" class="ck-as-sl"/><rect x="76" y="34" width="80" height="172" rx="7" class="ck-as-sb"/><path d="M30 42Q30 34 38 34H76V206H38Q30 206 30 198Z" class="ck-as-sf"/><ellipse cx="53" cy="56" rx="5" ry="11" class="ck-as-sd"/><ellipse cx="53" cy="184" rx="5" ry="11" class="ck-as-sd"/><circle cx="116" cy="58" r="8" class="ck-as-sd"/><circle cx="116" cy="182" r="8" class="ck-as-sd"/><path d="M28 74L53 74A12.4 46 0 0 1 53 166L28 166Z" class="ck-as-sb"/><ellipse cx="28" cy="120" rx="12.4" ry="46" class="ck-as-sf"/><ellipse cx="28" cy="120" rx="8.4" ry="31" class="ck-as-sd"/></g>',
		'bush' => '<g><path d="M66 80L176 80A10.8 40 0 0 1 176 160L66 160Z" class="ck-as-sb"/><ellipse cx="66" cy="120" rx="10.8" ry="40" class="ck-as-sf"/><path d="M42 58L66 58A16.7 62 0 0 1 66 182L42 182Z" class="ck-as-sb"/><ellipse cx="42" cy="120" rx="16.7" ry="62" class="ck-as-sf"/><ellipse cx="42" cy="120" rx="7.8" ry="29" class="ck-as-sd"/></g>',
		'collet' => '<g><path d="M98 80L176 93A7.3 27 0 0 1 176 147L98 160Z" class="ck-as-sb"/><path d="M104 100H176M104 113H176M104 127H176M104 140H176" class="ck-as-sl"/><path d="M46 64L98 64A15.1 56 0 0 1 98 176L46 176Z" class="ck-as-sb"/><ellipse cx="46" cy="120" rx="15.1" ry="56" class="ck-as-sf"/><path d="M62 74H110M62 86H110M62 100H110M62 114H110M62 128H110M62 142H110M62 156H110M62 167H110" class="ck-as-sl"/><ellipse cx="46" cy="120" rx="10.3" ry="38" class="ck-as-sa"/><path d="M49.9 123.9L55.9 129.8M48 133L51.1 152.9M45 134.5L43.4 156.7M42.5 127.5L37.1 139.1M42.1 116.1L36.1 110.2M44 107L40.9 87.1M47 105.5L48.6 83.3M49.5 112.5L54.9 100.9" class="ck-as-sl"/><ellipse cx="46" cy="120" rx="4.1" ry="15" class="ck-as-sd"/></g>',
		'flange' => '<g><path d="M112 68L190 90A8.1 30 0 0 1 190 150L112 172Z" class="ck-as-sb"/><ellipse cx="112" cy="120" rx="14" ry="52" class="ck-as-sf"/><path d="M102 56L118 56A17.3 64 0 0 1 118 184L102 184Z" class="ck-as-sb"/><ellipse cx="102" cy="120" rx="17.3" ry="64" class="ck-as-sf"/><path d="M96 64L104 64A15.1 56 0 0 1 104 176L96 176Z" class="ck-as-sd"/><path d="M82 56L96 56A17.3 64 0 0 1 96 184L82 184Z" class="ck-as-sb"/><ellipse cx="82" cy="120" rx="17.3" ry="64" class="ck-as-sf"/><path d="M26 83L82 83A10 37 0 0 1 82 157L26 157Z" class="ck-as-sb"/><ellipse cx="26" cy="120" rx="10" ry="37" class="ck-as-sf"/><ellipse cx="26" cy="120" rx="5.9" ry="22" class="ck-as-sd"/></g>',
		'gear' => '<g><path d="M118 86L182 86A9.2 34 0 0 1 182 154L118 154Z" class="ck-as-ob"/><ellipse cx="118" cy="120" rx="9.2" ry="34" class="ck-as-of"/><path d="M76 56L118 56A17.3 64 0 0 1 118 184L76 184Z" class="ck-as-ob"/><path d="M82 114.2H128.4M82 125.8H128.4M82 139.1H128.4M82 149.7H128.4M82 161H128.4M82 169.2H128.4M82 176.7H128.4M82 181.1H128.4M82 183.7H128.4M82 56.3H128.4M82 58.9H128.4M82 63.3H128.4M82 70.8H128.4M82 79H128.4M82 90.3H128.4M82 100.9H128.4" class="ck-as-ol"/><path d="M93.2 114.2L93.2 125.8L90.4 126.3L90 134.6L92.5 139.1L91.3 149.7L88.7 146.3L87.4 153.3L89.3 161L87.1 169.2L85 162.2L83.1 166.9L84 176.7L81.1 181.1L79.9 171.7L77.7 173.4L77.6 183.7L74.4 183.7L74.3 173.4L72.1 171.7L70.9 181.1L68 176.7L68.9 166.9L67 162.2L64.9 169.2L62.7 161L64.6 153.3L63.3 146.3L60.7 149.7L59.5 139.1L62 134.6L61.6 126.3L58.8 125.8L58.8 114.2L61.6 113.7L62 105.4L59.5 100.9L60.7 90.3L63.3 93.7L64.6 86.7L62.7 79L64.9 70.8L67 77.8L68.9 73.1L68 63.3L70.9 58.9L72.1 68.3L74.3 66.6L74.4 56.3L77.6 56.3L77.7 66.6L79.9 68.3L81.1 58.9L84 63.3L83.1 73.1L85 77.8L87.1 70.8L89.3 79L87.4 86.7L88.7 93.7L91.3 90.3L92.5 100.9L90 105.4L90.4 113.7Z" class="ck-as-of"/><path d="M30 92L76 92A7.6 28 0 0 1 76 148L30 148Z" class="ck-as-ob"/><ellipse cx="30" cy="120" rx="7.6" ry="28" class="ck-as-of"/><path d="M36 102H72M36 114H72M36 126H72M36 138H72" class="ck-as-ol"/><ellipse cx="30" cy="120" rx="3" ry="11" class="ck-as-od"/></g>',
		'draft' => '<g><path d="M118 86L182 86A9.2 34 0 0 1 182 154L118 154Z" class="ck-as-wb"/><ellipse cx="118" cy="120" rx="9.2" ry="34" class="ck-as-wf"/><path d="M76 56L118 56A17.3 64 0 0 1 118 184L76 184Z" class="ck-as-wb"/><path d="M82 114.2H128.4M82 125.8H128.4M82 139.1H128.4M82 149.7H128.4M82 161H128.4M82 169.2H128.4M82 176.7H128.4M82 181.1H128.4M82 183.7H128.4M82 56.3H128.4M82 58.9H128.4M82 63.3H128.4M82 70.8H128.4M82 79H128.4M82 90.3H128.4M82 100.9H128.4" class="ck-as-wl"/><path d="M93.2 114.2L93.2 125.8L90.4 126.3L90 134.6L92.5 139.1L91.3 149.7L88.7 146.3L87.4 153.3L89.3 161L87.1 169.2L85 162.2L83.1 166.9L84 176.7L81.1 181.1L79.9 171.7L77.7 173.4L77.6 183.7L74.4 183.7L74.3 173.4L72.1 171.7L70.9 181.1L68 176.7L68.9 166.9L67 162.2L64.9 169.2L62.7 161L64.6 153.3L63.3 146.3L60.7 149.7L59.5 139.1L62 134.6L61.6 126.3L58.8 125.8L58.8 114.2L61.6 113.7L62 105.4L59.5 100.9L60.7 90.3L63.3 93.7L64.6 86.7L62.7 79L64.9 70.8L67 77.8L68.9 73.1L68 63.3L70.9 58.9L72.1 68.3L74.3 66.6L74.4 56.3L77.6 56.3L77.7 66.6L79.9 68.3L81.1 58.9L84 63.3L83.1 73.1L85 77.8L87.1 70.8L89.3 79L87.4 86.7L88.7 93.7L91.3 90.3L92.5 100.9L90 105.4L90.4 113.7Z" class="ck-as-wf"/><path d="M30 92L76 92A7.6 28 0 0 1 76 148L30 148Z" class="ck-as-wb"/><ellipse cx="30" cy="120" rx="7.6" ry="28" class="ck-as-wf"/><path d="M36 102H72M36 114H72M36 126H72M36 138H72" class="ck-as-wl"/><ellipse cx="30" cy="120" rx="3" ry="11" class="ck-as-wd"/><path class="ck-as-dim" d="M30 206V226M182 160V226M30 220H182M36 216L30 220L36 224M176 216L182 220L176 224M58 56H20M58 184H20M26 56V184M22 62L26 56L30 62M22 178L26 184L30 178"/></g>',
	];

	/** گرادیان فلز و کهربایی؛ برای هر ویجت یک بار */
	private const METAL = '<linearGradient id="ck-as-st-b" x2="0" y2="1"><stop stop-color="#7888B0"/><stop offset=".18" stop-color="#D5DEF1"/><stop offset=".32" stop-color="#F7F9FE"/><stop offset=".56" stop-color="#A3B1D2"/><stop offset=".84" stop-color="#56668F"/><stop offset="1" stop-color="#8493B9"/></linearGradient><linearGradient id="ck-as-st-f" x2=".6" y2="1"><stop stop-color="#FDFEFF"/><stop offset=".5" stop-color="#BECAE4"/><stop offset="1" stop-color="#8493B9"/></linearGradient><linearGradient id="ck-as-am-b" x2="0" y2="1"><stop stop-color="#B26C00"/><stop offset=".22" stop-color="#FFD98A"/><stop offset=".36" stop-color="#FFEBC0"/><stop offset=".58" stop-color="#F7A50C"/><stop offset=".84" stop-color="#8F5400"/><stop offset="1" stop-color="#C97E08"/></linearGradient><linearGradient id="ck-as-am-f" x2=".6" y2="1"><stop stop-color="#FFE9B8"/><stop offset=".5" stop-color="#FFB931"/><stop offset="1" stop-color="#D98A06"/></linearGradient>';

	/** @return array<string,string> */
	public static function options(): array {
		return [
			'base'   => esc_html__( 'بیس تارت', 'cnckaran-core' ),
			'bush'   => esc_html__( 'بوش', 'cnckaran-core' ),
			'collet' => esc_html__( 'کولت', 'cnckaran-core' ),
			'flange' => esc_html__( 'هولدر', 'cnckaran-core' ),
			'gear'   => esc_html__( 'چرخ‌دندهٔ کهربایی', 'cnckaran-core' ),
			'draft'  => esc_html__( 'نقشهٔ چرخ‌دنده', 'cnckaran-core' ),
		];
	}

	public static function has( string $name ): bool {
		return isset( self::PARTS[ $name ] );
	}

	public static function svg( string $name ): string {
		return '<svg class="ck-as__part" viewBox="0 0 200 240" aria-hidden="true" focusable="false">' . ( self::PARTS[ $name ] ?? '' ) . '</svg>';
	}

	public static function metal(): string {
		return '<svg class="ck-as__metal" width="0" height="0" aria-hidden="true" focusable="false"><defs>' . self::METAL . '</defs></svg>';
	}
}
