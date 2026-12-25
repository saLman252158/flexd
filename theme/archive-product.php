<?php
/**
 * Shop / PLP.
 *
 * Figma: PLP / Desktop / 1440 → 51:3.
 *   Title      51:15  1440x323  padding 56/96/48/82, 18px gaps
 *   Filter bar 51:22  1440x60   padding 0 96
 *   Grid       53:2   rows of 4 x 360x593 cells, zero gutter
 *   Pager      54:43  1440x96
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Oils only — the combo packs are boxes of these, not additions to the count.
$plp_combo_term = get_term_by( 'slug', 'combo', 'product_cat' );
$plp_total      = (int) wp_count_posts( 'product' )->publish - ( $plp_combo_term ? (int) $plp_combo_term->count : 0 );

/*
 * Category pills. ALL is a lime chip when active; the rest are plain tracked
 * caps with no border — Figma 51:24-51:32.
 */
$plp_current = is_product_category() ? get_queried_object()->slug : '';
$plp_filters = array( '' => __( 'All', 'flexd' ) );

foreach ( array( 'Male', 'Female', 'Unisex', 'Combo' ) as $plp_name ) {
	$plp_term = get_term_by( 'name', $plp_name, 'product_cat' );
	if ( $plp_term ) {
		$plp_filters[ $plp_term->slug ] = $plp_name;
	}
}
?>

<div class="plp-title">
	<div class="wrap">
		<p class="plp-title__eyebrow">
			<span><?php esc_html_e( 'Shop', 'flexd' ); ?></span>
			<span>
				<?php
				/* translators: %s: number of oils in the catalogue, spelled out. */
				printf( esc_html__( '%s OILS · THREE FORMATS', 'flexd' ), esc_html( strtoupper( flexd_spell_number( $plp_total ) ) ) );
				?>
			</span>
		</p>

		<h1 class="display plp-title__heading">
			<?php echo esc_html( is_product_category() ? get_queried_object()->name : __( 'all oils', 'flexd' ) ); ?>
		</h1>

		<p class="plp-title__sub">
			<?php esc_html_e( 'Every oil is an extrait — no dilution. Choose 3.5, 6 or 10 ml.', 'flexd' ); ?>
		</p>
	</div>
</div>

<div class="plp-filter">
	<div class="wrap plp-filter__inner">
		<div class="plp-filter__cats">
			<?php foreach ( $plp_filters as $plp_slug => $plp_label ) : ?>
				<?php
				$plp_active = ( $plp_slug === $plp_current );
				$plp_url    = $plp_slug
					? get_term_link( $plp_slug, 'product_cat' )
					: ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) );
				?>
				<a class="plp-filter__cat<?php echo $plp_active ? ' plp-filter__cat--active' : ''; ?>"
					href="<?php echo esc_url( is_wp_error( $plp_url ) ? '#' : $plp_url ); ?>"
					<?php echo $plp_active ? 'aria-current="page"' : ''; ?>>
					<?php echo esc_html( strtoupper( $plp_label ) ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="plp-filter__tools">
			<span class="plp-filter__sort"><?php esc_html_e( 'SORT — FEATURED ↓', 'flexd' ); ?></span>
			<span class="plp-filter__density" aria-hidden="true">
				<i></i><i></i><i></i><i class="is-on"></i>
			</span>
		</div>
	</div>
</div>

<?php if ( woocommerce_product_loop() && have_posts() ) : ?>

	<div class="grid bleed">
		<?php
		$plp_index = 0;

		// Where this page starts in the whole listing. `index` stays page-relative
		// because it drives the dark/paper alternation (every page opens dark);
		// `position` is catalogue-wide, so a product with no catalogue number does
		// not restart at 01 on page 2.
		$plp_offset = ( max( 1, (int) get_query_var( 'paged' ) ) - 1 ) * flexd_products_per_page();

		while ( have_posts() ) :
			the_post();
			global $product;

			if ( ! $product instanceof WC_Product ) {
				continue;
			}

			get_template_part(
				'template-parts/product-card',
				null,
				array(
					'product'  => $product,
					'index'    => $plp_index,
					'position' => $plp_offset + $plp_index,
				)
			);
			++$plp_index;
		endwhile;

		flexd_grid_fillers( $plp_index );
		?>
	</div>

	<?php
	/*
	 * Combo offers. Figma 153:2 — label, hairline rule, columns 324px apart,
	 * caption. Read from the real Combo products (flexd_combo_offers) so an
	 * advertised price is always one you can actually pay; the tile count
	 * follows the catalogue rather than the frame's fixed four.
	 */
	$plp_combos = flexd_combo_offers();
	?>
	<?php if ( $plp_combos ) : ?>
	<section class="combos">
		<div class="wrap">
			<h2 class="combos__label"><?php esc_html_e( 'Combo offers', 'flexd' ); ?></h2>
			<hr class="rule">

			<div class="combos__grid">
				<?php foreach ( $plp_combos as $plp_combo ) : ?>
					<a class="combos__item" href="<?php echo esc_url( $plp_combo['url'] ); ?>">
						<p class="combos__title"><?php echo esc_html( $plp_combo['name'] ); ?></p>
						<p class="combos__price">
							<?php
							/* translators: %s: lowest price for the set. */
							printf( esc_html__( 'from %s', 'flexd' ), wp_kses_post( $plp_combo['price'] ) );
							?>
						</p>
						<p class="combos__note">
							<?php
							printf(
								/* translators: %d: number of bottles in the set. */
								esc_html( _n( '%d bottle', '%d bottles', $plp_combo['bottles'], 'flexd' ) ),
								(int) $plp_combo['bottles']
							);
							echo $plp_combo['contents'] ? ' · ' . esc_html( strtolower( $plp_combo['contents'] ) ) : '';
							?>
						</p>
					</a>
				<?php endforeach; ?>
			</div>

			<p class="combos__caption">
				<?php
				esc_html_e(
					'Pick your own oils or take a ready-made set, one size throughout. Delivery ৳ 70 inside Dhaka, ৳ 120 outside — free on the six-bottle sets.',
					'flexd'
				);
				?>
			</p>
		</div>
	</section>
	<?php endif; ?>

	<?php
	global $wp_query;
	$plp_shown = ( ( max( 1, get_query_var( 'paged' ) ) - 1 ) * flexd_products_per_page() ) + $plp_index;
	?>
	<div class="plp-pager">
		<div class="wrap plp-pager__inner">
			<span class="plp-pager__page">
				<?php
				printf(
					/* translators: 1: current page, 2: total pages. */
					esc_html__( 'PAGE %1$02d — %2$02d', 'flexd' ),
					(int) max( 1, get_query_var( 'paged' ) ),
					(int) max( 1, $wp_query->max_num_pages )
				);
				?>
			</span>

			<span class="plp-pager__count">
				<?php
				printf(
					/* translators: 1: products shown so far, 2: total products. */
					esc_html__( 'SHOWING %1$d OF %2$d', 'flexd' ),
					(int) $plp_shown,
					(int) $wp_query->found_posts
				);
				?>
			</span>

			<?php $plp_next = get_next_posts_page_link(); ?>
			<?php if ( $plp_next ) : ?>
				<a class="btn btn--outline plp-pager__more" href="<?php echo esc_url( $plp_next ); ?>">
					<?php esc_html_e( 'Load more', 'flexd' ); ?> ↓
				</a>
			<?php else : ?>
				<span class="plp-pager__more plp-pager__more--end"><?php esc_html_e( 'End of collection', 'flexd' ); ?></span>
			<?php endif; ?>
		</div>
	</div>

<?php else : ?>

	<div class="wrap plp-empty">
		<h2 class="display"><?php esc_html_e( 'no match — yet.', 'flexd' ); ?></h2>
		<p class="t-body-large">
			<?php esc_html_e( 'Nothing in the collection matches that filter. Every oil is an extrait, in 3.5, 6 and 10 ml.', 'flexd' ); ?>
		</p>
		<a class="btn btn--lime" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">
			<?php esc_html_e( 'Clear filters', 'flexd' ); ?> →
		</a>
	</div>

<?php endif; ?>


<?php
get_footer();
