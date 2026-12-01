<?php
/**
 * Single Công trình (/cong-trinh/slug/)
 *
 * @package reeme
 */

get_header();

while ( have_posts() ) :
	the_post();
	$client    = get_post_meta( get_the_ID(), '_reeme_client', true );
	$scale     = get_post_meta( get_the_ID(), '_reeme_scale', true );
	$year      = get_post_meta( get_the_ID(), '_reeme_year', true );
	$loai_hinh = wp_get_post_terms( get_the_ID(), 'loai-hinh', array( 'fields' => 'names' ) );
	$dia_diem  = wp_get_post_terms( get_the_ID(), 'dia-diem', array( 'fields' => 'names' ) );
	?>

	<section class="page-hero bg-navy text-white">
		<div class="ree-container">
			<nav class="breadcrumbs" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> /
				<a href="<?php echo esc_url( get_post_type_archive_link( 'du-an' ) ); ?>">Công trình</a> /
				<span><?php the_title(); ?></span>
			</nav>
			<h1 class="h-sec"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="sec-pad">
		<div class="ree-container single-project-grid">
			<div class="single-project-meta">
				<h2>THÔNG TIN DỰ ÁN</h2>
				<dl class="meta-table">
					<dt>Loại hình</dt>
					<dd><?php echo ! empty( $loai_hinh ) ? esc_html( implode( ', ', $loai_hinh ) ) : '—'; ?></dd>

					<dt>Chủ đầu tư / Khách hàng</dt>
					<dd><?php echo $client ? esc_html( $client ) : '—'; ?></dd>

					<dt>Địa điểm</dt>
					<dd><?php echo ! empty( $dia_diem ) ? esc_html( implode( ', ', $dia_diem ) ) : '—'; ?></dd>

					<dt>Năm thực hiện</dt>
					<dd><?php echo $year ? esc_html( $year ) : '—'; ?></dd>

					<dt>Quy mô / Hạng mục</dt>
					<dd><?php echo $scale ? esc_html( $scale ) : '—'; ?></dd>
				</dl>
			</div>

			<div class="single-project-content">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-project-cover"><?php the_post_thumbnail( 'full' ); ?></div>
				<?php endif; ?>
				<h2>QUY MÔ &amp; MÔ TẢ DỰ ÁN</h2>
				<div class="entry-content"><?php the_content(); ?></div>
			</div>
		</div>
	</section>

<?php
endwhile;

get_footer();
