<?php
/**
 * WordPress Customizer: Hệ thống tùy biến 100% nội dung & màu sắc (Tái sử dụng cho mọi website)
 *
 * @package reeme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper đăng ký nhanh setting + control
 */
function reeme_add_ctrl( $wp_customize, $section, $id, $label, $default = '', $type = 'text', $desc = '' ) {
	$sanitize = 'sanitize_text_field';
	if ( 'textarea' === $type ) {
		$sanitize = 'sanitize_textarea_field';
	} elseif ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'color' === $type ) {
		$sanitize = 'sanitize_hex_color';
	}

	$wp_customize->add_setting( $id, array(
		'default'           => $default,
		'sanitize_callback' => $sanitize,
	) );

	if ( 'color' === $type ) {
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
			'label'       => $label,
			'description' => $desc,
			'section'     => $section,
		) ) );
	} else {
		$wp_customize->add_control( $id, array(
			'label'       => $label,
			'description' => $desc,
			'section'     => $section,
			'type'        => $type,
		) );
	}
}

function reeme_customize_register( $wp_customize ) {

	// =========================================================================
	// PANEL 1: THƯƠNG HIỆU, MÀU SẮC & THÔNG TIN CHUNG (Dùng cho Header/Footer)
	// =========================================================================
	$wp_customize->add_panel( 'reeme_panel_brand', array(
		'title'       => '1. Thương hiệu, Màu sắc & Liên hệ',
		'priority'    => 20,
		'description' => 'Đổi tên công ty, màu sắc chủ đạo, hotline, địa chỉ để tái sử dụng theme cho bất kỳ website nào.',
	) );

	// Section: Màu sắc chủ đạo
	$wp_customize->add_section( 'reeme_sec_colors', array(
		'title' => 'Màu sắc chủ đạo',
		'panel' => 'reeme_panel_brand',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_colors', 'reeme_color_navy', 'Màu Navy chính (Nền tối, Chữ chính)', '#0a1f5c', 'color' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_colors', 'reeme_color_blue', 'Màu Xanh phụ (Section Dịch vụ)', '#0d5fb8', 'color' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_colors', 'reeme_color_red', 'Màu Đỏ nhấn (Nút CTA, Badge)', '#c8463a', 'color' );

	// Section: Thông tin doanh nghiệp
	$wp_customize->add_section( 'reeme_sec_company', array(
		'title' => 'Thông tin Công ty & Header/Footer',
		'panel' => 'reeme_panel_brand',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_brand_name', 'Tên công ty (Header)', 'CÔNG TY CỔ PHẦN DỊCH VỤ VÀ KỸ THUẬT CƠ ĐIỆN LẠNH R.E.E', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_brand_short', 'Tên viết tắt (Logo chữ / Footer)', 'R.E.E M&E', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_brand_tagline', 'Mô tả ngắn Footer', 'Nhà thầu cơ điện lạnh công trình hàng đầu Việt Nam', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_hotline', 'Hotline', '1900 3339', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_email', 'Email liên hệ', 'ree@reeme.com.vn', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_tax_id', 'Mã số thuế', 'MST: 0302660700', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_profile_pdf_url', 'Link tải PDF Hồ sơ năng lực', '#', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_office_1_title', 'Tên Văn phòng 1', 'Trụ sở chính — TP. Hồ Chí Minh', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_office_1_addr', 'Địa chỉ Văn phòng 1', 'Tầng 2, Etown 5, 364 Cộng Hòa, P.13, Q. Tân Bình, TP.HCM', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_office_2_title', 'Tên Văn phòng 2', 'Văn phòng Hà Nội', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_office_2_addr', 'Địa chỉ Văn phòng 2', 'Tầng 17, Tòa nhà ICON 4, 243A Đê La Thành, Q. Đống Đa, Hà Nội', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_social_tiktok', 'Link TikTok', '#', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_social_fb', 'Link Facebook', '#', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_sec_company', 'reeme_social_linkedin', 'Link LinkedIn', '#', 'url' );

	// =========================================================================
	// PANEL 2: NỘI DUNG TRANG CHỦ (Thêm / bớt chữ & mục dễ dàng)
	// =========================================================================
	$wp_customize->add_panel( 'reeme_panel_home', array(
		'title'       => '2. Chỉnh sửa Nội dung Trang Chủ',
		'priority'    => 25,
		'description' => 'Chỉnh chữ, số liệu, thêm/bớt dòng cho từng section trên trang chủ.',
	) );

	// 2.1 Hero
	$wp_customize->add_section( 'reeme_home_hero', array(
		'title' => '1. Hero (Màn hình đầu trang)',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_h1', 'Tiêu đề chính (H1)', 'Nhà thầu Cơ Điện Lạnh công trình hàng đầu Việt Nam — Kiến tạo hạ tầng kỹ thuật chuẩn mực cho sân bay, trung tâm dữ liệu, cao ốc và nhà máy công nghiệp.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_btn1_txt', 'Chữ Nút chính', 'Khám phá dự án', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_btn2_txt', 'Chữ Nút phụ', 'Về chúng tôi', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_scroll_txt', 'Chữ cuộn xuống', 'KÉO XUỐNG ĐỂ KHÁM PHÁ', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_video_desktop', 'Video Hero Desktop (.mp4)', '', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_hero', 'reeme_hero_video_mobile', 'Video Hero Mobile (.mp4)', '', 'url' );

	// 2.2 Về chúng tôi
	$wp_customize->add_section( 'reeme_home_about', array(
		'title' => '2. Về chúng tôi (#about)',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_eyebrow', 'Nhãn nhỏ trên tiêu đề', 'VỀ CHÚNG TÔI', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_title', 'Tiêu đề H2', 'Tiên phong trong lĩnh vực Cơ điện công trình', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_desc', 'Đoạn mô tả', 'Với nền tảng kỹ thuật vững chắc từ năm 1977, R.E.E M&E cung cấp giải pháp tổng thể từ thiết kế, cung ứng, thi công lắp đặt đến vận hành bảo trì hệ thống cơ điện lạnh.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_bullets', 'Danh sách điểm nổi bật (Mỗi dòng 1 ý)', "Tổng thầu MEPF\nỨng dụng BIM toàn dự án\nChuẩn ISO 9001 / 14001 / 45001\nBảo trì 24/7", 'textarea', 'Thêm hoặc xóa dòng để tự động thêm/bớt gạch đầu dòng.' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_badge_num', 'Số trong thẻ đỏ (vd: 50+)', '50+', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_badge_lbl', 'Nhãn trong thẻ đỏ', 'NĂM KINH NGHIỆM', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_stat1_num', 'Số thống kê 1 (chỉ nhập số)', '1000', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_stat1_lbl', 'Nhãn thống kê 1', 'NHÂN SỰ CHÍNH THỨC', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_stat2_num', 'Số thống kê 2 (chỉ nhập số)', '1500', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_about', 'reeme_about_stat2_lbl', 'Nhãn thống kê 2', 'DỰ ÁN HOÀN THÀNH', 'text' );

	// 2.3 Quy trình khép kín
	$wp_customize->add_section( 'reeme_home_process', array(
		'title' => '3. Quy trình khép kín',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_process', 'reeme_proc_eyebrow', 'Nhãn nhỏ', 'QUẢN LÝ', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_process', 'reeme_proc_title', 'Tiêu đề H2', 'QUY TRÌNH KHÉP KÍN', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_process', 'reeme_proc_desc', 'Mô tả ngắn bên phải', 'Kiểm soát chất lượng, an toàn và tiến độ đồng bộ qua 6 giai đoạn chuẩn hóa quốc tế.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_process', 'reeme_proc_steps', 'Các bước quy trình (Mỗi dòng: Số | Tên bước)', "01 | Tư vấn & Thiết kế\n02 | Quản lý dự án\n03 | Cung ứng vật tư - Thiết bị\n04 | Thi công & Lắp đặt\n05 | Kiểm tra & Nghiệm thu\n06 | Vận hành & Bảo trì", 'textarea', 'Dùng dấu | để ngăn cách Số thứ tự và Tên bước.' );

	// 2.4 Dịch vụ
	$wp_customize->add_section( 'reeme_home_services', array(
		'title' => '4. Dịch vụ / Lĩnh vực',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_services', 'reeme_svc_eyebrow', 'Nhãn nhỏ', 'CUNG CẤP DỊCH VỤ', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_services', 'reeme_svc_title', 'Tiêu đề H2', 'CƠ ĐIỆN CÔNG TRÌNH', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_services', 'reeme_svc_items', 'Danh sách dịch vụ (Mỗi dòng: Số | Tên | Mô tả)', "01 | Hệ thống Điều hòa & Thông gió (HVAC) | Giải pháp Chiller, AHU, FCU, VRV/VRF, phòng sạch và thông gió công nghiệp hiệu suất cao.\n02 | Hệ thống Điện nặng & Điện nhẹ (ELV) | Trạm biến áp, tủ MSB, hệ thống BMS, an ninh, mạng và điều khiển thông minh.\n03 | Hệ thống Cấp thoát nước (Plumbing) | Cấp nước sạch, xử lý nước thải và tái sử dụng nước đạt chuẩn công trình xanh.\n04 | Hệ thống Phòng cháy chữa cháy (PCCC) | Thiết kế, thẩm duyệt, thi công Sprinkler, khí sạch FM200/Novec đạt chuẩn QCVN & NFPA.\n05 | Ứng dụng BIM & Pre-fabrication | Mô hình hóa 3D/4D/5D giảm xung đột kỹ thuật và tối ưu tiến độ thi công.\n06 | Năng lượng tái tạo & Tiết kiệm năng lượng | Giải pháp điện mặt trời áp mái, tối ưu vận hành giảm phát thải carbon.\n07 | Hạ tầng Data Center & Phòng sạch | Thi công trung tâm dữ liệu Tier III/IV với độ tin cậy vận hành 99.98%.\n08 | Vận hành & Bảo trì (O&M) | Dịch vụ bảo trì định kỳ và ứng cứu sự cố kỹ thuật 24/7 trên toàn quốc.", 'textarea', 'Thêm hoặc xóa dòng sẽ tự động cập nhật cả Slide và thanh chấm dọc bên phải.' );

	// 2.5 Video Thiết bị / Sản phẩm
	$wp_customize->add_section( 'reeme_home_videos', array(
		'title' => '5. Video Thiết bị (AHU / Chiller / FCU)',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_eyebrow', 'Nhãn nhỏ', 'CÔNG NGHỆ HVAC TRUNG TÂM', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_title', 'Tiêu đề H2', 'VIDEO NGUYÊN LÝ AHU · CHILLER · FCU', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab1_name', 'Tên Tab 1', 'AHU (Air Handling Unit)', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_video_ahu', 'Link Video Tab 1 (.mp4 hoặc YouTube)', '', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab1_desc', 'Mô tả Tab 1', 'Thiết bị xử lý không khí trung tâm: hòa trộn gió tươi & gió hồi, lọc bụi, làm lạnh/gia nhiệt qua dàn coil nước lạnh từ Chiller.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab2_name', 'Tên Tab 2', 'Chiller (Hệ thống làm lạnh trung tâm)', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_video_chiller', 'Link Video Tab 2 (.mp4 hoặc YouTube)', '', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab2_desc', 'Mô tả Tab 2', 'Trái tim của hệ thống điều hòa trung tâm: sản xuất nước lạnh 6°C–7°C thông qua chu trình nén hơi và tuần hoàn đến AHU/FCU.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab3_name', 'Tên Tab 3', 'FCU (Fan Coil Unit)', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_video_fcu', 'Link Video Tab 3 (.mp4 hoặc YouTube)', '', 'url' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_videos', 'reeme_vid_tab3_desc', 'Mô tả Tab 3', 'Thiết bị trao đổi nhiệt cục bộ lắp đặt tại từng phòng/khu vực, gồm quạt gió và dàn coil nước lạnh điều chỉnh nhiệt độ độc lập.', 'textarea' );

	// 2.6 Loại hình & Dải thống kê
	$wp_customize->add_section( 'reeme_home_sectors', array(
		'title' => '6. Loại hình & Dải thống kê',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_sec_eyebrow', 'Nhãn nhỏ', 'LOẠI HÌNH CÔNG TRÌNH', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_sec_title', 'Tiêu đề H2', 'KINH NGHIỆM THI CÔNG', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_sec_list', 'Danh sách loại hình (Mỗi dòng 1 mục)', "Sân bay & Hạ tầng giao thông\nTrung tâm dữ liệu (Data Center)\nCao ốc văn phòng & Thương mại\nKhách sạn & Khu nghỉ dưỡng\nBệnh viện & Y tế\nNhà máy & Khu công nghiệp\nKhu đô thị & Căn hộ cao cấp\nCông trình công cộng & Giáo dục", 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_strip_1', 'Ô thống kê 1 (Số | Nhãn)', '1977 | NĂM THÀNH LẬP', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_strip_2', 'Ô thống kê 2 (Số | Nhãn)', '1.000+ | NHÂN SỰ', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_sectors', 'reeme_strip_3', 'Ô thống kê 3 nền đỏ (Số | Nhãn)', '1.500+ | DỰ ÁN ĐÃ TRIỂN KHAI', 'text' );

	// 2.7 ESG, Dự án, Giải thưởng, Tin tức
	$wp_customize->add_section( 'reeme_home_esg', array(
		'title' => '7. Dự án, ESG & Tin tức',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_esg', 'reeme_esg_eyebrow', 'Nhãn nhỏ ESG', 'ESG', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_esg', 'reeme_esg_title', 'Tiêu đề ESG', 'Phát triển bền vững cùng mỗi công trình', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_esg', 'reeme_esg_desc', 'Mô tả ESG', 'Cam kết giảm phát thải carbon, tối ưu năng lượng và đảm bảo an toàn lao động chuẩn quốc tế.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_esg', 'reeme_esg_pillars', 'Các trụ cột ESG (Mỗi dòng: Tiêu đề | Mô tả)', "Công trình xanh | Triển khai giải pháp MEPF đạt chuẩn LEED, LOTUS, EDGE.\nHiệu quả năng lượng | Tối ưu hệ thống Chiller, AHU, BMS giảm điện năng tiêu thụ.\nAn toàn lao động | Tuân thủ nghiêm ngặt quy trình HSE & ISO 45001.\nPhát triển con người | Đào tạo liên tục đội ngũ kỹ sư chuyên môn cao.", 'textarea' );

	// 2.8 Pre-footer CTA
	$wp_customize->add_section( 'reeme_home_cta', array(
		'title' => '8. CTA Cuối trang (#careers)',
		'panel' => 'reeme_panel_home',
	) );
	reeme_add_ctrl( $wp_customize, 'reeme_home_cta', 'reeme_cta_eyebrow', 'Nhãn nhỏ', 'SẴN SÀNG KHỞI ĐỘNG DỰ ÁN', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_cta', 'reeme_cta_title', 'Tiêu đề CTA', 'Bạn đang có một dự án cần giải pháp cơ điện lạnh?', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_cta', 'reeme_cta_desc', 'Mô tả CTA', 'Liên hệ ngay với đội ngũ kỹ sư R.E.E M&E để nhận tư vấn kỹ thuật và hồ sơ dự thầu.', 'textarea' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_cta', 'reeme_cta_btn', 'Chữ nút CTA', 'Gửi yêu cầu tư vấn', 'text' );
	reeme_add_ctrl( $wp_customize, 'reeme_home_cta', 'reeme_cta_tiles', '4 ô thống kê cuối trang (Mỗi dòng: Số | Nhãn)', "1.000+ | NHÂN SỰ\n50+ | NĂM KINH NGHIỆM\n1.500+ | DỰ ÁN BÀN GIAO\n24/7 | BẢO TRÌ VẬN HÀNH", 'textarea' );
}
add_action( 'customize_register', 'reeme_customize_register' );
