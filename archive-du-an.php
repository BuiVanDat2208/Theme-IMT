<?php
/**
 * Archive Công trình (/cong-trinh/) với Bộ lọc AJAX 3 Dropdown
 *
 * @package reeme
 */

get_header();

$loai_hinh_terms = get_terms( array( 'taxonomy' => 'loai-hinh', 'hide_empty' => false ) );
$tien_do_terms   = get_terms( array( 'taxonomy' => 'tien-do', 'hide_empty' => false ) );
$dia_diem_terms  = get_terms( array( 'taxonomy' => 'dia-diem', 'hide_empty' => false ) );
?>

<section class="page-hero bg-navy text-white">
	<div class="ree-container">
		<span class="eyebrow">KINH NGHIỆM THI CÔNG</span>
		<h1 class="h-sec">CÔNG TRÌNH TIÊU BIỂU</h1>
		<p>Hơn 1.500 dự án cơ điện lạnh hạ tầng, thương mại, công nghiệp và dân dụng trên toàn quốc.</p>
	</div>
</section>

<section id="danh-muc" class="sec-pad">
	<div class="ree-container">
		<div class="sec-head-row">
			<div>
				<span class="eyebrow text-blue">DANH MỤC DỰ ÁN</span>
				<h2 class="h-sec">CÔNG TRÌNH THEO LOẠI HÌNH</h2>
			</div>
		</div>

		<!-- 3-Dropdown AJAX Filter -->
		<form id="project-filter-form" class="filter-bar">
			<select name="loai_hinh" id="filter-loai-hinh" aria-label="Loại hình">
				<option value="">Tất cả loại hình</option>
				<?php foreach ( $loai_hinh_terms as $term ) : ?>
					<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
				<?php endforeach; ?>
			</select>

			<select name="tien_do" id="filter-tien-do" aria-label="Tiến độ">
				<option value="">Tất cả tiến độ</option>
				<?php foreach ( $tien_do_terms as $term ) : ?>
					<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
				<?php endforeach; ?>
			</select>

			<select name="dia_diem" id="filter-dia-diem" aria-label="Địa điểm">
				<option value="">Tất cả địa điểm</option>
				<?php foreach ( $dia_diem_terms as $term ) : ?>
					<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
				<?php endforeach; ?>
			</select>

			<button type="reset" id="filter-reset" class="btn-outline-navy">Đặt lại</button>
		</form>

		<div id="project-results-grid" class="projects-grid">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					$terms_status   = wp_get_post_terms( get_the_ID(), 'tien-do', array( 'fields' => 'names' ) );
					$terms_location = wp_get_post_terms( get_the_ID(), 'dia-diem', array( 'fields' => 'names' ) );
					?>
					<article class="project-card">
						<a href="<?php the_permalink(); ?>" class="project-card__link">
							<div class="project-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<div class="project-card__placeholder">R.E.E M&amp;E</div>
								<?php endif; ?>
								<?php if ( ! empty( $terms_status ) ) : ?>
									<span class="project-badge"><?php echo esc_html( $terms_status[0] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="project-card__body">
								<h3><?php the_title(); ?></h3>
								<?php if ( ! empty( $terms_location ) ) : ?>
									<p class="project-card__loc"><?php echo esc_html( $terms_location[0] ); ?></p>
								<?php endif; ?>
							</div>
						</a>
					</article>
					<?php
				endwhile;
			else :
				echo '<p>Chưa có công trình nào. Hãy thêm mới trong mục Công trình ở WP Admin.</p>';
			endif;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
