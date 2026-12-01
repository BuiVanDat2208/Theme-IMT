<?php
/**
 * Helper functions để đọc cấu hình Customizer & parse danh sách nhiều dòng
 *
 * @package reeme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lấy giá trị option với fallback mặc định (kể cả khi user xóa rỗng hoặc chưa lưu)
 */
function reeme_opt( $key, $default = '' ) {
	$val = get_theme_mod( $key, null );
	if ( null === $val || '' === $val ) {
		return $default;
	}
	return $val;
}

/**
 * Parse textarea thành mảng các dòng; mỗi dòng có thể tách cột bằng ký tự "|"
 * Ví dụ: "01 | Tư vấn & Thiết kế" -> ['01', 'Tư vấn & Thiết kế']
 */
function reeme_parse_lines( $text, $parts = 1 ) {
	$lines = preg_split( '/\r\n|\r|\n/', trim( (string) $text ) );
	$out   = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( $parts > 1 ) {
			$cols = array_map( 'trim', explode( '|', $line, $parts ) );
			while ( count( $cols ) < $parts ) {
				$cols[] = '';
			}
			$out[] = $cols;
		} else {
			$out[] = $line;
		}
	}

	return $out;
}

/**
 * Xuất biến màu CSS động từ Customizer để tái sử dụng cho mọi thương hiệu/web khác
 */
function reeme_dynamic_colors_css() {
	$navy       = reeme_opt( 'reeme_color_navy', '#0a1f5c' );
	$brand_blue = reeme_opt( 'reeme_color_blue', '#0d5fb8' );
	$brand_red  = reeme_opt( 'reeme_color_red', '#c8463a' );
	?>
	<style id="reeme-dynamic-colors">
		:root {
			--navy: <?php echo esc_attr( $navy ); ?>;
			--brand-blue: <?php echo esc_attr( $brand_blue ); ?>;
			--brand-red: <?php echo esc_attr( $brand_red ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'reeme_dynamic_colors_css', 99 );
