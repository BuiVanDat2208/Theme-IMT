<?php
/**
 * Template Name: Hồ sơ năng lực Viewer (Fullscreen)
 *
 * @package reeme
 */

get_header();
?>

<section class="profile-viewer-sec bg-navy text-white">
	<div class="ree-container">
		<div class="viewer-toolbar">
			<div>
				<span class="eyebrow">HỒ SƠ NĂNG LỰC R.E.E M&amp;E</span>
				<span id="viewer-page-indicator">Trang 01 / 03</span>
			</div>
			<div class="viewer-actions">
				<button type="button" id="viewer-prev" class="circle-btn">&larr;</button>
				<button type="button" id="viewer-next" class="circle-btn">&rarr;</button>
				<button type="button" id="viewer-zoom-out" class="btn-outline-white">-</button>
				<button type="button" id="viewer-zoom-in" class="btn-outline-white">+</button>
				<a href="#" download class="btn-red">Tải PDF</a>
			</div>
		</div>

		<div class="viewer-stage" id="viewer-stage">
			<div class="viewer-page is-active">Trang 01 — Giới thiệu R.E.E M&amp;E (Chèn ảnh trang PDF hoặc tích hợp PDF.js miễn phí)</div>
			<div class="viewer-page">Trang 02 — Năng lực thi công &amp; Hệ thống MEPF</div>
			<div class="viewer-page">Trang 03 — Danh sách dự án tiêu biểu</div>
		</div>
	</div>
</section>

<?php
get_footer();
