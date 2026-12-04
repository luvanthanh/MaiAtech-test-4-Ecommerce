<?php
get_header();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="hero">
	<div class="hero-copy">
		<p class="eyebrow"><?php esc_html_e( 'Furniture for living well', 'forme-living' ); ?></p>
		<h1><?php esc_html_e( 'Make your space feel like home.', 'forme-living' ); ?></h1>
		<p><?php esc_html_e( 'Thoughtful shapes, natural textures, and pieces made to stay with you.', 'forme-living' ); ?></p>
		<a class="button button-dark" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop the collection', 'forme-living' ); ?> <span aria-hidden="true">→</span></a>
	</div>
	<div class="hero-art" aria-label="<?php esc_attr_e( 'Warm, modern living room', 'forme-living' ); ?>">
		<div class="hero-art-sun"></div><div class="hero-art-wall"></div><div class="hero-art-chair"></div><div class="hero-art-table"></div>
		<span class="hero-art-caption"><?php esc_html_e( 'A softer place to land', 'forme-living' ); ?></span>
	</div>
</section>

<section class="section category-section">
	<div class="section-heading">
		<div><p class="eyebrow"><?php esc_html_e( 'Find your starting point', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Shop by category', 'forme-living' ); ?></h2></div>
		<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'View all', 'forme-living' ); ?> →</a>
	</div>
	<?php if ( shortcode_exists( 'product_categories' ) ) : ?>
		<div class="category-grid"><?php echo do_shortcode( '[product_categories number="6" columns="3" hide_empty="0"]' ); ?></div>
	<?php endif; ?>
</section>

<section class="promo-banner">
	<div><p class="eyebrow"><?php esc_html_e( 'The season, at home', 'forme-living' ); ?></p><h2><?php esc_html_e( 'A little more room to unwind.', 'forme-living' ); ?></h2><p><?php esc_html_e( 'Discover considered pieces for slower mornings and longer evenings.', 'forme-living' ); ?></p></div>
	<a class="button button-light" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Explore the collection', 'forme-living' ); ?> <span aria-hidden="true">→</span></a>
</section>

<?php if ( shortcode_exists( 'products' ) ) : ?>
	<section class="section product-section">
		<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'A few favorites', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Featured pieces', 'forme-living' ); ?></h2></div></div>
		<?php echo do_shortcode( '[products limit="4" columns="4" visibility="featured"]' ); ?>
	</section>
	<section class="section product-section section-tint">
		<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'Just arrived', 'forme-living' ); ?></p><h2><?php esc_html_e( 'New to the collection', 'forme-living' ); ?></h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop all', 'forme-living' ); ?> →</a></div>
		<?php echo do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC"]' ); ?>
	</section>
	<section class="section product-section">
		<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'Loved at home', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Best sellers', 'forme-living' ); ?></h2></div></div>
		<?php echo do_shortcode( '[best_selling_products limit="4" columns="4"]' ); ?>
	</section>
<?php endif; ?>

<section class="section journal-section">
	<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'Notes for living', 'forme-living' ); ?></p><h2><?php esc_html_e( 'From the journal', 'forme-living' ); ?></h2></div><a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Read the journal', 'forme-living' ); ?> →</a></div>
	<div class="journal-grid">
		<?php
		$journal = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post_status' => 'publish' ) );
		if ( $journal->have_posts() ) :
			while ( $journal->have_posts() ) :
				$journal->the_post();
				?>
				<article class="journal-card">
					<a class="journal-image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span class="image-placeholder" aria-hidden="true"></span>'; } ?></a>
					<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
		else :
			?>
			<p class="empty-note"><?php esc_html_e( 'Publish journal posts to feature them here.', 'forme-living' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
