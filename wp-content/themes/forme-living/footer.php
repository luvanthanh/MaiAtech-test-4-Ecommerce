	</main>
	<footer class="site-footer">
		<div class="footer-grid<?php echo has_nav_menu( 'social' ) ? ' has-social' : ''; ?>">
			<div class="footer-about">
				<a class="site-brand footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark">V</span><span><?php bloginfo( 'name' ); ?></span>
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
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Thanh toán', 'forme-living' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Thông tin', 'forme-living' ); ?></h2>
				<ul>
					<?php if ( get_privacy_policy_url() ) : ?>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Chính sách quyền riêng tư', 'forme-living' ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Khám phá cửa hàng', 'forme-living' ); ?></a></li>
				</ul>
			</div>
			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<div class="footer-social">
					<h2><?php esc_html_e( 'Kết nối với chúng tôi', 'forme-living' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'social', 'container' => false, 'fallback_cb' => false ) ); ?>
				</div>
			<?php endif; ?>
			<div class="footer-newsletter">
				<h2><?php esc_html_e( 'Nhận tin mới', 'forme-living' ); ?></h2>
				<p><?php esc_html_e( 'Đăng ký để nhận tin về bộ sưu tập và ưu đãi mới.', 'forme-living' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="forme_living_newsletter_signup">
					<?php wp_nonce_field( 'forme_living_newsletter_signup', 'forme_living_newsletter_nonce' ); ?>
					<label class="screen-reader-text" for="footer-newsletter-email"><?php esc_html_e( 'Địa chỉ email', 'forme-living' ); ?></label>
					<input id="footer-newsletter-email" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Email của bạn', 'forme-living' ); ?>">
					<div class="newsletter-honeypot" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
					<button type="submit"><?php esc_html_e( 'Đăng ký', 'forme-living' ); ?></button>
				</form>
				<?php
				$newsletter_status = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
				$newsletter_messages = array(
					'success' => __( 'Cảm ơn bạn đã đăng ký nhận tin.', 'forme-living' ),
					'exists'  => __( 'Email này đã có trong danh sách nhận tin.', 'forme-living' ),
					'invalid' => __( 'Vui lòng kiểm tra lại địa chỉ email.', 'forme-living' ),
				);
				if ( isset( $newsletter_messages[ $newsletter_status ] ) ) :
					?>
					<p class="newsletter-status" role="status"><?php echo esc_html( $newsletter_messages[ $newsletter_status ] ); ?></p>
				<?php endif; ?>
				<p class="newsletter-privacy"><?php esc_html_e( 'Email được lưu trên website này và có thể yêu cầu gỡ khỏi danh sách bất cứ lúc nào.', 'forme-living' ); ?></p>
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
