<?php
/**
 * FAQ.
 *
 * Figma 119:3 — hairline `questions`, four numbered groups, question rows with
 * +/− and the first answer open.
 *
 * Only the first answer exists in the frame (the rest are collapsed), and that
 * one is superseded: it promises free nationwide delivery and a ৳100 Express
 * tier. Answers here are written from price.md and DECISIONS.md instead.
 *
 * The ACCOUNT group is shortened to the two questions that are truthful today.
 * "I'm not getting the OTP code" returns when phone+OTP auth ships
 * (DECISIONS.md #5) — until then there is nothing to sign in to, and printing a
 * troubleshooting answer for a feature that does not exist would be worse than
 * omitting it.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/util-hero',
	null,
	array(
		'eyebrow' => __( 'Questions', 'flexd' ),
		'meta'    => flexd_page_meta_line( get_the_ID(), __( 'Still stuck? WhatsApp us', 'flexd' ) ),
		'heading' => __( 'questions', 'flexd' ),
	)
);

$groups = flexd_content_faq( get_the_ID() );
?>

<div class="wrap util-body">
	<?php
	$lede = flexd_content_lede( get_the_ID() );
	if ( '' !== $lede ) {
		echo '<div class="util-lede">' . wp_kses_post( $lede ) . '</div>';
	}
	?>

	<?php foreach ( $groups as $group_index => $group ) : ?>
		<section class="faq-group">
			<p class="faq-group__head">
				<span><?php echo esc_html( sprintf( '%02d', $group_index + 1 ) ); ?></span>
				<span><?php echo esc_html( $group['title'] ); ?></span>
			</p>

			<div class="acc">
				<?php foreach ( $group['items'] as $item_index => $item ) : ?>
					<details class="acc__row faq-row" <?php echo ( 0 === $group_index && 0 === $item_index ) ? 'open' : ''; ?>>
						<summary class="acc__head faq-row__q"><?php echo esc_html( $item[0] ); ?></summary>
						<div class="acc__body">
							<div class="faq-row__a"><?php echo wp_kses_post( $item[1] ); ?></div>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>

<?php
get_footer();
