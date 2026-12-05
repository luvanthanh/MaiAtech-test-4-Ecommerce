<?php
get_header();
?>
<section class="section journal-page">
	<?php
	while ( have_posts() ) :
		the_post();
		$default_category_id = absint( get_option( 'default_category' ) );
		$categories          = array_values(
			array_filter(
				get_the_category(),
				static function ( $category ) use ( $default_category_id ) {
					return (int) $category->term_id !== $default_category_id;
				}
			)
		);
		$category_ids    = wp_list_pluck( $categories, 'term_id' );
		$journal_page_id = absint( get_option( 'page_for_posts' ) );
		?>
		<article <?php post_class( 'journal-article' ); ?>>
			<header class="journal-article-header">
				<?php if ( $categories ) : ?>
					<nav class="journal-article-categories" aria-label="<?php esc_attr_e( 'Chủ đề bài viết', 'forme-living' ); ?>">
						<?php foreach ( $categories as $category ) : ?>
							<a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<p class="journal-meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true"> · </span>
					<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
				</p>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="journal-article-image"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="journal-article-content">
				<?php the_content(); ?>
			</div>
		</article>

		<?php
		$related_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
		);
		if ( $category_ids ) {
			$related_args['category__in'] = $category_ids;
		}
		$related_posts = new WP_Query( $related_args );
		if ( $related_posts->have_posts() ) :
			?>
			<section class="journal-related">
				<div class="section-heading">
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Đọc tiếp', 'forme-living' ); ?></p>
						<h2><?php esc_html_e( 'Bài viết liên quan', 'forme-living' ); ?></h2>
					</div>
					<?php if ( $journal_page_id ) : ?>
						<a class="text-link" href="<?php echo esc_url( get_permalink( $journal_page_id ) ); ?>"><?php esc_html_e( 'Tất cả bài viết', 'forme-living' ); ?> →</a>
					<?php endif; ?>
				</div>
				<div class="journal-grid">
					<?php
					while ( $related_posts->have_posts() ) :
						$related_posts->the_post();
						?>
						<article class="journal-card">
							<a class="journal-image" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="image-placeholder" aria-hidden="true"></span>
								<?php endif; ?>
							</a>
							<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( get_the_author() ); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						</article>
					<?php endwhile; ?>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>
	<?php endwhile; ?>
</section>
<?php
get_footer();
