<?php
/**
 * "Acts" — past events shown in the UNVEILED block.
 * A post type (not an ACF Repeater, which needs ACF Pro): staff add an act
 * with "Add new", and Polylang translates each act like a page.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'yugen_act',
			array(
				'labels'              => array(
					'name'          => 'Acts (sự kiện)',
					'singular_name' => 'Act',
					'add_new'       => 'Thêm Act mới',
					'add_new_item'  => 'Thêm Act mới',
					'edit_item'     => 'Sửa Act',
					'all_items'     => 'Tất cả Act',
					'menu_name'     => 'Acts (sự kiện)',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-calendar-alt',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'page-attributes' ),
				'show_in_rest'        => false, // Classic edit screen: simpler for staff.
			)
		);
	}
);

add_filter(
	'enter_title_here',
	fn( $text, $post ) => 'yugen_act' === $post->post_type ? 'Tên Act, ví dụ: Act IV' : $text,
	10,
	2
);

/**
 * Acts in the current language, ordered by "Order" then publish date.
 *
 * @return WP_Post[]
 */
function yugen_acts(): array {
	$args = array(
		'post_type'        => 'yugen_act',
		'post_status'      => 'publish',
		'posts_per_page'   => 24,
		'orderby'          => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'no_found_rows'    => true,
		'suppress_filters' => false,
	);
	if ( function_exists( 'pll_current_language' ) ) {
		$args['lang'] = yugen_lang();
	}
	return get_posts( $args );
}

/**
 * Admin list: show date + order columns.
 */
add_filter(
	'manage_yugen_act_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['act_date']   = 'Thời gian';
				$new['menu_order'] = 'Thứ tự';
			}
		}
		unset( $new['date'] );
		return $new;
	}
);
add_action(
	'manage_yugen_act_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'act_date' === $col && function_exists( 'get_field' ) ) {
			echo esc_html( (string) get_field( 'act_date', $post_id ) );
		}
		if ( 'menu_order' === $col ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	},
	10,
	2
);
