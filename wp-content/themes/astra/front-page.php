<?php
/**
 * Front page template with 1Sale-inspired layout.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'xoxo-1sale';
		return $classes;
	}
);

wp_enqueue_style(
	'xoxo-1sale-fonts',
	'https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap',
	array(),
	null
);

wp_enqueue_style(
	'xoxo-1sale',
	get_theme_file_uri( 'assets/css/xoxo-1sale.css' ),
	array(),
	'1.0'
);

wp_enqueue_script(
	'xoxo-1sale',
	get_theme_file_uri( 'assets/js/xoxo-1sale.js' ),
	array(),
	'1.0',
	true
);

get_header( '1sale' );

if ( ! function_exists( 'xoxo_get_page_url' ) ) {
	function xoxo_get_page_url( $slug, $fallback = '' ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return get_permalink( $page );
		}
		return $fallback ? $fallback : home_url( '/' );
	}
}

if ( ! function_exists( 'xoxo_normalize_number' ) ) {
	function xoxo_normalize_number( $value ) {
		$clean = preg_replace( '/[^0-9.]/', '', (string) $value );
		return $clean === '' ? 0 : (float) $clean;
	}
}

if ( ! function_exists( 'xoxo_format_price' ) ) {
	function xoxo_format_price( $value ) {
		$amount = xoxo_normalize_number( $value );
		if ( $amount <= 0 ) {
			return '';
		}
		return '$' . number_format( $amount, 2 );
	}
}

$post_types = array( 'deal', 'product', 'post' );

$deal_query = new WP_Query(
	array(
		'post_type'           => $post_types,
		'posts_per_page'      => 9,
		'ignore_sticky_posts' => true,
	)
);

$deals = array();

if ( $deal_query->have_posts() ) {
	while ( $deal_query->have_posts() ) {
		$deal_query->the_post();
		$post_id    = get_the_ID();
		$price      = get_post_meta( $post_id, 'deal_price', true );
		$list_price = get_post_meta( $post_id, 'deal_list_price', true );
		$savings    = get_post_meta( $post_id, 'deal_savings', true );
		$badge      = get_post_meta( $post_id, 'deal_badge', true );

		if ( ! $price ) {
			$price = get_post_meta( $post_id, '_price', true );
		}

		if ( ! $list_price ) {
			$list_price = get_post_meta( $post_id, '_regular_price', true );
		}

		$price_value = xoxo_normalize_number( $price );
		$list_value  = xoxo_normalize_number( $list_price );

		if ( ! $savings && $price_value > 0 && $list_value > 0 && $price_value < $list_value ) {
			$savings = round( ( 1 - ( $price_value / $list_value ) ) * 100 ) . '% OFF';
		}

		$deals[] = array(
			'title'      => get_the_title(),
			'link'       => get_permalink(),
			'image'      => get_the_post_thumbnail_url( $post_id, 'large' ),
			'excerpt'    => wp_trim_words( get_the_excerpt() ? get_the_excerpt() : get_the_content(), 24 ),
			'price'      => $price,
			'list_price' => $list_price,
			'savings'    => $savings,
			'badge'      => $badge,
		);
	}
	wp_reset_postdata();
}

if ( empty( $deals ) ) {
	$deals = array(
		array(
			'title'      => 'Wireless Noise-Canceling Headphones',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Immersive sound with all-day comfort for commute, work, and travel.',
			'price'      => '59',
			'list_price' => '129',
			'savings'    => '54% OFF',
			'badge'      => 'FREE SHIPPING',
		),
		array(
			'title'      => 'Smart Home Security Bundle',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Protect every entry point with app control and instant alerts.',
			'price'      => '149',
			'list_price' => '249',
			'savings'    => '40% OFF',
			'badge'      => 'LIMITED DROP',
		),
		array(
			'title'      => 'Ergonomic Office Chair',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Supportive mesh back and adjustable lumbar for long work sessions.',
			'price'      => '189',
			'list_price' => '329',
			'savings'    => '42% OFF',
			'badge'      => 'BEST SELLER',
		),
		array(
			'title'      => 'Rechargeable Blender Bottle',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Blend smoothies on the go with USB-C charging and a leakproof lid.',
			'price'      => '29',
			'list_price' => '59',
			'savings'    => '51% OFF',
			'badge'      => 'FREE SHIPPING',
		),
		array(
			'title'      => 'Travel Weekender Bag',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Carry-on friendly storage with a dedicated shoe compartment.',
			'price'      => '64',
			'list_price' => '120',
			'savings'    => '47% OFF',
			'badge'      => '',
		),
		array(
			'title'      => 'Kitchen Air Fryer Pro',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Crisp favorites faster with smart presets and a roomy basket.',
			'price'      => '88',
			'list_price' => '149',
			'savings'    => '41% OFF',
			'badge'      => 'HOT DEAL',
		),
		array(
			'title'      => 'Outdoor LED String Lights',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Weather-ready lighting with dimmable ambience for patios.',
			'price'      => '24',
			'list_price' => '49',
			'savings'    => '51% OFF',
			'badge'      => '',
		),
		array(
			'title'      => 'Portable Power Station',
			'link'       => '#',
			'image'      => '',
			'excerpt'    => 'Charge phones, laptops, and cameras with clean battery power.',
			'price'      => '219',
			'list_price' => '349',
			'savings'    => '37% OFF',
			'badge'      => 'NEW',
		),
	);
}

$all_deals_url = xoxo_get_page_url( 'deals', home_url( '/' ) );
?>

<main id="xoxo-content" class="xoxo-main">
	<section class="xoxo-disclosure">
		<div class="xoxo-container">
			1Sale-style savings, curated for XOXO shoppers. When you buy through links on our site, we may earn an affiliate commission.
			<a href="<?php echo esc_url( xoxo_get_page_url( 'advertiser-disclosure' ) ); ?>">Learn more</a>
		</div>
	</section>

	<section class="xoxo-deals">
		<div class="xoxo-container">
			<div class="xoxo-section-head">
				<div>
					<h2>Today&apos;s Top Deals</h2>
					<p>Hand-picked bargains across electronics, home, fashion, and more. Updated daily to keep the savings fresh.</p>
				</div>
				<div class="xoxo-section-actions">
					<a class="xoxo-btn xoxo-btn-outline" href="<?php echo esc_url( $all_deals_url ); ?>">View all deals</a>
					<a class="xoxo-btn xoxo-btn-primary" href="<?php echo esc_url( xoxo_get_page_url( 'subscribe' ) ); ?>">Get alerts</a>
				</div>
			</div>

			<div class="xoxo-deals-grid">
				<?php foreach ( $deals as $index => $deal ) : ?>
					<article class="xoxo-deal <?php echo 0 === $index ? 'xoxo-deal--hero' : ''; ?>">
						<a class="xoxo-deal-media" href="<?php echo esc_url( $deal['link'] ); ?>">
							<?php if ( ! empty( $deal['image'] ) ) : ?>
								<img src="<?php echo esc_url( $deal['image'] ); ?>" alt="<?php echo esc_attr( $deal['title'] ); ?>" />
							<?php else : ?>
								<div class="xoxo-deal-placeholder" aria-hidden="true">XOXO DEAL</div>
							<?php endif; ?>
							<?php if ( ! empty( $deal['badge'] ) ) : ?>
								<span class="xoxo-deal-badge"><?php echo esc_html( $deal['badge'] ); ?></span>
							<?php endif; ?>
						</a>
						<div class="xoxo-deal-body">
							<h3 class="xoxo-deal-title">
								<a href="<?php echo esc_url( $deal['link'] ); ?>"><?php echo esc_html( $deal['title'] ); ?></a>
							</h3>
							<?php if ( 0 === $index && ! empty( $deal['excerpt'] ) ) : ?>
								<p class="xoxo-deal-excerpt"><?php echo esc_html( $deal['excerpt'] ); ?></p>
							<?php endif; ?>
							<div class="xoxo-deal-price">
								<?php if ( ! empty( $deal['savings'] ) ) : ?>
									<span class="xoxo-deal-savings"><?php echo esc_html( $deal['savings'] ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $deal['price'] ) ) : ?>
									<span class="xoxo-deal-current"><?php echo esc_html( xoxo_format_price( $deal['price'] ) ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $deal['list_price'] ) ) : ?>
									<span class="xoxo-deal-list"><?php echo esc_html( xoxo_format_price( $deal['list_price'] ) ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer( '1sale' );
