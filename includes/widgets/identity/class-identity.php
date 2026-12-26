<?php
namespace Cnckaran_Core\Widgets\Identity;

use Cnckaran_Core\Widgets\Nested_Content;
use Cnckaran_Core\Widgets\Widget_Helpers;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «سکشن برند»: لوگو، دربارهٔ برند، بخش بازشو و شبکه‌ها در پایین فوتر.
 *
 * مثل سکشن دوتکه محتوا در پنل نیست: چهار کانتینر واقعی المنتور دارد.
 *
 *   تنظیمات → Config → Renderer (+ کانتینرها) → identity.js
 *   ویرایشگر: content_template() + assets/js/editor/nested.js
 */
class Identity extends Widget_Nested_Base {

	use Widget_Helpers;
	use Nested_Content;
	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-identity';
	}

	public function get_title(): string {
		return esc_html__( 'سکشن برند (لوگو و درباره)', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-site-identity';
	}

	public function get_keywords(): array {
		return [ 'about', 'brand', 'logo', 'nested', 'footer', 'درباره', 'برند', 'لوگو', 'فوتر', 'حق نشر', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-identity' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-identity' ];
	}

	/* ---------------- کانتینرها ---------------- */

	private static function note( string $title, string $text ): array {
		return self::widget( 'cnckaran-icon-header', [
			'look'        => 'headline',
			'title'       => $title,
			'title_tag'   => 'h3',
			'description' => $text,
			'icon_type'   => 'none',
		] );
	}

	/** همان محتوای طرح، آمادهٔ ویرایش؛ ترتیب با اسلات‌های Renderer یکی است */
	protected function get_default_children_elements(): array {
		$story = [
			'container_type'           => 'grid',
			'grid_columns_grid'        => self::tracks( 'repeat(4, minmax(0, 1fr))' ),
			'grid_columns_grid_tablet' => self::tracks( 'repeat(2, minmax(0, 1fr))' ),
			'grid_columns_grid_mobile' => self::tracks( 'minmax(0, 1fr)' ),
			'grid_rows_grid'           => self::tracks( 'auto' ),
			'grid_gaps'                => self::gap( 20, 32 ),
			'grid_gaps_mobile'         => self::gap( 14 ),
		];
		$vow = [
			'border_border'  => 'solid',
			'border_width'   => [ 'unit' => 'px', 'top' => '1', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
			'border_color'   => 'rgba(128, 146, 190, 0.32)',
			'padding'        => [ 'unit' => 'px', 'top' => '18', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => false ],
		];

		return [
			self::container( __( 'لوگو', 'cnckaran-core' ), [ self::widget( 'cnckaran-logo', [] ) ] ),
			self::container( __( 'دربارهٔ برند', 'cnckaran-core' ), [
				self::widget( 'cnckaran-icon-header', [
					'look'        => 'headline',
					'kicker'      => __( 'انتخاب حرفه‌ای،', 'cnckaran-core' ),
					'title'       => __( 'کیفیت واقعی', 'cnckaran-core' ),
					'title_tag'   => 'h2',
					'description' => __( "از ۱۴۰۳ کنار صنعتگران و\u{00A0}واحدهای تولیدی هستیم؛ قطعهٔ\u{00A0}CNC را تأمین می‌کنیم و\u{00A0}اگر در بازار نبود، می‌سازیم.", 'cnckaran-core' ),
					'icon_type'   => 'none',
				] ),
			] ),
			self::container( __( 'ادامه (بازشو)', 'cnckaran-core' ), [
				self::container( __( 'ستون‌ها', 'cnckaran-core' ), [
					self::note( __( 'قطعهٔ سازگار با دستگاه شما', 'cnckaran-core' ), __( 'هولدر، بیس تارت، زیرهولدری، بوش تبدیل، کولت، نازل آب‌صابون و ابزارآلات را برای ۱۷ برند دستگاه تأمین می‌کنیم. اگر مطمئن نیستید، مدل دستگاه یا عکس قطعه را بفرستید؛ قطعهٔ سازگار را معرفی می‌کنیم.', 'cnckaran-core' ) ),
					self::note( __( 'نو یا استوک، به انتخاب شما', 'cnckaran-core' ), __( 'قطعهٔ نو می‌خواهید یا استوک وارداتی؟ هر دو را داریم. استوک‌های ما قطعهٔ اصل دست‌دوم‌اند و مثل بقیهٔ کالاها، اگر ایرادی داشته باشند تعویضشان می‌کنیم.', 'cnckaran-core' ) ),
					self::note( __( 'در بازار نیست؟ می‌سازیم', 'cnckaran-core' ), __( 'نمونه، نقشه یا عکس قطعه را بفرستید. کارشناس ما بررسی می‌کند و قیمت می‌دهد؛ طراحی، نقشه‌کشی و ساخت هم با ماست.', 'cnckaran-core' ) ),
					self::note( __( 'بعد از خرید هم کنارتان هستیم', 'cnckaran-core' ), __( 'سفارش تا یک روز کاری پس از تسویهٔ فاکتور با پست پیشتاز فرستاده می‌شود و کد رهگیری می‌گیرید. برای تعمیر و تأمین قطعات هم ۱۰ سال پشتیبانی داریم.', 'cnckaran-core' ) ),
				], $story ),
				self::container( __( 'تعهد ما', 'cnckaran-core' ), [
					self::widget( 'text-editor', [ 'editor' => '<p>' . __( '<strong>تأمین قطعهٔ مناسب برای ما فقط یک معامله نیست؛ گامی برای دقت، کیفیت و بهره‌وری تولید شماست.</strong> با تخصص فنی و صداقت کار می‌کنیم و از اتحادیهٔ ماشین‌کاران تهران جواز کسب رسمی داریم.', 'cnckaran-core' ) . '</p>' ] ),
				], $vow ),
			], [ 'flex_gap' => self::gap( 20 ) ] ),
			self::container( __( 'شبکه‌ها و حق نشر', 'cnckaran-core' ), [
				self::widget( 'cnckaran-social', [
					'look'  => 'pills',
					'items' => [
						[ '_id' => 'ckid001', 'network' => 'telegram', 'item_text' => __( 'کانال تلگرام', 'cnckaran-core' ) ],
						[ '_id' => 'ckid002', 'network' => 'instagram', 'item_text' => __( 'پیج اینستاگرام', 'cnckaran-core' ) ],
					],
				] ),
				self::widget( 'text-editor', [ 'editor' => '<p>' . __( 'تمامی حقوق برای «کوشش صنعت اسلامی» محفوظ است.', 'cnckaran-core' ) . '</p>' ] ),
			], [ 'flex_gap' => self::gap( 24 ), 'flex_gap_mobile' => self::gap( 10 ) ] ),
		];
	}

	protected function get_default_children_placeholder_selector(): string {
		return '.ck-id__body';
	}

	protected function get_default_children_container_placeholder_selector(): string {
		return '.ck-id__slot';
	}

	/* ---------------- کنترل و رندر ---------------- */

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );

			echo Renderer::render( $c, $this->children_html( 4 ), (string) $this->get_id(), $this->is_edit_mode() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes; children are Elementor elements.
		} );
	}

	/** همان اسکلت Renderer؛ کانتینرها را ویرایشگر داخل .ck-id__slot می‌گذارد */
	protected function content_template(): void {
		$id = '{{ view.getID() }}';
		// phpcs:disable WordPress.Security.EscapeOutput -- مارکاپ ثابت خودمان
		?>
		<section class="ck-id<# if ( 'yes' === settings.show_trace ) { #> ck-id--trace<# } if ( 'yes' === settings.show_light ) { #> ck-id--light<# } if ( 'none' === settings.fold ) { #> ck-id--nofold<# } else if ( 'open' === settings.fold || 'yes' === settings.preview_fold ) { #> is-open<# } #>" data-ck-id aria-label="{{ settings.aria_label }}"><div class="ck-id__stage">
			<i class="ck-id__plate" aria-hidden="true"><# if ( 'yes' === settings.show_passes ) { #><?php echo Renderer::passes(); ?><# } #></i><i class="ck-id__part" aria-hidden="true"><i></i></i>
			<# if ( 'yes' === settings.show_halo ) { #><?php echo Renderer::halo( $id ); ?><# } #>
			<div class="ck-id__body"><div class="ck-id__slot ck-id__slot--logo"></div><div class="ck-id__slot ck-id__slot--about"></div><div class="ck-id__fold" id="ck-id-fold-<?php echo $id; ?>"><div><div class="ck-id__slot ck-id__slot--story"></div></div></div><# if ( 'closed' === settings.fold ) { #><?php echo Renderer::button( '{{ settings.more_text }}', '{{ settings.less_text }}', $id ); ?><# } #><div class="ck-id__slot ck-id__slot--side"></div></div>
		</div></section>
		<?php
		// phpcs:enable
	}
}
