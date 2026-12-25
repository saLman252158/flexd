<?php
/**
 * Product card — the contact-sheet grid cell.
 *
 * Figma: PLP `cell / …` 53:4 — 360x593, zero gutter, 1px hairline separators.
 *   img  360x480, padding 16, category tag bottom-left, lime quick-add
 *        bottom-right (40x40, full radius)
 *   cap  360x113, padding 16/18/22/18, 6px gaps:
 *        NN — NAME (12.5 Medium, tracking 1)
 *        in the spirit of … (11 Regular, On Surface Variant)
 *        ★ rating · 3.5 / 6 / 10 ml (10.5 Regular)
 *        FROM ৳ 280 (11 Medium, tracking 1)
 *
 * Args: product (WC_Product), index (int, 0-based position in this grid),
 *       position (int, optional 0-based position in the whole listing — used for
 *       the number when a product has no catalogue sequence, so page 2 does not
 *       restart at 01), compact (bool), by_slot (bool — number every card by its
 *       slot rather than its catalogue sequence; for shuffled grids).
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

$card_product = $args['product'] ?? null;
if ( ! $card_product instanceof WC_Product ) {
	return;
}

$card_index   = (int) ( $args['index'] ?? 0 );
$card_pos     = (int) ( $args['position'] ?? $card_index );
$card_compact = (bool) ( $args['compact'] ?? false );

/*
 * Placeholder art direction until real photography lands: Figma alternates the
 * image blocks between Inverse Surface and Surface Container Highest, dark in
 * the 1st and 4th cell of each row of four.
 */
$card_dark = in_array( $card_index % 4, array( 0, 3 ), true );

// A shuffled grid (Home) numbers by slot, since catalogue numbers would land
// out of order; everywhere else the oil keeps its catalogue number.
$card_seq   = (int) get_post_meta( $card_product->get_id(), '_flexd_sequence', true );
$card_label = sprintf( '%02d', $card_seq > 0 && $card_seq < 90 && empty( $args['by_slot'] ) ? $card_seq : $card_pos + 1 );

$card_terms    = get_the_terms( $card_product->get_id(), 'product_cat' );
$card_category = ( $card_terms && ! is_wp_error( $card_terms ) ) ? $card_terms[0]->name : '';

$card_inspired = (string) get_post_meta( $card_product->get_id(), '_flexd_inspired_by', true );

/*
 * A combo evokes several originals at once, so it has no single "in the spirit
 * of" line. What a buyer actually needs to know is which oils are in the box —
 * that goes on the same line, which also stops the card leaving a blank gap
 * there and knocking the price out of line with its neighbours.
 */
$card_contents = (string) get_post_meta( $card_product->get_id(), '_flexd_combo_contents', true );
$card_quick    = flexd_add_to_cart_url( $card_product, '6 ml' );

/*
 * A build-your-own set cannot be quick-added — the customer has to pick the
 * oils on its page first — so its + is a plain link there.
 */
$card_pool    = flexd_combo_pool( $card_product );
$card_bottles = $card_pool ? flexd_combo_bottles( $card_product ) : 0;
$card_image_id = $card_product->get_image_id();

/*
 * Launch discount. The prices are real Woo sale prices (inc/discount.php), so
 * "from" already quotes the discounted figure — what the card has to add is the
 * old price beside it and the size of the cut, or the markdown is invisible and
 * the shopper never learns there is one. Read off the product rather than the
 * saved percentage so a hand-set sale price on one oil is labelled honestly too.
 */
$card_now     = (float) $card_product->get_variation_price( 'min' );
$card_was     = (float) $card_product->get_variation_regular_price( 'min' );
$card_off     = ( $card_was > 0 && $card_now < $card_was ) ? (int) round( ( 1 - $card_now / $card_was ) * 100 ) : 0;
?>
<article class="card<?php echo $card_compact ? ' card--compact' : ''; ?>">

	<div class="card__media<?php echo $card_dark ? ' card__media--dark' : ''; ?>">
		<?php
		// Real photography when it exists; the frame's alternating dark/paper
		// placeholder tone shows through until then.
		if ( $card_image_id ) {
			echo wp_get_attachment_image(
				$card_image_id,
				'woocommerce_single',
				false,
				array( 'class' => 'card__img', 'loading' => 'lazy' )
			);
		}
		?>
		<a class="card__media-link" href="<?php echo esc_url( $card_product->get_permalink() ); ?>">
			<span class="visually-hidden"><?php echo esc_html( $card_product->get_name() ); ?></span>
		</a>

		<?php if ( $card_category ) : ?>
			<span class="card__tag"><?php echo esc_html( $card_category ); ?></span>
		<?php endif; ?>

		<?php if ( $card_off > 0 ) : ?>
			<?php /* Ink, not lime: lime is reserved for CTAs and the quick-add (CLAUDE.md rule 2). */ ?>
			<span class="card__off<?php echo ( $card_dark && ! $card_image_id ) ? ' card__off--invert' : ''; ?>">
				<?php
				/* translators: %d: percentage off. */
				printf( esc_html__( '%d%% OFF', 'flexd' ), $card_off );
				?>
			</span>
		<?php endif; ?>

		<?php if ( $card_pool ) : ?>
			<a class="card__add" href="<?php echo esc_url( $card_product->get_permalink() ); ?>"
				aria-label="<?php echo esc_attr( sprintf( __( 'Build your %s', 'flexd' ), $card_product->get_name() ) ); ?>">
				<span aria-hidden="true">+</span>
			</a>
		<?php elseif ( $card_quick ) : ?>
			<?php
			/*
			 * The href adds the item and lands on the PDP, which is the correct
			 * no-JS behaviour but wrong when it works — tapping + should drop the
			 * oil in the bag and leave you on the grid. cart.js intercepts this,
			 * adds over AJAX and flies a thumbnail to the bag; the data-* values
			 * are what it posts.
			 */
			?>
			<a class="card__add"
				href="<?php echo esc_url( $card_quick ); ?>"
				data-flexd-add
				data-product="<?php echo esc_attr( $card_product->get_id() ); ?>"
				data-variation="<?php echo esc_attr( flexd_variation_id_for_size( $card_product, '6 ml' ) ); ?>"
				aria-label="<?php echo esc_attr( sprintf( __( 'Add %s, 6 ml, to bag', 'flexd' ), $card_product->get_name() ) ); ?>">
				<span aria-hidden="true">+</span>
			</a>
		<?php endif; ?>
	</div>

	<div class="card__cap">
		<a class="card__name" href="<?php echo esc_url( $card_product->get_permalink() ); ?>">
			<?php echo esc_html( $card_label . ' — ' . $card_product->get_name() ); ?>
		</a>

		<?php if ( $card_inspired ) : ?>
			<p class="card__spirit">
				<?php
				/* translators: %s: the fragrance this oil is inspired by. */
				printf( esc_html__( 'in the spirit of %s', 'flexd' ), esc_html( strtolower( $card_inspired ) ) );
				?>
			</p>
		<?php elseif ( $card_contents ) : ?>
			<p class="card__spirit"><?php echo esc_html( strtolower( $card_contents ) ); ?></p>
		<?php elseif ( $card_pool ) : ?>
			<p class="card__spirit">
				<?php
				echo esc_html(
					sprintf(
						/* translators: 1: number of bottles, 2: men's or women's. */
						__( 'pick any %1$d of the %2$s + unisex oils', 'flexd' ),
						$card_bottles,
						'male' === $card_pool ? __( 'men\'s', 'flexd' ) : __( 'women\'s', 'flexd' )
					)
				);
				?>
			</p>
		<?php else : ?>
			<p class="card__spirit card__spirit--none" aria-hidden="true">&nbsp;</p>
		<?php endif; ?>

		<?php if ( ! $card_compact ) : ?>
		<p class="card__meta">
			<?php
			/*
			 * Ratings come from real reviews the owner enters by hand
			 * (DECISIONS.md #10), so the star is omitted entirely until a
			 * product actually has one — no invented 4.8s.
			 */
			if ( $card_product->get_rating_count() > 0 ) :
				?>
				<span class="card__rating">★ <?php echo esc_html( number_format( (float) $card_product->get_average_rating(), 1 ) ); ?></span>
				<span class="card__sep">·</span>
			<?php endif; ?>
			<span>
				<?php
				if ( $card_pool ) {
					// Only the sizes this set is priced at ("10 ml", "3.5 / 6 ml").
					$card_sizes = array_map( static fn( $s ) => str_replace( ' ml', '', $s ), $card_product->get_attribute( 'pa_size' ) ? explode( ', ', $card_product->get_attribute( 'pa_size' ) ) : array() );
					echo esc_html( implode( ' / ', $card_sizes ) . ' ml' );
				} else {
					esc_html_e( '3.5 / 6 / 10 ml', 'flexd' );
				}
				?>
			</span>
		</p>
		<?php endif; ?>

		<p class="card__price">
			<?php
			/* translators: %s: the lowest price across the sizes. */
			printf( esc_html__( 'FROM %s', 'flexd' ), wp_kses_post( wc_price( $card_now ) ) );
			?>
			<?php if ( $card_off > 0 ) : ?>
				<del class="card__was">
					<span class="visually-hidden"><?php esc_html_e( 'was ', 'flexd' ); ?></span>
					<?php echo wp_kses_post( wc_price( $card_was ) ); ?>
				</del>
			<?php endif; ?>
		</p>
	</div>

</article>
