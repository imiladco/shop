<?php
namespace Cnckaran_Core\Widgets\Blueprint;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** یک فلنج در دو حالت: سمت راست نقشه، سمت چپ فلز؛ خط برش کهربایی مرز آن‌هاست. */
final class Drawing {

	private const OUTLINE = 'M276.2 117.2A300 300 0 0 1 117.2 276.2Q97.7 283.7 90.7 271.2L70.2 229.5Q61.2 213.4 42.4 217.9A222 222 0 0 1 -42.4 217.9Q-61.2 213.4 -70.2 229.5L-90.7 271.2Q-97.7 283.7 -117.2 276.2L-117.2 276.2A300 300 0 0 1 -276.2 117.2Q-283.7 97.7 -271.2 90.7L-229.5 70.2Q-213.4 61.2 -217.9 42.4A222 222 0 0 1 -217.9 -42.4Q-213.4 -61.2 -229.5 -70.2L-271.2 -90.7Q-283.7 -97.7 -276.2 -117.2L-276.2 -117.2A300 300 0 0 1 -117.2 -276.2Q-97.7 -283.7 -90.7 -271.2L-70.2 -229.5Q-61.2 -213.4 -42.4 -217.9A222 222 0 0 1 42.4 -217.9Q61.2 -213.4 70.2 -229.5L90.7 -271.2Q97.7 -283.7 117.2 -276.2L117.2 -276.2A300 300 0 0 1 276.2 -117.2Q283.7 -97.7 271.2 -90.7L229.5 -70.2Q213.4 -61.2 217.9 -42.4A222 222 0 0 1 217.9 42.4Q213.4 61.2 229.5 70.2L271.2 90.7Q283.7 97.7 276.2 117.2Z';
	private const INK     = '<path pathLength="1" d="' . self::OUTLINE . '"/><circle pathLength="1" class="ck-bp-b" r="154"/><circle pathLength="1" class="ck-bp-b" r="139"/><circle pathLength="1" r="122"/><circle pathLength="1" class="ck-bp-h" cx="182.4" cy="182.4" r="17"/><path class="ck-bp-axis" d="M161.2 161.2L203.6 203.6"/><circle pathLength="1" class="ck-bp-h" cx="-182.4" cy="182.4" r="17"/><path class="ck-bp-axis" d="M-161.2 161.2L-203.6 203.6"/><circle pathLength="1" class="ck-bp-h" cx="-182.4" cy="-182.4" r="17"/><path class="ck-bp-axis" d="M-161.2 -161.2L-203.6 -203.6"/><circle pathLength="1" class="ck-bp-h" cx="182.4" cy="-182.4" r="17"/><path class="ck-bp-axis" d="M161.2 -161.2L203.6 -203.6"/><circle pathLength="1" class="ck-bp-h" cx="186" cy="0" r="10"/><circle pathLength="1" class="ck-bp-h" cx="0" cy="186" r="10"/><circle pathLength="1" class="ck-bp-h" cx="-186" cy="0" r="10"/><circle pathLength="1" class="ck-bp-h" cx="0" cy="-186" r="10"/>';
	private const DIMS    = '<path d="M300 276V372M-300 276V372M-300 360H300"/><path class="ck-bp-tip" transform="translate(-300 360) rotate(180)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-bp-tip" transform="translate(300 360) rotate(0)" d="M0 0L-13 -3.6V3.6Z"/><text x="150" y="352">ØD</text><path d="M86.300 -86.300L262 -262H352"/><path class="ck-bp-tip" transform="translate(86.3 -86.3) rotate(135)" d="M0 0L-13 -3.6V3.6Z"/><text x="307" y="-271">ØB</text><path d="M194.500 194.500L262 262H352"/><path class="ck-bp-tip" transform="translate(194.5 194.5) rotate(-135)" d="M0 0L-13 -3.6V3.6Z"/><text x="307" y="253">4×Ød</text><path d="M278 -91H328M278 91H328M318 -91V91"/><path class="ck-bp-tip" transform="translate(318 -91) rotate(-90)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-bp-tip" transform="translate(318 91) rotate(90)" d="M0 0L-13 -3.6V3.6Z"/><text x="0" y="0" transform="translate(311 46) rotate(-90)">W</text><path d="M350 0A350 350 0 0 0 247.5 -247.5"/><path class="ck-bp-tip" transform="translate(350 0) rotate(92)" d="M0 0L-13 -3.6V3.6Z"/><path class="ck-bp-tip" transform="translate(247.5 -247.5) rotate(-137)" d="M0 0L-13 -3.6V3.6Z"/><text x="352" y="-140">45°</text>';
	private const CUT     = '<path class="ck-bp-sec-line" d="M0 -304V304M0 -304H-24M0 304H-24"/><path class="ck-bp-sec-tip" d="M-22 -309.500L-36 -304L-22 -298.500ZM-22 298.500L-36 304L-22 309.500Z"/><text x="-52" y="-298">A</text><text x="-52" y="310">A</text>';

	/** @param string $id شناسهٔ یکتا و امن */
	public static function svg( string $id, string $photo ): string {
		$metal = '' !== $photo
			? '<image href="' . esc_url( $photo ) . '" x="-400" y="-400" width="800" height="800"/>'
			: '<path fill="url(#' . $id . '-steel)" fill-rule="evenodd" d="' . self::OUTLINE . 'M122 0A122 122 0 1 0 -122 0A122 122 0 1 0 122 0Z"/>';

		return '<svg class="ck-bp__sheet" viewBox="-306 -324 702 702" aria-hidden="true" focusable="false"><defs>'
			. '<linearGradient id="' . $id . '-steel" x2="1" y2="1"><stop stop-color="#e9eef8"/><stop offset=".4" stop-color="#7d8caf"/><stop offset=".6" stop-color="#c9d3e8"/><stop offset="1" stop-color="#4a5a84"/></linearGradient>'
			. '<clipPath id="' . $id . '-metal"><rect class="ck-bp-win-metal" x="-400" y="-400" width="400" height="800"/></clipPath><clipPath id="' . $id . '-cad"><rect class="ck-bp-win-cad" x="0" y="-400" width="400" height="800"/></clipPath></defs>'
			. '<g clip-path="url(#' . $id . '-cad)"><g class="ck-bp-ink">' . self::INK . '</g><g class="ck-bp-late"><circle class="ck-bp-axis" r="258"/><path class="ck-bp-axis" d="M-392 0H392"/></g></g>'
			. '<g clip-path="url(#' . $id . '-metal)">' . $metal . '</g>'
			. '<g class="ck-bp-late ck-bp-dims">' . self::DIMS . '</g><g class="ck-bp-cut">' . self::CUT . '</g></svg>';
	}
}
