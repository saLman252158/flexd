<?php
/**
 * PDP sections 01–03, below the hero split.
 *
 * Figma (PDP / Desktop / 1440):
 *   01 On <product>   72:50  1440x720 — the sillage collision band
 *   02 Reviews        72:58  1440x378
 *   03 Wears well with 73:85 1440x642 — 4 cross-sell cells, 360x550
 *
 * The collision band is the signature motif (CLAUDE.md rule 9): the word
 * "sillage" is split, "sil" sitting on paper in dark ink and "lage" landing on
 * the dark photo block in light ink.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

$sec_product = $args['product'] ?? null;
if ( ! $sec_product instanceof WC_Product ) {
	return;
}

$sec_id = $sec_product->get_id();
?>

<section class="collide">
	<p class="collide__eyebrow">
		<span>01</span>
		<span>
			<?php
			/* translators: %s: product name. */
			printf( esc_html__( 'ON %s', 'flexd' ), esc_html( strtoupper( $sec_product->get_name() ) ) );
			?>
		</span>
	</p>

	<div class="collide__photo">
		<?php
		// One shared wrist macro for every product (flexd_skin_fig_id()); until
		// it is imported the block keeps its flat dark fill.
		$sec_skin = flexd_skin_fig_id();
		if ( $sec_skin ) {
			echo wp_get_attachment_image(
				$sec_skin,
				'full',
				false,
				array(
					'class'   => 'collide__img collide__img--skin',
					'loading' => 'lazy',
					'alt'     => '',
					'sizes'   => '(max-width: 899px) 62vw, 44vw',
				)
			);
		}
		?>
		<span class="collide__fig"><?php esc_html_e( 'FIG. 02 — ON SKIN, 4H', 'flexd' ); ?></span>
	</div>

	<span class="collide__word collide__word--paper" aria-hidden="true">sil</span>
	<span class="collide__word collide__word--dark" aria-hidden="true">lage</span>

	<p class="collide__body">
		<?php
		printf(
			/* translators: %s: product name. */
			esc_html__( "Sillage is the trail a scent leaves in a room after you've left it. %s keeps its close — a wrist's width, not a doorway. There's no alcohol to throw it across the room; the oil sits on warm skin and stays put, quietly, until you wash it off. Built for people who want to be noticed by the one beside them, not the twelve across the room.", 'flexd' ),
			esc_html( flexd_name_in_prose( $sec_product->get_name() ) )
		);
		?>
	</p>
</section>

<?php
// All approved reviews. The first two show as cards (Figma 72:58); any beyond
// that sit inside a native <details> the "read all" summary opens — no JS, and
// the link is never a dead anchor.
$sec_reviews = get_comments(
	array(
		'post_id' => $sec_id,
		'status'  => 'approve',
		'type'    => 'review',
	)
);
$sec_count   = (int) $sec_product->get_review_count();
$sec_visible = array_slice( $sec_reviews, 0, 2 );
$sec_rest    = array_slice( $sec_reviews, 2 );

/**
 * One review card.
 *
 * @param WP_Comment $review Review comment.
 */
$sec_card = static function ( $review ) {
	$rating = (int) get_comment_meta( $review->comment_ID, 'rating', true );
	?>
	<article class="review">
		<div class="review__head">
			<span class="review__avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $review->comment_author, 0, 1 ) ); ?></span>
			<div>
				<p class="review__name"><?php echo esc_html( $review->comment_author ); ?></p>
				<p class="review__meta">
					<?php
					echo esc_html__( 'Verified', 'flexd' ) . ' · ';
					printf(
						/* translators: %s: human-readable time difference. */
						esc_html__( '%s ago', 'flexd' ),
						esc_html( human_time_diff( strtotime( $review->comment_date_gmt ) ) )
					);
					?>
				</p>
			</div>
			<?php if ( $rating ) : ?>
				<span class="stars stars--sm" aria-hidden="true">
					<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
						<span class="star<?php echo $i <= $rating ? ' star--on' : ''; ?>">★</span>
					<?php endfor; ?>
				</span>
			<?php endif; ?>
		</div>
		<p class="review__body"><?php echo esc_html( $review->comment_content ); ?></p>
	</article>
	<?php
};
?>
<section class="reviews" id="reviews">
	<div class="wrap">
		<div class="reviews__head">
			<p class="reviews__label">
				<span>02</span>
				<span>
					<?php
					if ( $sec_count > 0 ) {
						printf(
							/* translators: 1: average rating, 2: review count. */
							esc_html__( 'REVIEWS · ★ %1$s · %2$d', 'flexd' ),
							esc_html( number_format( (float) $sec_product->get_average_rating(), 1 ) ),
							(int) $sec_count
						);
					} else {
						esc_html_e( 'REVIEWS', 'flexd' );
					}
					?>
				</span>
			</p>
			<a class="reviews__write" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Share yours', 'flexd' ); ?> →</a>
		</div>

		<?php if ( $sec_visible ) : ?>
			<div class="reviews__cards">
				<?php foreach ( $sec_visible as $sec_review ) : ?>
					<?php $sec_card( $sec_review ); ?>
				<?php endforeach; ?>
			</div>

			<?php if ( $sec_rest ) : ?>
				<details class="reviews__more">
					<summary class="reviews__all">
						<?php
						/* translators: %d: total number of reviews. */
						printf( esc_html__( 'Read all %d reviews', 'flexd' ), (int) $sec_count );
						?>
					</summary>
					<div class="reviews__cards reviews__cards--rest">
						<?php foreach ( $sec_rest as $sec_review ) : ?>
							<?php $sec_card( $sec_review ); ?>
						<?php endforeach; ?>
					</div>
				</details>
			<?php endif; ?>

		<?php else : ?>
			<p class="reviews__empty">
				<?php esc_html_e( 'No reviews yet. If you have worn this one, tell us how it sat.', 'flexd' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php
/*
 * Cross-sells. Uses the product's configured upsells when the owner sets them,
 * otherwise falls back to four other scents from the same category.
 */
$sec_related = $sec_product->get_upsell_ids();

if ( count( $sec_related ) < 4 ) {
	$sec_terms = wp_get_post_terms( $sec_id, 'product_cat', array( 'fields' => 'ids' ) );
	$sec_fill  = wc_get_products(
		array(
			'limit'    => 4,
			'exclude'  => array_merge( array( $sec_id ), $sec_related ),
			'category' => wp_list_pluck( get_terms( array( 'include' => $sec_terms, 'taxonomy' => 'product_cat' ) ), 'slug' ),
			'orderby'  => 'rand',
			'return'   => 'ids',
		)
	);
	$sec_related = array_merge( $sec_related, $sec_fill );
}

$sec_related = array_slice( array_unique( $sec_related ), 0, 4 );
?>
<?php if ( $sec_related ) : ?>
	<section class="crossell">
		<div class="wrap crossell__head">
			<p class="crossell__label">
				<span>03</span>
				<span><?php esc_html_e( 'Wears well with', 'flexd' ); ?></span>
			</p>
			<a class="crossell__all" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				<?php esc_html_e( 'View all', 'flexd' ); ?> →
			</a>
		</div>

		<div class="grid grid--compact bleed">
			<?php foreach ( array_values( $sec_related ) as $sec_index => $sec_related_id ) : ?>
				<?php
				$sec_related_product = wc_get_product( $sec_related_id );
				if ( ! $sec_related_product ) {
					continue;
				}
				get_template_part(
					'template-parts/product-card',
					null,
					array(
						'product' => $sec_related_product,
						'index'   => $sec_index,
						'compact' => true,
					)
				);
				?>
			<?php endforeach; ?>
			<?php flexd_grid_fillers( count( $sec_related ) ); ?>
		</div>
	</section>
<?php endif; ?>
