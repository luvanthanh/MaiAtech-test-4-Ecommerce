	</main>
	<footer class="site-footer">
		<div class="footer-grid">
			<div class="footer-about">
				<a class="site-brand footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark">F</span><span><?php bloginfo( 'name' ); ?></span>
				</a>
				<p><?php esc_html_e( 'Nội thất và vật dụng tinh giản, giúp ngôi nhà trở thành nơi bạn luôn muốn trở về.', 'forme-living' ); ?></p>
			</div>
			<div>
				<h2><?php esc_html_e( 'Khám phá', 'forme-living' ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'forme_living_menu_fallback' ) ); ?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Hỗ trợ khách hàng', 'forme-living' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Tài khoản của tôi', 'forme-living' ); ?></a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Giỏ hàng', 'forme-living' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Cẩm nang', 'forme-living' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Cập nhật từ cửa hàng', 'forme-living' ); ?></h2>
				<p><?php esc_html_e( 'Khám phá bộ sưu tập mới và những gợi ý dành cho không gian sống.', 'forme-living' ); ?></p>
				<form class="newsletter-form" action="#" method="post">
					<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Địa chỉ email', 'forme-living' ); ?></label>
					<input id="newsletter-email" type="email" placeholder="<?php esc_attr_e( 'Email của bạn', 'forme-living' ); ?>" disabled>
					<button type="button" disabled><?php esc_html_e( 'Đăng ký', 'forme-living' ); ?></button>
				</form>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'Cho một không gian sống trọn vẹn hơn.', 'forme-living' ); ?></span>
		</div>
	</footer>
	<dialog class="quick-view-dialog" aria-label="<?php esc_attr_e( 'Xem nhanh sản phẩm', 'forme-living' ); ?>">
		<button class="dialog-close" type="button" aria-label="<?php esc_attr_e( 'Đóng', 'forme-living' ); ?>">×</button>
		<div class="quick-view-content"></div>
	</dialog>
	<aside class="wishlist-drawer" id="wishlist-drawer" aria-label="<?php esc_attr_e( 'Danh sách yêu thích', 'forme-living' ); ?>" aria-hidden="true">
		<div class="wishlist-heading"><h2><?php esc_html_e( 'Sản phẩm yêu thích', 'forme-living' ); ?></h2><button class="wishlist-close" type="button" aria-label="<?php esc_attr_e( 'Đóng danh sách yêu thích', 'forme-living' ); ?>">×</button></div>
		<div class="wishlist-items"></div>
		<p class="wishlist-empty"><?php esc_html_e( 'Lưu lại những món đồ bạn yêu thích để xem lại tại đây.', 'forme-living' ); ?></p>
	</aside>
	<div class="wishlist-backdrop"></div>
</div>
<?php wp_footer(); ?>
</body>
</html>
