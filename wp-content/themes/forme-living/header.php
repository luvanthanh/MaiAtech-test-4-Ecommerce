<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-shell">
	<header class="site-header">
		<div class="header-inner">
			<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Trang chủ', 'forme-living' ); ?>">
				<span class="brand-mark">F</span>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
				<span><?php esc_html_e( 'Danh mục', 'forme-living' ); ?></span>
			</button>
			<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Điều hướng chính', 'forme-living' ); ?>">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'forme_living_menu_fallback' ) ); ?>
			</nav>
			<div class="header-actions">
				<form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="header-product-search"><?php esc_html_e( 'Tìm kiếm sản phẩm và bài viết', 'forme-living' ); ?></label>
					<input id="header-product-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Tìm kiếm', 'forme-living' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
					<button type="submit" aria-label="<?php esc_attr_e( 'Tìm kiếm', 'forme-living' ); ?>">⌕</button>
				</form>
				<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<a class="header-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Tài khoản', 'forme-living' ); ?></a>
					<button class="header-link wishlist-open" type="button" aria-controls="wishlist-drawer"><?php esc_html_e( 'Yêu thích', 'forme-living' ); ?> <span class="wishlist-count">0</span></button>
					<a class="header-link cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<?php esc_html_e( 'Giỏ hàng', 'forme-living' ); ?>
						<span class="cart-count"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</header>
	<main id="main-content">
