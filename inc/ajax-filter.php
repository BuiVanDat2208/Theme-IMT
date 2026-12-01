<?php
/**
 * AJAX Filter cho trang Công trình (3 Dropdown: Loại hình, Tiến độ, Địa điểm)
 *
 * @package reeme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function reeme_ajax_filter_projects() {
	check_ajax_referer( 'reeme_ajax_nonce', 'nonce' );

	$loai_hinh = sanitize_text_field( $_POST['loai_hinh'] ?? '' );
	$tien_do   = sanitize_text_field( $_POST['tien_do'] ?? '' );
	$dia_diem  = sanitize_text_field( $_POST['dia_diem'] ?? '' );
	$paged     = max( 1, intval( $_POST['paged'] ?? 1 ) );

	$tax_query = array( 'relation' => 'AND' );

	if ( $loai_hinh ) {
		$tax_query[] = array(
			'taxonomy' => 'loai-hinh',
			'field'    => 'slug',
			'terms'    => $loai_hinh,
		);
	}
	if ( $tien_do ) {
		$tax_query[] = array(
			'taxonomy' => 'tien-do',
			'field'    => 'slug',
			'terms'    => $tien_do,
		);
	}
	if ( $dia_diem ) {
		$tax_query[] = array(
			'taxonomy' => 'dia-diem',
			'field'    => 'slug',
			'terms'    => $dia_diem,
		);
	}

	$args = array(
		'post_type'      => 'du-an',
		'posts_per_page' => 9,
		'paged'          => $paged,
		'post_status'    => 'publish',
	);

	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query;
	}

	$query = new WP_Query( $args );

	ob_start();
	if ( $query->have_posts() ) :
		while ( $query->have_posts() ) :
			$query->the_post();
			$terms_status   = wp_get_post_terms( get_the_ID(), 'tien-do', array( 'fields' => 'names' ) );
			$terms_location = wp_get_post_terms( get_the_ID(), 'dia-diem', array( 'fields' => 'names' ) );
			$status_label   = ! empty( $terms_status ) ? $terms_status[0] : '';
			$location_label = ! empty( $terms_location ) ? $terms_location[0] : '';
			?>
			<article class="project-card">
				<a href="<?php the_permalink(); ?>" class="project-card__link">
					<div class="project-card__media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<div class="project-card__placeholder">R.E.E M&amp;E</div>
						<?php endif; ?>
						<?php if ( $status_label ) : ?>
							<span class="project-badge"><?php echo esc_html( $status_label ); ?></span>
						<?php endif; ?>
					</div>
					<div class="project-card__body">
						<h3><?php the_title(); ?></h3>
						<?php if ( $location_label ) : ?>
							<p class="project-card__loc"><?php echo esc_html( $location_label ); ?></p>
						<?php endif; ?>
					</div>
				</a>
			</article>
			<?php
		endwhile;
		wp_reset_postdata();
	else :
		echo '<p class="no-results">Không tìm thấy công trình phù hợp với bộ lọc.</p>';
	endif;

	$html = ob_get_clean();

	wp_send_json_success( array(
		'html'      => $html,
		'max_pages' => $query->max_num_pages,
		'found'     => $query->found_posts,
	) );
}
add_action( 'wp_ajax_filter_projects', 'reeme_ajax_filter_projects' );
add_action( 'wp_ajax_nopriv_filter_projects', 'reeme_ajax_filter_projects' );
