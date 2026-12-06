<?php
get_header();

$shop_url     = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$default_category_id = absint( get_option( 'default_product_cat' ) );
$category_shortcode  = '[product_categories number="6" columns="3" hide_empty="1"';
$category_shortcode .= $default_category_id ? ' exclude="' . $default_category_id . '"' : '';
$category_shortcode .= ']';
$hero_products = function_exists( 'wc_get_products' ) ? wc_get_products(
	array(
		'status'   => 'publish',
		'featured' => true,
		'limit'    => 1,
		'orderby'  => 'date',
		'order'    => 'DESC',
	)
) : array();

if ( empty( $hero_products ) && function_exists( 'wc_get_products' ) ) {
	$hero_products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 1,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);
}

$hero_product = ! empty( $hero_products ) ? $hero_products[0] : false;
$hero_url     = $hero_product ? get_permalink( $hero_product->get_id() ) : $shop_url;
$hero_image   = '';

if ( $hero_product && $hero_product->get_image_id() ) {
	$hero_image = wp_get_attachment_image(
		$hero_product->get_image_id(),
		'woocommerce_single',
		false,
		array(
			'class'         => 'home-hero-image',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
		)
	);
}
?>
<section class="home-hero">
	<div class="home-hero-copy">
		<p class="eyebrow"><?php esc_html_e( 'VanThanh Home · Nội thất cho cuộc sống', 'forme-living' ); ?></p>
		<h1><?php esc_html_e( 'Chạm vào sự an yên, ngay trong chính ngôi nhà bạn.', 'forme-living' ); ?></h1>
		<p class="home-hero-description"><?php esc_html_e( 'Những món đồ tinh giản, chất liệu gần gũi và thiết kế được chọn để đồng hành cùng nhịp sống mỗi ngày.', 'forme-living' ); ?></p>
		<div class="home-hero-actions">
			<a class="button button-dark" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Khám phá bộ sưu tập', 'forme-living' ); ?> <span aria-hidden="true">→</span></a>
			<a class="home-secondary-link" href="#san-pham-noi-bat"><?php esc_html_e( 'Xem sản phẩm nổi bật', 'forme-living' ); ?></a>
		</div>
		<div class="home-hero-note">
			<span class="home-note-mark" aria-hidden="true">✳</span>
			<span><?php esc_html_e( 'Tạo nên một không gian thật sự thuộc về bạn.', 'forme-living' ); ?></span>
		</div>
	</div>
	<div class="home-hero-visual">
		<div class="home-hero-image-wrap">
			<?php if ( $hero_image ) : ?>
				<a href="<?php echo esc_url( $hero_url ); ?>" aria-label="<?php echo esc_attr( $hero_product->get_name() ); ?>"><?php echo wp_kses_post( $hero_image ); ?></a>
			<?php else : ?>
				<div class="home-hero-art" aria-hidden="true"><span></span><i></i></div>
			<?php endif; ?>
			<span class="home-visual-stamp"><?php esc_html_e( 'Sống chậm · Sống đẹp', 'forme-living' ); ?></span>
		</div>
		<a class="home-featured-card" href="<?php echo esc_url( $hero_url ); ?>">
			<span class="home-featured-label"><?php esc_html_e( 'Gợi ý dành cho bạn', 'forme-living' ); ?></span>
			<strong><?php echo $hero_product ? esc_html( $hero_product->get_name() ) : esc_html__( 'Khám phá những thiết kế được yêu thích', 'forme-living' ); ?></strong>
			<span class="home-featured-bottom">
				<?php if ( $hero_product ) : ?>
					<span><?php echo wp_kses_post( $hero_product->get_price_html() ); ?></span>
				<?php else : ?>
					<span><?php esc_html_e( 'Khám phá cửa hàng', 'forme-living' ); ?></span>
				<?php endif; ?>
				<span aria-hidden="true">↗</span>
			</span>
		</a>
	</div>
</section>

<section class="home-benefits" aria-label="<?php esc_attr_e( 'Điểm khác biệt của cửa hàng', 'forme-living' ); ?>">
	<div><span aria-hidden="true">01</span><p><strong><?php esc_html_e( 'Thiết kế vượt thời gian', 'forme-living' ); ?></strong><?php esc_html_e( 'Dễ kết hợp với nhiều không gian sống.', 'forme-living' ); ?></p></div>
	<div><span aria-hidden="true">02</span><p><strong><?php esc_html_e( 'Chọn lọc đầy cảm hứng', 'forme-living' ); ?></strong><?php esc_html_e( 'Từng món đồ đều có lý do để hiện diện.', 'forme-living' ); ?></p></div>
	<div><span aria-hidden="true">03</span><p><strong><?php esc_html_e( 'Mua sắm thật dễ dàng', 'forme-living' ); ?></strong><?php esc_html_e( 'Tìm món đồ phù hợp chỉ với vài bước.', 'forme-living' ); ?></p></div>
</section>

<section class="section category-section">
	<div class="section-heading">
		<div><p class="eyebrow"><?php esc_html_e( 'Bắt đầu từ điều bạn cần', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Khám phá theo danh mục', 'forme-living' ); ?></h2></div>
		<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Xem tất cả', 'forme-living' ); ?> →</a>
	</div>
	<?php if ( shortcode_exists( 'product_categories' ) ) : ?>
		<div class="category-grid"><?php echo do_shortcode( $category_shortcode ); ?></div>
	<?php endif; ?>
</section>

<?php if ( shortcode_exists( 'products' ) ) : ?>
	<section class="section product-section">
		<div class="section-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Được chọn lọc cho bạn', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Sản phẩm nổi bật', 'forme-living' ); ?></h2></div>
			<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Khám phá tất cả', 'forme-living' ); ?> →</a>
		</div>
		<?php echo do_shortcode( '[products limit="4" columns="4" visibility="featured"]' ); ?>
	</section>

	<section class="section product-section" id="san-pham-noi-bat">
		<div class="section-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Giá tốt cho không gian của bạn', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Ưu đãi nổi bật', 'forme-living' ); ?></h2></div>
			<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Đến cửa hàng', 'forme-living' ); ?> →</a>
		</div>
		<?php echo do_shortcode( '[products limit="4" columns="4" on_sale="true"]' ); ?>
	</section>

	<section class="home-editorial">
		<div class="home-editorial-art" aria-hidden="true"><span></span><i></i></div>
		<div class="home-editorial-copy">
			<p class="eyebrow"><?php esc_html_e( 'Một góc nhỏ, một cảm xúc mới', 'forme-living' ); ?></p>
			<h2><?php esc_html_e( 'Một ngôi nhà đẹp là nơi bạn được là chính mình.', 'forme-living' ); ?></h2>
			<p><?php esc_html_e( 'Từ chiếc ghế đọc sách đến chiếc bàn bên ô cửa, hãy chọn những món đồ khiến mỗi ngày ở nhà trở nên đáng mong chờ.', 'forme-living' ); ?></p>
			<a class="button button-light" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Tìm cảm hứng cho căn nhà', 'forme-living' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</section>

	<section class="section product-section section-tint">
		<div class="section-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Vừa có mặt tại cửa hàng', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Sản phẩm mới', 'forme-living' ); ?></h2></div>
			<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Xem thêm', 'forme-living' ); ?> →</a>
		</div>
		<?php echo do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC"]' ); ?>
	</section>

	<section class="section product-section section-tint">
		<div class="section-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Được khách hàng lựa chọn', 'forme-living' ); ?></p><h2><?php esc_html_e( 'Sản phẩm bán chạy', 'forme-living' ); ?></h2></div>
			<a class="text-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Xem cửa hàng', 'forme-living' ); ?> →</a>
		</div>
		<?php echo do_shortcode( '[best_selling_products limit="4" columns="4"]' ); ?>
	</section>
<?php endif; ?>

<?php
$journal_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
if ( $journal_posts->have_posts() ) :
	?>
	<section class="section journal-section" id="home-journal">
		<div class="section-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Ý tưởng cho tổ ấm', 'forme-living' ); ?></p><h2 class="journal-section-title"><?php esc_html_e( "Tạp chí không gian trong nhà", 'forme-living' ); ?></h2></div>
			<?php $journal_page_id = absint( get_option( 'page_for_posts' ) ); ?>
			<a class="text-link" href="<?php echo esc_url( $journal_page_id ? get_permalink( $journal_page_id ) : get_permalink( $journal_posts->posts[0] ) ); ?>"><?php esc_html_e( 'Xem tất cả bài viết', 'forme-living' ); ?> →</a>
		</div>
		<div class="journal-grid">
			<?php
			while ( $journal_posts->have_posts() ) :
				$journal_posts->the_post();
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
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;
?>
<?php
get_footer();
