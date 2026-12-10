<?php
/**
 * Archive template.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main fc-blog">
	<div class="fc-container">
		<header class="fc-page-head">
			<?php the_archive_title( '<h1 class="fc-page-head__title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="fc-page-head__description">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="fc-post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/post-card', null, array( 'post_id' => get_the_ID() ) );
				endwhile;
				?>
			</div>

			<div class="fc-pagination">
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => esc_html__( 'Sebelumnya', 'fresh-consultant' ),
						'next_text' => esc_html__( 'Berikutnya', 'fresh-consultant' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<p class="fc-empty"><?php esc_html_e( 'Tidak ada konten pada arsip ini.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
