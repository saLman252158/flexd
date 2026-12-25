<?php
/**
 * Cart — filled state.
 *
 * Figma: Cart / Desktop / 1440 → Title 79:29, Columns 79:34.
 *   Title       padding 52/96/40/84, `your bag` at 132px Thin
 *   Columns     744 line items + 440 summary, 64px apart
 *   Line item   744x132 — 72x90 thumb (r8), info, line total, qty pill, Remove
 *   Summary     Subtotal / Delivery / Promo / rule / Total / CHECKOUT / COD
 *
 * The summary is the bespoke inline editorial one, not the M3 Order-summary
 * component (docs/COMPONENTS.md).
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

$cart_items = WC()->cart->get_cart();
$cart_qty   = WC()->cart->get_cart_contents_count();
$cart_lines = count( $cart_items );
?>

<div class="cart-title">
	<div class="wrap">
		<p class="cart-title__eyebrow">
			<span><?php esc_html_e( 'Bag', 'flexd' ); ?></span>
			<span>
				<?php
				// Counted separately so a bag of one does not read "1 ITEMS · 1 OILS".
				printf(
					/* translators: 1: item count with its noun, 2: oil count with its noun. */
					esc_html__( '%1$s · %2$s', 'flexd' ),
					esc_html(
						sprintf(
							/* translators: %d: total item count. */
							_n( '%d ITEM', '%d ITEMS', $cart_qty, 'flexd' ),
							(int) $cart_qty
						)
					),
					esc_html(
						sprintf(
							/* translators: %d: number of distinct oils. */
							_n( '%d OIL', '%d OILS', $cart_lines, 'flexd' ),
							(int) $cart_lines
						)
					)
				);
				?>
			</span>
		</p>
		<h1 class="display cart-title__heading"><?php esc_html_e( 'your bag', 'flexd' ); ?></h1>
	</div>
</div>

<div class="wrap cart-cols">

	<form class="cart-items" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<div class="cart-items__head">
			<span><?php esc_html_e( 'Item', 'flexd' ); ?></span>
			<span><?php esc_html_e( 'Qty · Total', 'flexd' ); ?></span>
		</div>

		<?php do_action( 'woocommerce_before_cart_contents' ); ?>

		<?php
		foreach ( $cart_items as $cart_item_key => $cart_item ) :
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				continue;
			}

			$permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			$size      = $_product->get_attribute( 'pa_size' );
			?>
			<div class="line">
				<div class="line__thumb">
					<?php
					$thumb = $_product->get_image( 'woocommerce_thumbnail', array( 'class' => 'line__img' ) );
					echo $_product->get_image_id() ? wp_kses_post( $thumb ) : '';
					?>
				</div>

				<div class="line__info">
					<p class="line__name">
						<?php if ( $permalink ) : ?>
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( flexd_name_in_prose( $_product->get_title() ) ); ?></a>
						<?php else : ?>
							<?php echo esc_html( flexd_name_in_prose( $_product->get_title() ) ); ?>
						<?php endif; ?>
					</p>
					<?php if ( $size ) : ?>
						<p class="line__size"><?php echo esc_html( $size ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $cart_item['flexd_picks'] ) ) : ?>
						<p class="line__oils"><?php echo esc_html( strtolower( flexd_combo_picks_label( $cart_item['flexd_picks'] ) ) ); ?></p>
					<?php endif; ?>
					<?php $cart_tester = flexd_tester_cart_label( $cart_item ); ?>
					<?php if ( $cart_tester ) : ?>
						<p class="line__oils">
							<?php
							/* translators: %s: tester oil and size, e.g. "khamrah · 1 ml". */
							printf( esc_html__( '+ free tester: %s', 'flexd' ), esc_html( strtolower( $cart_tester ) ) );
							?>
						</p>
					<?php endif; ?>
					<p class="line__unit">
						<?php
						/* translators: %s: unit price. */
						printf( esc_html__( '%s each', 'flexd' ), wp_strip_all_tags( wc_price( $_product->get_price() ) ) );
						?>
					</p>
				</div>

				<div class="line__right">
					<p class="line__total">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ) ); ?>
					</p>

					<div class="qty">
						<button type="submit" class="qty__btn" name="flexd_qty_down" value="<?php echo esc_attr( $cart_item_key ); ?>"
							aria-label="<?php esc_attr_e( 'Decrease quantity', 'flexd' ); ?>">−</button>
						<input class="qty__value" type="number" inputmode="numeric" min="0"
							name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]"
							value="<?php echo esc_attr( $cart_item['quantity'] ); ?>"
							aria-label="<?php esc_attr_e( 'Quantity', 'flexd' ); ?>">
						<button type="submit" class="qty__btn" name="flexd_qty_up" value="<?php echo esc_attr( $cart_item_key ); ?>"
							aria-label="<?php esc_attr_e( 'Increase quantity', 'flexd' ); ?>">+</button>
					</div>

					<a class="line__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from your bag', 'flexd' ), $_product->get_name() ) ); ?>">
						<?php esc_html_e( 'Remove', 'flexd' ); ?>
					</a>
				</div>
			</div>
		<?php endforeach; ?>

		<?php do_action( 'woocommerce_cart_contents' ); ?>

		<div class="cart-items__foot">
			<a class="cart-items__back" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				← <?php esc_html_e( 'Continue shopping', 'flexd' ); ?>
			</a>

			<?php if ( wc_coupons_enabled() ) : ?>
				<div class="promo">
					<label class="visually-hidden" for="coupon_code"><?php esc_html_e( 'Promo code', 'flexd' ); ?></label>
					<input type="text" name="coupon_code" class="promo__input" id="coupon_code" value=""
						placeholder="<?php esc_attr_e( 'Promo code', 'flexd' ); ?>">
					<button type="submit" class="promo__apply" name="apply_coupon" value="<?php esc_attr_e( 'Apply', 'flexd' ); ?>">
						<?php esc_html_e( 'Apply', 'flexd' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>

		<button type="submit" class="visually-hidden" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'flexd' ); ?>">
			<?php esc_html_e( 'Update cart', 'flexd' ); ?>
		</button>

		<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>

	<aside class="summary">
		<p class="summary__label"><?php esc_html_e( 'Summary', 'flexd' ); ?></p>

		<div class="summary__row">
			<span><?php esc_html_e( 'Subtotal', 'flexd' ); ?></span>
			<span><?php wc_cart_totals_subtotal_html(); ?></span>
		</div>

		<div class="summary__row">
			<span><?php esc_html_e( 'Delivery', 'flexd' ); ?></span>
			<span class="summary__delivery"><?php echo wp_kses_post( flexd_cart_delivery_html() ); ?></span>
		</div>

		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<div class="summary__row">
				<span>
					<?php
					/* translators: %s: coupon code. */
					printf( esc_html__( 'Promo — %s', 'flexd' ), esc_html( strtoupper( $code ) ) );
					?>
				</span>
				<span>– <?php echo wp_kses_post( wc_price( WC()->cart->get_coupon_discount_amount( $code, WC()->cart->display_cart_ex_tax ) ) ); ?></span>
			</div>
		<?php endforeach; ?>

		<hr class="rule">

		<div class="summary__row summary__row--total">
			<span><?php esc_html_e( 'Total', 'flexd' ); ?></span>
			<span><?php wc_cart_totals_order_total_html(); ?></span>
		</div>

		<a class="btn btn--lime summary__checkout" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">
			<span><?php esc_html_e( 'Checkout', 'flexd' ); ?></span>
			<span>— <?php echo wp_kses_post( WC()->cart->get_total() ); ?></span>
		</a>

		<a class="btn btn--outline summary__cod" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">
			<?php esc_html_e( 'Checkout with cash on delivery', 'flexd' ); ?>
		</a>

		<p class="summary__trust">
			<?php esc_html_e( 'Secure checkout · COD available · 7-day exchange & returns · Ships in 24h', 'flexd' ); ?>
		</p>
	</aside>

</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
