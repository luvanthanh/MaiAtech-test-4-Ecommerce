<?php
get_header();
$journal_categories = get_categories(
	array(
		'hide_empty' => true,
		'number'     => 6,
		'exclude'    => array( absint( get_option( 'default_category' ) ) ),
	)
);
$journal_page_id = absint( get_option( 'page_for_posts' ) );
?>
<section class="section journal-page">
	<header class="section-heading">
		<div><p class="eyebrow"><?php esc_html_e( 'VanThanh Home · Cảm hứng sống', 'forme-living' ); ?></p><h1><?php esc_html_e( 'Tạp chí không gian sống', 'forme-living' ); ?></h1></div>
	</header>
	<div class="journal-tools">
		<form class="journal-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="journal-search"><?php esc_html_e( 'Tìm bài viết và sản phẩm', 'forme-living' ); ?></label>
			<input id="journal-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Tìm cảm hứng...', 'forme-living' ); ?>">
			<button type="submit"><?php esc_html_e( 'Tìm kiếm', 'forme-living' ); ?></button>
		</form>
		<?php if ( $journal_categories ) : ?>
			<nav class="journal-categories" aria-label="<?php esc_attr_e( 'Chủ đề bài viết', 'forme-living' ); ?>">
				<?php if ( $journal_page_id ) : ?>
					<a href="<?php echo esc_url( get_permalink( $journal_page_id ) ); ?>"><?php esc_html_e( 'Tất cả', 'forme-living' ); ?></a>
				<?php endif; ?>
				<?php foreach ( $journal_categories as $category ) : ?>
					<a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>

	<?php if ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article class="journal-featured">
			<a class="journal-featured-image" href="<?php the_permalink(); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php else : ?>
					<span class="image-placeholder" aria-hidden="true"></span>
				<?php endif; ?>
			</a>
			<div class="journal-featured-copy">
				<p class="eyebrow"><?php esc_html_e( 'Bài viết nổi bật', 'forme-living' ); ?></p>
				<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
				<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Đọc bài viết', 'forme-living' ); ?> →</a>
			</div>
		</article>

		<?php if ( have_posts() ) : ?>
			<section class="journal-latest">
				<div class="section-heading"><div><p class="eyebrow"><?php esc_html_e( 'Mới nhất', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Những câu chuyện gần đây', 'forme-living' ); ?></h2></div></div>
				<div class="journal-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article class="journal-card">
							<a class="journal-image" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span class="image-placeholder" aria-hidden="true"></span>
								<?php endif; ?>
							</a>
							<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
						</article>
					<?php endwhile; ?>
				</div>
			</section>
		<?php endif; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Chưa có bài viết nào. Hãy quay lại sau để khám phá thêm cảm hứng.', 'forme-living' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
