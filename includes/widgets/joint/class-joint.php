<?php
namespace Cnckaran_Core\Widgets\Joint;

use Cnckaran_Core\Widgets\Widget_Helpers;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «سکشن دوتکه» (کدام قطعه مناسب CNC شماست؟).
 *
 * محتوا در پنل نیست: دو کانتینر واقعی المنتور دارد (قطعهٔ آبی و صفحهٔ
 * سرمه‌ای) و هر ویجتی داخلشان می‌نشیند. زبانهٔ قطعه خودش را به عرض آخرین
 * سطر تیتر اندازه می‌کند.
 *
 *   تنظیمات → Config → Renderer (+ کانتینرها) → joint.js
 *   ویرایشگر: content_template() + assets/js/editor/joint.js
 */
class Joint extends Widget_Nested_Base {

	use Widget_Helpers;
	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-joint';
	}

	public function get_title(): string {
		return esc_html__( 'سکشن دوتکه (کدام قطعه؟)', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	public function get_keywords(): array {
		return [ 'cta', 'contact', 'nested', 'footer', 'تماس', 'کدام قطعه', 'فوتر', 'مشاوره', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-joint' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-joint' ];
	}

	/* ---------------- کانتینرها ---------------- */

	private static function container( string $title, array $elements, array $settings = [] ): array {
		$zero = [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ];

		return [
			'elType'   => 'container',
			'settings' => $settings + [
				'_title'        => $title,
				'content_width' => 'full',
				'flex_gap'      => [ 'unit' => 'px', 'size' => 10, 'column' => '10', 'row' => '10', 'isLinked' => true ],
				'padding'       => $zero,
			],
			'elements' => $elements,
		];
	}

	private static function widget( string $type, array $settings ): array {
		return [ 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => [] ];
	}

	private static function dial( string $look, string $icon, string $number, string $tel ): array {
		return self::widget( 'cnckaran-icon-header', [
			'look'        => $look,
			'title'       => $number,
			'title_tag'   => 'span',
			'description' => '',
			'icon_design' => $icon,
			'box_link'    => [ 'url' => 'tel:' . $tel ],
		] );
	}

	/** همان محتوای طرح، آمادهٔ ویرایش؛ شماره‌ها نمونه‌اند */
	protected function get_default_children_elements(): array {
		$grid = [
			'container_type'      => 'grid',
			'grid_columns_grid'   => [ 'unit' => 'custom', 'size' => 'calc(50% - 5px) minmax(0, 1fr) minmax(0, 1fr)', 'sizes' => [] ],
			'grid_columns_grid_mobile' => [ 'unit' => 'custom', 'size' => 'repeat(2, minmax(0, 1fr))', 'sizes' => [] ],
			'grid_rows_grid'      => [ 'unit' => 'custom', 'size' => 'auto', 'sizes' => [] ],
			'grid_gaps'           => [ 'unit' => 'px', 'column' => '10', 'row' => '10', 'isLinked' => true ],
			'grid_gaps_mobile'    => [ 'unit' => 'px', 'column' => '8', 'row' => '8', 'isLinked' => true ],
		];

		$main = self::dial( 'dial-lg', 'phone', '۰۲۱ ۰۰۰۰ ۰۰۰۱', '+982100000001' );
		// روی موبایل شمارهٔ اصلی تمام عرض است
		$main['settings'] += [ '_grid_column_mobile' => 'custom', '_grid_column_custom_mobile' => '1 / -1' ];

		return [
			self::container( __( 'قطعهٔ آبی', 'cnckaran-core' ), [
				self::widget( 'cnckaran-icon-header', [
					'look'        => 'headline',
					'kicker'      => __( 'کدام قطعه', 'cnckaran-core' ),
					'title'       => __( 'مناسب CNC شماست؟', 'cnckaran-core' ),
					'description' => __( "مدل دستگاه یا عکس قطعه را بفرستید؛\nقطعهٔ سازگار را معرفی می‌کنیم.", 'cnckaran-core' ),
					'icon_type'   => 'none',
				] ),
			] ),
			self::container( __( 'صفحهٔ سرمه‌ای', 'cnckaran-core' ), [
				self::widget( 'cnckaran-social', [] ),
				self::container( __( 'شماره‌های تماس', 'cnckaran-core' ), [
					$main,
					self::dial( 'dial', 'phone', '۰۲۱ ۰۰۰۰ ۰۰۰۲', '+982100000002' ),
					self::dial( 'dial', 'mobile', '۰۹۱۲ ۰۰۰ ۰۰۰۰', '+989120000000' ),
				], $grid ),
			] ),
		];
	}

	protected function get_default_repeater_title_setting_key(): string {
		return '';
	}

	protected function get_default_children_title(): string {
		return esc_html__( 'بخش %d', 'cnckaran-core' );
	}

	protected function get_default_children_placeholder_selector(): string {
		return '.ck-jo__body';
	}

	protected function get_default_children_container_placeholder_selector(): string {
		return '.ck-jo__slot';
	}

	/* ---------------- کنترل و رندر ---------------- */

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c        = Config::from_settings( $this->get_settings_for_display() );
			$children = [];
			foreach ( [ 0, 1 ] as $i ) {
				ob_start();
				$this->print_child( $i );
				$children[ $i ] = (string) ob_get_clean();
			}

			echo Renderer::render( $c, $children, $this->is_edit_mode() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes; children are Elementor elements.
		} );
	}

	/** همان اسکلت Renderer؛ کانتینرها را ویرایشگر داخل .ck-jo__slot می‌گذارد */
	protected function content_template(): void {
		?>
		<section class="ck-jo<# if ( 'yes' === settings.show_trace ) { #> ck-jo--trace<# } if ( 'yes' === settings.show_light ) { #> ck-jo--light<# } #>" data-ck-jo aria-label="{{ settings.aria_label }}"><div class="ck-jo__stage">
			<i class="ck-jo__plate" aria-hidden="true"><# if ( 'yes' === settings.show_passes ) { #><svg class="ck-jo__passes"></svg><svg class="ck-jo__passes is-lit"></svg><# } #></i><i class="ck-jo__part" aria-hidden="true"><i></i></i>
			<div class="ck-jo__body"><div class="ck-jo__slot ck-jo__slot--part"></div><div class="ck-jo__slot ck-jo__slot--plate"></div></div>
		</div></section>
		<?php
	}
}
