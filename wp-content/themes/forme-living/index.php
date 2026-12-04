<?php
get_header();
?>
<section class="section content-section">
	<?php if ( have_posts() ) : ?>
		<div class="journal-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="journal-card">
					<a class="journal-image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span class="image-placeholder" aria-hidden="true"></span>'; } ?></a>
					<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found yet.', 'forme-living' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
