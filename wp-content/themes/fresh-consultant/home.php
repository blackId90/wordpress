<?php
/**
 * Blog posts index.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main fc-blog">
	<div class="fc-container">
		<header class="fc-page-head">
			<h1 class="fc-page-head__title"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></h1>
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
			<p class="fc-empty"><?php esc_html_e( 'Belum ada artikel.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
