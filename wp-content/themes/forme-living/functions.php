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
	echo '<button class="button forme-buy-now" type="submit" name="forme_living_buy_now" value="1">' . esc_html__( 'Mua ngay', 'forme-living' ) . '</button>';
}
add_action( 'woocommerce_after_add_to_cart_button', 'forme_living_single_product_actions' );

function forme_living_buy_now_redirect( $url ) {
	if ( isset( $_REQUEST['forme_living_buy_now'] ) && '1' === sanitize_text_field( wp_unslash( $_REQUEST['forme_living_buy_now'] ) ) ) {
		return wc_get_checkout_url();
	}

	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'forme_living_buy_now_redirect' );

function forme_living_attribute_label( $label, $name, $product ) {
	$normalized = sanitize_title( $name );
	$normalized = preg_replace( '/^pa_/', '', $normalized );
	if ( in_array( $normalized, array( 'color', 'colors', 'colour', 'colours' ), true ) ) {
		return __( 'Color', 'forme-living' );
	}
	if ( in_array( $normalized, array( 'size', 'sizes', 'footers', 'length' ), true ) ) {
		return __( 'Size', 'forme-living' );
	}

	return $label;
}
add_filter( 'woocommerce_attribute_label', 'forme_living_attribute_label', 10, 3 );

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

function forme_living_newsletter_redirect( $status ) {
	$redirect = wp_get_referer();
	wp_safe_redirect( add_query_arg( 'newsletter', $status, $redirect ? $redirect : home_url( '/' ) ) );
	exit;
}

function forme_living_newsletter_signup() {
	check_admin_referer( 'forme_living_newsletter_signup', 'forme_living_newsletter_nonce' );

	$honeypot = isset( $_POST['website'] ) && is_scalar( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
	$email    = isset( $_POST['email'] ) && is_scalar( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( '' !== $honeypot || ! is_email( $email ) ) {
		forme_living_newsletter_redirect( 'invalid' );
	}

	$subscribers = get_option( 'forme_living_newsletter_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();
	$email_key   = strtolower( $email );
	if ( isset( $subscribers[ $email_key ] ) ) {
		forme_living_newsletter_redirect( 'exists' );
	}

	$subscribers[ $email_key ] = current_time( 'mysql' );
	update_option( 'forme_living_newsletter_subscribers', $subscribers, false );
	forme_living_newsletter_redirect( 'success' );
}
add_action( 'admin_post_nopriv_forme_living_newsletter_signup', 'forme_living_newsletter_signup' );
add_action( 'admin_post_forme_living_newsletter_signup', 'forme_living_newsletter_signup' );

function forme_living_remove_newsletter_subscriber() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage newsletter subscribers.', 'forme-living' ), '', array( 'response' => 403 ) );
	}

	$email = isset( $_POST['email'] ) && is_scalar( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	check_admin_referer( 'forme_living_remove_newsletter_subscriber_' . md5( strtolower( $email ) ) );
	$subscribers = get_option( 'forme_living_newsletter_subscribers', array() );
	if ( is_array( $subscribers ) ) {
		unset( $subscribers[ strtolower( $email ) ] );
		update_option( 'forme_living_newsletter_subscribers', $subscribers, false );
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=forme-living-newsletter&subscriber=removed' ) );
	exit;
}
add_action( 'admin_post_forme_living_remove_newsletter_subscriber', 'forme_living_remove_newsletter_subscriber' );

function forme_living_newsletter_admin_page() {
	add_options_page(
		__( 'Newsletter subscribers', 'forme-living' ),
		__( 'Newsletter', 'forme-living' ),
		'manage_options',
		'forme-living-newsletter',
		'forme_living_render_newsletter_admin_page'
	);
}
add_action( 'admin_menu', 'forme_living_newsletter_admin_page' );

function forme_living_render_newsletter_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$subscribers = get_option( 'forme_living_newsletter_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Newsletter subscribers', 'forme-living' ); ?></h1>
		<?php if ( isset( $_GET['subscriber'] ) && 'removed' === sanitize_key( wp_unslash( $_GET['subscriber'] ) ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Subscriber removed.', 'forme-living' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Addresses are stored on this WordPress site. Remove addresses here when a subscriber requests it.', 'forme-living' ); ?></p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Email', 'forme-living' ); ?></th><th><?php esc_html_e( 'Subscribed', 'forme-living' ); ?></th><th><?php esc_html_e( 'Actions', 'forme-living' ); ?></th></tr></thead>
			<tbody>
				<?php if ( $subscribers ) : ?>
					<?php foreach ( $subscribers as $email => $subscribed_at ) : ?>
						<tr>
							<td><?php echo esc_html( $email ); ?></td>
							<td><?php echo esc_html( $subscribed_at ); ?></td>
							<td>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<input type="hidden" name="action" value="forme_living_remove_newsletter_subscriber">
									<input type="hidden" name="email" value="<?php echo esc_attr( $email ); ?>">
									<?php wp_nonce_field( 'forme_living_remove_newsletter_subscriber_' . md5( strtolower( $email ) ) ); ?>
									<button class="button" type="submit"><?php esc_html_e( 'Remove', 'forme-living' ); ?></button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php else : ?>
					<tr><td colspan="3"><?php esc_html_e( 'No subscribers yet.', 'forme-living' ); ?></td></tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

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

function forme_living_attribute_filter_group( $attribute_name ) {
	$name = sanitize_title( $attribute_name );
	$name = preg_replace( '/^attribute_/', '', $name );
	$name = preg_replace( '/^pa_/', '', $name );

	if ( in_array( $name, array( 'color', 'colors', 'colour', 'colours' ), true ) ) {
		return 'color';
	}
	if ( in_array( $name, array( 'size', 'sizes', 'footers', 'length' ), true ) ) {
		return 'size';
	}

	return '';
}

function forme_living_get_attribute_filter_terms( $filter_group ) {
	static $cache = array();
	if ( isset( $cache[ $filter_group ] ) ) {
		return $cache[ $filter_group ];
	}

	$options  = array();
	$products = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => -1,
			'type'   => array( 'simple', 'variable' ),
		)
	);

	foreach ( $products as $product ) {
		$variation_ids = $product->is_type( 'variable' ) ? $product->get_children() : array();
		if ( $variation_ids ) {
			foreach ( array_map( 'wc_get_product', $variation_ids ) as $variation ) {
				if ( ! $variation instanceof WC_Product ) {
					continue;
				}
				foreach ( $variation->get_attributes() as $attribute_name => $value ) {
					forme_living_add_attribute_filter_option( $options, $filter_group, $attribute_name, $value, $product->get_id() );
				}
			}
			continue;
		}

		foreach ( $product->get_attributes() as $attribute ) {
			if ( ! $attribute instanceof WC_Product_Attribute || $filter_group !== forme_living_attribute_filter_group( $attribute->get_name() ) ) {
				continue;
			}
			$values = $attribute->get_options();
			if ( $attribute->is_taxonomy() ) {
				$values = array_map(
					static function ( $term_id ) use ( $attribute ) {
						$term = get_term( $term_id, $attribute->get_name() );
						return $term && ! is_wp_error( $term ) ? $term->name : '';
					},
					$values
				);
			}
			foreach ( $values as $value ) {
				forme_living_add_attribute_filter_option( $options, $filter_group, $attribute->get_name(), $value, $product->get_id() );
			}
		}
	}

	$terms = array();
	foreach ( $options as $slug => $option ) {
		$product_ids = array_values( array_unique( $option['product_ids'] ) );
		$terms[]     = (object) array(
			'slug'        => $slug,
			'name'        => $option['name'],
			'count'       => count( $product_ids ),
			'product_ids' => $product_ids,
		);
	}

	usort(
		$terms,
		static function ( $a, $b ) {
			return strcasecmp( $a->name, $b->name );
		}
	);

	$cache[ $filter_group ] = $terms;
	return $cache[ $filter_group ];
}

function forme_living_add_attribute_filter_option( &$options, $filter_group, $attribute_name, $value, $product_id ) {
	if ( $filter_group !== forme_living_attribute_filter_group( $attribute_name ) || ! is_scalar( $value ) || '' === (string) $value ) {
		return;
	}

	$label    = (string) $value;
	$taxonomy = sanitize_title( $attribute_name );
	if ( taxonomy_exists( $taxonomy ) ) {
		$term = get_term_by( 'slug', sanitize_title( $value ), $taxonomy );
		if ( $term && ! is_wp_error( $term ) ) {
			$label = $term->name;
		}
	}
	$slug = sanitize_title( $label );
	if ( '' === $slug ) {
		return;
	}

	if ( ! isset( $options[ $slug ] ) ) {
		$options[ $slug ] = array(
			'name'        => $label,
			'product_ids' => array(),
		);
	}
	$options[ $slug ]['product_ids'][] = absint( $product_id );
}

function forme_living_get_brand_filter_taxonomy() {
	foreach ( array( 'product_brand', 'pa_brand' ) as $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
				'number'     => 1,
			)
		);
		if ( ! is_wp_error( $terms ) && $terms ) {
			return $taxonomy;
		}
	}

	return '';
}

function forme_living_get_shop_product_query() {
	global $wp_query;

	$tax_query  = WC()->query->get_tax_query( (array) $wp_query->get( 'tax_query' ) );
	$meta_query = WC()->query->get_meta_query( (array) $wp_query->get( 'meta_query' ) );
	$orderby    = WC()->query->get_catalog_ordering_args();
	if ( is_product_taxonomy() ) {
		$current_term = get_queried_object();
		if ( $current_term instanceof WP_Term ) {
			$tax_query[] = array(
				'taxonomy' => $current_term->taxonomy,
				'field'    => 'term_id',
				'terms'    => array( $current_term->term_id ),
			);
		}
	}
	$per_page   = max( 1, absint( apply_filters( 'loop_shop_per_page', 16 ) ) );
	$query_args = array_merge(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'paged'               => max( 1, absint( get_query_var( 'paged' ) ) ),
			'ignore_sticky_posts' => true,
			'tax_query'           => $tax_query,
			'meta_query'          => $meta_query,
		),
		$orderby
	);

	if ( $wp_query->get( 's' ) ) {
		$query_args['s'] = sanitize_text_field( $wp_query->get( 's' ) );
	}

	$tax_filters = array( 'f_category' => 'product_cat' );
	$brand_taxonomy = forme_living_get_brand_filter_taxonomy();
	if ( $brand_taxonomy ) {
		$tax_filters['f_brand'] = $brand_taxonomy;
	}
	foreach ( $tax_filters as $param => $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) || empty( $_GET[ $param ] ) ) {
			continue;
		}
		$raw_selected = is_array( $_GET[ $param ] ) ? wp_unslash( $_GET[ $param ] ) : array( wp_unslash( $_GET[ $param ] ) );
		$selected     = array_map( 'sanitize_title', array_filter( $raw_selected, 'is_scalar' ) );
		$selected     = array_filter(
			$selected,
			static function ( $slug ) use ( $taxonomy ) {
				return term_exists( $slug, $taxonomy );
			}
		);
		if ( $selected ) {
			$query_args['tax_query'][] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $selected,
			);
		}
	}

	$attribute_product_ids = null;
	foreach ( array( 'f_color' => 'color', 'f_size' => 'size' ) as $param => $filter_group ) {
		if ( empty( $_GET[ $param ] ) ) {
			continue;
		}
		$raw_selected = is_array( $_GET[ $param ] ) ? wp_unslash( $_GET[ $param ] ) : array( wp_unslash( $_GET[ $param ] ) );
		$selected     = array_map( 'sanitize_title', array_filter( $raw_selected, 'is_scalar' ) );
		$group_ids    = array();
		foreach ( forme_living_get_attribute_filter_terms( $filter_group ) as $term ) {
			if ( in_array( $term->slug, $selected, true ) ) {
				$group_ids = array_merge( $group_ids, $term->product_ids );
			}
		}
		$group_ids = array_values( array_unique( array_map( 'absint', $group_ids ) ) );
		$attribute_product_ids = null === $attribute_product_ids
			? $group_ids
			: array_values( array_intersect( $attribute_product_ids, $group_ids ) );
	}
	if ( null !== $attribute_product_ids ) {
		$query_args['post__in'] = $attribute_product_ids ? $attribute_product_ids : array( 0 );
	}

	$min_price = isset( $_GET['min_price'] ) && is_scalar( $_GET['min_price'] ) ? wc_format_decimal( wp_unslash( $_GET['min_price'] ) ) : '';
	$max_price = isset( $_GET['max_price'] ) && is_scalar( $_GET['max_price'] ) ? wc_format_decimal( wp_unslash( $_GET['max_price'] ) ) : '';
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
		$query_args['meta_query'][] = $price_clause;
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$query_args['meta_query'][] = array(
			'key'     => '_stock_status',
			'value'   => array( 'instock', 'onbackorder' ),
			'compare' => 'IN',
		);
	}
	if ( ! empty( $_GET['on_sale'] ) ) {
		$sale_ids = array();
		foreach ( wc_get_product_ids_on_sale() as $sale_id ) {
			$sale_product = wc_get_product( $sale_id );
			if ( $sale_product ) {
				$sale_ids[] = $sale_product->is_type( 'variation' ) ? $sale_product->get_parent_id() : $sale_product->get_id();
			}
		}
		$sale_ids = array_values( array_unique( array_filter( array_map( 'absint', $sale_ids ) ) ) );
		if ( isset( $query_args['post__in'] ) ) {
			$sale_ids = array_values( array_intersect( $sale_ids, $query_args['post__in'] ) );
		}
		$query_args['post__in'] = $sale_ids;
		if ( ! $query_args['post__in'] ) {
			$query_args['post__in'] = array( 0 );
		}
	}

	return new WP_Query( $query_args );
}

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

function forme_living_get_seed_image_ids() {
	return get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'image',
			'numberposts'    => -1,
			'fields'         => 'ids',
		)
	);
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
	$image_ids = forme_living_get_seed_image_ids();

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
		if ( $image_ids ) {
			$product->set_image_id( absint( $image_ids[ $index % count( $image_ids ) ] ) );
		}
		$product->save();
		wp_set_object_terms( $product->get_id(), 'Forme Living', $brand_taxonomy, false );

		if ( $is_variable ) {
			$variation_index = 0;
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
					if ( $image_ids ) {
						$variation->set_image_id( absint( $image_ids[ ( $index + $variation_index ) % count( $image_ids ) ] ) );
					}
					$variation->save();
					++$variation_index;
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
	$image_ids    = forme_living_get_seed_image_ids();
	$article_index = 0;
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
		if ( $image_ids ) {
			set_post_thumbnail( $post_id, absint( $image_ids[ $article_index % count( $image_ids ) ] ) );
		}
		++$article_index;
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
