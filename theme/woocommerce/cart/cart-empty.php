<?php
/**
 * Cart — empty state.
 *
 * Figma: Cart / Empty state 80:151 — centred, `your bag is empty` at 104px
 * Thin, two-line body, and the lime CTA PILL (full radius, unlike the sharp
 * checkout buttons).
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );

$empty_total = (int) wp_count_posts( 'product' )->publish;
?>
<div class="bag-empty">
	<p class="bag-empty__eyebrow"><?php esc_html_e( 'Bag · Empty', 'flexd' ); ?></p>

	<h1 class="display bag-empty__heading"><?php esc_html_e( 'your bag is empty', 'flexd' ); ?></h1>

	<p class="bag-empty__body">
		<?php
		printf(
			/* translators: %s: catalogue size, spelled out. */
			esc_html__( 'Nothing here yet — the collection is %s oils deep, each in 3.5, 6 and 10 ml.', 'flexd' ),
			esc_html( flexd_spell_number( $empty_total ) )
		);
		?>
	</p>

	<a class="btn btn--pill" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
		<?php esc_html_e( 'Shop the collection', 'flexd' ); ?> →
	</a>
</div>
