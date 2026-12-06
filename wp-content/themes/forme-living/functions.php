<?php
/**
 * Forme Living theme setup.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function forme_living_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'forme-living' ),
			'footer'  => __( 'Footer menu', 'forme-living' ),
			'social'  => __( 'Social links', 'forme-living' ),
		)
	);
}
add_action( 'after_setup_theme', 'forme_living_setup' );

function forme_living_enqueue_styles() {
	wp_enqueue_style(
		'forme-living',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_script(
		'forme-living-store',
		get_template_directory_uri() . '/assets/store.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_localize_script(
		'forme-living-store',
		'formeLivingWishlist',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'forme_living_wishlist' ),
			'isLoggedIn' => is_user_logged_in(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'forme_living_enqueue_styles' );

function forme_living_wishlist_product_data( $product_ids ) {
	$items = array();

	$product_ids = array_filter( (array) $product_ids, 'is_scalar' );
	foreach ( array_unique( array_filter( array_map( 'absint', $product_ids ) ) ) as $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}

		$image_url = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
		if ( ! $image_url ) {
			$image_url = wc_placeholder_img_src();
		}

		$items[] = array(
			'id'    => (string) $product_id,
			'name'  => $product->get_name(),
			'url'   => get_permalink( $product_id ),
			'image' => $image_url,
		);
	}

	return $items;
}

function forme_living_verify_wishlist_ajax_request() {
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'message' => 'Vui lòng đăng nhập để truy cập danh sách yêu thích của tài khoản.' ), 401 );
	}

	if ( ! check_ajax_referer( 'forme_living_wishlist', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang.' ), 403 );
	}
}

function forme_living_ajax_get_wishlist() {
	forme_living_verify_wishlist_ajax_request();
	if ( ! function_exists( 'wc_get_product' ) ) {
		wp_send_json_error( array( 'message' => 'WooCommerce hiện không khả dụng.' ), 503 );
	}

	$product_ids = get_user_meta( get_current_user_id(), 'forme_living_wishlist_product_ids', true );
	$items       = forme_living_wishlist_product_data( is_array( $product_ids ) ? $product_ids : array() );
	wp_send_json_success( array( 'items' => $items ) );
}
add_action( 'wp_ajax_forme_living_get_wishlist', 'forme_living_ajax_get_wishlist' );

function forme_living_ajax_save_wishlist() {
	forme_living_verify_wishlist_ajax_request();
	if ( ! function_exists( 'wc_get_product' ) ) {
		wp_send_json_error( array( 'message' => 'WooCommerce hiện không khả dụng.' ), 503 );
	}

	$raw_product_ids = isset( $_POST['product_ids'] ) && is_string( $_POST['product_ids'] ) ? wp_unslash( $_POST['product_ids'] ) : '';
	$product_ids     = json_decode( $raw_product_ids, true );
	if ( ! is_array( $product_ids ) ) {
		wp_send_json_error( array( 'message' => 'Danh sách sản phẩm yêu thích không hợp lệ.' ), 400 );
	}

	$valid_product_ids = array();
	foreach ( array_slice( $product_ids, 0, 100 ) as $product_id ) {
		if ( ! is_scalar( $product_id ) ) {
			continue;
		}

		$product_id = absint( $product_id );
		$product    = $product_id ? wc_get_product( $product_id ) : false;
		if ( $product && $product->is_visible() ) {
			$valid_product_ids[] = $product_id;
		}
	}
	$valid_product_ids = array_values( array_unique( $valid_product_ids ) );

	if ( $valid_product_ids ) {
		update_user_meta( get_current_user_id(), 'forme_living_wishlist_product_ids', $valid_product_ids );
	} else {
		delete_user_meta( get_current_user_id(), 'forme_living_wishlist_product_ids' );
	}

	wp_send_json_success( array( 'items' => forme_living_wishlist_product_data( $valid_product_ids ) ) );
}
add_action( 'wp_ajax_forme_living_save_wishlist', 'forme_living_ajax_save_wishlist' );

function forme_living_product_actions() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	printf(
		'<div class="forme-product-actions"><button class="forme-wishlist-toggle" type="button" data-product-id="%1$s" data-product-name="%2$s" data-product-url="%3$s" data-product-image="%4$s" aria-pressed="false">♡ <span>%5$s</span></button><button class="forme-quick-view" type="button" data-product-url="%3$s">%6$s</button></div>',
		esc_attr( $product->get_id() ),
		esc_attr( $product->get_name() ),
		esc_url( get_permalink( $product->get_id() ) ),
		esc_url( wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) ? wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' ) : wc_placeholder_img_src() ),
		esc_html__( 'Yêu thích', 'forme-living' ),
		esc_html__( 'Xem nhanh', 'forme-living' )
	);
}
add_action( 'woocommerce_after_shop_loop_item', 'forme_living_product_actions', 20 );

function forme_living_single_product_actions() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$image_url = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
	if ( ! $image_url ) {
		$image_url = wc_placeholder_img_src();
	}

	printf(
		'<div class="forme-single-actions" data-product-price="%6$s" data-product-regular-price="%7$s" data-price-decimals="%8$s" data-price-decimal-separator="%9$s" data-price-thousand-separator="%10$s" data-price-symbol="%11$s" data-price-position="%12$s"><button class="forme-wishlist-toggle" type="button" data-product-id="%1$s" data-product-name="%2$s" data-product-url="%3$s" data-product-image="%4$s" aria-pressed="false">♡ <span>%5$s</span></button></div>',
		esc_attr( $product->get_id() ),
		esc_attr( $product->get_name() ),
		esc_url( get_permalink( $product->get_id() ) ),
		esc_url( $image_url ),
		esc_html__( 'Thêm vào yêu thích', 'forme-living' ),
		esc_attr( wc_get_price_to_display( $product ) ),
		esc_attr( wc_get_price_to_display( $product, array( 'price' => (float) $product->get_regular_price() ) ) ),
		esc_attr( wc_get_price_decimals() ),
		esc_attr( wc_get_price_decimal_separator() ),
		esc_attr( wc_get_price_thousand_separator() ),
		esc_attr( get_woocommerce_currency_symbol() ),
		esc_attr( get_option( 'woocommerce_currency_pos', 'left' ) )
	);
}
add_action( 'woocommerce_after_add_to_cart_button', 'forme_living_single_product_actions' );

function forme_living_product_service_info() {
	echo '<div class="forme-product-service"><p><strong>' . esc_html__( 'Thông tin giao hàng', 'forme-living' ) . '</strong><span>' . esc_html__( 'Phí và thời gian dự kiến được cập nhật theo địa chỉ ở bước thanh toán.', 'forme-living' ) . '</span></p><p><strong>' . esc_html__( 'Chính sách đổi trả', 'forme-living' ) . '</strong><span>' . esc_html__( 'Vui lòng liên hệ cửa hàng để xác nhận điều kiện áp dụng trước khi gửi sản phẩm.', 'forme-living' ) . '</span></p></div>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'forme_living_product_service_info' );

function forme_living_render_empty_cart_or_checkout( $content ) {
	if ( is_admin() || ! is_main_query() || ! in_the_loop() ) {
		return $content;
	}

	$shortcode = '';
	if ( is_cart() && ! has_shortcode( $content, 'woocommerce_cart' ) && ! has_block( 'woocommerce/cart', $content ) ) {
		$shortcode = '[woocommerce_cart]';
	} elseif ( is_checkout() && ! is_order_received_page() && ! has_shortcode( $content, 'woocommerce_checkout' ) && ! has_block( 'woocommerce/checkout', $content ) ) {
		$shortcode = '[woocommerce_checkout]';
	}

	if ( $shortcode && '' === trim( wp_strip_all_tags( strip_shortcodes( $content ) ) ) ) {
		return do_shortcode( $shortcode );
	}
	return $content;
}
add_filter( 'the_content', 'forme_living_render_empty_cart_or_checkout', 20 );

function forme_living_woocommerce_frontend_labels( $translated_text, $text, $domain ) {
	if ( 'woocommerce' === $domain && 'Ship to a different address?' === $text ) {
		return 'Giao hàng ở một địa chỉ khác?';
	}

	if ( 'woocommerce' === $domain && is_order_received_page() && 'Order details' === $text ) {
		return 'Đơn hàng của bạn';
	}

	return $translated_text;
}
add_filter( 'gettext_woocommerce', 'forme_living_woocommerce_frontend_labels', 20, 3 );

function forme_living_menu_fallback() {
	echo '<ul class="menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'forme-living' ) . '</a></li>';
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Cửa hàng', 'forme-living' ) . '</a></li>';
	}
	echo '</ul>';
}

function forme_living_filter_primary_menu_items( $items, $args ) {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $items;
	}

	return array_values(
		array_filter(
			$items,
			static function ( $item ) {
				$title = strtolower( $item->title );
				return false === strpos( $title, 'tạp chí' ) && false === strpos( $title, 'blog' );
			}
		)
	);
}
add_filter( 'wp_nav_menu_objects', 'forme_living_filter_primary_menu_items', 10, 2 );

function forme_living_primary_menu() {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'fallback_cb'    => 'forme_living_menu_fallback',
		)
	);

	$locations   = get_nav_menu_locations();
	$menu_items  = isset( $locations['primary'] ) ? wp_get_nav_menu_items( $locations['primary'] ) : array();
	$has_catalog = false;
	foreach ( (array) $menu_items as $menu_item ) {
		$title = strtolower( $menu_item->title );
		if ( 'product_cat' === $menu_item->object || false !== strpos( $title, 'danh mục' ) ) {
			$has_catalog = true;
		}
	}

	if ( ! $has_catalog ) {
		$categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'number'     => 6,
				'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
			)
		);
		if ( ! is_wp_error( $categories ) && $categories ) {
			$shop_url     = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
			echo '<ul class="forme-menu-extra">';
			echo '<li class="menu-item menu-item-has-children forme-catalog-menu"><a href="' . esc_url( $shop_url ) . '">' . esc_html__( 'Danh mục', 'forme-living' ) . '</a><ul class="sub-menu">';
			foreach ( $categories as $category ) {
				$category_url = get_term_link( $category );
				if ( ! is_wp_error( $category_url ) ) {
					echo '<li class="menu-item menu-item-object-product_cat"><a href="' . esc_url( $category_url ) . '">' . esc_html( $category->name ) . '</a></li>';
				}
			}
			echo '</ul></li>';
			echo '</ul>';
		}
	}
}

function forme_living_filter_products( $query ) {
	$is_shop_archive      = $query->is_post_type_archive( 'product' ) || $query->is_page( wc_get_page_id( 'shop' ) );
	$is_product_taxonomy = $query->is_tax( get_object_taxonomies( 'product' ) );
	if ( is_admin() || ! $query->is_main_query() || ( ! $is_shop_archive && ! $is_product_taxonomy ) ) {
		return;
	}

	$tax_filters = array(
		'f_category' => 'product_cat',
		'f_color'    => 'pa_color',
		'f_size'     => 'pa_size',
		'f_brand'    => 'pa_brand',
	);
	$tax_query   = (array) $query->get( 'tax_query' );

	foreach ( $tax_filters as $param => $taxonomy ) {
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

	if ( count( $tax_query ) > 1 ) {
		$query->set( 'tax_query', $tax_query );
	}

	$min_price = isset( $_GET['min_price'] ) ? wc_format_decimal( wp_unslash( $_GET['min_price'] ) ) : '';
	$max_price = isset( $_GET['max_price'] ) ? wc_format_decimal( wp_unslash( $_GET['max_price'] ) ) : '';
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

	if ( ! empty( $_GET['in_stock'] ) ) {
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$query->set( 'meta_query', $meta_query );
	}

	if ( ! empty( $_GET['on_sale'] ) ) {
		$sale_ids = wc_get_product_ids_on_sale();
		$query->set( 'post__in', $sale_ids ? $sale_ids : array( 0 ) );
	}
}
add_action( 'pre_get_posts', 'forme_living_filter_products', 20 );

function forme_living_remove_empty_price_filters( $wp ) {
	if ( is_admin() ) {
		return;
	}

	foreach ( array( 'min_price', 'max_price' ) as $param ) {
		if ( isset( $_GET[ $param ] ) && is_scalar( $_GET[ $param ] ) && '' === trim( (string) wp_unslash( $_GET[ $param ] ) ) ) {
			unset( $_GET[ $param ] );
		}
	}
}
add_action( 'parse_request', 'forme_living_remove_empty_price_filters', 1 );

function forme_living_get_filter_terms( $taxonomy ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return array();
	}
	return get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);
}

function forme_living_seed_attribute( $name, $slug, $values ) {
	$existing = wc_get_attribute_taxonomies();
	$attribute_id = 0;
	foreach ( $existing as $attribute ) {
		if ( $slug === $attribute->attribute_name ) {
			$attribute_id = (int) $attribute->attribute_id;
			break;
		}
	}
	if ( ! $attribute_id ) {
		$attribute_id = wc_create_attribute(
			array(
				'name'         => $name,
				'slug'         => $slug,
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			)
		);
		if ( is_wp_error( $attribute_id ) ) {
			return 0;
		}
	}

	$taxonomy = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy(
			$taxonomy,
			array( 'product' ),
			array(
				'hierarchical' => false,
				'label'        => $name,
				'query_var'    => true,
				'rewrite'      => false,
			)
		);
	}
	foreach ( $values as $value ) {
		if ( ! term_exists( $value, $taxonomy ) ) {
			$term = wp_insert_term( $value, $taxonomy, array( 'slug' => sanitize_title( $value ) ) );
			if ( is_wp_error( $term ) ) {
				return $term;
			}
		}
	}
	return (int) $attribute_id;
}

function forme_living_seed_catalog() {
	check_admin_referer( 'forme_living_seed_catalog' );
	if ( ! current_user_can( 'manage_woocommerce' ) || ! class_exists( 'WooCommerce' ) ) {
		wp_die( esc_html__( 'WooCommerce must be active and you must have store management access.', 'forme-living' ) );
	}

	if ( wc_get_products( array( 'limit' => 1, 'return' => 'ids' ) ) ) {
		wp_safe_redirect( add_query_arg( 'forme_catalog', 'exists', admin_url( 'themes.php' ) ) );
		exit;
	}

	$category_names = array( 'Chairs', 'Tables', 'Sofas', 'Beds', 'Lighting', 'Decoration' );
	$category_ids   = array();
	foreach ( $category_names as $category_name ) {
		$term = term_exists( $category_name, 'product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term( $category_name, 'product_cat' );
		}
		if ( is_wp_error( $term ) ) {
			wp_die( esc_html( $term->get_error_message() ) );
		}
		$category_ids[ $category_name ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	}

	$colors = array( 'Black', 'White', 'Brown' );
	$sizes  = array( 'Small', 'Medium', 'Large' );
	$color_id = forme_living_seed_attribute( 'Color', 'color', $colors );
	$size_id  = forme_living_seed_attribute( 'Size', 'size', $sizes );
	$brand_id = forme_living_seed_attribute( 'Brand', 'brand', array( 'Forme Living' ) );
	foreach ( array( $color_id, $size_id, $brand_id ) as $attribute_id ) {
		if ( is_wp_error( $attribute_id ) ) {
			wp_die( esc_html( $attribute_id->get_error_message() ) );
		}
		if ( ! $attribute_id ) {
			wp_die( esc_html__( 'A required product attribute could not be created.', 'forme-living' ) );
		}
	}
	$brand_taxonomy = wc_attribute_taxonomy_name( 'brand' );

	$products = array(
		array( 'Oak Dining Chair', 'Chairs', 189, 0 ),
		array( 'Sculpted Side Table', 'Tables', 249, 0 ),
		array( 'Linen Lounge Sofa', 'Sofas', 1299, 0 ),
		array( 'Platform Bed', 'Beds', 899, 0 ),
		array( 'Arc Floor Lamp', 'Lighting', 329, 0 ),
		array( 'Ceramic Table Lamp', 'Lighting', 159, 0 ),
		array( 'Woven Storage Basket', 'Decoration', 79, 0 ),
		array( 'Round Coffee Table', 'Tables', 399, 0 ),
		array( 'Minimal Wall Mirror', 'Decoration', 219, 0 ),
		array( 'Modular Bookshelf', 'Decoration', 549, 0 ),
		array( 'Everyday Dining Chair', 'Chairs', 229, 0 ),
		array( 'Modern Lounge Chair', 'Chairs', 449, 0 ),
		array( 'Extendable Dining Table', 'Tables', 899, 0 ),
		array( 'Cloud Two Seat Sofa', 'Sofas', 1499, 0 ),
		array( 'Upholstered King Bed', 'Beds', 1199, 0 ),
		array( 'Pendant Light', 'Lighting', 289, 0 ),
		array( 'Wooden Bedside Table', 'Tables', 329, 0 ),
		array( 'Accent Cushion Set', 'Decoration', 99, 0 ),
		array( 'Compact Writing Desk', 'Tables', 599, 499 ),
		array( 'Relaxed Armchair', 'Chairs', 699, 599 ),
	);

	foreach ( $products as $index => $product_data ) {
		list( $name, $category, $price, $sale_price ) = $product_data;
		$is_variable = $index >= 10 && $index < 18;
		if ( ! $is_variable ) {
			$product = new WC_Product_Simple();
			$product->set_regular_price( (string) $price );
			if ( $sale_price ) {
				$product->set_sale_price( (string) $sale_price );
			}
		} else {
			$product = new WC_Product_Variable();
			$product->set_attributes(
				array(
					forme_living_make_attribute( $color_id, 'pa_color', $colors ),
					forme_living_make_attribute( $size_id, 'pa_size', $sizes ),
				)
			);
		}

		$product->set_name( $name );
		$product->set_status( 'publish' );
		$product->set_sku( 'FORME-' . str_pad( (string) ( $index + 1 ), 3, '0', STR_PAD_LEFT ) );
		$product->set_description( sprintf( '%s from Forme Living. Thoughtfully made for everyday comfort, lasting quality, and a calmer home.', $name ) );
		$product->set_short_description( 'Timeless form, considered materials, and everyday comfort.' );
		$product->set_category_ids( isset( $category_ids[ $category ] ) ? array( $category_ids[ $category ] ) : array() );
		$product->set_manage_stock( ! $is_variable );
		if ( ! $is_variable ) {
			$product->set_stock_quantity( 12 );
		}
		$product->set_stock_status( 'instock' );
		$product->set_reviews_allowed( true );
		$product->set_featured( $index < 4 );
		$product->save();
		wp_set_object_terms( $product->get_id(), 'Forme Living', $brand_taxonomy, false );

		if ( $is_variable ) {
			foreach ( $colors as $color ) {
				foreach ( $sizes as $size ) {
					$variation = new WC_Product_Variation();
					$variation->set_parent_id( $product->get_id() );
					$variation->set_attributes(
						array(
							'pa_color' => sanitize_title( $color ),
							'pa_size'  => sanitize_title( $size ),
						)
					);
					$variation->set_regular_price( (string) ( $price + ( 'Large' === $size ? 30 : 0 ) ) );
					$variation->set_sku( $product->get_sku() . '-' . strtoupper( sanitize_title( $color ) ) . '-' . strtoupper( substr( sanitize_title( $size ), 0, 1 ) ) );
					$variation->set_manage_stock( true );
					$variation->set_stock_quantity( 4 );
					$variation->set_stock_status( 'instock' );
					$variation->save();
				}
			}
			WC_Product_Variable::sync( $product->get_id() );
		}
	}

	forme_living_seed_journal();
	wp_safe_redirect( add_query_arg( 'forme_catalog', 'created', admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_forme_living_seed_catalog', 'forme_living_seed_catalog' );

function forme_living_seed_journal() {
	if ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1 ) ) ) {
		return;
	}

	$categories = array();
	foreach ( array( 'Interiors', 'Materials', 'Living' ) as $name ) {
		$term = term_exists( $name, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'category' );
		}
		if ( is_wp_error( $term ) ) {
			wp_die( esc_html( $term->get_error_message() ) );
		}
		$categories[] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
	}

	$articles = array(
		array( 'A Sofa That Fits the Way You Live', 'Interiors', 'Start with how the room is used, then choose a sofa with a scale and fabric that work for everyday life.' ),
		array( 'The Quiet Beauty of Natural Wood', 'Materials', 'Visible grain and warm tones bring depth to a room. A little regular care helps wood furniture age gracefully.' ),
		array( 'Making a Small Living Room Feel Open', 'Interiors', 'Clear walkways, flexible tables, and a thoughtful focal point can make a compact living room feel more generous.' ),
		array( 'Layering Light for a Softer Evening', 'Living', 'Combine ambient, task, and accent lighting so a room can shift easily from focused work to a relaxed evening.' ),
		array( 'A Simple Guide to Caring for Upholstery', 'Materials', 'Regular vacuuming and prompt attention to spills help upholstery stay comfortable and look its best over time.' ),
		array( 'Create a Reading Corner of Your Own', 'Living', 'A comfortable chair, a warm lamp, and a small surface are all you need to make a welcoming place to pause.' ),
	);

	$category_ids = array_combine( array( 'Interiors', 'Materials', 'Living' ), $categories );
	foreach ( $articles as $article ) {
		$category_id = $category_ids[ $article[1] ];
		$post_id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $article[0],
				'post_excerpt'  => $article[2],
				'post_content'  => '<p>' . esc_html( $article[2] ) . '</p><p>' . esc_html__( 'Thoughtful choices make a home feel personal. Begin with what you need, choose pieces that work well together, and leave room for the details that make the space yours.', 'forme-living' ) . '</p>',
				'post_author'   => get_current_user_id(),
				'post_category' => array( $category_id ),
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			wp_die( esc_html( $post_id->get_error_message() ) );
		}
	}
}

function forme_living_catalog_notice() {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$status = isset( $_GET['forme_catalog'] ) ? sanitize_key( wp_unslash( $_GET['forme_catalog'] ) ) : '';
	if ( 'created' === $status || 'exists' === $status ) {
		$message = 'created' === $status
			? __( 'The sample furniture catalog was created.', 'forme-living' )
			: __( 'Products already exist. Existing catalog data was left unchanged.', 'forme-living' );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $message ) . '</p></div>';
	}
	if ( ! wc_get_products( array( 'limit' => 1, 'return' => 'ids' ) ) ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=forme_living_seed_catalog' ), 'forme_living_seed_catalog' );
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Create the 6-category, 20-product furniture dataset for the test. This only runs when the catalog is empty.', 'forme-living' ) . ' <a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Create sample catalog', 'forme-living' ) . '</a></p></div>';
	}
}
add_action( 'admin_notices', 'forme_living_catalog_notice' );

function forme_living_make_attribute( $id, $taxonomy, $options ) {
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( $id );
	$attribute->set_name( $taxonomy );
	$term_ids = array();
	foreach ( $options as $option ) {
		$term = get_term_by( 'name', $option, $taxonomy );
		if ( $term ) {
			$term_ids[] = (int) $term->term_id;
		}
	}
	$attribute->set_options( $term_ids );
	$attribute->set_visible( true );
	$attribute->set_variation( true );
	return $attribute;
}
