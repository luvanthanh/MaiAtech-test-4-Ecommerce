<?php
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );
?>
<header class="shop-heading">
	<p class="eyebrow"><?php esc_html_e( 'The Forme collection', 'forme-living' ); ?></p>
	<h1><?php woocommerce_page_title(); ?></h1>
	<?php do_action( 'woocommerce_archive_description' ); ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'forme-living' ); ?>">
		<form method="get" action="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'product' ) ); ?>">
			<h2><?php esc_html_e( 'Filter products', 'forme-living' ); ?></h2>
			<?php
			$filter_groups = array(
				'f_category' => array( 'Category', 'product_cat' ),
				'f_brand'    => array( 'Brand', 'pa_brand' ),
				'f_color'    => array( 'Color', 'pa_color' ),
				'f_size'     => array( 'Size', 'pa_size' ),
			);
			foreach ( $filter_groups as $param => $group ) :
				$terms = forme_living_get_filter_terms( $group[1] );
				if ( is_wp_error( $terms ) || ! $terms ) {
					continue;
				}
				$selected = isset( $_GET[ $param ] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_GET[ $param ] ) ) : array();
				?>
				<fieldset class="filter-group">
					<legend><?php echo esc_html( $group[0] ); ?></legend>
					<?php foreach ( $terms as $term ) : ?>
						<label class="filter-option">
							<input type="checkbox" name="<?php echo esc_attr( $param ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>>
							<span><?php echo esc_html( $term->name ); ?></span>
							<small><?php echo esc_html( $term->count ); ?></small>
						</label>
					<?php endforeach; ?>
				</fieldset>
			<?php endforeach; ?>
			<fieldset class="filter-group">
				<legend><?php esc_html_e( 'Price range', 'forme-living' ); ?></legend>
				<div class="price-fields">
					<label><span><?php esc_html_e( 'Min', 'forme-living' ); ?></span><input type="number" min="0" step="1" name="min_price" value="<?php echo isset( $_GET['min_price'] ) ? esc_attr( wc_format_decimal( wp_unslash( $_GET['min_price'] ) ) ) : ''; ?>"></label>
					<label><span><?php esc_html_e( 'Max', 'forme-living' ); ?></span><input type="number" min="0" step="1" name="max_price" value="<?php echo isset( $_GET['max_price'] ) ? esc_attr( wc_format_decimal( wp_unslash( $_GET['max_price'] ) ) ) : ''; ?>"></label>
				</div>
			</fieldset>
			<fieldset class="filter-group">
				<legend><?php esc_html_e( 'Availability', 'forme-living' ); ?></legend>
				<label class="filter-option"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); ?>><span><?php esc_html_e( 'In stock', 'forme-living' ); ?></span></label>
				<label class="filter-option"><input type="checkbox" name="on_sale" value="1" <?php checked( ! empty( $_GET['on_sale'] ) ); ?>><span><?php esc_html_e( 'On sale', 'forme-living' ); ?></span></label>
			</fieldset>
			<button class="button button-dark filter-submit" type="submit"><?php esc_html_e( 'Apply filters', 'forme-living' ); ?></button>
			<a class="clear-filters" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Clear all', 'forme-living' ); ?></a>
			<?php if ( isset( $_GET['s'] ) ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ); ?>"><?php endif; ?>
			<input type="hidden" name="post_type" value="product">
		</form>
	</aside>

	<div class="shop-results">
		<?php
		if ( woocommerce_product_loop() ) {
			do_action( 'woocommerce_before_shop_loop' );
			woocommerce_product_loop_start();
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			woocommerce_product_loop_end();
			do_action( 'woocommerce_after_shop_loop' );
		} else {
			do_action( 'woocommerce_no_products_found' );
		}
		?>
	</div>
</div>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
