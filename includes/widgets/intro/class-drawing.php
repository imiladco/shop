<?php
namespace Cnckaran_Core\Widgets\Intro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * چهار قطعه، هرکدام نیمی نقشه و نیمی جسم واقعی. عکس هر قطعه با نقشه‌اش هم‌اندازه است
 * (assets/img/objects)، پس همراه افزونه می‌آید و انتخابی نیست. مرز دو نیمه را cut.js جابه‌جا می‌کند.
 *
 *   at    جا و زاویهٔ خط برش؛ سمت منفی آن جسم است
 *   reach بیشترین فاصلهٔ خط از جای اصلی
 */
final class Drawing {

	private const OBJECTS = [
		'door' => [
			'view'  => '-300 -384 600 800',
			'at'    => 'translate(12 0) rotate(180)',
			'reach' => 270,
			'ink'   => '<path pathLength="1" d="M-226 -344A8 8 0 0 1 -218 -352L218 -352A8 8 0 0 1 226 -344L226 332A8 8 0 0 1 218 340L-218 340A8 8 0 0 1 -226 332Z"/><path pathLength="1" d="M-196 -318A4 4 0 0 1 -192 -322L192 -322A4 4 0 0 1 196 -318L196 336A4 4 0 0 1 192 340L-192 340A4 4 0 0 1 -196 336Z"/><path pathLength="1" class="ck-in-b" d="M-146 -262A10 10 0 0 1 -136 -272L136 -272A10 10 0 0 1 146 -262L146 -68A10 10 0 0 1 136 -58L-136 -58A10 10 0 0 1 -146 -68Z"/><path pathLength="1" class="ck-in-b" d="M-146 2A10 10 0 0 1 -136 -8L136 -8A10 10 0 0 1 146 2L146 280A10 10 0 0 1 136 290L-136 290A10 10 0 0 1 -146 280Z"/><path pathLength="1" class="ck-in-b" d="M-204 -250h-14v44h14z"/><path pathLength="1" class="ck-in-b" d="M-204 -22h-14v44h14z"/><path pathLength="1" class="ck-in-b" d="M-204 226h-14v44h14z"/>',
			'marks' => '',
			'dims'  => '<path d="M-226 350V396M226 350V396M-226 384L226 384"/><path class="ck-in-tip" transform="translate(-226 384) rotate(180.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(226 384) rotate(0.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(-110.0 375.0) rotate(0)">W</text><path d="M-236 -352H-278M-236 340H-278M-266 -352L-266 340"/><path class="ck-in-tip" transform="translate(-266 -352) rotate(270.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(-266 340) rotate(90.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(-276.0 -6.0) rotate(-90)">H</text><path class="ck-in-axis" d="M-250 14H8"/>',
			'cut'   => 'M0 -372V364',
		],
		'question' => [
			'view'  => '-300 -352 600 692',
			'at'    => 'translate(0 8) rotate(90)',
			'reach' => 350,
			'ink'   => '<path pathLength="1" d="M167.5 -131.5L168.8 -138.5L169.9 -146.7L170.6 -154.9L171 -163.1L170.9 -171.4L170.5 -179.6L169.6 -187.8L168.4 -195.9L166.7 -204L164.7 -212L162.3 -219.8L159.5 -227.6L156.4 -235.2L152.9 -242.7L149 -249.9L144.8 -257L140.2 -263.9L135.4 -270.5L130.2 -276.9L124.7 -283L118.9 -288.9L112.8 -294.5L106.5 -299.8L100 -304.7L93.2 -309.4L86.2 -313.7L78.9 -317.7L71.5 -321.3L64 -324.6L56.3 -327.5L48.4 -330L40.5 -332.1L32.4 -333.9L24.3 -335.3L16.1 -336.2L7.9 -336.8L-0.3 -337L-8.5 -336.8L-16.7 -336.2L-24.9 -335.2L-33 -333.8L-41.1 -332L-49 -329.8L-56.8 -327.3L-64.5 -324.3L-72.1 -321.1L-79.5 -317.4L-86.7 -313.4L-93.7 -309.1L-100.5 -304.4L-107 -299.4L-113.3 -294.1L-119.3 -288.5L-125.1 -282.6L-130.6 -276.4L-135.7 -270L-140.6 -263.4L-145.1 -256.5L-149.3 -249.4L-153.1 -242.1L-156.6 -234.7L-159.7 -227L-162.5 -219.3L-164.9 -211.4L-166.9 -203.4L-168.5 -195.3L-169.7 -187.2L-170.5 -179L-170.9 -170.8L-171 -162.5L-170.6 -154.3L-169.8 -146.1L-168.7 -137.9L-167.1 -129.9L-165.2 -121.9L-162.9 -113.9L-160.2 -106.2L-157.1 -98.5L-153.8 -91.3L-150.9 -85.5L-148 -80.2L-144.9 -75L-141.8 -70L-138.6 -65.2L-135.3 -60.6L-131.9 -56.1L-128.5 -51.8L-125.1 -47.7L-121.7 -43.7L-118.3 -39.8L-114.9 -36.1L-111.5 -32.4L-108.1 -28.9L-104.8 -25.5L-101.5 -22.2L-98.2 -19L-95.1 -15.9L-91.9 -12.9L-88.9 -9.9L-86 -7L-83.1 -4.2L-80.3 -1.4L-77.7 1.4L-75.1 4.1L-72.6 6.7L-70.3 9.3L-68 11.9L-65.9 14.4L-63.9 16.9L-62 19.4L-60.2 21.9L-58.6 24.3L-57 26.8L-55.5 29.3L-54.2 31.7L-52.9 34.2L-51.8 36.7L-50.7 39.3L-49.7 42L-48.8 44.7L-48 47.6L-47.2 50.5L-46.6 53.6L-46 56.9L-45.6 60.4L-45.3 64L-45.1 67.9L-45 72.1L-45 130L45 130L45 71.9L44.9 64.8L44.5 57.7L43.9 50.7L43 43.9L41.9 37.2L40.6 30.7L39 24.4L37.2 18.1L35.2 12.1L33 6.2L30.7 0.6L28.1 -4.9L25.4 -10.3L22.6 -15.4L19.7 -20.4L16.6 -25.1L13.5 -29.7L10.3 -34.2L7 -38.4L3.7 -42.6L0.4 -46.5L-2.9 -50.4L-6.2 -54.1L-9.6 -57.7L-12.9 -61.1L-16.2 -64.5L-19.5 -67.8L-22.7 -71L-25.9 -74.1L-29 -77.2L-32 -80.2L-35 -83.1L-38 -86L-40.8 -88.9L-43.6 -91.7L-46.3 -94.5L-48.9 -97.3L-51.4 -100L-53.8 -102.7L-56.1 -105.4L-58.4 -108.2L-60.5 -110.9L-62.5 -113.6L-64.5 -116.3L-66.3 -119.1L-68.1 -121.9L-69.7 -124.7L-71.3 -127.6L-72.7 -130.2L-74.4 -134L-75.9 -137.7L-77.2 -141.3L-78.3 -145.1L-79.2 -148.9L-79.9 -152.7L-80.4 -156.6L-80.8 -160.5L-81 -164.4L-81 -168.3L-80.8 -172.2L-80.4 -176L-79.8 -179.9L-79 -183.7L-78.1 -187.5L-77 -191.2L-75.7 -194.9L-74.2 -198.5L-72.5 -202.1L-70.7 -205.5L-68.7 -208.9L-66.6 -212.1L-64.3 -215.3L-61.8 -218.3L-59.3 -221.2L-56.5 -224L-53.7 -226.7L-50.7 -229.2L-47.6 -231.6L-44.4 -233.8L-41.1 -235.8L-37.6 -237.7L-34.2 -239.4L-30.6 -241L-26.9 -242.4L-23.2 -243.6L-19.5 -244.6L-15.6 -245.5L-11.8 -246.1L-7.9 -246.6L-4 -246.9L-0.1 -247L3.8 -246.9L7.6 -246.6L11.5 -246.2L15.4 -245.5L19.2 -244.7L22.9 -243.7L26.7 -242.5L30.3 -241.1L33.9 -239.6L37.4 -237.9L40.8 -236L44.1 -233.9L47.3 -231.7L50.5 -229.4L53.5 -226.9L56.3 -224.2L59.1 -221.4L61.7 -218.5L64.1 -215.5L66.4 -212.4L68.6 -209.1L70.6 -205.8L72.4 -202.3L74.1 -198.8L75.6 -195.2L76.9 -191.5L78 -187.8L79 -184L79.8 -180.2L80.3 -176.3L80.7 -172.4L81 -168.5L81 -164.6L80.8 -160.7L80.5 -156.9L79.9 -153L79 -148.1Z"/><path pathLength="1" d="M58 236A58 58 0 0 1 -58 236A58 58 0 0 1 58 236Z"/><path pathLength="1" class="ck-in-b" d="M30 236L15 262L-15 262L-30 236L-15 210L15 210Z"/><circle pathLength="1" class="ck-in-b" cx="0" cy="236" r="49"/>',
			'marks' => '',
			'dims'  => '<path d="M-46 138V186M46 138V186M-46 176L46 176"/><path class="ck-in-tip" transform="translate(-46 176) rotate(180.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(46 176) rotate(0.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(0.0 166.0) rotate(0)">W</text><path d="M41 277L96 320H168"/><path class="ck-in-tip" transform="translate(41 277) rotate(-142)" d="M0 0L-13 -3.6V3.6Z"/><text x="132" y="311">ØD</text><path class="ck-in-axis" d="M0 24V334M-86 236H86"/><path d="M-52 130H-162M-64 294H-162M-150 130L-150 294"/><path class="ck-in-tip" transform="translate(-150 130) rotate(270.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(-150 294) rotate(90.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(-160.0 212.0) rotate(-90)">H</text>',
			'cut'   => 'M0 -236V236',
		],
		'square' => [
			'view'  => '-306 -344 650 640',
			'at'    => 'translate(-172 160) rotate(45)',
			'reach' => 470,
			'ink'   => '<path pathLength="1" d="M-292 -330L-172 -330L-172 160L330 160L330 280L-292 280Z"/><path pathLength="1" class="ck-in-b" d="M-215 -286A17 17 0 0 1 -249 -286A17 17 0 0 1 -215 -286Z"/><path pathLength="1" class="ck-in-b" d="M303 220A17 17 0 0 1 269 220A17 17 0 0 1 303 220Z"/><path class="ck-in-b" stroke-width="1.2" d="M-157 160v15M-152 160v15M-147 160v15M-142 160v15M-137 160v24M-132 160v15M-127 160v15M-122 160v15M-117 160v15M-112 160v34M-107 160v15M-102 160v15M-97 160v15M-92 160v15M-87 160v24M-82 160v15M-77 160v15M-72 160v15M-67 160v15M-62 160v34M-57 160v15M-52 160v15M-47 160v15M-42 160v15M-37 160v24M-32 160v15M-27 160v15M-22 160v15M-17 160v15M-12 160v34M-7 160v15M-2 160v15M3 160v15M8 160v15M13 160v24M18 160v15M23 160v15M28 160v15M33 160v15M38 160v34M43 160v15M48 160v15M53 160v15M58 160v15M63 160v24M68 160v15M73 160v15M78 160v15M83 160v15M88 160v34M93 160v15M98 160v15M103 160v15M108 160v15M113 160v24M118 160v15M123 160v15M128 160v15M133 160v15M138 160v34M143 160v15M148 160v15M153 160v15M158 160v15M163 160v24M168 160v15M173 160v15M178 160v15M183 160v15M188 160v34M193 160v15M198 160v15M203 160v15M208 160v15M213 160v24M218 160v15M223 160v15M228 160v15M233 160v15M238 160v34M243 160v15M248 160v15M253 160v15M258 160v15M263 160v24"/>',
			'marks' => '<path class="ck-in-grad" d="M-172 145h-15M-172 140h-15M-172 135h-15M-172 130h-15M-172 125h-24M-172 120h-15M-172 115h-15M-172 110h-15M-172 105h-15M-172 100h-34M-172 95h-15M-172 90h-15M-172 85h-15M-172 80h-15M-172 75h-24M-172 70h-15M-172 65h-15M-172 60h-15M-172 55h-15M-172 50h-34M-172 45h-15M-172 40h-15M-172 35h-15M-172 30h-15M-172 25h-24M-172 20h-15M-172 15h-15M-172 10h-15M-172 5h-15M-172 0h-34M-172 -5h-15M-172 -10h-15M-172 -15h-15M-172 -20h-15M-172 -25h-24M-172 -30h-15M-172 -35h-15M-172 -40h-15M-172 -45h-15M-172 -50h-34M-172 -55h-15M-172 -60h-15M-172 -65h-15M-172 -70h-15M-172 -75h-24M-172 -80h-15M-172 -85h-15M-172 -90h-15M-172 -95h-15M-172 -100h-34M-172 -105h-15M-172 -110h-15M-172 -115h-15M-172 -120h-15M-172 -125h-24M-172 -130h-15M-172 -135h-15M-172 -140h-15M-172 -145h-15M-172 -150h-34M-172 -155h-15M-172 -160h-15M-172 -165h-15M-172 -170h-15M-172 -175h-24M-172 -180h-15M-172 -185h-15M-172 -190h-15M-172 -195h-15M-172 -200h-34M-172 -205h-15M-172 -210h-15M-172 -215h-15M-172 -220h-15M-172 -225h-24M-172 -230h-15M-172 -235h-15M-172 -240h-15M-172 -245h-15M-172 -250h-34M-172 -255h-15M-172 -260h-15M-172 -265h-15M-172 -270h-15M-172 -275h-24"/>',
			'dims'  => '<text class="ck-in-n1" x="-222" y="106">۱</text><text class="ck-in-n1" x="-222" y="56">۲</text><text class="ck-in-n1" x="-222" y="6">۳</text><text class="ck-in-n1" x="-222" y="-44">۴</text><text class="ck-in-n1" x="-222" y="-94">۵</text><text class="ck-in-n1" x="-222" y="-144">۶</text><text class="ck-in-n1" x="-222" y="-194">۷</text><text class="ck-in-n1" x="-222" y="-244">۸</text><text class="ck-in-n2" x="-112" y="216">۱</text><text class="ck-in-n2" x="-62" y="216">۲</text><text class="ck-in-n2" x="-12" y="216">۳</text><text class="ck-in-n2" x="38" y="216">۴</text><text class="ck-in-n2" x="88" y="216">۵</text><text class="ck-in-n2" x="138" y="216">۶</text><text class="ck-in-n2" x="188" y="216">۷</text><text class="ck-in-n2" x="238" y="216">۸</text><path class="ck-in-axis" d="M-172 -10A170 170 0 0 1 -2 160"/><text x="22" y="92" class="ck-in-deg">90°</text><path d="M-292 288V328M330 288V328M-292 316L330 316"/><path class="ck-in-tip" transform="translate(-292 316) rotate(180.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(330 316) rotate(0.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(19.0 307.0) rotate(0)">L</text>',
			'cut'   => 'M0 -250V178',
		],
		'lock' => [
			'view'  => '-300 -320 600 660',
			'at'    => 'translate(0 0) rotate(0)',
			'reach' => 240,
			'ink'   => '<path pathLength="1" d="M-168 -110A168 168 0 0 1 -0 -278A168 168 0 0 1 168 -110L168 -40L104 -40L104 -110A104 104 0 0 0 -0 -214A104 104 0 0 0 -104 -110L-104 -40L-168 -40Z"/><path pathLength="1" d="M-215 -2A44 44 0 0 1 -171 -46L171 -46A44 44 0 0 1 215 -2L215 256A44 44 0 0 1 171 300L-171 300A44 44 0 0 1 -215 256Z"/><path pathLength="1" class="ck-in-b" d="M104 122A104 104 0 0 1 -104 122A104 104 0 0 1 104 122Z"/><path pathLength="1" class="ck-in-b" d="M-17.2 124.6A30 30 0 0 1 -0 70A30 30 0 0 1 17.2 124.6L26 186L-26 186Z"/><circle pathLength="1" class="ck-in-b" cx="0" cy="122" r="92"/>',
			'marks' => '',
			'dims'  => '<path d="M-215 304V342M215 304V342M-215 330L215 330"/><path class="ck-in-tip" transform="translate(-215 330) rotate(180.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(215 330) rotate(0.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(90.0 321.0) rotate(0)">W</text><path d="M222 -46H274M222 300H274M262 -46L262 300"/><path class="ck-in-tip" transform="translate(262 -46) rotate(270.0)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-in-tip" transform="translate(262 300) rotate(90.0)" d="M0 0L-13 -3.6V3.6Z"/><text transform="translate(252.0 127.0) rotate(-90)">H</text><path d="M118.800 -228.800L166 -276H238"/><path class="ck-in-tip" transform="translate(118.8 -228.8) rotate(135)" d="M0 0L-13 -3.6V3.6Z"/><text x="202" y="-285">ØD</text><path class="ck-in-axis" d="M4 122H250"/>',
			'cut'   => 'M0 -302V322',
		],
	];

	public static function names(): array {
		return array_keys( self::OBJECTS );
	}

	/** @param string $id شناسهٔ یکتا و امن */
	public static function svg( string $name, string $id ): string {
		$o    = self::OBJECTS[ $name ];
		$half = static function ( string $key, int $x ) use ( $id, $o ): string {
			return '<clipPath id="' . $id . '-' . $key . '"><rect class="ck-in-win-' . $key . '" x="' . $x . '" y="-900" width="900" height="1800" transform="' . $o['at'] . '"/></clipPath>';
		};

		return '<svg class="ck-in__sheet" viewBox="' . $o['view'] . '" data-reach="' . $o['reach'] . '" aria-hidden="true" focusable="false"><defs>' . $half( 'metal', -900 ) . $half( 'cad', 0 ) . '</defs>'
			. '<g clip-path="url(#' . $id . '-cad)"><g class="ck-in-ink">' . $o['ink'] . '</g></g>'
			. '<image href="' . esc_url( CNCKARAN_CORE_URL . 'assets/img/objects/' . $name . '.webp' ) . '" x="-400" y="-400" width="800" height="800" clip-path="url(#' . $id . '-metal)"/>'
			. ( '' !== $o['marks'] ? '<g>' . $o['marks'] . '</g>' : '' ) . '<g class="ck-in-late ck-in-dims">' . $o['dims'] . '</g>'
			. '<g transform="' . $o['at'] . '"><g class="ck-in-cut"><path d="' . $o['cut'] . '"/></g></g></svg>';
	}
}
