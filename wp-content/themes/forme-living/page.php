<?php
get_header();
?>
<section class="section content-section woocommerce-content-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<header class="section-heading page-heading">
			<div><p class="eyebrow"><?php esc_html_e( 'VanThanh Home · Dịch vụ khách hàng', 'forme-living' ); ?></p><h1 class="page-title"><?php the_title(); ?></h1></div>
		</header>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</section>
<?php
get_footer();
