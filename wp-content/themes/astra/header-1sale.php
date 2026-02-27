<?php
/**
 * Custom header for the 1Sale-inspired front page.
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

$newsletter_url = xoxo_get_page_url( 'subscribe', xoxo_get_page_url( 'newsletter' ) );
$submit_url     = xoxo_get_page_url( 'submit', xoxo_get_page_url( 'submit-a-deal' ) );
$account_url    = function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'myaccount' ) > 0
	? get_permalink( wc_get_page_id( 'myaccount' ) )
	: wp_login_url();

$cat_taxonomy = taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category';
$cat_terms    = get_terms(
	array(
		'taxonomy'   => $cat_taxonomy,
		'hide_empty' => false,
		'number'     => 4,
	)
);

if ( is_wp_error( $cat_terms ) ) {
	$cat_terms = array();
}

?><!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
<?php astra_head_top(); ?>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php
if ( apply_filters( 'astra_header_profile_gmpg_link', true ) ) {
	?>
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
}
?>
<?php wp_head(); ?>
<?php astra_head_bottom(); ?>
</head>

<body <?php astra_schema_body(); ?> <?php body_class(); ?>>
<?php astra_body_top(); ?>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#xoxo-content">
	<?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
</a>

<div id="page" class="xoxo-site">
	<header class="xoxo-header">
		<div class="xoxo-topbar">
			<div class="xoxo-container">
				<span>Sign up to save up. Fresh deals, sent daily.</span>
				<a class="xoxo-topbar-cta" href="<?php echo esc_url( $newsletter_url ); ?>">Join Newsletter</a>
			</div>
		</div>

		<div class="xoxo-container xoxo-header-main">
			<div class="xoxo-brand">
				<a class="xoxo-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php if ( has_custom_logo() ) : ?>
						<?php
						$logo_id = get_theme_mod( 'custom_logo' );
						echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'xoxo-logo' ) );
						?>
					<?php else : ?>
						<span class="xoxo-logo-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
					<?php endif; ?>
				</a>
				<button class="xoxo-nav-toggle" type="button" aria-controls="xoxo-main-nav" aria-expanded="false">
					Menu
				</button>
			</div>

			<nav class="xoxo-main-nav" id="xoxo-main-nav" aria-label="Primary">
				<?php if ( has_nav_menu( 'primary' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'xoxo-main-nav-list',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="xoxo-main-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Daily Deals</a></li>
						<li><a href="<?php echo esc_url( xoxo_get_page_url( 'best-sellers' ) ); ?>">Best Sellers</a></li>
						<li><a href="<?php echo esc_url( xoxo_get_page_url( 'shop' ) ); ?>">XOXO Shop</a></li>
						<li><a href="<?php echo esc_url( xoxo_get_page_url( 'amazon-best' ) ); ?>">Amazon Best</a></li>
					</ul>
				<?php endif; ?>
			</nav>

			<div class="xoxo-header-badge">
				<strong>Trusted Deals</strong>
				<span>Curated by the XOXO team</span>
			</div>
		</div>

		<div class="xoxo-header-bar">
			<div class="xoxo-container xoxo-header-bar-inner">
				<nav class="xoxo-cat-nav" aria-label="Categories">
					<ul>
						<?php if ( ! empty( $cat_terms ) ) : ?>
							<?php foreach ( $cat_terms as $term ) : ?>
								<li><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
							<?php endforeach; ?>
						<?php else : ?>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Electronics</a></li>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home &amp; Family</a></li>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Fashion</a></li>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Credit Cards</a></li>
						<?php endif; ?>
					</ul>
				</nav>

				<a class="xoxo-submit" href="<?php echo esc_url( $submit_url ); ?>">Submit a Deal</a>

				<form class="xoxo-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="xoxo-search">Search for:</label>
					<input type="search" id="xoxo-search" name="s" placeholder="Search" value="<?php echo esc_attr( get_search_query() ); ?>" />
					<button type="submit" aria-label="Search">
						<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false">
							<path fill="currentColor" d="M10.5 3a7.5 7.5 0 0 1 5.96 12.06l4.24 4.24-1.42 1.42-4.24-4.24A7.5 7.5 0 1 1 10.5 3zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11z" />
						</svg>
					</button>
				</form>

				<a class="xoxo-account" href="<?php echo esc_url( $account_url ); ?>">Account</a>
			</div>
		</div>
	</header>
