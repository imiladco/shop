<?php
namespace Cnckaran_Core\Widgets\Posts;

use Cnckaran_Core\Support\Terms;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های مطالب بلاگ. پیش‌فرض‌های طرح در assets/css/widgets/post-list.css. */
trait Controls {

	/** @return array<int,string> فقط در پیشخوان؛ بازدیدکننده به این فهرست نیازی ندارد */
	private static function post_options(): array {
		$out = [];
		if ( is_admin() ) {
			foreach ( get_posts( [ 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 200 ] ) as $post ) {
				$out[ $post->ID ] = html_entity_decode( (string) get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
			}
		}

		return $out;
	}

	private function register_content_controls(): void {
		$latest = [ 'pick' => 'latest' ];
		$switch = function ( string $id, string $label ): void {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		};

		$this->start_controls_section( 'section_posts', [ 'label' => esc_html__( 'مطلب‌ها', 'cnckaran-core' ) ] );
		$this->add_control( 'pick', [
			'label'   => esc_html__( 'کدام مطلب‌ها', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'latest',
			'options' => [ 'latest' => esc_html__( 'خودکار', 'cnckaran-core' ), 'picked' => esc_html__( 'انتخاب دستی', 'cnckaran-core' ) ],
		] );
		$this->add_control( 'picked', [ 'label' => esc_html__( 'مطلب‌های انتخابی (تا ۶)', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'label_block' => true, 'options' => self::post_options(), 'default' => [], 'condition' => [ 'pick' => 'picked' ] ] );
		$this->add_control( 'count', [ 'label' => esc_html__( 'تعداد', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 2, 'max' => 6, 'default' => 4, 'condition' => $latest ] );
		$this->add_control( 'categories', [ 'label' => esc_html__( 'فقط از این دسته‌ها', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'label_block' => true, 'options' => Terms::editor_options( 'category' ), 'default' => [], 'condition' => $latest ] );
		$this->add_control( 'orderby', [
			'label'     => esc_html__( 'مرتب‌سازی', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'date',
			'options'   => [
				'date'          => esc_html__( 'تاریخ انتشار', 'cnckaran-core' ),
				'modified'      => esc_html__( 'آخرین ویرایش', 'cnckaran-core' ),
				'comment_count' => esc_html__( 'تعداد دیدگاه', 'cnckaran-core' ),
				'title'         => esc_html__( 'عنوان', 'cnckaran-core' ),
				'rand'          => esc_html__( 'تصادفی', 'cnckaran-core' ),
			],
			'condition' => $latest,
		] );
		$this->add_control( 'order', [ 'label' => esc_html__( 'جهت', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'DESC', 'options' => [ 'DESC' => esc_html__( 'نزولی', 'cnckaran-core' ), 'ASC' => esc_html__( 'صعودی', 'cnckaran-core' ) ], 'condition' => $latest ] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_show', [ 'label' => esc_html__( 'چه نشان داده شود', 'cnckaran-core' ) ] );
		$switch( 'show_summary', esc_html__( 'خلاصهٔ مطلبِ باز', 'cnckaran-core' ) );
		$switch( 'show_category', esc_html__( 'دسته', 'cnckaran-core' ) );
		$switch( 'show_minutes', esc_html__( 'زمان مطالعه', 'cnckaran-core' ) );
		$this->add_control( 'minutes_text', [ 'label' => esc_html__( 'پس از عدد دقیقه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'دقیقه مطالعه', 'cnckaran-core' ), 'condition' => [ 'show_minutes' => 'yes' ] ] );
		$this->add_control( 'image_size', [ 'label' => esc_html__( 'اندازهٔ فایل عکس', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'large', 'options' => [ 'medium_large' => esc_html__( 'متوسط', 'cnckaran-core' ), 'large' => esc_html__( 'بزرگ', 'cnckaran-core' ), 'full' => esc_html__( 'اصلی', 'cnckaran-core' ) ] ] );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h3', 'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ] ] );
		$row = new Repeater();
		$row->add_control( 'icon_category', [ 'label' => esc_html__( 'دسته', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT2, 'label_block' => true, 'options' => Terms::editor_options( 'category' ), 'default' => '' ] );
		$this->item_icon_controls( $row, 'category_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'duo-collet' );
		$this->add_control( 'icons', [ 'label' => esc_html__( 'آیکون دسته‌ها روی برچسب', 'cnckaran-core' ), 'type' => Controls_Manager::REPEATER, 'fields' => $row->get_controls(), 'default' => [], 'separator' => 'before' ] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-po';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_box', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->kit_size( 'row_height', esc_html__( 'ارتفاع ردیف بسته (دسکتاپ)', 'cnckaran-core' ), $root, '--ck-po-row: {{SIZE}}px;', [ 64, 140 ], $px );
		$this->kit_size( 'open_height', esc_html__( 'ارتفاع ردیف باز (دسکتاپ)', 'cnckaran-core' ), $root, '--ck-po-full: {{SIZE}}px;', [ 110, 280 ], $px );
		$this->kit_number( 'side', esc_html__( 'سهم فهرست از عرض (٪)', 'cnckaran-core' ), $root, '--ck-po-side: {{SIZE}};', [ 30, 60 ] );
		$this->kit_size( 'joint_gap', esc_html__( 'شکاف قطعه و عکس', 'cnckaran-core' ), $root, '--ck-po-slot: {{SIZE}}px;', [ 0, 24 ], $px );
		$this->kit_size( 'box_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-po-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_color( 'line_color', esc_html__( 'خط بین ردیف‌ها', 'cnckaran-core' ), $root, '--ck-po-line: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_open', esc_html__( 'مطلبِ باز', 'cnckaran-core' ) );
		$this->kit_background( 'part_bg', $root . ' .ck-po__part > i' );
		$this->kit_color( 'part_edge', esc_html__( 'رنگ لبه', 'cnckaran-core' ), $root . ' .ck-po__part', 'background: {{VALUE}};' );
		$this->kit_color( 'open_color', esc_html__( 'رنگ متن', 'cnckaran-core' ), $root, '--ck-po-on: {{VALUE}};' );
		$this->kit_typography( 'sum_typography', $root . ' .ck-po__sum' );
		$this->kit_color( 'glow_color', esc_html__( 'نور دور شکاف', 'cnckaran-core' ), $root . ' .ck-po__lit path', 'stroke: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_rows', esc_html__( 'ردیف‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'title_typography', $root . ' .ck-po__title' );
		$this->kit_color( 'title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root, '--ck-po-title: {{VALUE}};' );
		$this->kit_typography( 'meta_typography', $root . ' .ck-po__meta' );
		$this->kit_color( 'meta_color', esc_html__( 'رنگ دسته و زمان', 'cnckaran-core' ), $root, '--ck-po-meta: {{VALUE}};' );
		$this->kit_radius( 'thumb_radius', $root . ' .ck-po__item + .ck-po__item .ck-po__shot' );
		$this->end_controls_section();

		$tag = $root . ' .ck-po__tag';
		$this->style_section( 'section_style_tag', esc_html__( 'برچسب شناور روی عکس', 'cnckaran-core' ) );
		$this->kit_typography( 'tag_typography', $tag . ' .is-text' );
		$this->kit_color( 'tag_color', esc_html__( 'رنگ متن', 'cnckaran-core' ), $tag . ' .is-text' );
		$this->kit_color( 'tag_icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $tag . ' .ck-icon' );
		$this->kit_background( 'tag_bg', $tag . ' .is-kind-bg' );
		$this->kit_background( 'tag_minutes_bg', $tag . ' .is-min-bg' );
		$this->end_controls_section();
	}
}
