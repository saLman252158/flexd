<?php
/**
 * Footer — four link columns, legal line, cropped wordmark.
 *
 * Figma: Home / Desktop / 1440 → `09 Footer` 40:2. Two deliberate departures
 * from that frame:
 *   - Black band, not the frame's paper `Surface` — owner override for contrast
 *     so the page is bookended by two dark bands (docs/DECISIONS.md #14).
 *   - The frame's "Free delivery nationwide" legal line is superseded: delivery
 *     is ৳70 inside Dhaka / ৳120 outside, free only on the two 6-bottle combo
 *     packs. Docs govern copy, Figma governs layout (docs/DECISIONS.md #11).
 *
 * Each column falls back to a hard-coded link list until a menu is assigned to
 * the matching location in Appearance → Menus.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

/**
 * Column definitions, matching the Figma footer.
 *
 * Each column falls back to these links until a nav menu is assigned to the
 * matching location in Appearance → Menus.
 */
$flexd_columns = array(
	'footer-shop'    => array(
		'heading' => __( 'Shop', 'flexd' ),
		'links'   => array(
			__( 'All oils', 'flexd' )      => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
			__( 'Shop by note', 'flexd' )  => home_url( '/#notes' ),
			__( 'Gift sets', 'flexd' )     => home_url( '/#combos' ),
			__( '3.5 · 6 · 10 ml', 'flexd' ) => home_url( '/#formats' ),
		),
	),
	'footer-support' => array(
		'heading' => __( 'Support', 'flexd' ),
		'links'   => array(
			__( 'Track order', 'flexd' )        => home_url( '/track-order/' ),
			__( 'Shipping & returns', 'flexd' ) => home_url( '/shipping-returns/' ),
			__( 'Contact', 'flexd' )            => home_url( '/contact/' ),
			__( 'FAQ', 'flexd' )                => home_url( '/faq/' ),
		),
	),
	'footer-flexd'   => array(
		'heading' => __( 'FLEXD', 'flexd' ),
		'links'   => array(
			__( 'About', 'flexd' )           => home_url( '/about/' ),
			// Dispatch hidden 2026-09-11: zero posts published, so /dispatch/
			// only ever said "Nothing published yet" — a dead end from the
			// footer. The Home page section already hides itself with no
			// posts (front-page.php); the /dispatch/ page and its template
			// are untouched, so this is one line to restore once there is
			// something to link to.
			__( 'Stockists', 'flexd' )       => home_url( '/stockists/' ),
			__( 'Terms & privacy', 'flexd' ) => home_url( '/terms-privacy/' ),
		),
	),
	'footer-connect' => array(
		'heading' => __( 'Connect', 'flexd' ),
		'links'   => array(
			__( 'Instagram', 'flexd' )                   => 'https://www.instagram.com/flexd.perfumes/',
			__( 'Facebook', 'flexd' )                    => 'https://www.facebook.com/wearflexd',
			__( 'WhatsApp — cash on delivery', 'flexd' ) => 'https://wa.me/8801000000000',
		),
	),
);
?>
<footer class="site-footer bleed">
	<div class="wrap">

		<div class="site-footer__cols">
			<?php foreach ( $flexd_columns as $flexd_location => $flexd_col ) : ?>
				<div class="site-footer__col">
					<h2 class="site-footer__heading"><?php echo esc_html( $flexd_col['heading'] ); ?></h2>

					<?php if ( has_nav_menu( $flexd_location ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => $flexd_location,
								'menu_class'     => 'site-footer__list',
								'container'      => '',
								'depth'          => 1,
							)
						);
						?>
					<?php else : ?>
						<ul class="site-footer__list">
							<?php
							$flexd_site_host = wp_parse_url( home_url(), PHP_URL_HOST );
							foreach ( $flexd_col['links'] as $flexd_label => $flexd_url ) :
								$flexd_link_host = wp_parse_url( $flexd_url, PHP_URL_HOST );
								// Social and messaging links leave the site — open them
								// in a new tab so the shopping session is not lost.
								$flexd_external = $flexd_link_host && $flexd_link_host !== $flexd_site_host;
								?>
								<li>
									<a href="<?php echo esc_url( $flexd_url ); ?>"<?php echo $flexd_external ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $flexd_label ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>


		<div class="site-footer__legal">
			<span>
				<?php
				/* translators: %s: current year. */
				printf( esc_html__( '© %s FLEXD — perfume oil, Bangladesh.', 'flexd' ), esc_html( gmdate( 'Y' ) ) );
				?>
			</span>
			<span><?php esc_html_e( 'Prices in BDT. Delivery ৳ 70 in Dhaka, ৳ 120 outside.', 'flexd' ); ?></span>
			<span><?php esc_html_e( 'Cash on delivery available.', 'flexd' ); ?></span>
		</div>

	</div>

	<div class="wrap">
		<div class="site-footer__wordmark" aria-hidden="true"><span>flexd</span></div>
	</div>
</footer>
