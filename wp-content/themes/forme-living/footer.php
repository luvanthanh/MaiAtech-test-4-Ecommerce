	</main>
	<footer class="site-footer">
		<div class="footer-grid">
			<div class="footer-about">
				<a class="site-brand footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="brand-mark">F</span><span><?php bloginfo( 'name' ); ?></span>
				</a>
				<p><?php esc_html_e( 'Thoughtful furniture and everyday objects, made to bring a little more ease to home.', 'forme-living' ); ?></p>
			</div>
			<div>
				<h2><?php esc_html_e( 'Explore', 'forme-living' ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'forme_living_menu_fallback' ) ); ?>
			</div>
			<div>
				<h2><?php esc_html_e( 'Customer care', 'forme-living' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'My account', 'forme-living' ); ?></a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Shopping bag', 'forme-living' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Journal', 'forme-living' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2><?php esc_html_e( 'Stay in the know', 'forme-living' ); ?></h2>
				<p><?php esc_html_e( 'New collections, notes for the home, and occasional offers.', 'forme-living' ); ?></p>
				<form class="newsletter-form" action="#" method="post">
					<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'forme-living' ); ?></label>
					<input id="newsletter-email" type="email" placeholder="<?php esc_attr_e( 'Your email address', 'forme-living' ); ?>" disabled>
					<button type="button" disabled><?php esc_html_e( 'Subscribe', 'forme-living' ); ?></button>
				</form>
			</div>
		</div>
		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php esc_html_e( 'Made for a more considered home.', 'forme-living' ); ?></span>
		</div>
	</footer>
	<dialog class="quick-view-dialog" aria-label="<?php esc_attr_e( 'Quick product view', 'forme-living' ); ?>">
		<button class="dialog-close" type="button" aria-label="<?php esc_attr_e( 'Close', 'forme-living' ); ?>">×</button>
		<div class="quick-view-content"></div>
	</dialog>
	<aside class="wishlist-drawer" id="wishlist-drawer" aria-label="<?php esc_attr_e( 'Wishlist', 'forme-living' ); ?>" aria-hidden="true">
		<div class="wishlist-heading"><h2><?php esc_html_e( 'Your wishlist', 'forme-living' ); ?></h2><button class="wishlist-close" type="button" aria-label="<?php esc_attr_e( 'Close wishlist', 'forme-living' ); ?>">×</button></div>
		<div class="wishlist-items"></div>
		<p class="wishlist-empty"><?php esc_html_e( 'Save pieces you love and find them here.', 'forme-living' ); ?></p>
	</aside>
	<div class="wishlist-backdrop"></div>
</div>
<?php wp_footer(); ?>
</body>
</html>
