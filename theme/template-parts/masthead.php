<?php
/**
 * Masthead — note ticker + black header.
 *
 * Figma: Home / Desktop / 1440 → `Note ticker` 31:4, `Header` 31:6,
 * `masthead divider` 59:16. The black masthead appears on every full page
 * (CLAUDE.md rule 6); checkout, confirmation and account sign-in use the
 * minimal variant (logo + one link, no nav).
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

$flexd_minimal = (bool) ( $args['minimal'] ?? false );
$flexd_variant = (string) ( $args['variant'] ?? 'checkout' );
$flexd_bag     = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

/*
 * The material feed. Rendered twice so the marquee can translate by exactly
 * -50% and loop seamlessly; the duplicate is hidden from assistive tech.
 */
$flexd_notes = 'BERGAMOT · OUD · VETIVER · TONKA · IRIS · AMBER · ISO E SUPER · SANDALWOOD · INCENSE · NEROLI · CARDAMOM · LEATHER · MUSK · SAFFRON · CEDAR';
?>
<?php if ( ! $flexd_minimal ) : ?>
	<?php
	/*
	 * The ticker sits OUTSIDE .masthead on purpose. Only the header is pinned,
	 * and the ticker scrolls away above it in normal flow.
	 *
	 * It used to live inside the sticky element and collapse to height 0 on
	 * scroll. That fed back on itself: the sticky element still occupies its
	 * flow slot at the top of the document, so losing 34px pulled the page up,
	 * which dropped scrollY back under the collapse threshold, which expanded
	 * it again — a visible flicker that re-ran every frame. Nothing that
	 * changes the pinned element's height can avoid that; taking the ticker out
	 * of it removes the coupling entirely, and drops the JS along with it.
	 */
	?>
	<div class="masthead-ticker bleed">
		<div class="ticker" aria-hidden="true">
			<div class="ticker__track">
				<span class="ticker__run"><?php echo esc_html( $flexd_notes ); ?></span>
				<span class="ticker__run"><?php echo esc_html( $flexd_notes ); ?></span>
			</div>
		</div>
	</div>
<?php endif; ?>

<div class="masthead bleed">

	<div class="wrap">
		<div class="site-header">

			<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img
					src="<?php echo esc_url( FLEXD_URI . '/assets/img/flexd-logo.svg' ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					width="150" height="78" decoding="async">
			</a>

			<?php if ( $flexd_minimal ) : ?>

				<div class="nav nav--minimal">
					<?php if ( 'confirmation' === $flexd_variant ) : ?>
						<a class="nav__link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">
							<?php esc_html_e( 'Continue shopping', 'flexd' ); ?> →
						</a>
					<?php else : ?>
						<a class="nav__link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
							← <?php esc_html_e( 'Return to bag', 'flexd' ); ?>
						</a>
						<span class="nav__secure"><?php esc_html_e( 'Secure checkout', 'flexd' ); ?></span>
					<?php endif; ?>
				</div>

			<?php else : ?>

				<nav aria-label="<?php esc_attr_e( 'Primary', 'flexd' ); ?>">
					<ul class="nav">
						<li class="nav__item nav__item--group">
							<?php
							/*
							 * Shop / Collection / About sit inline on desktop and
							 * fold into the MENU dropdown on mobile (DESIGN_SYSTEM.md
							 * 6). It is one nested list either way — nav.js flips
							 * data-open, and if the script never runs the links are
							 * still reachable (the panel just shows).
							 */
							?>
							<ul class="nav__panel" id="nav-menu">
								<li>
									<a class="nav__link"
										href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"
										<?php echo is_shop() || is_product_category() ? 'aria-current="page"' : ''; ?>>
										<?php esc_html_e( 'Shop', 'flexd' ); ?>
									</a>
								</li>
								<li>
									<a class="nav__link" href="<?php echo esc_url( home_url( '/#collection' ) ); ?>">
										<?php esc_html_e( 'Collection', 'flexd' ); ?>
									</a>
								</li>
								<li>
									<a class="nav__link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">
										<?php esc_html_e( 'About', 'flexd' ); ?>
									</a>
								</li>
							</ul>
						</li>
						<li class="nav__item nav__item--menu">
							<button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-menu">
								<?php esc_html_e( 'Menu', 'flexd' ); ?>
							</button>
						</li>
						<li class="nav__item nav__item--search">
							<?php
							/*
							 * Without JS this is a plain link to the results page,
							 * which carries its own search field; search.js turns it
							 * into the toggle for the panel below.
							 */
							?>
							<a class="nav__link nav__search" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"
								aria-controls="site-search" <?php echo is_search() ? 'aria-current="page"' : ''; ?>>
								<svg class="nav__icon" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false">
									<circle cx="6" cy="6" r="4.75" fill="none" stroke="currentColor" stroke-width="1.5"/>
									<path d="M9.5 9.5 13 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/>
								</svg>
								<?php esc_html_e( 'Search', 'flexd' ); ?>
							</a>
						</li>
						<li class="nav__item">
							<?php
							// .nav__bag is the target the quick-add animation flies to,
							// and the selector WooCommerce replaces via
							// woocommerce_add_to_cart_fragments after an AJAX add.
							?>
							<a class="nav__link nav__bag" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>">
								<?php
								/* translators: %d: number of items in the bag. */
								printf( esc_html__( 'Bag (%d)', 'flexd' ), (int) $flexd_bag );
								?>
							</a>
						</li>
					</ul>
				</nav>

			<?php endif; ?>

		</div>
	</div>

	<div class="masthead__divider" role="presentation"></div>

	<?php if ( ! $flexd_minimal ) : ?>
		<?php
		/*
		 * The search panel drops below the masthead on the same black band.
		 * `hidden` until search.js opens it — without the script SEARCH is just a
		 * link to /?s=. Results are drawn by the script from the index at
		 * /wp-json/flexd/v1/search-index (inc/search.php); the popular chips are
		 * here so there is something to tap before a word is typed.
		 */
		?>
		<div class="search-panel" id="site-search" hidden>
			<div class="wrap">
				<form class="search-panel__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="visually-hidden" for="flexd-q"><?php esc_html_e( 'Search the collection', 'flexd' ); ?></label>
					<input class="search-panel__input" id="flexd-q" type="search" name="s"
						placeholder="<?php esc_attr_e( 'search the collection', 'flexd' ); ?>"
						autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search">
					<button class="nav__link search-panel__close" type="button" data-search-close>
						<?php esc_html_e( 'Close', 'flexd' ); ?> <span aria-hidden="true">×</span>
					</button>
				</form>

				<p class="search-panel__status" aria-live="polite"></p>
				<ul class="search-panel__results"></ul>

				<div class="search-panel__popular">
					<span class="search-panel__label"><?php esc_html_e( 'Popular', 'flexd' ); ?></span>
					<?php foreach ( flexd_search_popular() as $flexd_chip ) : ?>
						<a class="chip search-panel__chip" href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $flexd_chip[1] ), home_url( '/' ) ) ); ?>" data-search-chip="<?php echo esc_attr( $flexd_chip[1] ); ?>">
							<?php echo esc_html( $flexd_chip[0] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</div>
