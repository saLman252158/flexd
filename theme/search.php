<?php
/**
 * Search results.
 *
 * Figma `Search / Desktop / 1440` 122:2, `Search / Mobile / 390` 128:2 and
 * `Search / No results` 122:132 (docs/PAGES.md): the query field with
 * CLEAR ×, a "12 RESULTS — 6 OILS · …" count, the oils as the contact-sheet
 * grid, then any matching pages as rows. No results: `nothing for "vanila"`,
 * a spelling hint and popular-search chips.
 *
 * The products come from inc/search.php (flexd_search_main_query), which
 * matches the original each oil evokes, combo contents, notes and category —
 * not just the title. Pages come from WordPress' own search.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

$flexd_query    = trim( get_search_query( false ) );
$flexd_products = array();

while ( have_posts() ) :
	the_post();
	$flexd_hit = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
	if ( $flexd_hit ) {
		$flexd_products[] = $flexd_hit;
	}
endwhile;

$flexd_pages   = flexd_search_pages( $flexd_query );
$flexd_total   = count( $flexd_products ) + count( $flexd_pages );
$flexd_suggest = ( $flexd_query && ! $flexd_total ) ? flexd_search_suggest( $flexd_query ) : '';

if ( '' === $flexd_query ) {
	$flexd_heading = __( 'search', 'flexd' );
	$flexd_meta    = '';
} elseif ( ! $flexd_total ) {
	/* translators: %s: what the shopper typed. */
	$flexd_heading = sprintf( __( 'nothing for “%s”', 'flexd' ), $flexd_query );
	$flexd_meta    = __( '0 results', 'flexd' );
} else {
	$flexd_heading = $flexd_query;
	$flexd_meta    = sprintf(
		/* translators: 1: total results, 2: oils / sets, 3: pages. */
		_n( '%1$d result — %2$s', '%1$d results — %2$s', $flexd_total, 'flexd' ),
		$flexd_total,
		implode(
			' · ',
			array_filter(
				array(
					/* translators: %d: number of products. */
					$flexd_products ? sprintf( _n( '%d oil', '%d oils', count( $flexd_products ), 'flexd' ), count( $flexd_products ) ) : '',
					/* translators: %d: number of pages. */
					$flexd_pages ? sprintf( _n( '%d page', '%d pages', count( $flexd_pages ), 'flexd' ), count( $flexd_pages ) ) : '',
				)
			)
		)
	);
}

get_template_part(
	'template-parts/util-hero',
	null,
	array(
		'eyebrow' => __( 'Search', 'flexd' ),
		'meta'    => $flexd_meta,
		'heading' => $flexd_heading,
	)
);
?>

<div class="wrap util-body search-page">
	<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="visually-hidden" for="flexd-s"><?php esc_html_e( 'Search', 'flexd' ); ?></label>
		<input id="flexd-s" type="search" name="s" value="<?php echo esc_attr( $flexd_query ); ?>"
			placeholder="<?php esc_attr_e( 'search the collection', 'flexd' ); ?>"
			autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search">
		<?php if ( $flexd_query ) : ?>
			<a class="search-form__clear" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>">
				<?php esc_html_e( 'Clear', 'flexd' ); ?> <span aria-hidden="true">×</span>
			</a>
		<?php endif; ?>
		<button class="btn btn--pill" type="submit"><?php esc_html_e( 'Search', 'flexd' ); ?></button>
	</form>

	<?php if ( $flexd_suggest ) : ?>
		<p class="search-page__hint">
			<?php esc_html_e( 'Did you mean', 'flexd' ); ?>
			<a href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $flexd_suggest ), home_url( '/' ) ) ); ?>"><?php echo esc_html( $flexd_suggest ); ?></a>?
		</p>
	<?php elseif ( $flexd_query && ! $flexd_total ) : ?>
		<p class="search-page__hint">
			<?php esc_html_e( 'Try a scent name, the perfume it reminds you of, or men / women / unisex.', 'flexd' ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! $flexd_total ) : ?>
		<div class="search-page__popular">
			<span class="search-page__label"><?php esc_html_e( 'Popular searches', 'flexd' ); ?></span>
			<?php foreach ( flexd_search_popular() as $flexd_chip ) : ?>
				<a class="chip" href="<?php echo esc_url( add_query_arg( 's', rawurlencode( $flexd_chip[1] ), home_url( '/' ) ) ); ?>"><?php echo esc_html( $flexd_chip[0] ); ?></a>
			<?php endforeach; ?>
		</div>

		<?php if ( $flexd_query ) : ?>
			<p class="util-cta">
				<a class="btn btn--pill" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">
					<?php esc_html_e( 'Shop all oils', 'flexd' ); ?> →
				</a>
			</p>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $flexd_products ) : ?>
		<h2 class="co-head search-page__head"><span>01</span> <em><?php esc_html_e( 'oils', 'flexd' ); ?></em></h2>
	<?php endif; ?>
</div>

<?php if ( $flexd_products ) : ?>
	<div class="grid bleed">
		<?php foreach ( $flexd_products as $flexd_index => $flexd_hit ) : ?>
			<?php
			get_template_part(
				'template-parts/product-card',
				null,
				array(
					'product' => $flexd_hit,
					'index'   => $flexd_index,
				)
			);
			?>
		<?php endforeach; ?>
		<?php flexd_grid_fillers( count( $flexd_products ) ); ?>
	</div>
<?php endif; ?>

<?php if ( $flexd_pages ) : ?>
	<div class="wrap util-body search-page__pages">
		<h2 class="co-head"><span><?php echo $flexd_products ? '02' : '01'; ?></span> <em><?php esc_html_e( 'pages', 'flexd' ); ?></em></h2>
		<ul class="search-pages">
			<?php foreach ( $flexd_pages as $flexd_page ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $flexd_page ) ); ?>"><?php echo esc_html( get_the_title( $flexd_page ) ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<?php
get_footer();
