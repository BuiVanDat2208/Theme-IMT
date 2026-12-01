<?php
/**
 * Global Contact Modal (Two-column dialog with Office info + Form / CF7)
 *
 * @package reeme
 */
?>
<div id="contact-modal" class="modal-overlay" hidden>
	<div class="modal-dialog modal-dialog--lg" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
		<button type="button" class="modal-close" data-close-contact aria-label="Đóng">&times;</button>

		<div class="contact-modal-grid">
			<div class="contact-modal-info bg-navy">
				<span class="eyebrow">LIÊN HỆ TƯ VẤN</span>
				<h2 id="contact-modal-title">GỬI YÊU CẦU DỰ ÁN</h2>
				<p>Đội ngũ kỹ sư R.E.E M&amp;E sẽ phản hồi hồ sơ kỹ thuật &amp; báo giá trong 24 giờ làm việc.</p>
				<div class="contact-modal-offices">
					<p><strong>Hotline:</strong> <?php echo esc_html( reeme_opt( 'reeme_hotline', '1900 3339' ) ); ?></p>
					<p><strong>Email:</strong> <?php echo esc_html( reeme_opt( 'reeme_email', 'ree@reeme.com.vn' ) ); ?></p>
					<p><strong>VP 1:</strong> <?php echo esc_html( reeme_opt( 'reeme_office_1_addr', 'Tầng 2, Etown 5, 364 Cộng Hòa, Tân Bình, TP.HCM' ) ); ?></p>
					<p><strong>VP 2:</strong> <?php echo esc_html( reeme_opt( 'reeme_office_2_addr', 'Tầng 17, ICON 4, 243A Đê La Thành, Đống Đa, Hà Nội' ) ); ?></p>
				</div>
			</div>

			<div class="contact-modal-form">
				<?php
				// Nếu đã cài Contact Form 7 (Free), thay ID shortcode bên dưới để dùng upload file + reCAPTCHA
				if ( shortcode_exists( 'contact-form-7' ) ) {
					echo do_shortcode( '[contact-form-7 id="1" title="Liên hệ dự án"]' );
				} else {
					?>
					<form id="reeme-fallback-contact" class="ree-form">
						<div class="form-row">
							<label>Họ và tên *<input type="text" name="fullname" required></label>
							<label>Công ty / Đơn vị<input type="text" name="company"></label>
						</div>
						<div class="form-row">
							<label>Số điện thoại *<input type="tel" name="phone" required></label>
							<label>Email *<input type="email" name="email" required></label>
						</div>
						<label>Loại hình dự án
							<select name="project_type">
								<option value="hvac">Hệ thống Điều hòa không khí (HVAC)</option>
								<option value="mepf">Tổng thầu MEPF</option>
								<option value="industrial">Nhà máy / Công nghiệp</option>
								<option value="infrastructure">Hạ tầng / Sân bay / Data Center</option>
							</select>
						</label>
						<label>Nội dung yêu cầu *<textarea name="message" rows="3" required></textarea></label>
						<button type="submit" class="btn-red">GỬI YÊU CẦU</button>
						<p class="form-note">Cài plugin <strong>Contact Form 7</strong> (Miễn phí) để kích hoạt gửi mail, đính kèm 2 file &le;10MB và Google reCAPTCHA.</p>
					</form>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</div>
