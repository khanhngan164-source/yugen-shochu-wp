<?php
/**
 * One-time starter-content import (EN + VN home pages, Acts, logos, settings).
 *
 * Two ways to run it:
 *  - wp-admin: Tools → "Nhập nội dung Yugen" (works on hosting without SSH).
 *  - WP-CLI:   wp eval-file wp-content/themes/yugen/tools/import-content.php
 *
 * Safe to run once on a fresh site. It refuses to run twice.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

const YUGEN_IMPORT_FLAG = 'yugen_content_imported';

/**
 * Run the import. Returns a list of log lines, or WP_Error.
 *
 * @return string[]|WP_Error
 */
function yugen_import_content() {
	$log = array();

	if ( get_option( YUGEN_IMPORT_FLAG ) ) {
		return new WP_Error( 'yugen_done', 'Nội dung mẫu đã được nhập trước đó. Không nhập lại để tránh trùng trang.' );
	}
	if ( ! function_exists( 'update_field' ) ) {
		return new WP_Error( 'yugen_acf', 'Cần bật plugin Advanced Custom Fields trước.' );
	}
	if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'PLL' ) ) {
		return new WP_Error( 'yugen_pll', 'Cần bật plugin Polylang trước.' );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// ---------- 1. Languages (EN default at "/", VN at "/vi/") ----------
	$model = PLL()->model;
	$langs = array(
		'en' => array(
			'name'       => 'English',
			'slug'       => 'en',
			'locale'     => 'en_US',
			'flag'       => 'us',
			'term_group' => 0,
		),
		'vi' => array(
			'name'       => 'Tiếng Việt',
			'slug'       => 'vi',
			'locale'     => 'vi',
			'flag'       => 'vn',
			'term_group' => 1,
		),
	);
	foreach ( $langs as $slug => $args ) {
		if ( ! $model->get_language( $slug ) ) {
			$res = $model->add_language( $args );
			if ( is_wp_error( $res ) ) {
				return $res;
			}
			$log[] = "Đã thêm ngôn ngữ: {$args['name']}";
		}
	}
	$options = PLL()->options;
	$options->set( 'default_lang', 'en' );
	$options->set( 'force_lang', 1 );       // Language from the directory in the URL.
	$options->set( 'hide_default', true );  // No /en/ for the default language.
	$options->set( 'rewrite', true );       // /vi/ rather than /language/vi/.
	$options->set( 'browser', false );      // Do not auto-redirect by browser language.
	$options->set( 'redirect_lang', true );  // Front page of each language at / and /vi/ (no page slug).
	$options->set( 'media_support', false );
	$options->save();
	// Languages are configured above: skip Polylang's first-run wizard and its notice.
	delete_transient( 'pll_activation_redirect' );
	if ( class_exists( 'PLL_Admin_Notices' ) ) {
		PLL_Admin_Notices::dismiss( 'wizard' );
	}
	if ( method_exists( $model, 'clean_languages_cache' ) ) {
		$model->clean_languages_cache();
	}

	// ---------- 2. Media (demo placeholders, all replaceable in the admin) ----------
	$media = array(
		'bottle_green'   => array( 'bottle_green.jpg', 'Yugen bottle — green label (placeholder)', 'Yugen honkaku shochu bottle with green tile label' ),
		'bottle_black'   => array( 'bottle_black.jpg', 'Yugen bottle — low light (placeholder)', 'Yugen shochu bottle in warm low light' ),
		'wordmark_green' => array( 'wordmark_green.png', 'Yugen wordmark — green (placeholder)', 'Yugen' ),
		'wordmark_white' => array( 'wordmark_white.png', 'Yugen wordmark — white (placeholder)', 'Yugen' ),
	);
	$ids = array();
	foreach ( $media as $key => $m ) {
		$ids[ $key ] = yugen_import_media( $m[0], $m[1], $m[2] );
		if ( is_wp_error( $ids[ $key ] ) ) {
			return $ids[ $key ];
		}
	}
	$log[] = 'Đã nhập 4 ảnh tạm vào Thư viện.';

	set_theme_mod( 'custom_logo', $ids['wordmark_green'] );
	set_theme_mod( 'yugen_logo_white', $ids['wordmark_white'] );

	// ---------- 3. Home pages ----------
	$content = require YUGEN_DIR . '/tools/content.php';
	$pages   = array();
	foreach ( $content as $lang => $data ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $data['page_title'],
				'post_name'    => 'en' === $lang ? 'home' : 'trang-chu',
				'post_content' => '',
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}
		update_post_meta( $page_id, '_wp_page_template', 'page-templates/home.php' );
		pll_set_post_language( $page_id, $lang );

		$fields                  = $data['fields'];
		$fields['hero_image']    = $ids['bottle_green'];
		$fields['product_image'] = $ids['bottle_black'];
		foreach ( $fields as $name => $value ) {
			update_field( 'field_yg_' . $name, $value, $page_id );
		}
		$pages[ $lang ] = $page_id;
		$log[]          = "Đã tạo trang chủ ({$lang}): #{$page_id}";
	}
	pll_save_post_translations( $pages );

	// ---------- 4. Acts ----------
	$base = strtotime( '2024-03-01 10:00:00' );
	$n    = count( $content['en']['acts'] );
	for ( $i = 0; $i < $n; $i++ ) {
		$pair = array();
		foreach ( array( 'en', 'vi' ) as $lang ) {
			list( $title, $date, $text ) = $content[ $lang ]['acts'][ $i ];
			$act_id = wp_insert_post(
				array(
					'post_type'   => 'yugen_act',
					'post_status' => 'publish',
					'post_title'  => $title,
					'menu_order'  => $i + 1,
					'post_date'   => gmdate( 'Y-m-d H:i:s', $base + $i * HOUR_IN_SECONDS ),
				),
				true
			);
			if ( is_wp_error( $act_id ) ) {
				return $act_id;
			}
			pll_set_post_language( $act_id, $lang );
			update_field( 'field_yg_act_date', $date, $act_id );
			update_field( 'field_yg_act_text', $text, $act_id );
			$pair[ $lang ] = $act_id;
		}
		pll_save_post_translations( $pair );
	}
	$log[] = "Đã tạo {$n} Act (EN + VN).";

	// ---------- 5. Site settings ----------
	update_option( 'blogname', 'Yugen Shochu' );
	update_option( 'blogdescription', '' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['en'] );
	update_option( 'timezone_string', 'Asia/Ho_Chi_Minh' );
	update_option( 'date_format', 'd/m/Y' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Remove WordPress sample content if untouched.
	foreach ( array( 'post' => 'hello-world', 'page' => 'sample-page' ) as $type => $slug ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p ) {
			wp_delete_post( $p->ID, true );
		}
	}

	// Vietnamese language pack for wp-admin (staff can pick it in their profile). Not fatal if offline.
	require_once ABSPATH . 'wp-admin/includes/translation-install.php';
	if ( wp_can_install_language_pack() && wp_download_language_pack( 'vi' ) ) {
		$log[] = 'Đã cài gói tiếng Việt cho trang quản trị.';
	}

	delete_transient( 'yugen_jp_chars' );
	// Rebuilt on the next request, once Polylang has registered its /vi/ rules for the new languages.
	delete_option( 'rewrite_rules' );
	update_option( YUGEN_IMPORT_FLAG, time() );
	$log[] = 'Xong. Trang chủ EN ở "/", VN ở "/vi/".';
	return $log;
}

/**
 * Copy a file from the theme's assets/img into the Media Library.
 *
 * @return int|WP_Error Attachment ID.
 */
function yugen_import_media( string $file, string $title, string $alt ) {
	$src = YUGEN_DIR . '/assets/img/' . $file;
	if ( ! is_readable( $src ) ) {
		return new WP_Error( 'yugen_media', "Không tìm thấy {$file}" );
	}
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $id;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * Tools → Nhập nội dung Yugen.
 */
add_action(
	'admin_menu',
	function () {
		add_management_page( 'Nhập nội dung Yugen', 'Nhập nội dung Yugen', 'manage_options', 'yugen-import', 'yugen_import_page' );
	}
);

function yugen_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Nhập nội dung mẫu Yugen</h1>';
	if ( isset( $_POST['yugen_import'] ) ) {
		check_admin_referer( 'yugen_import' );
		$result = yugen_import_content();
		if ( is_wp_error( $result ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
		} else {
			echo '<div class="notice notice-success"><ul>';
			foreach ( $result as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul></div>';
		}
	}
	if ( get_option( YUGEN_IMPORT_FLAG ) ) {
		echo '<p>Nội dung mẫu đã được nhập. <a href="' . esc_url( home_url( '/' ) ) . '">Xem trang chủ</a>.</p></div>';
		return;
	}
	echo '<p>Tạo trang chủ tiếng Anh và tiếng Việt, 3 Act sự kiện, logo và ảnh tạm, đúng như bản demo đã duyệt. Chỉ chạy một lần trên site mới.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'yugen_import' );
	echo '<p><button class="button button-primary" name="yugen_import" value="1">Nhập nội dung</button></p></form></div>';
}
