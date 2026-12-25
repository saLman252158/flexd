<?php
/**
 * Contact.
 *
 * Figma 117:3 — `contact` hairline, a channels index (WHATSAPP / EMAIL /
 * WHOLESALE / PRESS / RETURNS) and an underline message form.
 *
 * The frame is a two-column index: LABEL on the left, the destination on the
 * right ("+880 1XXX-XXXXXX — orders, sizing, anything"). Both come from the
 * page editor — an <h2> is the label, the paragraph under it the destination —
 * so the owner replaces the placeholder number and addresses without touching
 * the theme. The frame carries no 01–05 numbers here, unlike the policy pages.
 *
 * @package FLEXD
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/util-hero',
	null,
	array(
		'eyebrow' => __( 'Contact', 'flexd' ),
		'meta'    => flexd_page_meta_line( get_the_ID(), __( 'Dhaka · Sat–Thu 10–7', 'flexd' ) ),
		'heading' => __( 'contact', 'flexd' ),
	)
);

$channels = flexd_content_sections( get_the_ID() );
?>

<?php
$lede = flexd_content_lede( get_the_ID() );
if ( '' !== $lede ) {
	// Nested, not combined: .wrap centres itself, so a max-width on the same
	// element would centre the lede instead of holding it at the gutter.
	echo '<div class="wrap"><div class="util-lede">' . wp_kses_post( $lede ) . '</div></div>';
}
?>

<div class="wrap util-body contact-cols">

	<div class="channels">
		<?php foreach ( $channels as $channel ) : ?>
			<div class="channel">
				<h2 class="channel__label"><?php echo esc_html( $channel['label'] ); ?></h2>
				<div class="channel__note"><?php echo wp_kses_post( $channel['body'] ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>

	<form class="contact-form" method="post" action="">
		<p class="contact-form__label"><?php esc_html_e( 'Or leave a message', 'flexd' ); ?></p>

		<?php $contact_state = sanitize_key( $_GET['contact'] ?? '' ); ?>
		<?php if ( 'sent' === $contact_state ) : ?>
			<p class="contact-form__sent"><?php esc_html_e( 'Thanks — we have your message and will come back to you shortly.', 'flexd' ); ?></p>
		<?php elseif ( 'incomplete' === $contact_state ) : ?>
			<p class="contact-form__sent contact-form__sent--error"><?php esc_html_e( 'Please fill in all three fields so we can reply.', 'flexd' ); ?></p>
		<?php elseif ( 'busy' === $contact_state ) : ?>
			<p class="contact-form__sent contact-form__sent--error"><?php esc_html_e( 'Too many messages from this connection — please try again in an hour, or message us on WhatsApp.', 'flexd' ); ?></p>
		<?php endif; ?>

		<div class="field">
			<label class="field__label" for="flexd-name"><?php esc_html_e( 'Name', 'flexd' ); ?></label>
			<input class="field__input" type="text" id="flexd-name" name="flexd_name"
				placeholder="<?php esc_attr_e( 'Your name', 'flexd' ); ?>" required>
		</div>

		<div class="field">
			<label class="field__label" for="flexd-reply"><?php esc_html_e( 'Phone or email', 'flexd' ); ?></label>
			<input class="field__input" type="text" id="flexd-reply" name="flexd_reply"
				placeholder="<?php esc_attr_e( 'So we can reply', 'flexd' ); ?>" required>
		</div>

		<div class="field">
			<label class="field__label" for="flexd-message"><?php esc_html_e( 'Message', 'flexd' ); ?></label>
			<textarea class="field__input" id="flexd-message" name="flexd_message" rows="4"
				placeholder="<?php esc_attr_e( "What's on your mind?", 'flexd' ); ?>" required></textarea>
		</div>

		<?php
		// Honeypot — a real person never sees or fills this; a bot fills every field.
		?>
		<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">
			<label for="flexd-website"><?php esc_html_e( 'Website', 'flexd' ); ?></label>
			<input type="text" id="flexd-website" name="flexd_hp" tabindex="-1" autocomplete="off" value="">
		</div>

		<?php wp_nonce_field( 'flexd_contact', 'flexd_contact_nonce' ); ?>
		<button class="btn btn--lime contact-form__send" type="submit"><?php esc_html_e( 'Send', 'flexd' ); ?> →</button>
	</form>

</div>

<?php
get_footer();
