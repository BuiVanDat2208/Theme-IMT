<?php
/**
 * Footer template (Dynamic Brand, Offices, Contacts & Social via Customizer)
 *
 * @package reeme
 */

$brand_short = reeme_opt( 'reeme_brand_short', 'R.E.E M&E' );
$tagline     = reeme_opt( 'reeme_brand_tagline', 'Nhà thầu cơ điện lạnh công trình hàng đầu Việt Nam' );
$hotline     = reeme_opt( 'reeme_hotline', '1900 3339' );
$tel_href    = 'tel:' . preg_replace( '/\s+/', '', $hotline );
$email       = reeme_opt( 'reeme_email', 'ree@reeme.com.vn' );
$tax_id      = reeme_opt( 'reeme_tax_id', 'MST: 0302660700' );
$off1_title  = reeme_opt( 'reeme_office_1_title', 'Trụ sở chính — TP. Hồ Chí Minh' );
$off1_addr   = reeme_opt( 'reeme_office_1_addr', 'Tầng 2, Etown 5, 364 Cộng Hòa, P.13, Q. Tân Bình, TP.HCM' );
$off2_title  = reeme_opt( 'reeme_office_2_title', 'Văn phòng Hà Nội' );
$off2_addr   = reeme_opt( 'reeme_office_2_addr', 'Tầng 17, Tòa nhà ICON 4, 243A Đê La Thành, Q. Đống Đa, Hà Nội' );
?>
</main>

<footer id="contact" class="site-footer">
	<div class="ree-wrap">
		<div class="footer-left">
			<span class="ruler" style="color:rgba(255,255,255,0.65);">Liên hệ</span>
			<h2 class="h-sec" style="margin-top:0.5rem;">Mạng lưới văn phòng</h2>

			<div class="footer-offices">
				<div>
					<h3 style="margin:0 0 0.4rem;font-size:1rem;"><?php echo esc_html( $off1_title ); ?></h3>
					<p style="margin:0.2rem 0;opacity:0.85;"><?php echo esc_html( $off1_addr ); ?></p>
					<p style="margin:0.2rem 0;opacity:0.85;">Hotline: <a href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $hotline ); ?></a> · <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
				</div>
				<div>
					<h3 style="margin:0 0 0.4rem;font-size:1rem;"><?php echo esc_html( $off2_title ); ?></h3>
					<p style="margin:0.2rem 0;opacity:0.85;"><?php echo esc_html( $off2_addr ); ?></p>
					<p style="margin:0.2rem 0;opacity:0.85;">Hotline: <a href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $hotline ); ?></a> · <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
				</div>
			</div>

			<span class="ruler text-red">Điều hướng</span>
			<div class="footer-nav-grid">
				<a href="<?php echo esc_url( home_url( '/ve-chung-toi/' ) ); ?>">Về chúng tôi</a>
				<a href="<?php echo esc_url( home_url( '/dich-vu/' ) ); ?>">Dịch vụ</a>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>">Công trình</a>
				<a href="<?php echo esc_url( home_url( '/phat-trien-ben-vung/' ) ); ?>">Phát triển bền vững</a>
				<a href="<?php echo esc_url( home_url( '/tin-tuc/' ) ); ?>">Tin tức</a>
				<a href="<?php echo esc_url( home_url( '/tuyen-dung/' ) ); ?>">Tuyển dụng</a>
				<a href="<?php echo esc_url( home_url( '/ho-so-nang-luc/' ) ); ?>">Hồ sơ năng lực</a>
			</div>

			<div style="display:flex;flex-wrap:wrap;gap:1rem;">
				<a href="<?php echo esc_url( $tel_href ); ?>" class="btn-red"><?php echo esc_html( $hotline ); ?></a>
				<button type="button" class="btn-outline-white" data-open-contact>Gửi yêu cầu</button>
			</div>
		</div>

		<div class="footer-bottom">
			<div>
				<strong><?php echo esc_html( $brand_short ); ?></strong> — <?php echo esc_html( $tagline ); ?> · © <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( $brand_short ); ?>
			</div>
			<div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
				<span><?php echo esc_html( $tax_id ); ?></span>
				<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				<div class="footer-social-row">
					<a href="<?php echo esc_url( reeme_opt( 'reeme_social_tiktok', '#' ) ); ?>" class="social-box" aria-label="TikTok">TT</a>
					<a href="<?php echo esc_url( reeme_opt( 'reeme_social_fb', '#' ) ); ?>" class="social-box" aria-label="Facebook">FB</a>
					<a href="<?php echo esc_url( reeme_opt( 'reeme_social_linkedin', '#' ) ); ?>" class="social-box" aria-label="LinkedIn">IN</a>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" class="social-box" aria-label="Email">@</a>
				</div>
			</div>
		</div>
	</div>
</footer>

<div class="fab">
	<button type="button" id="toTop" aria-label="Lên đầu trang" hidden>&uarr;</button>
	<button type="button" class="btn-qc-fab sheen" data-open-contact aria-label="Liên hệ nhanh">Liên hệ</button>
</div>

<div id="fp-lightbox" class="modal-overlay" hidden>
	<div class="modal-dialog modal-dialog--sm">
		<button type="button" class="modal-close" data-close-lightbox aria-label="Đóng">&times;</button>
		<div id="lightbox-content"></div>
		<div id="lightbox-nav" style="display:flex;gap:0.75rem;margin-top:1.25rem;" hidden>
			<button type="button" id="lb-prev" class="circle-nav-btn">&larr;</button>
			<button type="button" id="lb-next" class="circle-nav-btn">&rarr;</button>
		</div>
	</div>
</div>

<?php get_template_part( 'template-parts/modal-contact' ); ?>

<?php wp_footer(); ?>
</body>
</html>
