<?php
/**
 * Home — one page, anchor-scrolled.
 *
 * Figma: Home / Desktop / 1440 (31:3). Frame names run 02–08 but the numbers
 * PRINTED on the page run 01–06, and the printed ones are what visitors see:
 *   Hero            31:15  1440x720   video block + the flexd collision
 *   01 proposition  33:2   1440x820   worn / close collision
 *   02 collection   36:2   1440x1192  8 compact cards, 4-up
 *   03 format       37:2   1440x720   bottle silhouettes + combo offers
 *   04 olfactive    38:2   1440x524   note wall
 *   05 ritual       38:32  1440x508   inverted band
  *   newsletter      39:29  1440x398
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

/*
 * The collection grid is dealt fresh on every load (owner, 2026-09-16): six
 * oils and two combo sets drawn at random, then shuffled together, so no two
 * visits show the same eight. Six + two rather than eight at random so a combo
 * is always on the Home page without the grid ever being mostly combos.
 */
$home_oils = wc_get_products(
	array(
		'limit'            => 6,
		'status'           => 'publish',
		'orderby'          => 'rand',
		'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- eight products, one page.
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => array( 'combo' ),
				'operator' => 'NOT IN',
			),
		),
	)
);

$home_sets = wc_get_products(
	array(
		'limit'    => 2,
		'status'   => 'publish',
		'category' => array( 'combo' ),
		'orderby'  => 'rand',
	)
);

$home_featured = array_merge( $home_oils, $home_sets );
shuffle( $home_featured );

// Oils only — the combo sets are boxes of these, not additions to the count.
$home_combo_term = get_term_by( 'slug', 'combo', 'product_cat' );
$home_total      = (int) wp_count_posts( 'product' )->publish - ( $home_combo_term ? (int) $home_combo_term->count : 0 );

// The note wall: [ word, px size, weight, is-accent ]. Sizes are the frame's.
$home_notes = array(
	array( 'bergamot', 54, 100, false ), array( 'oud', 70, 100, false ),
	array( 'vetiver', 30, 300, false ),  array( 'tonka', 44, 100, false ),
	array( 'iris', 60, 100, false ),     array( 'amber', 38, 300, false ),
	array( 'sandalwood', 30, 300, false ),
	array( 'incense', 50, 100, false ),  array( 'neroli', 26, 300, false ),
	array( 'cardamom', 20, 400, false ), array( 'leather', 56, 100, false ),
	array( 'musk', 34, 300, false ),     array( 'saffron', 24, 400, false ),
	array( 'cedar', 40, 100, false ),    array( 'fig', 46, 100, false ),
	array( 'rose', 30, 300, false ),     array( 'violet', 20, 400, false ),
	array( 'patchouli', 28, 300, false ), array( 'tobacco', 42, 100, false ),
	array( 'coconut', 22, 400, false ),  array( 'petitgrain', 18, 400, false ),
	array( 'lemon', 30, 300, false ),    array( 'vanilla', 48, 100, false ),
);
// The real notes across the oils once enough of them carry notes (flexd_note_wall).
$home_notes = flexd_note_wall( $home_notes );

// Real Combo products, so the advertised price is always one you can pay.
// Cheapest set first (owner, 2026-09-20) — the list reads as a price ladder.
$home_combos = flexd_combo_offers();
usort(
	$home_combos,
	static function ( $a, $b ) {
		return $a['from'] <=> $b['from'];
	}
);

/*
 * Format v3 (2026-09-21): the numerals are the vessels. "3.5", "6" and "10"
 * are set at one size in pale ink, and each fills from the bottom with solid
 * ink to its share of the largest bottle — 35%, 60%, full. Under each, what
 * that amount means in use: roughly how many wears (a roll across wrists and
 * neck, ~12 to the ml), and the price.
 *
 * [ label, use, price, ml ]
 */
$home_formats = array(
	array( '3.5', __( 'Travel', 'flexd' ), 280, 3.5 ),
	array( '6', __( 'Everyday', 'flexd' ), 480, 6 ),
	array( '10', __( 'Vanity', 'flexd' ), 790, 10 ),
);
$home_format_max = 10;
?>

<?php
$hero_video  = flexd_media_url( 'flexd_hero_video' );
$hero_poster = flexd_media_url( 'flexd_hero_poster' );
$hero_reel   = ! $hero_video && ! $hero_poster;
?>
<section class="hero<?php echo $hero_reel ? ' hero--reel' : ''; ?>">
	<?php
	/*
	 * The hero collision: the wordmark is drawn twice at the same position —
	 * once in ink on paper, and once in white inside a frame clipped to the
	 * video block, so only the half that overlaps the video shows white.
	 * Replace .hero__video with <video autoplay muted loop playsinline poster>
	 * when footage lands; the clipped clone must stay aligned to its bounds.
	 */
	?>
	<h1 class="visually-hidden"><?php esc_html_e( 'FLEXD Perfume — inspired perfume oils, made in Dhaka, Bangladesh', 'flexd' ); ?></h1>
	<span class="hero__word hero__word--ink" aria-hidden="true">flexd</span>

	<div class="hero__video">
		<?php if ( $hero_video ) : ?>
			<video class="hero__media" autoplay muted loop playsinline preload="none"
				<?php echo $hero_poster ? 'poster="' . esc_url( $hero_poster ) . '"' : ''; ?>>
				<source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
			</video>
		<?php elseif ( $hero_poster ) : ?>
			<img class="hero__media" src="<?php echo esc_url( $hero_poster ); ?>" alt="" fetchpriority="high">
		<?php endif; ?>

		<span class="hero__word hero__word--clip" aria-hidden="true">flexd</span>
	</div>

	<div class="hero__copy">
		<p class="hero__line"><?php esc_html_e( 'perfume oil — worn close.   extrait strength.', 'flexd' ); ?></p>
		<a class="btn btn--pill hero__cta" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
			<?php esc_html_e( 'Shop the collection', 'flexd' ); ?> →
		</a>
	</div>

	<?php if ( $hero_reel ) : ?>
		<?php
		/*
		 * No footage yet, so the bench stands in for it: the oils' 10 ml shots
		 * as a full-bleed contact sheet, hairlines between cells, drifting
		 * sideways like the note ticker. The reel is rendered twice so the
		 * CSS translate loops seamlessly; the copy is aria-hidden. Reduced
		 * motion holds it still. A different order on every load.
		 */
		$hero_cells = flexd_hero_reel();
		?>
		<?php if ( $hero_cells ) : ?>
			<div class="hero__reel">
				<?php for ( $hero_pass = 0; $hero_pass < 2; $hero_pass++ ) : ?>
					<div class="hero__track"<?php echo $hero_pass ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $hero_cells as $hero_cell ) : ?>
							<a class="hero__cell" href="<?php echo esc_url( $hero_cell['url'] ); ?>"<?php echo $hero_pass ? ' tabindex="-1"' : ''; ?>>
								<?php
								echo wp_get_attachment_image(
									$hero_cell['image'],
									'medium',
									false,
									array(
										'class'   => 'hero__cell-img',
										'alt'     => $hero_pass ? '' : $hero_cell['name'],
										'loading' => 'eager',
										'sizes'   => '(max-width: 899px) 40vw, 16vw',
									)
								);
								?>
								<span class="hero__cell-cap">
									<span><?php echo esc_html( sprintf( '%02d', $hero_cell['seq'] ) ); ?></span>
									<span><?php echo esc_html( strtolower( $hero_cell['name'] ) ); ?></span>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</section>

<?php
/*
 * The photo is BLEU DE CHANNEL's 10 ml shot — matches the FIG. 01 caption
 * below, which has always named that exact product and size. Reuses the same
 * flexd_pdp_size_shots() the PDP gallery is built from, rather than a second
 * lookup, so both places agree the moment a photo is re-uploaded.
 */
$collide_product = wc_get_product( wc_get_product_id_by_sku( 'FLEXD-BLEU-DE-CHANNEL' ) );
$collide_photo_id = $collide_product ? (int) ( flexd_pdp_size_shots( $collide_product )['10 ml'] ?? 0 ) : 0;
?>
<section class="collide collide--proposition" id="proposition">
	<p class="collide__eyebrow"><span>01</span> <span><?php esc_html_e( 'THE PROPOSITION', 'flexd' ); ?></span></p>

	<div class="collide__photo">
		<?php if ( $collide_photo_id ) : ?>
			<?php echo wp_get_attachment_image( $collide_photo_id, 'large', false, array( 'class' => 'collide__img', 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php endif; ?>
		<span class="collide__fig"><?php esc_html_e( 'FIG. 01 — BLEU DE CHANNEL · 10 ML', 'flexd' ); ?></span>
	</div>

	<span class="collide__word collide__word--paper" aria-hidden="true">worn</span>
	<span class="collide__word collide__word--dark" aria-hidden="true">close</span>

	<p class="collide__body collide__body--lead">
		<span class="visually-hidden">Worn close. </span>
		<?php esc_html_e( 'A scent is a fingerprint — not a fragrance you wear, a trace you leave.', 'flexd' ); ?>
	</p>

	<p class="collide__sub"><?php esc_html_e( 'Three formats.  3.5 · 6 · 10 ml.  One oil, undiluted.', 'flexd' ); ?></p>
</section>

<section class="home-collection" id="collection">
	<div class="wrap crossell__head">
		<p class="crossell__label">
			<span>02</span>
			<span><?php esc_html_e( 'The collection', 'flexd' ); ?></span>
		</p>
		<a class="crossell__all" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
			<?php esc_html_e( 'View all', 'flexd' ); ?> →
		</a>
	</div>

	<div class="grid grid--compact bleed">
		<?php foreach ( $home_featured as $index => $home_product ) : ?>
			<?php
			get_template_part(
				'template-parts/product-card',
				null,
				array(
					'product' => $home_product,
					'index'   => $index,
					'compact' => true,
					'by_slot' => true,
				)
			);
			?>
		<?php endforeach; ?>
		<?php flexd_grid_fillers( count( $home_featured ) ); ?>
	</div>
</section>

<section class="formats" id="formats">
	<div class="wrap formats__inner">

		<div class="formats__copy">
			<p class="about-block__eyebrow"><span>03</span> <span><?php esc_html_e( 'FORMAT', 'flexd' ); ?></span></p>
			<h2 class="display formats__lead">one oil.<br>three formats.</h2>
			<p class="formats__sub"><?php esc_html_e( 'Same extrait. Same concentration. Choose how much of it you carry.', 'flexd' ); ?></p>

			<div class="formats__combos" id="combos">
				<p class="combos__label"><?php esc_html_e( 'Combo offers', 'flexd' ); ?></p>
				<hr class="rule">
				<?php foreach ( $home_combos as $home_combo ) : ?>
					<a class="formats__combo-row" href="<?php echo esc_url( $home_combo['url'] ); ?>">
						<span><?php echo esc_html( $home_combo['name'] ); ?></span>
						<span>
							<?php
							/* translators: %s: lowest price for the set. */
							printf( esc_html__( 'starts from %s', 'flexd' ), wp_kses_post( $home_combo['price'] ) );
							?>
						</span>
					</a>
				<?php endforeach; ?>
				<?php if ( $home_combos ) : ?>
					<p class="combos__caption">
						<?php esc_html_e( 'Pick your own oils or take a ready-made set, one size throughout. Delivery ৳ 70 inside Dhaka, ৳ 120 outside — free on the six-bottle sets.', 'flexd' ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<?php /* Bottles at true relative scale — the whole point of the section. */ ?>
		<div class="formats__stage">
			<ol class="fills">
				<?php foreach ( $home_formats as $home_format ) : ?>
					<?php
					$wears = (int) round( $home_format[3] * 12 );
					$level = (int) round( 100 * $home_format[3] / $home_format_max );
					?>
					<li class="fill" style="--level: <?php echo esc_attr( $level ); ?>%;">
						<p class="fill__num display" aria-label="<?php echo esc_attr( $home_format[0] . ' ml' ); ?>">
							<span class="fill__pale" aria-hidden="true"><?php echo esc_html( $home_format[0] ); ?></span>
							<span class="fill__ink" aria-hidden="true"><?php echo esc_html( $home_format[0] ); ?></span>
						</p>
						<p class="fill__ml"><?php esc_html_e( 'ml', 'flexd' ); ?> · <?php echo esc_html( strtoupper( $home_format[1] ) ); ?></p>
						<p class="fill__spec">
							<span>
								<?php
								/* translators: %d: approximate number of wears. */
								echo esc_html( sprintf( __( '≈ %d wears', 'flexd' ), $wears ) );
								?>
							</span>
							<span><?php echo wp_kses_post( wc_price( $home_format[2] ) ); ?></span>
						</p>
					</li>
				<?php endforeach; ?>
			</ol>
			<p class="fills__note"><?php esc_html_e( 'Each numeral fills to its share of the 10 ml. A wear is one roll across the wrists and neck, about twelve to the millilitre. Same undiluted extrait in every size — only how long it lasts changes.', 'flexd' ); ?></p>
		</div>

	</div>
</section>

<section class="notewall" id="notes">
	<div class="wrap">
		<p class="about-block__eyebrow"><span>04</span> <span><?php esc_html_e( 'OLFACTIVE INDEX', 'flexd' ); ?></span></p>

		<div class="notewall__wall">
			<?php foreach ( $home_notes as $home_note ) : ?>
				<span class="notewall__note<?php echo $home_note[3] ? ' notewall__note--accent' : ''; ?>"
					style="font-size: <?php echo esc_attr( $home_note[1] ); ?>px; font-weight: <?php echo esc_attr( $home_note[2] ); ?>; font-variation-settings: 'wght' <?php echo esc_attr( $home_note[2] ); ?>;">
					<?php echo esc_html( $home_note[0] ); ?>
				</span>
			<?php endforeach; ?>
		</div>

		<p class="notewall__caption">
			<?php
			printf(
				/* translators: 1: number of materials, 2: number of oils. */
				esc_html__( 'The materials behind the collection — %1$d notes across %2$d oils.', 'flexd' ),
				count( $home_notes ),
				(int) $home_total
			);
			?>
		</p>
	</div>
</section>

<section class="ritual">
	<div class="wrap">
		<p class="about-block__eyebrow about-block__eyebrow--inverted">
			<span>05</span> <span><?php esc_html_e( 'THE RITUAL', 'flexd' ); ?></span>
		</p>
		<h2 class="display ritual__line"><?php esc_html_e( 'applied, not sprayed.', 'flexd' ); ?></h2>
		<p class="ritual__body">
			<?php esc_html_e( 'Oil sits on skin. It warms, it stays, it becomes yours — no alcohol flash, no cloud in a lift. A drop at the wrist, one at the collar. It will still be there tonight.', 'flexd' ); ?>
		</p>
		<span class="ritual__accent" aria-hidden="true"></span>
	</div>
</section>

<section class="newsletter">
	<div class="wrap">
		<h2 class="display newsletter__heading"><?php esc_html_e( 'join the list.', 'flexd' ); ?></h2>

		<?php $sub_state = sanitize_key( $_GET['subscribe'] ?? '' ); ?>
		<?php if ( 'done' === $sub_state ) : ?>
			<p class="newsletter__state"><?php esc_html_e( "You're on the list. One dispatch a season, nothing else.", 'flexd' ); ?></p>
		<?php elseif ( 'invalid' === $sub_state ) : ?>
			<p class="newsletter__state newsletter__state--error"><?php esc_html_e( 'That email address did not look right — try again.', 'flexd' ); ?></p>
		<?php elseif ( 'busy' === $sub_state ) : ?>
			<p class="newsletter__state newsletter__state--error"><?php esc_html_e( 'Too many sign-ups from this connection — please try again in an hour.', 'flexd' ); ?></p>
		<?php endif; ?>

		<form class="newsletter__form" id="join" method="post" action="">
			<?php wp_nonce_field( 'flexd_subscribe', 'flexd_subscribe_nonce' ); ?>
			<label class="visually-hidden" for="flexd-subscribe"><?php esc_html_e( 'Email address', 'flexd' ); ?></label>
			<input class="newsletter__input" type="email" id="flexd-subscribe" name="flexd_email"
				placeholder="you@email.com" required>
			<?php // Honeypot — hidden from people, filled by bots. ?>
			<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">
				<label for="flexd-join-hp"><?php esc_html_e( 'Website', 'flexd' ); ?></label>
				<input type="text" id="flexd-join-hp" name="flexd_hp" tabindex="-1" autocomplete="off" value="">
			</div>
			<button class="newsletter__submit" type="submit"><?php esc_html_e( 'Subscribe', 'flexd' ); ?> →</button>
		</form>

		<p class="newsletter__note">
			<?php esc_html_e( 'One dispatch a season. Notes, restocks, nothing else. Unsubscribe anytime.', 'flexd' ); ?>
		</p>
	</div>
</section>

<?php
get_footer();
