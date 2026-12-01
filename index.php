<?php
/**
 * Fallback / News Archive Template (/tin-tuc/)
 *
 * @package reeme
 */

get_header();
?>

<section class="page-hero bg-navy text-white">
	<div class="ree-container">
		<span class="eyebrow">NEWSROOM</span>
		<h1 class="h-sec"><?php echo is_archive() ? get_the_archive_title() : 'TIN TỨC &amp; SỰ KIỆN'; ?></h1>
	</div>
</section>

<section class="sec-pad">
	<div class="ree-container">
		<div class="projects-grid">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					?>
					<article class="project-card">
						<a href="<?php the_permalink(); ?>" class="project-card__link">
							<div class="project-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large' ); ?>
								<?php else : ?>
									<div class="project-card__placeholder">R.E.E M&amp;E</div>
								<?php endif; ?>
							</div>
							<div class="project-card__body">
								<span class="news-card__date"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span>
								<h3><?php the_title(); ?></h3>
							</div>
						</a>
					</article>
					<?php
				endwhile;
			else :
				echo '<p>Chưa có bài viết nào.</p>';
			endif;
			?>
		</div>

		<div class="pagination-wrap">
			<?php the_posts_pagination(); ?>
		</div>
	</div>
</section>

<?php
get_footer();
