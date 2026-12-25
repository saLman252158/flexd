<?php
/**
 * PDP.
 *
 * Figma: PDP / Desktop / 1440 → 70:3, buy column 70:39.
 *   Breadcrumb  70:29  1440x52
 *   Hero split  70:32  1440x1299 — gallery 840 wide, buy column 600
 *   Buy column  padding 56/96/64/64, content width 440
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	global $product;

	if ( ! $product instanceof WC_Product ) {
		continue;
	}

	$pdp_seq      = (int) get_post_meta( $product->get_id(), '_flexd_sequence', true );
	$pdp_label    = sprintf( '%02d', $pdp_seq > 0 && $pdp_seq < 90 ? $pdp_seq : 1 );
	$pdp_inspired = (string) get_post_meta( $product->get_id(), '_flexd_inspired_by', true );

	$pdp_terms    = get_the_terms( $product->get_id(), 'product_cat' );
	$pdp_category = ( $pdp_terms && ! is_wp_error( $pdp_terms ) ) ? $pdp_terms[0]->name : '';

	// Build-your-own combo: the customer fills the box below the size picker.
	$pdp_pool    = flexd_combo_pool( $product );
	$pdp_bottles = $pdp_pool ? flexd_combo_bottles( $product ) : 0;
	$pdp_free    = 'yes' === get_post_meta( $product->get_id(), '_flexd_free_delivery', true );

	// Size variations in catalogue order (3.5 / 6 / 10 ml).
	$pdp_sizes = array();
	foreach ( array( '3.5 ml', '6 ml', '10 ml' ) as $pdp_size ) {
		$pdp_vid = flexd_variation_id_for_size( $product, $pdp_size );
		if ( $pdp_vid ) {
			$pdp_variation      = wc_get_product( $pdp_vid );
			$pdp_sizes[ $pdp_size ] = array(
				'id'      => $pdp_vid,
				'price'   => $pdp_variation->get_price(),
				// The pre-discount price, carried per size so the struck figure
				// changes with the size picker like everything else does.
				'regular' => $pdp_variation->is_on_sale() ? $pdp_variation->get_regular_price() : '',
				'slug'    => sanitize_title( $pdp_size ),
				'stock'   => $pdp_variation->is_in_stock(),
			);
		}
	}

	if ( ! $pdp_sizes ) {
		// A product with no usable size variations cannot be bought — show the
		// story sections but not a broken buy form.
		get_footer();
		return;
	}

	// Preselect 6 ml, but only if it is in stock; otherwise the first size that
	// is. If every size is sold out, 6 ml (or the first) stays selected so the
	// page still renders — the buttons below are disabled in that case.
	$pdp_in_stock = array_keys( array_filter( $pdp_sizes, static function ( $s ) {
		return $s['stock'];
	} ) );

	if ( isset( $pdp_sizes['6 ml'] ) && $pdp_sizes['6 ml']['stock'] ) {
		$pdp_default = '6 ml';
	} elseif ( $pdp_in_stock ) {
		$pdp_default = $pdp_in_stock[0];
	} else {
		$pdp_default = isset( $pdp_sizes['6 ml'] ) ? '6 ml' : array_key_first( $pdp_sizes );
	}

	$pdp_sold_out = empty( $pdp_in_stock );
	?>

	<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'flexd' ); ?>">
		<div class="wrap breadcrumb__inner">
			<span>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'flexd' ); ?></a>
				<?php if ( $pdp_category ) : ?>
					/ <?php echo esc_html( mb_strtoupper( $pdp_category, 'UTF-8' ) ); ?>
				<?php endif; ?>
				/ <?php echo esc_html( $pdp_label . ' — ' . $product->get_name() ); ?>
			</span>

			<?php
			$pdp_prev = get_previous_post_link( '%link', __( '← PREV', 'flexd' ) );
			$pdp_next = get_next_post_link( '%link', __( 'NEXT →', 'flexd' ) );
			?>
			<?php if ( $pdp_prev || $pdp_next ) : ?>
				<span class="breadcrumb__nav">
					<?php echo wp_kses_post( $pdp_prev ); ?>
					<?php echo $pdp_prev && $pdp_next ? '<span class="breadcrumb__dot">·</span>' : ''; ?>
					<?php echo wp_kses_post( $pdp_next ); ?>
				</span>
			<?php endif; ?>
		</div>
	</nav>

	<div class="pdp">

		<?php
		/*
		 * Gallery. Three slots keeping the frame's rhythm — one tall block and
		 * two half blocks — but each slot now belongs to a SIZE, not a position
		 * in the gallery: 6 ml is the product image, 3.5 ml and 10 ml are the
		 * first two gallery images (flexd_pdp_size_shots).
		 *
		 * The tall slot always shows the selected size, so picking 3.5 ml or
		 * 10 ml swaps the hero photo. Every arrangement is pre-rendered into
		 * data-pdp-shots so assets/js/pdp.js can swap without a round trip; the
		 * server renders the default arrangement, so with JS off the page is
		 * still correct for the preselected size.
		 */
		$pdp_size_shots = flexd_pdp_size_shots( $product );
		$pdp_featured   = (int) $product->get_image_id();
		$pdp_slots      = array( 'pdp__shot--tall', '', 'pdp__shot--dark' );

		$pdp_render_slot = static function ( $id, $i ) use ( $pdp_slots ) {
			$slot = $pdp_slots[ $i ] ?? '';
			$dark = ( 0 === $i || 2 === $i ) ? ' pdp__shot--dark' : '';

			$html = '<div class="pdp__shot' . esc_attr( $slot ? ' ' . $slot : '' ) . esc_attr( $id ? '' : $dark ) . '">';

			if ( $id ) {
				/*
				 * .pdp has no max-width — .pdp__gallery is a flat 840fr of the
				 * 840fr/600fr split, i.e. 58.3% of the viewport above 899px, 100%
				 * at or below it (components.css). Requesting the 'woocommerce_single'
				 * size (600px) makes WordPress default `sizes` to a flat "600px",
				 * which is correct at nothing — on a non-retina screen wider than
				 * ~1030px the browser was fetching a 600px file and stretching it
				 * across an 840–1120px box, which is what read as "blurry". The tall
				 * hero spans the whole gallery; the two small shots are half of it.
				 */
				$pdp_shot_sizes = 0 === $i
					? '(max-width: 899px) 100vw, 58.3vw'
					: '(max-width: 899px) 50vw, 29.2vw';

				$html .= wp_get_attachment_image(
					$id,
					'woocommerce_single',
					false,
					array(
						'class'   => 'pdp__img',
						'loading' => 0 === $i ? 'eager' : 'lazy',
						'sizes'   => $pdp_shot_sizes,
					)
				);
			}

			return $html . '</div>';
		};

		// One pre-rendered arrangement per size, for the JS swap.
		$pdp_shot_map = array();

		foreach ( array_keys( $pdp_size_shots ) as $pdp_size_key ) {
			$pdp_ids = flexd_pdp_slot_ids( $pdp_size_shots, $pdp_size_key, $pdp_featured );

			$pdp_shot_map[ sanitize_title( $pdp_size_key ) ] = array_map(
				$pdp_render_slot,
				$pdp_ids,
				array_keys( $pdp_ids )
			);
		}
		?>

		<div class="pdp__gallery" data-pdp-gallery
			data-pdp-shots="<?php echo esc_attr( wp_json_encode( $pdp_shot_map ) ); ?>">
			<?php
			foreach ( flexd_pdp_slot_ids( $pdp_size_shots, $pdp_default, $pdp_featured ) as $pdp_i => $pdp_shot_id ) {
				echo $pdp_render_slot( $pdp_shot_id, $pdp_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from wp_get_attachment_image and escaped attributes above.
			}
			?>
		</div>

		<div class="pdp__buy">
			<p class="pdp__eyebrow"><?php echo esc_html( $pdp_label . ' — ' . $product->get_name() ); ?></p>

			<h1 class="display pdp__title"><?php echo esc_html( strtolower( $product->get_name() ) ); ?></h1>

			<p class="pdp__meta">
				<?php
				echo esc_html( mb_strtoupper( $pdp_category, 'UTF-8' ) );

				if ( $pdp_inspired ) {
					echo ' · ' . esc_html( mb_strtoupper( $pdp_inspired, 'UTF-8' ) );
				} elseif ( $pdp_pool ) {
					printf(
						' · %s',
						esc_html(
							sprintf(
								/* translators: 1: number of bottles, 2: MEN or WOMEN. */
								__( 'PICK ANY %1$d · %2$s + UNISEX', 'flexd' ),
								$pdp_bottles,
								'male' === $pdp_pool ? __( 'MEN', 'flexd' ) : __( 'WOMEN', 'flexd' )
							)
						)
					);
				} else {
					// A combo has no single inspiration; name what is in the box.
					$pdp_contents = (string) get_post_meta( $product->get_id(), '_flexd_combo_contents', true );

					if ( $pdp_contents ) {
						echo ' · ' . esc_html( mb_strtoupper( $pdp_contents, 'UTF-8' ) );
					}
				}
				?>
			</p>

			<?php if ( $product->get_short_description() ) : ?>
				<div class="pdp__desc"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
			<?php endif; ?>

			<?php if ( $product->get_rating_count() > 0 ) : ?>
				<p class="pdp__rating">
					<span class="stars" aria-hidden="true">
						<?php
						$pdp_avg = (float) $product->get_average_rating();
						for ( $i = 1; $i <= 5; $i++ ) {
							printf( '<span class="star%s">★</span>', $i <= round( $pdp_avg ) ? ' star--on' : '' );
						}
						?>
					</span>
					<span class="pdp__rating-count">
						<?php echo esc_html( number_format( $pdp_avg, 1 ) ); ?>
						(<?php echo esc_html( $product->get_rating_count() ); ?>)
					</span>
				</p>
			<?php endif; ?>

			<p class="pdp__price">
				<span data-pdp-price><?php echo wp_kses_post( wc_price( $pdp_sizes[ $pdp_default ]['price'] ) ); ?></span>
				<?php
				// Struck old price + the size of the cut, matching the card.
				$pdp_was = $pdp_sizes[ $pdp_default ]['regular'];
				$pdp_off = $pdp_was ? (int) round( ( 1 - (float) $pdp_sizes[ $pdp_default ]['price'] / (float) $pdp_was ) * 100 ) : 0;
				?>
				<del class="pdp__was" data-pdp-was<?php echo $pdp_was ? '' : ' hidden'; ?>>
					<span class="visually-hidden"><?php esc_html_e( 'was ', 'flexd' ); ?></span>
					<span data-pdp-was-amount><?php echo $pdp_was ? wp_kses_post( wc_price( $pdp_was ) ) : ''; ?></span>
				</del>
				<span class="pdp__off" data-pdp-off<?php echo $pdp_off ? '' : ' hidden'; ?>>
					<?php
					/* translators: %d: percentage off. */
					echo $pdp_off ? esc_html( sprintf( __( '%d%% OFF', 'flexd' ), $pdp_off ) ) : '';
					?>
				</span>
			</p>
			<p class="pdp__price-note">
				<span data-pdp-size-label><?php echo esc_html( $pdp_default ); ?></span>
				<?php if ( $pdp_bottles ) : ?>
					· <?php
					/* translators: %d: number of bottles. */
					echo esc_html( sprintf( __( 'extrait · price for all %d bottles at selected size', 'flexd' ), $pdp_bottles ) );
					?>
				<?php else : ?>
					· <?php esc_html_e( 'extrait · price shown for selected size', 'flexd' ); ?>
				<?php endif; ?>
			</p>

			<?php
			// A refused add (an unfilled combo set with JS off, a size gone out
			// of stock) lands back here — say why, or the click looks ignored.
			if ( function_exists( 'wc_print_notices' ) ) {
				wc_print_notices();
			}
			?>

			<form class="pdp__form" method="post" enctype="multipart/form-data"
				action="<?php echo esc_url( $product->get_permalink() ); ?>">

				<p class="pdp__size-label"><?php esc_html_e( 'Size', 'flexd' ); ?></p>

				<div class="sizes" role="radiogroup" aria-label="<?php esc_attr_e( 'Size', 'flexd' ); ?>">
					<?php foreach ( $pdp_sizes as $pdp_size => $pdp_data ) : ?>
						<label class="size<?php echo $pdp_size === $pdp_default ? ' size--on' : ''; ?><?php echo $pdp_data['stock'] ? '' : ' size--out'; ?>">
							<input type="radio" name="attribute_pa_size"
								value="<?php echo esc_attr( $pdp_data['slug'] ); ?>"
								data-variation="<?php echo esc_attr( $pdp_data['id'] ); ?>"
								data-price="<?php echo esc_attr( wp_strip_all_tags( wc_price( $pdp_data['price'] ) ) ); ?>"
								data-was="<?php echo esc_attr( $pdp_data['regular'] ? wp_strip_all_tags( wc_price( $pdp_data['regular'] ) ) : '' ); ?>"
								data-off="<?php echo esc_attr( $pdp_data['regular'] ? (string) (int) round( ( 1 - (float) $pdp_data['price'] / (float) $pdp_data['regular'] ) * 100 ) : '' ); ?>"
								data-size="<?php echo esc_attr( $pdp_size ); ?>"
								<?php checked( $pdp_size, $pdp_default ); ?>
								<?php disabled( ! $pdp_data['stock'] ); ?>>
							<span class="size__name"><?php echo esc_html( $pdp_size ); ?></span>
							<span class="size__price">
								<?php echo wp_kses_post( wc_price( $pdp_data['price'] ) ); ?>
								<?php if ( $pdp_data['regular'] ) : ?>
									<del><?php echo wp_kses_post( wc_price( $pdp_data['regular'] ) ); ?></del>
								<?php endif; ?>
							</span>
						</label>
					<?php endforeach; ?>
				</div>

				<?php if ( $pdp_pool ) : ?>
					<?php
					/*
					 * One dropdown per bottle. The pool's own gender is listed first,
					 * then Unisex; the same oil may be picked more than once. With
					 * JS off the selects still post as flexd_pick[] and the server
					 * refuses an incomplete box (inc/combo-builder.php); pdp.js only
					 * adds the running "2 of 3 picked" and holds the buttons until full.
					 */
					$pdp_pool_groups = flexd_combo_pool_products( $pdp_pool );
					?>
					<div class="picks" data-pdp-picks data-pdp-bottles="<?php echo esc_attr( $pdp_bottles ); ?>">
						<p class="pdp__size-label picks__label">
							<span><?php esc_html_e( 'Your oils', 'flexd' ); ?></span>
							<span class="picks__count" data-pdp-picks-count aria-live="polite">
								<?php
								/* translators: %d: number of bottles. */
								echo esc_html( sprintf( __( '0 of %d picked', 'flexd' ), $pdp_bottles ) );
								?>
							</span>
						</p>

						<?php for ( $pdp_i = 1; $pdp_i <= $pdp_bottles; $pdp_i++ ) : ?>
							<label class="pick">
								<span class="pick__num"><?php echo esc_html( sprintf( '%02d', $pdp_i ) ); ?></span>
								<select class="pick__select" name="flexd_pick[]" required
									aria-label="<?php echo esc_attr( sprintf( __( 'Bottle %d', 'flexd' ), $pdp_i ) ); ?>">
									<option value=""><?php esc_html_e( 'Choose an oil', 'flexd' ); ?></option>
									<?php foreach ( $pdp_pool_groups as $pdp_group => $pdp_group_products ) : ?>
										<optgroup label="<?php echo esc_attr( $pdp_group ); ?>">
											<?php foreach ( $pdp_group_products as $pdp_oil ) : ?>
												<?php $pdp_oil_spirit = (string) get_post_meta( $pdp_oil->get_id(), '_flexd_inspired_by', true ); ?>
												<option value="<?php echo esc_attr( $pdp_oil->get_id() ); ?>">
													<?php
													echo esc_html( $pdp_oil->get_name() );
													echo $pdp_oil_spirit ? esc_html( ' — ' . strtolower( $pdp_oil_spirit ) ) : '';
													?>
												</option>
											<?php endforeach; ?>
										</optgroup>
									<?php endforeach; ?>
								</select>
							</label>
						<?php endfor; ?>

						<p class="picks__hint">
							<?php
							echo esc_html(
								'male' === $pdp_pool
									? __( 'Any of the men\'s or unisex oils. Repeats are fine — the same oil more than once is a valid set.', 'flexd' )
									: __( 'Any of the women\'s or unisex oils. Repeats are fine — the same oil more than once is a valid set.', 'flexd' )
							);
							?>
						</p>
					</div>
				<?php endif; ?>

				<?php if ( flexd_tester_offered( $product ) ) : ?>
					<?php
					/*
					 * Free 1 ml tester with every 10 ml (inc/offers.php). Drawn as one
					 * more combo-builder row so it reads as part of the same spec
					 * sheet. Shown only while 10 ml is selected — pdp.js toggles it;
					 * without JS it stays as rendered and a 10 ml line still gets a
					 * tester, packed as our pick.
					 */
					$pdp_tester_groups = flexd_tester_options( $product->get_id() );
					?>
					<div class="picks picks--tester" data-pdp-tester<?php echo '10 ml' === $pdp_default ? '' : ' hidden'; ?>>
						<p class="pdp__size-label picks__label">
							<span><?php esc_html_e( 'Free 1 ml tester', 'flexd' ); ?></span>
							<span class="picks__count"><?php esc_html_e( 'with 10 ml', 'flexd' ); ?></span>
						</p>

						<label class="pick pick--on">
							<span class="pick__num">+1</span>
							<select class="pick__select" name="flexd_tester"
								aria-label="<?php esc_attr_e( 'Free tester oil', 'flexd' ); ?>">
								<option value="0"><?php esc_html_e( 'Let FLEXD choose', 'flexd' ); ?></option>
								<?php foreach ( $pdp_tester_groups as $pdp_group => $pdp_group_products ) : ?>
									<optgroup label="<?php echo esc_attr( $pdp_group ); ?>">
										<?php foreach ( $pdp_group_products as $pdp_oil ) : ?>
											<?php $pdp_oil_spirit = (string) get_post_meta( $pdp_oil->get_id(), '_flexd_inspired_by', true ); ?>
											<option value="<?php echo esc_attr( $pdp_oil->get_id() ); ?>">
												<?php
												echo esc_html( $pdp_oil->get_name() );
												echo $pdp_oil_spirit ? esc_html( ' — ' . strtolower( $pdp_oil_spirit ) ) : '';
												?>
											</option>
										<?php endforeach; ?>
									</optgroup>
								<?php endforeach; ?>
							</select>
						</label>

						<p class="picks__hint"><?php esc_html_e( 'Every 10 ml comes with a 1 ml tester of another oil, free. Pick the one you want to try next.', 'flexd' ); ?></p>
					</div>
				<?php endif; ?>

				<div class="pdp__actions">
					<div class="qty">
						<button type="button" class="qty__btn" data-qty="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'flexd' ); ?>">−</button>
						<input class="qty__value" type="number" name="quantity" value="1" min="1" inputmode="numeric"
							aria-label="<?php esc_attr_e( 'Quantity', 'flexd' ); ?>">
						<button type="button" class="qty__btn" data-qty="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'flexd' ); ?>">+</button>
					</div>

					<button type="submit" class="btn btn--lime pdp__add" name="add-to-cart"
						data-flexd-add data-product="<?php echo esc_attr( $product->get_id() ); ?>"
						value="<?php echo esc_attr( $product->get_id() ); ?>" <?php disabled( $pdp_sold_out ); ?>>
						<span><?php echo $pdp_sold_out ? esc_html__( 'Sold out', 'flexd' ) : esc_html__( 'Add to cart', 'flexd' ); ?></span>
						<?php if ( ! $pdp_sold_out ) : ?>
							<span data-pdp-add-price>— <?php echo wp_kses_post( wc_price( $pdp_sizes[ $pdp_default ]['price'] ) ); ?></span>
						<?php endif; ?>
					</button>
				</div>

				<input type="hidden" name="variation_id" value="<?php echo esc_attr( $pdp_sizes[ $pdp_default ]['id'] ); ?>" data-pdp-variation>
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>">

				<?php if ( ! $pdp_sold_out ) : ?>
					<button type="submit" class="btn btn--outline pdp__cod" name="add-to-cart"
						value="<?php echo esc_attr( $product->get_id() ); ?>" formaction="<?php echo esc_url( wc_get_checkout_url() ); ?>">
						<?php esc_html_e( 'Buy with cash on delivery', 'flexd' ); ?>
					</button>
				<?php else : ?>
					<p class="pdp__soldout"><?php esc_html_e( 'Every size is out of stock right now. Message us on WhatsApp and we will tell you when it is back.', 'flexd' ); ?></p>
				<?php endif; ?>
			</form>

			<p class="pdp__trust">
				<?php
				echo $pdp_free
					? esc_html__( 'Free delivery anywhere in Bangladesh with this set · ships in 24h · 7-day exchange & returns', 'flexd' )
					: esc_html__( 'Delivery ৳ 70 in Dhaka, ৳ 120 outside · ships in 24h · 7-day exchange & returns', 'flexd' );
				?>
			</p>

			<?php get_template_part( 'template-parts/pdp-accordions', null, array( 'product' => $product ) ); ?>
		</div>

	</div>

	<?php get_template_part( 'template-parts/pdp-sections', null, array( 'product' => $product ) ); ?>


	<?php
endwhile;

get_footer();
