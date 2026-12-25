<?php
/**
 * Page loader — near-black curtain over the first page of a session.
 *
 * Sequence (assets/js/loader.js drives the timing, CSS does the motion):
 * logo pops in → out → "0% diluted oils" → the number rolls 0→100 while
 * "diluted" exchanges for "concentrated" → the curtain wipes up into the
 * (equally near-black) masthead.
 *
 * Only ever displayed under `html.loader-active`, which the inline script in
 * header.php sets — never with JS off, under reduced motion, or after the
 * first page of a session. `?loader` on any URL forces it to play again.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="loader" aria-hidden="true">
	<div class="loader__logo">
		<img
			src="<?php echo esc_url( FLEXD_URI . '/assets/img/flexd-logo.svg' ); ?>"
			alt=""
			width="150" height="78">
	</div>
	<p class="loader__line">
		<span class="loader__count"><span class="loader__num">0</span>%</span>
		<span class="loader__word"><span>diluted</span><span>concentrated</span></span>
		<span class="loader__rest">oils</span>
	</p>
</div>
