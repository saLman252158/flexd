<?php
/**
 * About.
 *
 * Figma 104:3 — manifesto hero, then 01 Why oil (with the un/diluted collision),
 * 02 Format, 03 The bench with the stat row, 04 What we won't do, 05 The short
 * version on an inverted band, 06 Get in touch.
 *
 * The frame's stat row reads "09 oils in the first collection"; the catalogue is
 * 26 now, so that figure is read from WooCommerce rather than hard-coded and
 * cannot drift again.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

$oil_count = (int) wp_count_posts( 'product' )->publish;

// Every line is editable from the About metabox; the strings here are the
// designed wording, used when a field is left empty.
$wont_do = array_values( array_filter( array_map( 'trim', explode( "\n", flexd_about(
	'wont_do',
	"No alcohol — so no bright 20-minute opening that disappears\n" .
	"No 50 or 100 ml bottles — a 6 ml lasts months of daily wear\n" .
	"No gift-with-purchase, no scratch cards, no countdown timers\n" .
	"No notes on the list that you can't actually smell on skin\n" .
	"No printed box — the packaging shouldn't cost more than the oil"
) ) ) ) );

$stats = array(
	array( (string) $oil_count, __( 'oils in the collection', 'flexd' ) ),
	array( '03', __( 'formats — 3.5 / 6 / 10 ml', 'flexd' ) ),
	array( '24', __( 'raw materials on the shelf', 'flexd' ) ),
	array( '2026', __( 'the year we started', 'flexd' ) ),
);
?>

<section class="about-hero">
	<div class="wrap">
		<h1 class="display about-hero__heading"><?php echo nl2br( esc_html( flexd_about( 'hero_heading', "worn close,\non purpose." ) ) ); ?></h1>
		<p class="about-hero__body">
			<?php echo esc_html( flexd_about( 'hero_body', __( "FLEXD makes perfume oil in Dhaka. Undiluted extrait, three sizes, no alcohol and no theatre. We started because the scents we liked were sold in 100 ml bottles at prices that didn't add up, wrapped in packaging that cost more than the oil. So we cut all of it — the filler, the box, the markup — and kept the part that matters: what's actually on your skin at the end of the day.", 'flexd' ) ) ); ?>
		</p>
	</div>
</section>

<section class="collide">
	<p class="collide__eyebrow"><span>01</span> <span><?php esc_html_e( 'WHY OIL', 'flexd' ); ?></span></p>
	<div class="collide__photo">
		<span class="collide__fig"><?php esc_html_e( 'FIG. — DECANTING, SMALL BATCH', 'flexd' ); ?></span>
	</div>
	<span class="collide__word collide__word--paper" aria-hidden="true"><?php echo esc_html( flexd_about( 'why_word_a', 'un' ) ); ?></span>
	<span class="collide__word collide__word--dark" aria-hidden="true"><?php echo esc_html( flexd_about( 'why_word_b', 'diluted' ) ); ?></span>
	<p class="collide__body">
		<span class="visually-hidden">Undiluted. </span>
		<?php echo esc_html( flexd_about( 'why_body', __( "Eau de parfum is mostly alcohol — it flashes bright for twenty minutes, then thins out. Oil skips the alcohol. It sits on skin, warms with you, and holds its shape for the rest of the day. It also travels without a spray, doesn't announce itself across a room, and lasts longer per millilitre — which is how a 6 ml bottle replaces a 50 ml one.", 'flexd' ) ) ); ?>
	</p>
</section>

<section class="wrap about-block">
	<p class="about-block__eyebrow"><span>02</span> <span><?php esc_html_e( 'FORMAT', 'flexd' ); ?></span></p>
	<h2 class="display about-block__lead"><?php echo nl2br( esc_html( flexd_about( 'format_lead', __( 'Every oil is the same oil. Only the bottle changes.', 'flexd' ) ) ) ); ?></h2>
	<p class="about-block__body">
		<?php echo esc_html( flexd_about( 'format_body', __( "3.5 ml to try or to travel. 6 ml for daily wear — the size most people settle on. 10 ml if it's already yours. Same extrait, same concentration, priced by volume and nothing else.", 'flexd' ) ) ); ?>
	</p>
</section>

<section class="wrap about-block">
	<p class="about-block__eyebrow"><span>03</span> <span><?php esc_html_e( 'THE BENCH', 'flexd' ); ?></span></p>
	<p class="about-block__body about-block__body--wide">
		<?php echo esc_html( flexd_about( 'bench_body', __( "Blended and bottled in Dhaka, by two people, in batches of a few hundred at a time. Materials come from the same houses that supply the brands charging ten times as much — we just don't dilute them or dress them up.", 'flexd' ) ) ); ?>
	</p>

	<dl class="stats">
		<?php foreach ( $stats as $stat ) : ?>
			<div class="stats__item">
				<dt class="stats__value display"><?php echo esc_html( $stat[0] ); ?></dt>
				<dd class="stats__label"><?php echo esc_html( $stat[1] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>

<section class="wrap about-block">
	<p class="about-block__eyebrow"><span>04</span> <span><?php esc_html_e( "WHAT WE WON'T DO", 'flexd' ); ?></span></p>
	<ul class="wont">
		<?php foreach ( $wont_do as $index => $line ) : ?>
			<li class="wont__item">
				<span class="wont__num">/ <?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
				<span class="wont__text"><?php echo esc_html( $line ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="about-short bleed">
	<div class="wrap">
		<p class="about-block__eyebrow about-block__eyebrow--inverted">
			<span>05</span> <span><?php esc_html_e( 'THE SHORT VERSION', 'flexd' ); ?></span>
		</p>
		<h2 class="display about-short__line"><?php echo esc_html( flexd_about( 'short_line', __( 'it should still be there tonight.', 'flexd' ) ) ); ?></h2>
		<p class="about-short__body">
			<?php echo esc_html( flexd_about( 'short_body', __( "That's the whole test. Put it on in the morning; notice it again at dinner. Everything we do — the oil, the sizes, the plain bottle, the price — is in service of that one sentence.", 'flexd' ) ) ); ?>
		</p>
	</div>
</section>

<section class="wrap about-block">
	<p class="about-block__eyebrow"><span>06</span> <span><?php esc_html_e( 'GET IN TOUCH', 'flexd' ); ?></span></p>
	<h2 class="display about-block__lead"><?php echo nl2br( esc_html( flexd_about( 'touch_lead', __( "Questions, wholesale, or a note that didn't sit right?", 'flexd' ) ) ) ); ?></h2>

	<p class="about-contact">
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'WHATSAPP →', 'flexd' ); ?></a>
		<span><?php esc_html_e( 'DHAKA — WE ANSWER FAST', 'flexd' ); ?></span>
	</p>

	<a class="btn btn--pill" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
		<?php esc_html_e( 'Start with a 3.5 ml', 'flexd' ); ?> →
	</a>
</section>

<?php
get_footer();
