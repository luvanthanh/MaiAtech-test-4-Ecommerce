<?php
/**
 * Plugin Name: Van Thanh Shop Enhancements
 * Description: Nordic Chair backorders and a responsive WooCommerce storefront layout.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vtshop_enqueue_storefront_styles() {
	if ( ! function_exists( 'is_shop' ) || ( ! is_shop() && ! is_product_taxonomy() && ! is_product() ) ) {
		return;
	}

	wp_enqueue_style(
		'vtshop-storefront',
		plugin_dir_url( __FILE__ ) . 'storefront.css',
		array(),
		'1.1.0'
	);
}
add_action( 'wp_enqueue_scripts', 'vtshop_enqueue_storefront_styles', 20 );

function vtshop_filter_product_archive( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ( ! is_shop() && ! is_product_taxonomy() ) || function_exists( 'forme_living_get_shop_product_query' ) ) {
		return;
	}

	$taxonomies = array(
		'vt_category' => 'product_cat',
		'vt_brand'    => 'pa_brand',
		'vt_color'    => 'pa_color',
		'vt_size'     => 'pa_size',
	);
	$tax_query  = (array) $query->get( 'tax_query' );

	foreach ( $taxonomies as $param => $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) || empty( $_GET[ $param ] ) ) {
			continue;
		}

		$selected = array_map( 'sanitize_title', (array) wp_unslash( $_GET[ $param ] ) );
		$selected = array_filter(
			$selected,
			static function ( $slug ) use ( $taxonomy ) {
				return term_exists( $slug, $taxonomy );
			}
		);
		if ( $selected ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $selected,
			);
		}
	}

	if ( $tax_query ) {
		$query->set( 'tax_query', $tax_query );
	}

	$min_price = isset( $_GET['vt_min_price'] ) && is_scalar( $_GET['vt_min_price'] ) ? wc_format_decimal( wp_unslash( $_GET['vt_min_price'] ) ) : '';
	$max_price = isset( $_GET['vt_max_price'] ) && is_scalar( $_GET['vt_max_price'] ) ? wc_format_decimal( wp_unslash( $_GET['vt_max_price'] ) ) : '';
	if ( '' !== $min_price || '' !== $max_price ) {
		$price_clause = array( 'key' => '_price', 'type' => 'DECIMAL(10,2)' );
		if ( '' !== $min_price && '' !== $max_price ) {
			$price_clause['value']   = array( $min_price, $max_price );
			$price_clause['compare'] = 'BETWEEN';
		} elseif ( '' !== $min_price ) {
			$price_clause['value']   = $min_price;
			$price_clause['compare'] = '>=';
		} else {
			$price_clause['value']   = $max_price;
			$price_clause['compare'] = '<=';
		}
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = $price_clause;
		$query->set( 'meta_query', $meta_query );
	}

	$meta_query = (array) $query->get( 'meta_query' );
	if ( ! empty( $_GET['vt_in_stock'] ) ) {
		$meta_query[] = array( 'key' => '_stock_status', 'value' => 'instock' );
	}
	if ( $meta_query ) {
		$query->set( 'meta_query', $meta_query );
	}

	if ( ! empty( $_GET['vt_on_sale'] ) ) {
		$sale_ids = wc_get_product_ids_on_sale();
		$query->set( 'post__in', $sale_ids ? $sale_ids : array( 0 ) );
	}
}
add_action( 'pre_get_posts', 'vtshop_filter_product_archive', 20 );

function vtshop_render_product_filters() {
	if ( function_exists( 'forme_living_get_shop_product_query' ) ) {
		return;
	}

	$groups = array(
		'vt_category' => array( 'Danh mục', 'product_cat' ),
		'vt_brand'    => array( 'Thương hiệu', 'pa_brand' ),
		'vt_color'    => array( 'Màu sắc', 'pa_color' ),
		'vt_size'     => array( 'Kích cỡ', 'pa_size' ),
	);
	$action = get_post_type_archive_link( 'product' );
	if ( ! $action && function_exists( 'wc_get_page_permalink' ) ) {
		$action = wc_get_page_permalink( 'shop' );
	}
	echo '<details class="vtshop-filter-panel"><summary>Lọc sản phẩm</summary><form method="get" action="' . esc_url( $action ) . '"><div class="vtshop-filter-groups">';

	foreach ( $groups as $param => $group ) {
		if ( ! taxonomy_exists( $group[1] ) ) {
			continue;
		}
		$terms = get_terms( array( 'taxonomy' => $group[1], 'hide_empty' => true ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			continue;
		}
		$selected = isset( $_GET[ $param ] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_GET[ $param ] ) ) : array();
		echo '<fieldset><legend>' . esc_html( $group[0] ) . '</legend>';
		foreach ( $terms as $term ) {
			echo '<label><input type="checkbox" name="' . esc_attr( $param ) . '[]" value="' . esc_attr( $term->slug ) . '" ' . checked( in_array( $term->slug, $selected, true ), true, false ) . '> <span>' . esc_html( $term->name ) . '</span></label>';
		}
		echo '</fieldset>';
	}

	$min_price = isset( $_GET['vt_min_price'] ) && is_scalar( $_GET['vt_min_price'] ) ? wc_format_decimal( wp_unslash( $_GET['vt_min_price'] ) ) : '';
	$max_price = isset( $_GET['vt_max_price'] ) && is_scalar( $_GET['vt_max_price'] ) ? wc_format_decimal( wp_unslash( $_GET['vt_max_price'] ) ) : '';
	echo '<fieldset><legend>Khoảng giá</legend><label>Từ <input type="number" min="0" step="1" name="vt_min_price" value="' . esc_attr( $min_price ) . '"></label><label>Đến <input type="number" min="0" step="1" name="vt_max_price" value="' . esc_attr( $max_price ) . '"></label></fieldset>';
	echo '<fieldset><legend>Tình trạng</legend><label><input type="checkbox" name="vt_in_stock" value="1" ' . checked( ! empty( $_GET['vt_in_stock'] ), true, false ) . '> <span>Còn hàng</span></label><label><input type="checkbox" name="vt_on_sale" value="1" ' . checked( ! empty( $_GET['vt_on_sale'] ), true, false ) . '> <span>Đang khuyến mại</span></label></fieldset>';
	echo '</div><div class="vtshop-filter-actions"><button type="submit">Áp dụng</button><a href="' . esc_url( $action ) . '">Xóa bộ lọc</a></div></form></details>';
}
add_action( 'woocommerce_before_shop_loop', 'vtshop_render_product_filters', 5 );

function vtshop_is_nordic_chair( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return false;
	}

	if ( $product->is_type( 'variation' ) ) {
		$product = wc_get_product( $product->get_parent_id() );
	}

	return $product instanceof WC_Product
		&& (
			'nordic-wooden-chair' === $product->get_slug()
			|| 'C-0001' === $product->get_sku()
		);
}

function vtshop_allow_nordic_chair_backorders( $allowed, $product_id, $product ) {
	return vtshop_is_nordic_chair( $product ) ? true : $allowed;
}
add_filter( 'woocommerce_product_backorders_allowed', 'vtshop_allow_nordic_chair_backorders', 10, 3 );

function vtshop_mark_nordic_chair_in_stock( $in_stock, $product ) {
	return vtshop_is_nordic_chair( $product ) ? true : $in_stock;
}
add_filter( 'woocommerce_product_is_in_stock', 'vtshop_mark_nordic_chair_in_stock', 10, 2 );

function vtshop_nordic_chair_availability_text( $availability, $product ) {
	return vtshop_is_nordic_chair( $product ) ? 'Có thể đặt trước' : $availability;
}
add_filter( 'woocommerce_get_availability_text', 'vtshop_nordic_chair_availability_text', 10, 2 );

function vtshop_nordic_chair_availability_class( $class, $product ) {
	return vtshop_is_nordic_chair( $product ) ? 'available-on-backorder' : $class;
}
add_filter( 'woocommerce_get_availability_class', 'vtshop_nordic_chair_availability_class', 10, 2 );

function vtshop_validate_registration_fields( $errors, $username, $password, $email ) {
	if ( ! is_wp_error( $errors ) ) {
		return $errors;
	}

	if ( '' === trim( (string) $username ) ) {
		$errors->add( 'registration-error-missing-username', 'Vui lòng nhập tên đăng nhập.' );
	}

	if ( mb_strlen( (string) $password, 'UTF-8' ) < 6 ) {
		$errors->add( 'registration-error-password-too-short', 'Mật khẩu phải có ít nhất 6 ký tự.' );
	}

	return $errors;
}
add_filter( 'woocommerce_process_registration_errors', 'vtshop_validate_registration_fields', 10, 4 );

function vtshop_disable_registration_password_strength_meter() {
	if ( is_account_page() && ! is_user_logged_in() && 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) {
		wp_dequeue_script( 'wc-password-strength-meter' );
	}
}
add_action( 'wp_enqueue_scripts', 'vtshop_disable_registration_password_strength_meter', 100 );
