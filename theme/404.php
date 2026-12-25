<?php
/**
 * Not found.
 *
 * Not a designed frame — built from the utility-page shape (Figma 117:3) so a
 * mistyped URL still lands on something that looks like FLEXD instead of the
 * bare fallback in index.php. The four cards below give the visitor somewhere
 * to go, which is the whole job of this page.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/util-hero',
	null,
	array(
		'eyebrow' => __( 'Error 404', 'flexd' ),
		'meta'    => __( 'Page not found', 'flexd' ),
		'heading' => __( 'lost the scent', 'flexd' ),
	)
);
?>

<div class="wrap util-body">
	<p class="t-body-large">
		<?php esc_html_e( "That page doesn't exist — it may have moved, or the link may be mistyped. The whole collection is one tap away.", 'flexd' ); ?>
	</p>

	<p class="util-cta">
		<a class="btn btn--pill" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">
			<?php esc_html_e( 'Shop all oils', 'flexd' ); ?> →
		</a>
	</p>
</div>

<?php
$flexd_404_picks = function_exists( 'wc_get_products' )
	? wc_get_products(
		array(
			'limit'   => 4,
			'orderby' => 'rand',
			'status'  => 'publish',
			'return'  => 'ids',
		)
	)
	: array();
?>

<?php if ( $flexd_404_picks ) : ?>
	<section class="crossell">
		<div class="wrap crossell__head">
			<p class="crossell__label">
				<span>01</span>
				<span><?php esc_html_e( 'Try one of these', 'flexd' ); ?></span>
			</p>
			<a class="crossell__all" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				<?php esc_html_e( 'View all', 'flexd' ); ?> →
			</a>
		</div>

		<div class="grid grid--compact bleed">
			<?php foreach ( array_values( $flexd_404_picks ) as $flexd_index => $flexd_id ) : ?>
				<?php
				$flexd_product = wc_get_product( $flexd_id );
				if ( ! $flexd_product ) {
					continue;
				}
				get_template_part(
					'template-parts/product-card',
					null,
					array(
						'product' => $flexd_product,
						'index'   => $flexd_index,
						'compact' => true,
					)
				);
				?>
			<?php endforeach; ?>
			<?php flexd_grid_fillers( count( $flexd_404_picks ) ); ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
