<?php
/**
 * PDP detail accordions.
 *
 * Figma 71:37 — 56px rows separated by 1px Outline Variant rules, label
 * 12px Medium tracking 1.4, +/− at the right. SCENT NOTES opens by default.
 *
 * Scent notes render as Top / Heart / Base rows of pill chips (DECISIONS.md #9,
 * Figma component 29:24). Notes live in product meta so the owner can fill them
 * in from wp-admin; where a product has none the accordion falls back to the
 * inspired-by line rather than inventing a note pyramid.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

$acc_product = $args['product'] ?? null;
if ( ! $acc_product instanceof WC_Product ) {
	return;
}

$acc_id       = $acc_product->get_id();
$acc_inspired = (string) get_post_meta( $acc_id, '_flexd_inspired_by', true );

$acc_notes = array(
	__( 'Top', 'flexd' )   => array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $acc_id, '_flexd_notes_top', true ) ) ) ),
	__( 'Heart', 'flexd' ) => array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $acc_id, '_flexd_notes_heart', true ) ) ) ),
	__( 'Base', 'flexd' )  => array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $acc_id, '_flexd_notes_base', true ) ) ) ),
);
$acc_has_notes = (bool) array_filter( $acc_notes );
?>
<div class="acc">

	<details class="acc__row" open>
		<summary class="acc__head"><?php esc_html_e( 'Scent notes', 'flexd' ); ?></summary>
		<div class="acc__body">
			<?php if ( $acc_has_notes ) : ?>
				<?php foreach ( $acc_notes as $acc_stage => $acc_list ) : ?>
					<?php if ( $acc_list ) : ?>
						<div class="notes">
							<p class="notes__stage"><?php echo esc_html( $acc_stage ); ?></p>
							<div class="notes__chips">
								<?php foreach ( $acc_list as $acc_note ) : ?>
									<span class="chip"><?php echo esc_html( $acc_note ); ?></span>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php elseif ( $acc_inspired ) : ?>
				<p class="acc__text">
					<?php
					/* translators: %s: the fragrance this oil is inspired by. */
					printf( esc_html__( 'In the spirit of %s. Full note breakdown coming soon.', 'flexd' ), esc_html( $acc_inspired ) );
					?>
				</p>
			<?php else : ?>
				<p class="acc__text"><?php esc_html_e( 'Note breakdown coming soon.', 'flexd' ); ?></p>
			<?php endif; ?>
		</div>
	</details>

	<details class="acc__row">
		<summary class="acc__head"><?php esc_html_e( 'How it wears', 'flexd' ); ?></summary>
		<div class="acc__body">
			<p class="acc__text">
				<?php esc_html_e( 'Undiluted extrait — apply to pulse points, not sprayed. A little carries; expect it to sit close to the skin and last through the day.', 'flexd' ); ?>
			</p>
		</div>
	</details>

	<details class="acc__row">
		<summary class="acc__head"><?php esc_html_e( 'Ingredients', 'flexd' ); ?></summary>
		<div class="acc__body">
			<p class="acc__text">
				<?php esc_html_e( 'Perfume oil concentrate in a carrier base. No alcohol. Keep away from direct sunlight.', 'flexd' ); ?>
			</p>
		</div>
	</details>

	<details class="acc__row">
		<summary class="acc__head"><?php esc_html_e( 'Delivery & returns', 'flexd' ); ?></summary>
		<div class="acc__body">
			<p class="acc__text">
				<?php esc_html_e( 'Delivery is ৳ 70 inside Dhaka and ৳ 120 outside, set automatically from your address. Free on the two 6-bottle combo packs. Cash on delivery available on every order — nothing is charged until it arrives.', 'flexd' ); ?>
			</p>
			<p class="acc__text">
				<?php esc_html_e( 'Not your vibe? Within 7 days of delivery you can exchange it for another oil in the same size, if no more than 1 ml (3.5 ml bottle) or 2 ml (6 or 10 ml) has been used — the rider brings the new bottle and takes the first one back. Unused, undamaged oils can be returned for a refund within 7 days.', 'flexd' ); ?>
			</p>
		</div>
	</details>

</div>
