<?php
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );
$filter_form_action = get_post_type_archive_link( 'product' );
$filter_action = $filter_form_action;
$filter_taxonomy = '';
$filter_term_slug = '';
if ( is_product_taxonomy() ) {
	$current_term = get_queried_object();
	if ( $current_term instanceof WP_Term ) {
		$current_term_url = get_term_link( $current_term );
		if ( ! is_wp_error( $current_term_url ) ) {
			$filter_action  = $current_term_url;
			$filter_taxonomy = $current_term->taxonomy;
			$filter_term_slug = $current_term->slug;
		}
	}
}
if ( ! $filter_action ) {
	$filter_action = wc_get_page_permalink( 'shop' );
}
if ( ! $filter_form_action ) {
	$filter_form_action = wc_get_page_permalink( 'shop' );
}
?>
<header class="shop-heading">
	<p class="eyebrow"><?php esc_html_e( 'The Forme collection', 'forme-living' ); ?></p>
	<h1><?php woocommerce_page_title(); ?></h1>
	<?php do_action( 'woocommerce_archive_description' ); ?>
</header>

<div class="shop-layout">
	<aside class="shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'forme-living' ); ?>">
		<form method="get" action="<?php echo esc_url( $filter_form_action ); ?>">
			<h2><?php esc_html_e( 'Filter products', 'forme-living' ); ?></h2>
			<?php
			$filter_groups = array(
				'f_category' => array( 'Category', 'product_cat' ),
			);
			$brand_taxonomy = forme_living_get_brand_filter_taxonomy();
			if ( $brand_taxonomy ) {
				$filter_groups['f_brand'] = array( 'Brand', $brand_taxonomy );
			}
			foreach ( $filter_groups as $param => $group ) :
				$terms = forme_living_get_filter_terms( $group[1] );
				if ( is_wp_error( $terms ) || ! $terms ) {
					continue;
				}
				$raw_selected = isset( $_GET[ $param ] ) ? ( is_array( $_GET[ $param ] ) ? wp_unslash( $_GET[ $param ] ) : array( wp_unslash( $_GET[ $param ] ) ) ) : array();
				$selected     = array_map( 'sanitize_title', array_filter( $raw_selected, 'is_scalar' ) );
				?>
				<details class="filter-group" <?php echo $selected ? 'open' : ''; ?>>
					<summary>
						<?php echo esc_html( $group[0] ); ?>
						<?php if ( $selected ) : ?><span class="filter-selected-count"><?php echo esc_html( count( $selected ) ); ?></span><?php endif; ?>
					</summary>
					<fieldset class="filter-options">
						<legend class="screen-reader-text"><?php echo esc_html( $group[0] ); ?></legend>
						<?php foreach ( $terms as $term ) : ?>
							<label class="filter-option">
								<input type="checkbox" name="<?php echo esc_attr( $param ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>>
								<span><?php echo esc_html( $term->name ); ?></span>
								<small><?php echo esc_html( $term->count ); ?></small>
							</label>
						<?php endforeach; ?>
					</fieldset>
				</details>
			<?php endforeach; ?>
			<?php foreach ( array( 'f_color' => array( 'Color', 'color' ), 'f_size' => array( 'Size', 'size' ) ) as $param => $group ) : ?>
				<?php
				$terms = forme_living_get_attribute_filter_terms( $group[1] );
				if ( ! $terms ) {
					continue;
				}
				$raw_selected = isset( $_GET[ $param ] ) ? ( is_array( $_GET[ $param ] ) ? wp_unslash( $_GET[ $param ] ) : array( wp_unslash( $_GET[ $param ] ) ) ) : array();
				$selected     = array_map( 'sanitize_title', array_filter( $raw_selected, 'is_scalar' ) );
				?>
				<details class="filter-group" <?php echo $selected ? 'open' : ''; ?>>
					<summary>
						<?php echo esc_html( $group[0] ); ?>
						<?php if ( $selected ) : ?><span class="filter-selected-count"><?php echo esc_html( count( $selected ) ); ?></span><?php endif; ?>
					</summary>
					<fieldset class="filter-options">
						<legend class="screen-reader-text"><?php echo esc_html( $group[0] ); ?></legend>
						<?php foreach ( $terms as $term ) : ?>
							<label class="filter-option">
								<input type="checkbox" name="<?php echo esc_attr( $param ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>>
								<span><?php echo esc_html( $term->name ); ?></span>
								<small><?php echo esc_html( $term->count ); ?></small>
							</label>
						<?php endforeach; ?>
					</fieldset>
				</details>
			<?php endforeach; ?>
			<?php
			$min_price = isset( $_GET['min_price'] ) && is_scalar( $_GET['min_price'] ) ? wc_format_decimal( wp_unslash( $_GET['min_price'] ) ) : '';
			$max_price = isset( $_GET['max_price'] ) && is_scalar( $_GET['max_price'] ) ? wc_format_decimal( wp_unslash( $_GET['max_price'] ) ) : '';
			?>
			<details class="filter-group" <?php echo '' !== $min_price || '' !== $max_price ? 'open' : ''; ?>>
				<summary>
					<?php esc_html_e( 'Price range', 'forme-living' ); ?>
					<?php if ( '' !== $min_price || '' !== $max_price ) : ?><span class="filter-selected-count">1</span><?php endif; ?>
				</summary>
				<div class="price-fields">
					<label><span><?php esc_html_e( 'Min', 'forme-living' ); ?></span><input type="number" min="0" step="1" name="min_price" value="<?php echo esc_attr( $min_price ); ?>"></label>
					<label><span><?php esc_html_e( 'Max', 'forme-living' ); ?></span><input type="number" min="0" step="1" name="max_price" value="<?php echo esc_attr( $max_price ); ?>"></label>
				</div>
			</details>
			<?php $availability_count = ( ! empty( $_GET['in_stock'] ) ? 1 : 0 ) + ( ! empty( $_GET['on_sale'] ) ? 1 : 0 ); ?>
			<details class="filter-group" <?php echo $availability_count ? 'open' : ''; ?>>
				<summary>
					<?php esc_html_e( 'Availability', 'forme-living' ); ?>
					<?php if ( $availability_count ) : ?><span class="filter-selected-count"><?php echo esc_html( $availability_count ); ?></span><?php endif; ?>
				</summary>
				<fieldset class="filter-options">
					<legend class="screen-reader-text"><?php esc_html_e( 'Availability', 'forme-living' ); ?></legend>
					<label class="filter-option"><input type="checkbox" name="in_stock" value="1" <?php checked( ! empty( $_GET['in_stock'] ) ); ?>><span><?php esc_html_e( 'In stock', 'forme-living' ); ?></span></label>
					<label class="filter-option"><input type="checkbox" name="on_sale" value="1" <?php checked( ! empty( $_GET['on_sale'] ) ); ?>><span><?php esc_html_e( 'On sale', 'forme-living' ); ?></span></label>
				</fieldset>
			</details>
			<button class="button button-dark filter-submit" type="submit"><?php esc_html_e( 'Apply filters', 'forme-living' ); ?></button>
			<a class="clear-filters" href="<?php echo esc_url( $filter_action ); ?>"><?php esc_html_e( 'Clear all', 'forme-living' ); ?></a>
			<input type="hidden" name="post_type" value="product">
			<?php if ( '' !== $filter_taxonomy && '' !== $filter_term_slug && ( 'product_cat' !== $filter_taxonomy || empty( $_GET['f_category'] ) ) ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $filter_taxonomy ); ?>" value="<?php echo esc_attr( $filter_term_slug ); ?>">
			<?php endif; ?>
			<?php if ( isset( $_GET['s'] ) ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ); ?>"><?php endif; ?>
		</form>
	</aside>

	<div class="shop-results">
		<?php
		$shop_query = forme_living_get_shop_product_query();
		if ( $shop_query->have_posts() ) {
			wc_set_loop_prop( 'current_page', max( 1, absint( $shop_query->get( 'paged' ) ) ) );
			wc_set_loop_prop( 'is_paginated', $shop_query->max_num_pages > 1 );
			wc_set_loop_prop( 'total', $shop_query->found_posts );
			wc_set_loop_prop( 'total_pages', $shop_query->max_num_pages );
			wc_set_loop_prop( 'per_page', $shop_query->get( 'posts_per_page' ) );
			do_action( 'woocommerce_before_shop_loop' );
			woocommerce_product_loop_start();
			while ( $shop_query->have_posts() ) {
				$shop_query->the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
			woocommerce_product_loop_end();
			do_action( 'woocommerce_after_shop_loop' );
			wp_reset_postdata();
		} else {
			do_action( 'woocommerce_no_products_found' );
		}
		wc_reset_loop();
		?>
	</div>
</div>
<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
