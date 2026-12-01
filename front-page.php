<?php
/**
 * Homepage Template (100% Dynamic via WordPress Customizer — Reusable for any website)
 *
 * @package reeme
 */

get_header();

// Hero
$hero_vid_desktop = reeme_opt( 'reeme_hero_video_desktop', '' );
$hero_vid_mobile  = reeme_opt( 'reeme_hero_video_mobile', '' );
$hero_h1          = reeme_opt( 'reeme_hero_h1', 'Nhà thầu Cơ Điện Lạnh công trình hàng đầu Việt Nam — Kiến tạo hạ tầng kỹ thuật chuẩn mực cho sân bay, trung tâm dữ liệu, cao ốc và nhà máy công nghiệp.' );
$hero_btn1        = reeme_opt( 'reeme_hero_btn1_txt', 'Khám phá dự án' );
$hero_btn2        = reeme_opt( 'reeme_hero_btn2_txt', 'Về chúng tôi' );
$hero_scroll      = reeme_opt( 'reeme_hero_scroll_txt', 'KÉO XUỐNG ĐỂ KHÁM PHÁ' );

// About
$about_bullets = reeme_parse_lines( reeme_opt( 'reeme_about_bullets', "Tổng thầu MEPF\nỨng dụng BIM toàn dự án\nChuẩn ISO 9001 / 14001 / 45001\nBảo trì 24/7" ) );

// Process
$proc_steps = reeme_parse_lines( reeme_opt( 'reeme_proc_steps', "01 | Tư vấn & Thiết kế\n02 | Quản lý dự án\n03 | Cung ứng vật tư - Thiết bị\n04 | Thi công & Lắp đặt\n05 | Kiểm tra & Nghiệm thu\n06 | Vận hành & Bảo trì" ), 2 );

// Services
$svc_items = reeme_parse_lines( reeme_opt( 'reeme_svc_items', "01 | Hệ thống Điều hòa & Thông gió (HVAC) | Giải pháp Chiller, AHU, FCU, VRV/VRF, phòng sạch và thông gió công nghiệp hiệu suất cao.\n02 | Hệ thống Điện nặng & Điện nhẹ (ELV) | Trạm biến áp, tủ MSB, hệ thống BMS, an ninh, mạng và điều khiển thông minh.\n03 | Hệ thống Cấp thoát nước (Plumbing) | Cấp nước sạch, xử lý nước thải và tái sử dụng nước đạt chuẩn công trình xanh.\n04 | Hệ thống Phòng cháy chữa cháy (PCCC) | Thiết kế, thẩm duyệt, thi công Sprinkler, khí sạch FM200/Novec đạt chuẩn QCVN & NFPA.\n05 | Ứng dụng BIM & Pre-fabrication | Mô hình hóa 3D/4D/5D giảm xung đột kỹ thuật và tối ưu tiến độ thi công.\n06 | Năng lượng tái tạo & Tiết kiệm năng lượng | Giải pháp điện mặt trời áp mái, tối ưu vận hành giảm phát thải carbon.\n07 | Hạ tầng Data Center & Phòng sạch | Thi công trung tâm dữ liệu Tier III/IV với độ tin cậy vận hành 99.98%.\n08 | Vận hành & Bảo trì (O&M) | Dịch vụ bảo trì định kỳ và ứng cứu sự cố kỹ thuật 24/7 trên toàn quốc." ), 3 );

// HVAC Video Tabs
$hvac_videos = array(
	'tab1' => array(
		'label' => reeme_opt( 'reeme_vid_tab1_name', 'AHU (Air Handling Unit)' ),
		'url'   => reeme_opt( 'reeme_video_ahu', '' ),
		'desc'  => reeme_opt( 'reeme_vid_tab1_desc', 'Thiết bị xử lý không khí trung tâm: hòa trộn gió tươi & gió hồi, lọc bụi, làm lạnh/gia nhiệt qua dàn coil nước lạnh từ Chiller.' ),
	),
	'tab2' => array(
		'label' => reeme_opt( 'reeme_vid_tab2_name', 'Chiller (Hệ thống làm lạnh trung tâm)' ),
		'url'   => reeme_opt( 'reeme_video_chiller', '' ),
		'desc'  => reeme_opt( 'reeme_vid_tab2_desc', 'Trái tim của hệ thống điều hòa trung tâm: sản xuất nước lạnh 6°C–7°C thông qua chu trình nén hơi và tuần hoàn đến AHU/FCU.' ),
	),
	'tab3' => array(
		'label' => reeme_opt( 'reeme_vid_tab3_name', 'FCU (Fan Coil Unit)' ),
		'url'   => reeme_opt( 'reeme_video_fcu', '' ),
		'desc'  => reeme_opt( 'reeme_vid_tab3_desc', 'Thiết bị trao đổi nhiệt cục bộ lắp đặt tại từng phòng/khu vực, gồm quạt gió và dàn coil nước lạnh điều chỉnh nhiệt độ độc lập.' ),
	),
);

// Sectors & Strip
$sectors = reeme_parse_lines( reeme_opt( 'reeme_sec_list', "Sân bay & Hạ tầng giao thông\nTrung tâm dữ liệu (Data Center)\nCao ốc văn phòng & Thương mại\nKhách sạn & Khu nghỉ dưỡng\nBệnh viện & Y tế\nNhà máy & Khu công nghiệp\nKhu đô thị & Căn hộ cao cấp\nCông trình công cộng & Giáo dục" ) );
$strip_1 = reeme_parse_lines( reeme_opt( 'reeme_strip_1', '1977 | NĂM THÀNH LẬP' ), 2 )[0];
$strip_2 = reeme_parse_lines( reeme_opt( 'reeme_strip_2', '1.000+ | NHÂN SỰ' ), 2 )[0];
$strip_3 = reeme_parse_lines( reeme_opt( 'reeme_strip_3', '1.500+ | DỰ ÁN ĐÃ TRIỂN KHAI' ), 2 )[0];

// ESG & CTA
$esg_pillars = reeme_parse_lines( reeme_opt( 'reeme_esg_pillars', "Công trình xanh | Triển khai giải pháp MEPF đạt chuẩn LEED, LOTUS, EDGE.\nHiệu quả năng lượng | Tối ưu hệ thống Chiller, AHU, BMS giảm điện năng tiêu thụ.\nAn toàn lao động | Tuân thủ nghiêm ngặt quy trình HSE & ISO 45001.\nPhát triển con người | Đào tạo liên tục đội ngũ kỹ sư chuyên môn cao." ), 2 );
$cta_tiles   = reeme_parse_lines( reeme_opt( 'reeme_cta_tiles', "1.000+ | NHÂN SỰ\n50+ | NĂM KINH NGHIỆM\n1.500+ | DỰ ÁN BÀN GIAO\n24/7 | BẢO TRÌ VẬN HÀNH" ), 2 );
$hotline     = reeme_opt( 'reeme_hotline', '1900 3339' );
$tel_href    = 'tel:' . preg_replace( '/\s+/', '', $hotline );

function reeme_render_video_player( $url, $title ) {
	if ( empty( $url ) ) {
		echo '<div style="padding:2rem;text-align:center;color:rgba(255,255,255,0.75);">Chưa gắn link video ' . esc_html( $title ) . '. Vào <strong>Giao diện &rarr; Tùy biến &rarr; 2. Chỉnh sửa Nội dung Trang Chủ &rarr; 5. Video Thiết bị</strong> để dán link .mp4 hoặc YouTube.</div>';
		return;
	}
	if ( preg_match( '/(youtube\.com|youtu\.be)/i', $url ) ) {
		echo wp_oembed_get( $url );
	} else {
		echo '<video controls muted playsinline preload="metadata"><source src="' . esc_url( $url ) . '" type="video/mp4"></video>';
	}
}
?>

<!-- 1. HERO -->
<section class="hero">
	<div class="hero-media">
		<div class="hero-still" data-hero-still></div>
		<?php if ( $hero_vid_desktop ) : ?>
			<video class="hero-video" data-hero-video="desktop" muted loop playsinline preload="none" data-src="<?php echo esc_url( $hero_vid_desktop ); ?>"></video>
		<?php endif; ?>
		<?php if ( $hero_vid_mobile ) : ?>
			<video class="hero-video" data-hero-video="mobile" muted loop playsinline preload="none" data-src="<?php echo esc_url( $hero_vid_mobile ); ?>"></video>
		<?php endif; ?>
		<div class="hero-grad-1"></div>
		<div class="hero-grad-2"></div>
	</div>

	<div class="ree-wrap hero-inner">
		<h1 class="hero-h1 reveal"><?php echo esc_html( $hero_h1 ); ?></h1>
		<div class="hero-ctas reveal">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>" class="btn-primary-ember sheen"><?php echo esc_html( $hero_btn1 ); ?></a>
			<a href="#about" class="hero-link-sec"><?php echo esc_html( $hero_btn2 ); ?></a>
		</div>
	</div>

	<button type="button" class="ree-scroll" data-hero-cue aria-label="<?php echo esc_attr( $hero_scroll ); ?>">
		<span class="ree-scroll__mouse"><span class="ree-scroll__dot"></span></span>
		<span class="ree-scroll__txt"><?php echo esc_html( $hero_scroll ); ?></span>
		<span class="ree-scroll__chev"><span>&darr;</span></span>
	</button>
</section>

<!-- 2. ABOUT (#about) -->
<section id="about" class="sec-about sec-pad">
	<div class="ree-wrap about-split">
		<div class="about-col reveal">
			<div class="about-photo-wrap">
				<div class="about-photo"></div>
				<div class="about-badge-50">
					<strong class="display"><?php echo esc_html( reeme_opt( 'reeme_about_badge_num', '50+' ) ); ?></strong>
					<span><?php echo esc_html( reeme_opt( 'reeme_about_badge_lbl', 'NĂM KINH NGHIỆM' ) ); ?></span>
				</div>
			</div>
		</div>

		<div class="about-col reveal">
			<span class="ruler text-navy"><?php echo esc_html( reeme_opt( 'reeme_about_eyebrow', 'VỀ CHÚNG TÔI' ) ); ?></span>
			<h2 class="h-sec text-navy" style="margin-top:1.25rem;"><?php echo esc_html( reeme_opt( 'reeme_about_title', 'Tiên phong trong lĩnh vực Cơ điện công trình' ) ); ?></h2>
			<p class="text-muted" style="margin-top:1.25rem;max-width:52ch;"><?php echo esc_html( reeme_opt( 'reeme_about_desc', 'Với nền tảng kỹ thuật vững chắc từ năm 1977, R.E.E M&E cung cấp giải pháp tổng thể từ thiết kế, cung ứng, thi công lắp đặt đến vận hành bảo trì hệ thống cơ điện lạnh.' ) ); ?></p>

			<ul class="about-bullets">
				<?php foreach ( $about_bullets as $bullet ) : ?>
					<li><?php echo esc_html( $bullet ); ?></li>
				<?php endforeach; ?>
			</ul>

			<div class="about-stats-row">
				<div>
					<span class="about-stat-num display" data-count-to="<?php echo esc_attr( preg_replace( '/\D/', '', reeme_opt( 'reeme_about_stat1_num', '1000' ) ) ); ?>" data-suffix="+">0</span>
					<span class="about-stat-lbl"><?php echo esc_html( reeme_opt( 'reeme_about_stat1_lbl', 'NHÂN SỰ CHÍNH THỨC' ) ); ?></span>
				</div>
				<div>
					<span class="about-stat-num display" data-count-to="<?php echo esc_attr( preg_replace( '/\D/', '', reeme_opt( 'reeme_about_stat2_num', '1500' ) ) ); ?>" data-suffix="+">0</span>
					<span class="about-stat-lbl"><?php echo esc_html( reeme_opt( 'reeme_about_stat2_lbl', 'DỰ ÁN HOÀN THÀNH' ) ); ?></span>
				</div>
			</div>

			<div style="margin-top:2rem;">
				<a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>" class="link-underline text-navy">Xem chi tiết &rarr;</a>
			</div>
		</div>
	</div>
</section>

<!-- 3. CLOSED-LOOP PROCESS (#quy-trinh) -->
<section id="quy-trinh" class="sec-process sec-pad">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy" style="opacity:0.6;"><?php echo esc_html( reeme_opt( 'reeme_proc_eyebrow', 'QUẢN LÝ' ) ); ?></span>
				<h2 class="h-sec text-navy" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_proc_title', 'QUY TRÌNH KHÉP KÍN' ) ); ?></h2>
			</div>
			<p class="text-muted" style="max-width:28rem;margin:0;"><?php echo esc_html( reeme_opt( 'reeme_proc_desc', 'Kiểm soát chất lượng, an toàn và tiến độ đồng bộ qua các giai đoạn chuẩn hóa quốc tế.' ) ); ?></p>
		</div>

		<ol class="process-ol">
			<?php foreach ( $proc_steps as $st ) : ?>
				<li class="process-card reveal">
					<span class="process-watermark display"><?php echo esc_html( $st[0] ); ?></span>
					<svg class="process-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
						<rect x="3" y="3" width="18" height="18" rx="3"></rect>
						<path d="M8 12h8M12 8v8"></path>
					</svg>
					<h3 class="ree-step-name"><?php echo esc_html( $st[1] ); ?></h3>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<!-- 4. SERVICES (#services) -->
<section id="services" class="sec-services sec-pad">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler"><?php echo esc_html( reeme_opt( 'reeme_svc_eyebrow', 'CUNG CẤP DỊCH VỤ' ) ); ?></span>
				<h2 class="h-sec" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_svc_title', 'CƠ ĐIỆN CÔNG TRÌNH' ) ); ?></h2>
			</div>
			<div style="display:flex;gap:0.75rem;">
				<button type="button" class="circle-nav-btn circle-nav-btn--white" data-carousel-prev="#cap-track" aria-label="Dịch vụ trước">&larr;</button>
				<button type="button" class="circle-nav-btn circle-nav-btn--white" data-carousel-next="#cap-track" aria-label="Dịch vụ sau">&rarr;</button>
			</div>
		</div>

		<div class="services-grid-wrap">
			<div class="embla" id="cap-track">
				<div class="embla__container">
					<?php foreach ( $svc_items as $svc ) : ?>
						<article class="svc-slide" data-slide>
							<div class="svc-slide-inner">
								<div style="max-width:34rem;">
									<span class="svc-num display"><?php echo esc_html( $svc[0] ); ?></span>
									<h3 class="display" style="font-size:clamp(1.5rem,2.8vw,2.25rem);margin:1rem 0;"><?php echo esc_html( $svc[1] ); ?></h3>
									<p style="opacity:0.78;margin-bottom:1.75rem;"><?php echo esc_html( $svc[2] ); ?></p>
									<a href="<?php echo esc_url( home_url( '/dich-vu/' ) ); ?>" class="link-underline">Xem chi tiết &rarr;</a>
								</div>
								<div class="svc-photo-card group">
									<div class="card-media-zoom" style="aspect-ratio:4/3;background:linear-gradient(135deg,#07153d,#1d4ed8);"></div>
									<span class="svc-photo-badge"><?php echo esc_html( $svc[0] ); ?></span>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="cap-timeline" data-cap-timeline>
				<?php foreach ( $svc_items as $idx => $svc ) : ?>
					<button type="button" class="cap-dot-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-timeline-dot="<?php echo esc_attr( $idx ); ?>">
						<?php echo esc_html( $svc[0] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- 4B. VIDEO SHOWCASE (AHU / CHILLER / FCU) -->
<section id="hvac-videos" class="sec-pad bg-surface">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy"><?php echo esc_html( reeme_opt( 'reeme_vid_eyebrow', 'CÔNG NGHỆ HVAC TRUNG TÂM' ) ); ?></span>
				<h2 class="h-sec text-navy" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_vid_title', 'VIDEO NGUYÊN LÝ AHU · CHILLER · FCU' ) ); ?></h2>
			</div>
		</div>

		<div class="hvac-tabs">
			<?php $first = true; foreach ( $hvac_videos as $key => $item ) : ?>
				<button type="button" class="hvac-tab-btn <?php echo $first ? 'is-active' : ''; ?>" data-hvac-tab="<?php echo esc_attr( $key ); ?>">
					<?php echo esc_html( $item['label'] ); ?>
				</button>
			<?php $first = false; endforeach; ?>
		</div>

		<?php $first = true; foreach ( $hvac_videos as $key => $item ) : ?>
			<div class="hvac-panel <?php echo $first ? 'is-active' : ''; ?>" data-hvac-panel="<?php echo esc_attr( $key ); ?>">
				<div class="hvac-video-box">
					<?php reeme_render_video_player( $item['url'], $item['label'] ); ?>
				</div>
				<div>
					<span class="ruler" style="color:var(--brand-red);">CHI TIẾT KỸ THUẬT</span>
					<h3 class="display" style="font-size:1.75rem;margin:0.75rem 0;"><?php echo esc_html( $item['label'] ); ?></h3>
					<p style="opacity:0.82;"><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			</div>
		<?php $first = false; endforeach; ?>
	</div>
</section>

<!-- 5. CONSTRUCTION EXPERIENCE / SECTORS -->
<section class="sec-pad">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy"><?php echo esc_html( reeme_opt( 'reeme_sec_eyebrow', 'LOẠI HÌNH CÔNG TRÌNH' ) ); ?></span>
				<h2 class="h-sec text-navy" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_sec_title', 'KINH NGHIỆM THI CÔNG' ) ); ?></h2>
			</div>
			<div style="display:flex;gap:0.75rem;">
				<button type="button" class="circle-nav-btn" data-carousel-prev="#pt-track" aria-label="Trước">&larr;</button>
				<button type="button" class="circle-nav-btn" data-carousel-next="#pt-track" aria-label="Sau">&rarr;</button>
			</div>
		</div>

		<div class="embla" id="pt-track">
			<div class="embla__container pt-track">
				<?php $archive_url = get_post_type_archive_link( 'du-an' ); foreach ( $sectors as $sector ) : ?>
					<div class="pt-slide">
						<a href="<?php echo esc_url( $archive_url . '#danh-muc' ); ?>" class="pt-card group card-corner">
							<div class="pt-card__media card-media-zoom"><div class="pt-card__scrim"></div></div>
							<div class="pt-card__body">
								<h3 class="display"><?php echo esc_html( $sector ); ?></h3>
								<span class="pt-card__cta">Xem dự án &rarr;</span>
							</div>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- 6. COMPACT STATS STRIP -->
<section class="stats-strip-wrap">
	<div class="stats-strip-grid">
		<div class="stats-strip-tile">
			<span class="stats-strip-num display text-navy"><?php echo esc_html( $strip_1[0] ); ?></span>
			<span class="stats-strip-lbl text-muted"><?php echo esc_html( $strip_1[1] ); ?></span>
		</div>
		<div class="stats-strip-tile">
			<span class="stats-strip-num display text-navy"><?php echo esc_html( $strip_2[0] ); ?></span>
			<span class="stats-strip-lbl text-muted"><?php echo esc_html( $strip_2[1] ); ?></span>
		</div>
		<div class="stats-strip-tile stats-strip-tile--red">
			<span class="stats-strip-num display"><?php echo esc_html( $strip_3[0] ); ?></span>
			<span class="stats-strip-lbl"><?php echo esc_html( $strip_3[1] ); ?></span>
		</div>
	</div>
</section>

<!-- 7. FEATURED PROJECTS (#projects) -->
<?php
$fp_items = array();
$feat_q = new WP_Query( array(
	'post_type'      => 'du-an',
	'posts_per_page' => 9,
	'meta_key'       => '_reeme_featured',
	'meta_value'     => '1',
) );

if ( $feat_q->have_posts() ) {
	while ( $feat_q->have_posts() ) {
		$feat_q->the_post();
		$locs = wp_get_post_terms( get_the_ID(), 'dia-diem', array( 'fields' => 'names' ) );
		$cats = wp_get_post_terms( get_the_ID(), 'loai-hinh', array( 'fields' => 'names' ) );
		$fp_items[] = array(
			'name'  => get_the_title(),
			'place' => ! empty( $locs ) ? $locs[0] : 'Việt Nam',
			'scope' => ! empty( $cats ) ? $cats[0] : 'Tổng thầu MEPF',
			'img'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
			'url'   => get_permalink(),
		);
	}
	wp_reset_postdata();
} else {
	foreach ( array( 'Dự án Tiêu biểu 01', 'Dự án Tiêu biểu 02', 'Dự án Tiêu biểu 03', 'Dự án Tiêu biểu 04', 'Dự án Tiêu biểu 05' ) as $dn ) {
		$fp_items[] = array(
			'name'  => $dn,
			'place' => 'Việt Nam',
			'scope' => 'Tổng thầu MEPF',
			'img'   => '',
			'url'   => get_post_type_archive_link( 'du-an' ),
		);
	}
}
?>
<section id="projects" class="sec-fp">
	<div class="fp-float-head">
		<div class="ree-wrap" style="display:flex;justify-content:space-between;align-items:flex-end;">
			<h2 class="display" style="font-size:clamp(1.75rem,3.5vw,3rem);margin:0;">
				<span style="opacity:0.7;">DỰ ÁN</span><br>tiêu biểu
			</h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>" class="link-underline">Xem tất cả dự án &rarr;</a>
		</div>
	</div>

	<div class="fp-panels">
		<?php foreach ( $fp_items as $idx => $item ) : ?>
			<button type="button" class="fp-panel" data-panel="<?php echo esc_attr( $idx ); ?>" data-active="<?php echo 0 === $idx ? 'true' : 'false'; ?>" data-lightbox-open="<?php echo esc_attr( $idx ); ?>">
				<?php if ( $item['img'] ) : ?>
					<img class="fp-panel__gray" src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
					<img class="fp-panel__color" src="<?php echo esc_url( $item['img'] ); ?>" alt="">
				<?php endif; ?>
				<div class="fp-panel__overlay"></div>
				<span class="fp-collapsed display"><?php echo esc_html( $item['name'] ); ?></span>
				<div class="fp-expanded">
					<span class="ruler" style="color:var(--brand-red);"><?php echo esc_html( $item['scope'] ); ?></span>
					<h3 class="display" style="font-size:clamp(1.35rem,2vw,1.875rem);margin:0.4rem 0;"><?php echo esc_html( $item['name'] ); ?></h3>
					<p style="margin:0;opacity:0.75;font-size:0.875rem;"><?php echo esc_html( $item['place'] ); ?></p>
				</div>
			</button>
		<?php endforeach; ?>
	</div>

	<div class="fp-mobile">
		<div class="ree-wrap" style="margin-bottom:1rem;">
			<h2 class="display" style="font-size:1.75rem;margin:0 0 0.5rem;">DỰ ÁN TIÊU BIỂU</h2>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>" class="link-underline">Xem tất cả dự án &rarr;</a>
		</div>
		<div class="fp-mobile-track">
			<?php foreach ( $fp_items as $idx => $item ) : ?>
				<button type="button" class="fp-mobile-card" data-lightbox-open="<?php echo esc_attr( $idx ); ?>">
					<?php if ( $item['img'] ) : ?><img src="<?php echo esc_url( $item['img'] ); ?>" alt=""><?php endif; ?>
					<div class="fp-panel__overlay"></div>
					<div style="position:relative;z-index:2;padding:1.5rem;height:100%;display:flex;flex-direction:column;justify-content:flex-end;">
						<span class="ruler" style="color:var(--brand-red);"><?php echo esc_html( $item['scope'] ); ?></span>
						<h3 class="display" style="margin:0.4rem 0;"><?php echo esc_html( $item['name'] ); ?></h3>
						<p style="margin:0;opacity:0.75;font-size:0.85rem;"><?php echo esc_html( $item['place'] ); ?></p>
					</div>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
	<script type="application/json" id="fp-data"><?php echo wp_json_encode( $fp_items ); ?></script>
</section>

<!-- 8. AWARDS & CERTIFICATIONS -->
<section class="sec-awards sec-pad">
	<span class="awards-watermark display">Ghi nhận</span>
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy">XẾP HẠNG, GIẢI THƯỞNG &amp; CHỨNG NHẬN</span>
				<h2 class="h-sec text-navy" style="margin-top:0.5rem;">Ghi nhận</h2>
			</div>
			<div style="display:flex;gap:0.75rem;">
				<button type="button" class="circle-nav-btn" data-carousel-prev="#awards-track" aria-label="Trước">&larr;</button>
				<button type="button" class="circle-nav-btn" data-carousel-next="#awards-track" aria-label="Sau">&rarr;</button>
			</div>
		</div>

		<div class="embla" id="awards-track">
			<div class="embla__container pt-track">
				<?php
				$aw_q = new WP_Query( array( 'post_type' => 'giai-thuong', 'posts_per_page' => 12 ) );
				if ( $aw_q->have_posts() ) :
					while ( $aw_q->have_posts() ) :
						$aw_q->the_post();
						?>
						<div class="aw-slide">
							<button type="button" class="ree-aw-card card-corner" data-aw-title="<?php echo esc_attr( get_the_title() ); ?>" data-aw-org="<?php echo esc_attr( get_the_excerpt() ); ?>">
								<div class="ree-aw-media">
									<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium' ); else : ?><strong class="text-navy"><?php the_title(); ?></strong><?php endif; ?>
								</div>
								<div class="ree-aw-body">
									<div class="ree-aw-meta"><span>Chứng nhận</span><span><?php echo esc_html( get_the_date( 'Y' ) ); ?></span></div>
									<h3><?php the_title(); ?></h3>
									<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								</div>
							</button>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					$awards = array(
						array( 'Chứng nhận', '2024', 'USGBC LEED Silver', 'Hội đồng Công trình Xanh Hoa Kỳ' ),
						array( 'Chứng nhận', '2024', 'VGBC LOTUS Gold', 'Hội đồng Công trình Xanh Việt Nam' ),
						array( 'Xếp hạng', '2026', 'Top 10 Nhà thầu M&E', 'Vietnam Report' ),
						array( 'Xếp hạng', '2025', 'VNR500 Doanh nghiệp lớn', 'Vietnam Report & VietNamNet' ),
					);
					foreach ( $awards as $aw ) :
						?>
						<div class="aw-slide">
							<button type="button" class="ree-aw-card card-corner" data-aw-title="<?php echo esc_attr( $aw[2] ); ?>" data-aw-org="<?php echo esc_attr( $aw[3] ); ?>">
								<div class="ree-aw-media"><strong class="text-navy"><?php echo esc_html( $aw[2] ); ?></strong></div>
								<div class="ree-aw-body">
									<div class="ree-aw-meta"><span><?php echo esc_html( $aw[0] ); ?></span><span><?php echo esc_html( $aw[1] ); ?></span></div>
									<h3><?php echo esc_html( $aw[2] ); ?></h3>
									<p><?php echo esc_html( $aw[3] ); ?></p>
								</div>
							</button>
						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</div>
</section>

<!-- 9. SUSTAINABILITY / ESG (#sustainability) -->
<section id="sustainability" class="sec-split-mask sec-pad">
	<div class="split-mask-img"></div>
	<div class="ree-wrap split-left-copy">
		<span class="ruler text-navy"><?php echo esc_html( reeme_opt( 'reeme_esg_eyebrow', 'ESG' ) ); ?></span>
		<h2 class="h-sec text-navy" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_esg_title', 'Phát triển bền vững cùng mỗi công trình' ) ); ?></h2>
		<p class="text-muted"><?php echo esc_html( reeme_opt( 'reeme_esg_desc', 'Cam kết giảm phát thải carbon, tối ưu năng lượng và đảm bảo an toàn lao động chuẩn quốc tế.' ) ); ?></p>
		<a href="<?php echo esc_url( home_url( '/phat-trien-ben-vung/' ) ); ?>" class="link-underline text-navy">Xem chi tiết &rarr;</a>

		<div class="esg-grid-2x2">
			<?php foreach ( $esg_pillars as $pil ) : ?>
				<div class="esg-item">
					<h3><?php echo esc_html( $pil[0] ); ?></h3>
					<p><?php echo esc_html( $pil[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 10. NEWSROOM (#news) -->
<section id="news" class="sec-news sec-pad">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy">NEWSROOM</span>
				<h2 class="h-sec text-navy" style="margin-top:0.5rem;">Tin tức nổi bật</h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>" class="link-underline text-navy">Xem tất cả &rarr;</a>
		</div>

		<?php
		$news_q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
		$posts_arr = $news_q->posts;
		?>
		<div class="news-grid">
			<?php if ( ! empty( $posts_arr[0] ) ) : $p0 = $posts_arr[0]; ?>
				<article class="news-card news-card--lg group card-corner">
					<a href="<?php echo esc_url( get_permalink( $p0 ) ); ?>" style="display:block;height:100%;">
						<?php if ( has_post_thumbnail( $p0 ) ) : ?>
							<div class="card-media-zoom" style="position:absolute;inset:0;"><?php echo get_the_post_thumbnail( $p0, 'large' ); ?></div>
						<?php endif; ?>
						<div class="ree-nw-shade"></div>
						<div class="news-card__body">
							<span class="news-cat-pill">Tin nổi bật</span>
							<h3 style="margin:0 0 0.5rem;font-size:1.35rem;"><?php echo esc_html( get_the_title( $p0 ) ); ?></h3>
							<span style="font-size:0.8rem;opacity:0.8;">Đọc tiếp &rarr;</span>
						</div>
					</a>
				</article>
			<?php else : ?>
				<div class="news-card news-card--lg card-corner" style="padding:2rem;">Thêm bài viết trong WP Admin để hiển thị tin nổi bật.</div>
			<?php endif; ?>

			<div class="news-col-right">
				<?php for ( $i = 1; $i <= 2; $i++ ) : ?>
					<?php if ( ! empty( $posts_arr[ $i ] ) ) : $pi = $posts_arr[ $i ]; ?>
						<article class="news-card news-card--sm group card-corner">
							<a href="<?php echo esc_url( get_permalink( $pi ) ); ?>" style="display:block;height:100%;">
								<?php if ( has_post_thumbnail( $pi ) ) : ?>
									<div class="card-media-zoom" style="position:absolute;inset:0;"><?php echo get_the_post_thumbnail( $pi, 'medium_large' ); ?></div>
								<?php endif; ?>
								<div class="ree-nw-shade"></div>
								<div class="news-card__body">
									<span class="news-cat-pill">Tin tức</span>
									<h3 style="margin:0;font-size:1.1rem;"><?php echo esc_html( get_the_title( $pi ) ); ?></h3>
								</div>
							</a>
						</article>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>

<!-- 11. ECOSYSTEM (#group) -->
<section id="group" class="sec-pad bg-surface">
	<div class="ree-wrap">
		<div class="sec-head">
			<div>
				<span class="ruler text-navy">HỆ SINH THÁI</span>
				<h2 class="h-sec text-navy" data-eco-title style="margin-top:0.5rem;">Nhóm công ty R.E.E</h2>
			</div>
			<div style="display:flex;gap:0.75rem;">
				<button type="button" class="circle-nav-btn" data-eco-dir="-1" aria-label="Slide trước">&larr;</button>
				<button type="button" class="circle-nav-btn" data-eco-dir="1" aria-label="Slide sau">&rarr;</button>
			</div>
		</div>

		<div class="ree-eco-rail2" data-eco-rail>
			<div class="ree-eco-slide">
				<div class="ree-eco-grid">
					<?php for ( $m = 1; $m <= 10; $m++ ) : ?>
						<div class="ree-eco-card card-corner">
							<div class="ree-eco-media">Thành viên #<?php echo esc_html( $m ); ?></div>
							<div class="ree-eco-body">
								<span class="ree-eco-short">Thành viên <?php echo esc_html( $m ); ?></span>
								<span class="ree-eco-long">Hệ sinh thái Doanh nghiệp</span>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
			<div class="ree-eco-slide">
				<div class="ree-eco-grid">
					<?php for ( $s = 1; $s <= 6; $s++ ) : ?>
						<div class="ree-eco-card card-corner">
							<div class="ree-eco-media">Đối tác #<?php echo esc_html( $s ); ?></div>
							<div class="ree-eco-body">
								<span class="ree-eco-short">Đơn vị / Đối tác <?php echo esc_html( $s ); ?></span>
								<span class="ree-eco-long">Đối tác chiến lược</span>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>

		<div class="ree-eco-dots">
			<button type="button" class="is-on" data-eco-dot="0" aria-label="Page 1"></button>
			<button type="button" data-eco-dot="1" aria-label="Page 2"></button>
		</div>
	</div>
</section>

<!-- 12. PRE-FOOTER CTA (#careers) -->
<section id="careers" class="sec-split-mask sec-pad">
	<div class="split-mask-img"></div>
	<div class="ree-wrap split-left-copy">
		<span class="ruler text-navy"><?php echo esc_html( reeme_opt( 'reeme_cta_eyebrow', 'SẴN SÀNG KHỞI ĐỘNG DỰ ÁN' ) ); ?></span>
		<h2 class="h-sec text-navy" style="margin-top:0.5rem;"><?php echo esc_html( reeme_opt( 'reeme_cta_title', 'Bạn đang có một dự án cần giải pháp cơ điện lạnh?' ) ); ?></h2>
		<p class="text-muted"><?php echo esc_html( reeme_opt( 'reeme_cta_desc', 'Liên hệ ngay với đội ngũ kỹ sư R.E.E M&E để nhận tư vấn kỹ thuật và hồ sơ dự thầu.' ) ); ?></p>
		<div style="display:flex;flex-wrap:wrap;gap:1rem;margin-top:1.75rem;">
			<button type="button" class="btn-primary-ember sheen" data-open-contact><?php echo esc_html( reeme_opt( 'reeme_cta_btn', 'Gửi yêu cầu tư vấn' ) ); ?></button>
			<a href="<?php echo esc_url( $tel_href ); ?>" class="btn-outline-line"><?php echo esc_html( $hotline ); ?></a>
		</div>

		<div class="prefooter-tiles">
			<?php foreach ( $cta_tiles as $tile ) : ?>
				<div class="prefooter-tile">
					<strong class="display"><?php echo esc_html( $tile[0] ); ?></strong>
					<span><?php echo esc_html( $tile[1] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
