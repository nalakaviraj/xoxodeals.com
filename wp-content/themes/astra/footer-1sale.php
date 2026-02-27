<?php
/**
 * Custom footer for the 1Sale-inspired front page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'xoxo_get_page_url' ) ) {
	function xoxo_get_page_url( $slug, $fallback = '' ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return get_permalink( $page );
		}
		return $fallback ? $fallback : home_url( '/' );
	}
}

$company_links = array(
	array( 'label' => 'About Us', 'slug' => 'about-us' ),
	array( 'label' => 'Press', 'slug' => 'press' ),
	array( 'label' => 'Mobile Apps', 'slug' => 'apps' ),
	array( 'label' => 'Reviews', 'slug' => 'reviews' ),
	array( 'label' => 'Sign Up', 'slug' => 'subscribe' ),
);

$support_links = array(
	array( 'label' => 'FAQ', 'slug' => 'faqs' ),
	array( 'label' => 'Contact', 'slug' => 'contact-us' ),
	array( 'label' => 'Terms & Conditions', 'slug' => 'terms-and-conditions' ),
	array( 'label' => 'Privacy Policy', 'slug' => 'privacy-policy' ),
	array( 'label' => 'Do Not Sell My Info', 'slug' => 'do-not-sell-my-info' ),
);

?>
	<footer class="xoxo-footer">
		<div class="xoxo-container xoxo-footer-grid">
			<div>
				<h4>XOXO Deals</h4>
				<ul class="xoxo-footer-links">
					<?php foreach ( $company_links as $item ) : ?>
						<li><a href="<?php echo esc_url( xoxo_get_page_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Support & Legal</h4>
				<ul class="xoxo-footer-links">
					<?php foreach ( $support_links as $item ) : ?>
						<li><a href="<?php echo esc_url( xoxo_get_page_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Disclosures</h4>
				<p class="xoxo-footer-disclaimer">XOXO Deals is an independent, advertising-supported website. When you buy through links on our site, we may earn an affiliate commission that helps keep our daily deals running.</p>
				<p class="xoxo-footer-disclaimer">Offers and pricing can change quickly. Please verify terms with the merchant before purchase.</p>
			</div>

			<div>
				<h4>Social Media</h4>
				<div class="xoxo-social-links">
					<a href="#">Follow on Facebook</a>
					<a href="#">Follow on Instagram</a>
					<a href="#">Instant Alerts on WhatsApp</a>
				</div>
			</div>
		</div>

		<div class="xoxo-footer-bottom">
			<div class="xoxo-container">
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. All rights reserved.
			</div>
		</div>
	</footer>
</div><!-- #page -->

<?php
astra_body_bottom();
wp_footer();
?>
</body>
</html>
