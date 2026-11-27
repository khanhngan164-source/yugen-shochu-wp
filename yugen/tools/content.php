<?php
/**
 * Starter content, copied word for word from the approved demo (index.html, vi/index.html).
 * Pending items (ABV, volume, importer) are intentionally empty. There is no price field.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

$sp = "\u{3000}"; // Ideographic space used after 一 二 三 … in the demo.

return array(
	'en' => array(
		'page_title' => 'Home',
		'fields'     => array(
			'hero_vt'           => '本格焼酎' . $sp . '福岡',
			'hero_kicker'       => 'Yugen Bar, Saigon × Takamasamune, Fukuoka',
			'hero_title'        => "When heritage\nstirs *inspiration*",
			'hero_lead'         => 'Yugen Shochu is crafted by Yugen Bar in Saigon, in collaboration with the Takamasamune distillery in Fukuoka, Japan.',
			'hero_btn1'         => 'Discover the shochu',
			'hero_btn2'         => 'Taste it at Yugen Bar',
			'hero_image_alt'    => 'Yugen honkaku shochu bottle with green tile label',

			'yugen_kanji'       => '幽玄',
			'yugen_kana'        => 'ゆうげん',
			'yugen_eyebrow'     => '一' . $sp . 'Yūgen',
			'yugen_title'       => 'The beauty you feel before you can name it',
			'yugen_text'        => 'Yūgen is an old Japanese idea: the depth of something half-seen. Moonlight behind cloud. A mountain in mist. A taste that keeps opening after the first sip.',

			'story_left'        => array(
				'eyebrow' => '二' . $sp . 'Heritage · 福岡',
				'title'   => 'Takamasamune, Kurume',
				'text'    => 'Yugen Shochu is made by Takamasamune in Kurume, Fukuoka — a house of some 190 years with its own farm and distillery, rooted in the time-honoured art of shochu making.',
			),
			'story_right'       => array(
				'eyebrow' => 'Inspiration · Sài Gòn',
				'title'   => 'Yugen Bar, District 1',
				'text'    => "Crafted together with the team at Yugen Bar, Yugen Shochu is made for today's adventurous palates — a spirit shaped by Saigon's cocktail table as much as by Japanese tradition.",
			),

			'product_image_alt' => 'Yugen shochu bottle in warm low light',
			'product_eyebrow'   => '三' . $sp . 'The shochu',
			'product_title'     => "With the soul of Kyushu's barley",
			'product_lead'      => 'A versatile spirit for cocktails, and a distinctive alternative to gin and vodka.',
			'spec_category'     => array( 'label' => 'Category', 'value' => 'Honkaku shochu 本格焼酎' ),
			'spec_base'         => array( 'label' => 'Base', 'value' => 'Barley from Kyushu' ),
			'spec_distillery'   => array( 'label' => 'Distillery', 'value' => 'Takamasamune — Kurume, Fukuoka' ),
			'spec_crafted'      => array( 'label' => 'Crafted with', 'value' => 'Yugen Bar, Saigon' ),
			'spec_madefor'      => array( 'label' => 'Made for', 'value' => 'Cocktails, in place of gin or vodka' ),
			'spec_abv'          => array( 'label' => 'ABV', 'value' => '' ),
			'spec_volume'       => array( 'label' => 'Volume', 'value' => '' ),

			'enjoy_eyebrow'     => '四' . $sp . 'How to enjoy · 楽しみ方',
			'enjoy_title'       => 'Best met at the bar',
			'enjoy_intro'       => 'Yugen Shochu is poured and mixed by the team that helped create it.',
			'enjoy_card_1'      => array( 'jp' => 'カクテル', 'name' => 'Cocktails', 'text' => 'As the base for cocktails at Yugen Bar.' ),
			'enjoy_card_2'      => array( 'jp' => '利き酒', 'name' => 'Tasting flights', 'text' => 'Side by side, to taste the spirit on its own terms.' ),
			'enjoy_card_3'      => array( 'jp' => 'ペアリング', 'name' => 'Pairing dinners & masterclasses', 'text' => 'Shochu with food, and the craft behind it.' ),
			'enjoy_card_4'      => array( 'jp' => 'RTD', 'name' => 'Ready-to-drink cocktails', 'text' => 'Prepared by Yugen Bar mixologists. Ask the bar for availability.' ),

			'unveiled_eyebrow'  => '五' . $sp . 'Past experiences',
			'unveiled_title'    => 'UNVEILED',
			'unveiled_btn'      => 'Follow for the next act',

			'visit_eyebrow'     => '六' . $sp . 'Visit',
			'visit_name'        => 'Yugen Bar',
			'visit_address'     => '95/32 Lê Thị Riêng, District 1, Ho Chi Minh City',
			'visit_btn'         => 'Call to reserve',
			'follow_eyebrow'    => 'Follow',
			'follow_title'      => 'News of the next act',
			'visit_fineprint'   => 'No online sale. For guests aged 18 and over. Please contact Yugen Bar for reservations and availability.',

			'footer_tagline'    => 'When heritage stirs inspiration',
			'footer_line'       => 'Yugen Bar, Saigon × Takamasamune, Fukuoka',
			'footer_legal'      => 'No online sale. For guests aged 18 and over.',
			'footer_importer'   => '',

			'nav_story'         => 'Story',
			'nav_shochu'        => 'The Shochu',
			'nav_enjoy'         => 'How to enjoy',
			'nav_unveiled'      => 'Experiences',
			'nav_visit'         => 'Visit',
			'nav_cta'           => 'Call to reserve',
			'header_btn'        => 'Reserve',

			'seo_title'         => 'Yugen Shochu — When heritage stirs inspiration',
			'seo_description'   => 'Yugen Shochu is crafted by Yugen Bar in Saigon, in collaboration with the Takamasamune distillery in Fukuoka, Japan.',
		),
		'acts'       => array(
			array( 'Act I', '22 Oct 2023', 'The launch: a four-course menu with Chef Shozo at Yugen Bar.' ),
			array( 'Act II', '8 – 17 Dec 2023', 'Dessert and cocktail pairings with Ivoire Pastry.' ),
			array( 'Act III', '2 – 4 Feb 2024', 'Coffee cocktails with Grandmum Cafe — beans from Vietnam, Ethiopia and Panama Gesha, and a traditional phin.' ),
		),
	),
	'vi' => array(
		'page_title' => 'Trang chủ',
		'fields'     => array(
			'hero_vt'           => '本格焼酎' . $sp . '福岡',
			'hero_kicker'       => 'Yugen Bar, Sài Gòn × Takamasamune, Fukuoka',
			'hero_title'        => "Khi di sản\nkhơi nguồn *cảm hứng*",
			'hero_lead'         => 'Yugen Shochu được Yugen Bar ở Sài Gòn làm cùng nhà chưng cất Takamasamune ở Fukuoka, Nhật Bản.',
			'hero_btn1'         => 'Khám phá shochu',
			'hero_btn2'         => 'Thưởng thức tại Yugen Bar',
			'hero_image_alt'    => 'Chai Yugen Shochu nhãn xanh hoạ tiết gạch',

			'yugen_kanji'       => '幽玄',
			'yugen_kana'        => 'ゆうげん',
			'yugen_eyebrow'     => '一' . $sp . 'Yūgen',
			'yugen_title'       => 'Vẻ đẹp ta cảm được trước khi gọi được tên',
			'yugen_text'        => 'Yūgen là một quan niệm thẩm mỹ cổ của Nhật: chiều sâu của những gì chỉ hiện ra một nửa. Ánh trăng sau mây. Ngọn núi trong sương. Một vị rượu còn mở ra mãi sau ngụm đầu tiên.',

			'story_left'        => array(
				'eyebrow' => '二' . $sp . 'Di sản · 福岡',
				'title'   => 'Takamasamune, Kurume',
				'text'    => 'Yugen Shochu được sản xuất bởi Takamasamune tại Kurume, Fukuoka — nhà rượu khoảng 190 năm tuổi, có nông trại và nhà chưng cất riêng, giữ nguyên nghệ thuật làm shochu truyền thống.',
			),
			'story_right'       => array(
				'eyebrow' => 'Cảm hứng · Sài Gòn',
				'title'   => 'Yugen Bar, Quận 1',
				'text'    => 'Được làm cùng đội ngũ Yugen Bar, Yugen Shochu dành cho khẩu vị ngày nay — một loại rượu thành hình từ bàn cocktail Sài Gòn không kém gì từ truyền thống Nhật Bản.',
			),

			'product_image_alt' => 'Chai Yugen Shochu trong ánh sáng ấm',
			'product_eyebrow'   => '三' . $sp . 'Sản phẩm',
			'product_title'     => 'Mang linh hồn lúa mạch Kyushu',
			'product_lead'      => 'Một loại rượu nền linh hoạt cho cocktail, và một lựa chọn khác biệt thay cho gin và vodka.',
			'spec_category'     => array( 'label' => 'Dòng rượu', 'value' => 'Honkaku shochu 本格焼酎' ),
			'spec_base'         => array( 'label' => 'Nguyên liệu', 'value' => 'Lúa mạch Kyushu' ),
			'spec_distillery'   => array( 'label' => 'Nhà chưng cất', 'value' => 'Takamasamune — Kurume, Fukuoka' ),
			'spec_crafted'      => array( 'label' => 'Đồng sáng tạo', 'value' => 'Yugen Bar, Sài Gòn' ),
			'spec_madefor'      => array( 'label' => 'Dành cho', 'value' => 'Cocktail, thay cho gin hoặc vodka' ),
			'spec_abv'          => array( 'label' => 'Độ cồn', 'value' => '' ),
			'spec_volume'       => array( 'label' => 'Dung tích', 'value' => '' ),

			'enjoy_eyebrow'     => '四' . $sp . 'Thưởng thức · 楽しみ方',
			'enjoy_title'       => 'Trọn vẹn nhất là tại quầy bar',
			'enjoy_intro'       => 'Yugen Shochu được rót và pha bởi chính đội ngũ đã cùng tạo ra nó.',
			'enjoy_card_1'      => array( 'jp' => 'カクテル', 'name' => 'Cocktail', 'text' => 'Làm rượu nền cho các ly cocktail tại Yugen Bar.' ),
			'enjoy_card_2'      => array( 'jp' => '利き酒', 'name' => 'Tasting flight', 'text' => 'Nếm song song để cảm rõ chất rượu.' ),
			'enjoy_card_3'      => array( 'jp' => 'ペアリング', 'name' => 'Pairing dinner & masterclass', 'text' => 'Shochu cùng món ăn, và câu chuyện nghề phía sau.' ),
			'enjoy_card_4'      => array( 'jp' => 'RTD', 'name' => 'Cocktail đóng chai sẵn', 'text' => 'Do mixologist của Yugen Bar chuẩn bị. Liên hệ quán để hỏi tình trạng còn hàng.' ),

			'unveiled_eyebrow'  => '五' . $sp . 'Những trải nghiệm đã qua',
			'unveiled_title'    => 'UNVEILED',
			'unveiled_btn'      => 'Theo dõi để đón chương tiếp theo',

			'visit_eyebrow'     => '六' . $sp . 'Ghé thăm',
			'visit_name'        => 'Yugen Bar',
			'visit_address'     => '95/32 Lê Thị Riêng, Quận 1, TP. Hồ Chí Minh',
			'visit_btn'         => 'Gọi để đặt chỗ',
			'follow_eyebrow'    => 'Theo dõi',
			'follow_title'      => 'Tin về chương tiếp theo',
			'visit_fineprint'   => 'Không bán online. Chỉ phục vụ khách từ 18 tuổi trở lên. Liên hệ Yugen Bar để đặt chỗ và hỏi tình trạng còn hàng.',

			'footer_tagline'    => 'Khi di sản khơi nguồn cảm hứng',
			'footer_line'       => 'Yugen Bar, Saigon × Takamasamune, Fukuoka',
			'footer_legal'      => 'Không bán online. Chỉ dành cho người từ 18 tuổi trở lên.',
			'footer_importer'   => '',

			'nav_story'         => 'Câu chuyện',
			'nav_shochu'        => 'Sản phẩm',
			'nav_enjoy'         => 'Thưởng thức',
			'nav_unveiled'      => 'Trải nghiệm',
			'nav_visit'         => 'Ghé thăm',
			'nav_cta'           => 'Gọi để đặt chỗ',
			'header_btn'        => 'Đặt chỗ',

			'seo_title'         => 'Yugen Shochu — Khi di sản khơi nguồn cảm hứng',
			'seo_description'   => 'Yugen Shochu được Yugen Bar ở Sài Gòn làm cùng nhà chưng cất Takamasamune ở Fukuoka, Nhật Bản.',
		),
		'acts'       => array(
			array( 'Act I', '22/10/2023', 'Đêm ra mắt: menu 4 món cùng Chef Shozo tại Yugen Bar.' ),
			array( 'Act II', '08 – 17/12/2023', 'Kết hợp cùng Ivoire Pastry: pairing tráng miệng và cocktail.' ),
			array( 'Act III', '02 – 04/02/2024', 'Cocktail cà phê cùng Grandmum Cafe — hạt Việt Nam, Ethiopia, Gesha Panama và cà phê phin truyền thống.' ),
		),
	),
);
