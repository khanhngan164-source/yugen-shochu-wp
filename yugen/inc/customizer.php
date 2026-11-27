<?php
/**
 * Customizer: settings shared by both languages.
 * (Translatable copy lives on the home page of each language, via ACF.)
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default text for the bilingual age gate (same card on every page / language).
 */
function yugen_gate_defaults(): array {
	return array(
		'yugen_gate_jp'          => '本格焼酎',
		'yugen_gate_question'    => 'Are you 18 or older?',
		'yugen_gate_question_vi' => 'Bạn đã đủ 18 tuổi chưa?',
		'yugen_gate_yes'         => 'Yes, enter · Vào',
		'yugen_gate_no'          => 'Not yet · Chưa',
		'yugen_gate_denied'      => "Come back when you're 18",
		'yugen_gate_denied_text' => 'Hẹn gặp lại bạn khi đủ 18 tuổi. Yugen Shochu is only for guests of legal drinking age.',
		'yugen_gate_back'        => 'Go back',
		'yugen_gate_fineprint'   => 'By entering, you confirm you are of legal drinking age in Vietnam. No online sale. Enjoy responsibly.',
	);
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$wp->get_section( 'title_tagline' )->title = __( 'Site Identity & logo', 'yugen' );
		$wp->get_control( 'custom_logo' )->label   = 'Logo (bản xanh — header, cổng 18+, khối UNVEILED)';
		$wp->get_control( 'custom_logo' )->description = 'PNG, WebP hoặc SVG. Nên dùng file nền trong suốt, rộng tối thiểu 600px. Khi được hỏi cắt ảnh, bấm "Bỏ qua cắt ảnh".';

		// Hide site icon / tagline fields that the design does not use? Keep site icon (favicon).
		$wp->remove_control( 'blogdescription' );
		$wp->remove_control( 'display_header_text' );

		$wp->add_setting(
			'yugen_logo_white',
			array(
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);
		$wp->add_control(
			new WP_Customize_Media_Control(
				$wp,
				'yugen_logo_white',
				array(
					'label'       => 'Logo (bản trắng — chân trang)',
					'description' => 'Dùng trên nền xanh đậm. PNG, WebP hoặc SVG.',
					'section'     => 'title_tagline',
					'mime_type'   => 'image',
					'priority'    => 9,
				)
			)
		);

		// ---------- Patterns ----------
		$wp->add_section(
			'yugen_patterns',
			array(
				'title'       => 'Hoạ tiết gạch bông',
				'description' => 'Ảnh lặp lại (tile) vuông. SVG hoặc PNG. Để trống = dùng hoạ tiết mặc định.',
				'priority'    => 30,
			)
		);
		$tiles = array(
			'green'  => 'Gạch xanh (hero, dải chân trang)',
			'pink'   => 'Gạch hồng (Story, nền cổng 18+)',
			'salmon' => 'Gạch cam (khối UNVEILED)',
			'paper'  => 'Gạch giấy (khối Visit)',
		);
		foreach ( $tiles as $key => $label ) {
			$wp->add_setting( 'yugen_tile_' . $key, array( 'sanitize_callback' => 'absint' ) );
			$wp->add_control(
				new WP_Customize_Media_Control(
					$wp,
					'yugen_tile_' . $key,
					array(
						'label'     => $label,
						'section'   => 'yugen_patterns',
						'mime_type' => 'image',
					)
				)
			);
		}

		// ---------- Contact ----------
		$wp->add_section(
			'yugen_contact',
			array(
				'title'       => 'Liên hệ & mạng xã hội',
				'description' => 'Dùng chung cho cả tiếng Anh và tiếng Việt.',
				'priority'    => 31,
			)
		);
		$contact = array(
			'yugen_phone'            => array( 'Số điện thoại đặt chỗ', '+84 35 683 1778', 'sanitize_text_field', 'text' ),
			'yugen_instagram'        => array( 'Link Instagram', 'https://www.instagram.com/yugen.shochu/', 'esc_url_raw', 'url' ),
			'yugen_instagram_handle' => array( 'Tên Instagram hiển thị', '@yugen.shochu', 'sanitize_text_field', 'text' ),
			'yugen_facebook'         => array( 'Link Facebook', 'https://www.facebook.com/people/Yugen-Shochu/100090767547781/', 'esc_url_raw', 'url' ),
			'yugen_facebook_label'   => array( 'Tên Facebook hiển thị', 'Yugen Shochu', 'sanitize_text_field', 'text' ),
		);
		foreach ( $contact as $id => $c ) {
			$wp->add_setting(
				$id,
				array(
					'default'           => $c[1],
					'sanitize_callback' => $c[2],
				)
			);
			$wp->add_control(
				$id,
				array(
					'label'   => $c[0],
					'section' => 'yugen_contact',
					'type'    => $c[3],
				)
			);
		}

		// ---------- Age gate ----------
		$wp->add_section(
			'yugen_gate',
			array(
				'title'       => 'Cổng xác nhận 18+',
				'description' => 'Hộp hỏi tuổi hiện ở lần vào đầu tiên, trên mọi trang. Viết song ngữ vì khách chưa chọn ngôn ngữ.',
				'priority'    => 32,
			)
		);
		$labels = array(
			'yugen_gate_jp'          => 'Chữ Nhật dưới logo',
			'yugen_gate_question'    => 'Câu hỏi (tiếng Anh)',
			'yugen_gate_question_vi' => 'Câu hỏi (tiếng Việt)',
			'yugen_gate_yes'         => 'Nút đồng ý',
			'yugen_gate_no'          => 'Nút chưa đủ tuổi',
			'yugen_gate_denied'      => 'Tiêu đề khi chưa đủ tuổi',
			'yugen_gate_denied_text' => 'Lời nhắn khi chưa đủ tuổi',
			'yugen_gate_back'        => 'Nút quay lại',
			'yugen_gate_fineprint'   => 'Dòng chữ nhỏ cuối hộp',
		);
		foreach ( yugen_gate_defaults() as $id => $default ) {
			$wp->add_setting(
				$id,
				array(
					'default'           => $default,
					'sanitize_callback' => 'sanitize_text_field',
				)
			);
			$wp->add_control(
				$id,
				array(
					'label'   => $labels[ $id ],
					'section' => 'yugen_gate',
					'type'    => in_array( $id, array( 'yugen_gate_denied_text', 'yugen_gate_fineprint' ), true ) ? 'textarea' : 'text',
				)
			);
		}
	}
);

/**
 * Gate text with default.
 */
function yugen_gate( string $key ): string {
	$defaults = yugen_gate_defaults();
	return (string) yugen_mod( $key, $defaults[ $key ] ?? '' );
}
