<?php
/**
 * Custom Post Types, Taxonomies & Native Meta Boxes (100% Free, no Pro plugins)
 *
 * @package reeme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register CPTs: du-an (Projects), giai-thuong (Awards), he-sinh-thai (Ecosystem)
 */
function reeme_register_cpts() {
	// 1. Công trình / Dự án
	register_post_type( 'du-an', array(
		'labels' => array(
			'name'          => 'Công trình',
			'singular_name' => 'Công trình',
			'add_new_item'  => 'Thêm công trình mới',
			'edit_item'     => 'Sửa công trình',
			'all_items'     => 'Tất cả công trình',
		),
		'public'       => true,
		'has_archive'  => true,
		'rewrite'      => array( 'slug' => 'cong-trinh' ),
		'menu_icon'    => 'dashicons-building',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	// 2. Giải thưởng & Chứng nhận
	register_post_type( 'giai-thuong', array(
		'labels' => array(
			'name'          => 'Giải thưởng',
			'singular_name' => 'Giải thưởng',
			'add_new_item'  => 'Thêm giải thưởng',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-awards',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	// Taxonomies cho Công trình (phục vụ bộ lọc 3 dropdown)
	register_taxonomy( 'loai-hinh', 'du-an', array(
		'label'        => 'Loại hình công trình',
		'rewrite'      => array( 'slug' => 'loai-hinh' ),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );

	register_taxonomy( 'tien-do', 'du-an', array(
		'label'        => 'Tiến độ',
		'rewrite'      => array( 'slug' => 'tien-do' ),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );

	register_taxonomy( 'dia-diem', 'du-an', array(
		'label'        => 'Địa điểm',
		'rewrite'      => array( 'slug' => 'dia-diem' ),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'reeme_register_cpts' );

/**
 * Native Meta Box cho Công trình (thay thế ACF Pro hoàn toàn miễn phí)
 */
function reeme_add_project_metabox() {
	add_meta_box(
		'reeme_project_details',
		'Thông tin chi tiết Công trình',
		'reeme_project_metabox_html',
		'du-an',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'reeme_add_project_metabox' );

function reeme_project_metabox_html( $post ) {
	wp_nonce_field( 'reeme_save_project_meta', 'reeme_project_meta_nonce' );
	$client   = get_post_meta( $post->ID, '_reeme_client', true );
	$scale    = get_post_meta( $post->ID, '_reeme_scale', true );
	$featured = get_post_meta( $post->ID, '_reeme_featured', true );
	$year     = get_post_meta( $post->ID, '_reeme_year', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="reeme_client">Chủ đầu tư / Khách hàng</label></th>
			<td><input type="text" id="reeme_client" name="reeme_client" value="<?php echo esc_attr( $client ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="reeme_scale">Quy mô / Hạng mục MEPF</label></th>
			<td><input type="text" id="reeme_scale" name="reeme_scale" value="<?php echo esc_attr( $scale ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="reeme_year">Năm thực hiện</label></th>
			<td><input type="text" id="reeme_year" name="reeme_year" value="<?php echo esc_attr( $year ); ?>" class="small-text"></td>
		</tr>
		<tr>
			<th><label for="reeme_featured">Dự án trọng điểm</label></th>
			<td>
				<label>
					<input type="checkbox" id="reeme_featured" name="reeme_featured" value="1" <?php checked( $featured, '1' ); ?>>
					Hiển thị ở mục Dự án nổi bật / Trọng điểm Quốc gia
				</label>
			</td>
		</tr>
	</table>
	<?php
}

function reeme_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['reeme_project_meta_nonce'] ) || ! wp_verify_nonce( $_POST['reeme_project_meta_nonce'], 'reeme_save_project_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_reeme_client', sanitize_text_field( $_POST['reeme_client'] ?? '' ) );
	update_post_meta( $post_id, '_reeme_scale', sanitize_text_field( $_POST['reeme_scale'] ?? '' ) );
	update_post_meta( $post_id, '_reeme_year', sanitize_text_field( $_POST['reeme_year'] ?? '' ) );
	update_post_meta( $post_id, '_reeme_featured', isset( $_POST['reeme_featured'] ) ? '1' : '0' );
}
add_action( 'save_post_du-an', 'reeme_save_project_meta' );
