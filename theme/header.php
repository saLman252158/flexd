<?php
/**
 * Document head and the opening of the page.
 *
 * Sets the `js` class on <html> for progressive enhancement, then loads the
 * masthead (template-parts/masthead.php) — full on every page, minimal on
 * checkout and the order confirmation.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<script>document.documentElement.classList.add( 'js' );</script>

<?php
/*
 * Checkout and order-confirmation use the MINIMAL masthead — 88px, no ticker,
 * logo plus one link. The two differ: checkout is "← RETURN TO BAG · SECURE
 * CHECKOUT" (Figma 84:4), the confirmation is a single "CONTINUE SHOPPING →"
 * (Figma 89:4) — the order is placed, so there is no bag to return to.
 */
$flexd_minimal_masthead = function_exists( 'is_checkout' ) && is_checkout();

/*
 * Page loader — first page of a session only, never in the way of paying.
 * Decided inline, before the loader markup paints, so a repeat page never
 * flashes the curtain: JS on + motion allowed + no session flag (or ?loader
 * forcing a replay) → html.loader-active; anything else → nothing renders.
 */
if ( ! $flexd_minimal_masthead ) :
	?>
	<script>
	( function ( d ) {
		var force = /[?&]loader(=|&|$)/.test( location.search );
		var skip;
		try {
			skip = ! force && ( matchMedia( '(prefers-reduced-motion: reduce)' ).matches || sessionStorage.getItem( 'flexd-loader' ) );
		} catch ( e ) {
			skip = ! force;
		}
		if ( ! skip ) {
			d.classList.add( 'loader-active' );
			// If loader.js never arrives (flaky mobile data), the curtain
			// must still come down: without the class the CSS hides it.
			if ( ! /[?&]loader=(logo|line|end)/.test( location.search ) ) {
				setTimeout( function () { d.classList.remove( 'loader-active' ); }, 7500 );
			}
		}
	}( document.documentElement ) );
	</script>
	<?php
	get_template_part( 'template-parts/loader' );
endif;
?>

<a class="visually-hidden" href="#main"><?php esc_html_e( 'Skip to content', 'flexd' ); ?></a>

<?php
$flexd_masthead_variant = function_exists( 'is_order_received_page' ) && is_order_received_page()
	? 'confirmation'
	: 'checkout';

get_template_part(
	'template-parts/masthead',
	null,
	array(
		'minimal' => $flexd_minimal_masthead,
		'variant' => $flexd_masthead_variant,
	)
);
?>

<main id="main">
