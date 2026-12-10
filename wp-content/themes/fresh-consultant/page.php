<?php
/**
 * Static page template.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main fc-page">
	<div class="fc-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'fc-page__article' ); ?>>
				<h1 class="fc-page__title"><?php the_title(); ?></h1>
				<div class="fc-page__content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
