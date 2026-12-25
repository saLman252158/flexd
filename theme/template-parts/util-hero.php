<?php
/**
 * Utility page hero — tracked-caps eyebrow over the giant hairline heading.
 *
 * The shared shape across About, Contact, FAQ, Shipping & Returns and Terms
 * (Figma 117:3 / 119:3 / 120:3 / 121:3): eyebrow at y183, heading at y212.
 *
 * Args: eyebrow (string), meta (string, optional right-hand note), heading.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="util-hero">
	<div class="wrap">
		<p class="util-hero__eyebrow">
			<span><?php echo esc_html( $args['eyebrow'] ?? '' ); ?></span>
			<?php if ( ! empty( $args['meta'] ) ) : ?>
				<span><?php echo esc_html( $args['meta'] ); ?></span>
			<?php endif; ?>
		</p>
		<h1 class="display util-hero__heading"><?php echo esc_html( $args['heading'] ?? '' ); ?></h1>
	</div>
</section>
