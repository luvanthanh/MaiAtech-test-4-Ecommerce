<?php
get_header();
$search_term = get_search_query();
?>
<section class="section search-page">
	<header class="section-heading">
		<div><p class="eyebrow"><?php esc_html_e( 'Find your next favorite', 'forme-living' ); ?></p><h1><?php printf( esc_html__( 'Search results for “%s”', 'forme-living' ), esc_html( $search_term ) ); ?></h1></div>
	</header>
	<?php
	$product_results = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			's'              => $search_term,
		)
	);
	?>
	<section class="search-results-section">
		<h2><?php esc_html_e( 'Products', 'forme-living' ); ?> <span>(<?php echo esc_html( $product_results->found_posts ); ?>)</span></h2>
		<?php if ( $product_results->have_posts() ) : ?>
			<?php
			wc_set_loop_prop( 'columns', 3 );
			woocommerce_product_loop_start();
			while ( $product_results->have_posts() ) :
				$product_results->the_post();
				wc_get_template_part( 'content', 'product' );
			endwhile;
			woocommerce_product_loop_end();
			wp_reset_postdata();
			wc_reset_loop();
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'No matching products found.', 'forme-living' ); ?></p>
		<?php endif; ?>
	</section>

	<?php
	$post_results = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 6,
			's'              => $search_term,
		)
	);
	?>
	<section class="search-results-section">
		<h2><?php esc_html_e( 'Journal articles', 'forme-living' ); ?> <span>(<?php echo esc_html( $post_results->found_posts ); ?>)</span></h2>
		<?php if ( $post_results->have_posts() ) : ?>
			<div class="journal-grid">
				<?php
				while ( $post_results->have_posts() ) :
					$post_results->the_post();
					?>
					<article class="journal-card">
						<a class="journal-image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span class="image-placeholder" aria-hidden="true"></span>'; } ?></a>
						<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No matching journal articles found.', 'forme-living' ); ?></p>
		<?php endif; ?>
	</section>
</section>
<?php
get_footer();
