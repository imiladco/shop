<?php
namespace Cnckaran_Core\Widgets\Page_Head;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سربرگ برگه. پیش‌فرض‌های طرح در assets/css/widgets/page-head.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true ];
		};
		$link = [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ];

		$this->start_controls_section( 'section_say', [ 'label' => esc_html__( 'قطعهٔ آبی', 'cnckaran-core' ) ] );
		$this->add_control( 'kicker', $text( esc_html__( 'نوشتهٔ بالای عنوان', 'cnckaran-core' ) ) );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), esc_html__( 'عنوان برگه', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h1', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), '', Controls_Manager::TEXTAREA ) );
		$this->item_icon_controls( $this, 'key_icon', esc_html__( 'آیکون روی زبانه', 'cnckaran-core' ), 'logo' );
		foreach ( [ 'primary' => [ esc_html__( 'دکمهٔ اول', 'cnckaran-core' ), 'nav-phone' ], 'ghost' => [ esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ), 'nav-tag' ] ] as $key => [ $label, $icon ] ) {
			$this->kit_heading( 'heading_' . $key, $label );
			$this->add_control( $key . '_text', $text( esc_html__( 'متن', 'cnckaran-core' ) ) );
			$this->add_control( $key . '_link', $link + [ 'description' => esc_html__( 'با #quote پنجرهٔ استعلام و با #craft پنجرهٔ سفارش ساخت باز می‌شود.', 'cnckaran-core' ) ] );
			$this->item_icon_controls( $this, $key . '_icon', esc_html__( 'آیکون', 'cnckaran-core' ), $icon );
		}
		$this->end_controls_section();

		$this->start_controls_section( 'section_side', [ 'label' => esc_html__( 'صفحهٔ کنار', 'cnckaran-core' ) ] );
		$this->add_control( 'side', [ 'label' => esc_html__( 'چه باشد؟', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'links', 'options' => [ 'links' => esc_html__( 'برگه‌های هم‌خانواده', 'cnckaran-core' ), 'image' => esc_html__( 'عکس', 'cnckaran-core' ) ] ] );
		$this->add_control( 'image', [ 'label' => esc_html__( 'عکس', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'condition' => [ 'side' => 'image' ] ] );
		$this->add_control( 'nav_label', $text( esc_html__( 'نام فهرست (برای صفحه‌خوان)', 'cnckaran-core' ), esc_html__( 'برگه‌های راهنما', 'cnckaran-core' ) ) + [ 'condition' => [ 'side' => 'links' ] ] );
		$row = new Repeater();
		$row->add_control( 'link_text', $text( esc_html__( 'متن', 'cnckaran-core' ) ) );
		$row->add_control( 'link_url', $link );
		$this->item_icon_controls( $row, 'link_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'file' );
		$make = static function ( string $title, string $url, string $icon ): array {
			return [ 'link_text' => $title, 'link_url' => [ 'url' => $url ], 'link_icon_type' => 'design', 'link_icon_design' => $icon ];
		};
		$this->add_control( 'links', [
			'label'       => esc_html__( 'برگه‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ link_text }}}',
			'default'     => [
				$make( __( 'دربارهٔ ما', 'cnckaran-core' ), '/about-us/', 'logo' ),
				$make( __( 'تماس با ما', 'cnckaran-core' ), '/contact-us/', 'nav-phone' ),
				$make( __( 'سوالات متداول', 'cnckaran-core' ), '/faq/', 'chat' ),
				$make( __( 'قوانین و مقررات', 'cnckaran-core' ), '/terms/', 'licence' ),
				$make( __( 'حریم خصوصی', 'cnckaran-core' ), '/privacy/', 'shield-check' ),
			],
			'description' => esc_html__( 'برگه‌ای که باز است خودش پررنگ می‌شود.', 'cnckaran-core' ),
			'condition'   => [ 'side' => 'links' ],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-pg';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_box', esc_html__( 'قاب', 'cnckaran-core' ) );
		$this->kit_background( 'part_bg', $root . ' .ck-pg__part > i' );
		$this->kit_color( 'part_edge', esc_html__( 'رنگ لبهٔ قطعه', 'cnckaran-core' ), $root . ' .ck-pg__part', 'background: {{VALUE}};' );
		$this->kit_padding( 'part_padding', esc_html__( 'فاصلهٔ داخلی قطعه', 'cnckaran-core' ), $root . ' .ck-pg__say' );
		$this->kit_size( 'box_height', esc_html__( 'کمترین ارتفاع', 'cnckaran-core' ), $root . ' .ck-pg__say', 'min-height: {{SIZE}}px;', [ 0, 600 ], $px );
		$this->kit_heading( 'heading_plate', esc_html__( 'صفحهٔ کنار', 'cnckaran-core' ) );
		$this->kit_background( 'plate_bg', $root . ' .ck-pg__plate' );
		$this->kit_color( 'passes_color', esc_html__( 'رنگ خط‌های دور زبانه', 'cnckaran-core' ), $root . ' .ck-pg__passes', 'stroke: {{VALUE}};' );
		$this->kit_size( 'photo_height', esc_html__( 'ارتفاع عکس در موبایل', 'cnckaran-core' ), $root, '--ck-pg-photo: {{SIZE}}px;', [ 80, 500 ], $px );
		$this->kit_size( 'box_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-pg-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'joint_gap', esc_html__( 'شکاف دو تکه', 'cnckaran-core' ), $root, '--ck-pg-slot: {{SIZE}}px;', [ 0, 24 ], $px );
		$this->kit_color( 'key_color', esc_html__( 'رنگ آیکون زبانه', 'cnckaran-core' ), $root . ' .ck-pg__key' );
		$this->kit_size( 'key_size', esc_html__( 'اندازهٔ آیکون زبانه', 'cnckaran-core' ), $root . ' .ck-pg__key', 'font-size: {{SIZE}}px;', [ 12, 60 ], $px );
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'kicker' => esc_html__( 'رنگ نوشتهٔ بالا', 'cnckaran-core' ), 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-pg__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-pg__' . $key );
		}
		$this->end_controls_section();

		$button = $root . ' .ck-pg__button';
		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_radius( 'button_radius', $button );
		$build = function ( string $hover ) use ( $button ): callable {
			return function ( string $suffix ) use ( $button, $hover ) {
				foreach ( [ 'primary' => esc_html__( 'اول', 'cnckaran-core' ), 'ghost' => esc_html__( 'دوم', 'cnckaran-core' ) ] as $key => $label ) {
					$this->kit_color( $key . '_color' . $suffix, $label . ': ' . esc_html__( 'رنگ', 'cnckaran-core' ), $button . '.is-' . $key . $hover );
					$this->kit_color( $key . '_bg' . $suffix, $label . ': ' . esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $button . '.is-' . $key . $hover, 'background-color: {{VALUE}};' );
				}
			};
		};
		$this->kit_states( 'button_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'hover' => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ] ] );
		$this->end_controls_section();

		$item = $root . ' .ck-pg__link';
		$this->style_section( 'section_style_links', esc_html__( 'برگه‌ها', 'cnckaran-core' ), [ 'side' => 'links' ] );
		$this->kit_typography( 'link_typography', $item );
		$this->kit_radius( 'link_radius', $item );
		$this->kit_size( 'link_gap', esc_html__( 'فاصله', 'cnckaran-core' ), $root . ' .ck-pg__nav ul', 'gap: {{SIZE}}px;', [ 0, 30 ], $px );
		$build = function ( string $state ) use ( $item ): callable {
			return function ( string $suffix ) use ( $item, $state ) {
				$this->kit_color( 'link_color' . $suffix, esc_html__( 'رنگ', 'cnckaran-core' ), $item . $state );
				$this->kit_color( 'link_icon_color' . $suffix, esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $item . $state . ' .ck-pg__link-icon' );
				$this->kit_color( 'link_bg' . $suffix, esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $item . $state, 'background-color: {{VALUE}};' );
			};
		};
		$this->kit_states( 'link_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'hover' => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ], 'on' => [ esc_html__( 'همین برگه', 'cnckaran-core' ), $build( '[aria-current]' ) ] ] );
		$this->end_controls_section();
	}
}
