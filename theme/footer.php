<?php
/**
 * Closing of the page.
 *
 * Checkout gets a slim legal bar (Figma 86:42) and no disclaimer; every other
 * page gets the centred inspired-by disclaimer (CLAUDE.md rule 10) followed by
 * the full footer (template-parts/footer.php).
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<?php
/*
 * Checkout swaps the whole footer for a slim legal bar (Figma 86:42) and drops
 * the disclaimer — the frame has neither the four link columns nor the
 * disclaimer on that screen.
 */
if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) :
	?>
	<footer class="legal-bar bleed">
		<div class="wrap legal-bar__inner">
			<span>
				<?php
				/* translators: %s: current year. */
				printf( esc_html__( '© %s FLEXD · TERMS · PRIVACY · RETURNS · CONTACT', 'flexd' ), esc_html( gmdate( 'Y' ) ) );
				?>
			</span>
			<span><?php esc_html_e( 'Secure — your details are encrypted', 'flexd' ); ?></span>
		</div>
	</footer>
	<?php
	wp_footer();
	?>
	</body>
	</html>
	<?php
	return;
endif;

/*
 * The inspired-by disclaimer. Required on PDP, PLP and the footer (CLAUDE.md
 * rule 10); rendering it here puts it on every page exactly once, immediately
 * above the footer, centred on the page.
 */
?>
<div class="wrap">
	<p class="disclaimer">
		<?php
		esc_html_e(
			'This is an inspired perfume oil collection and can not be 100% accurate, this is meant to give you the vibe of the original perfume.',
			'flexd'
		);
		?>
	</p>
</div>

<?php get_template_part( 'template-parts/footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
