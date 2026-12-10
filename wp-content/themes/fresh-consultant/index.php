<?php
/**
 * Fallback template.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1 class="fc-entry-title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h1>
			</article>
			<?php
		endwhile;
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Tidak ada konten.', 'fresh-consultant' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
