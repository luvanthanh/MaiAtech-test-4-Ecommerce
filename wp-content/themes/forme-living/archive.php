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
		<div>
			<p class="eyebrow"><?php esc_html_e( 'VanThanh Home · Cảm hứng sống', 'forme-living' ); ?></p>
			<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php the_archive_description( '<div class="journal-archive-description">', '</div>' ); ?>
		</div>
	</header>
	<div class="journal-tools">
		<form class="journal-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="journal-archive-search"><?php esc_html_e( 'Tìm bài viết và sản phẩm', 'forme-living' ); ?></label>
			<input id="journal-archive-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Tìm cảm hứng...', 'forme-living' ); ?>">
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
					<p class="journal-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( get_the_author() ); ?></p>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Chưa có bài viết nào trong chủ đề này.', 'forme-living' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
