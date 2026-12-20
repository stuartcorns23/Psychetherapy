<?php
/**
 * Contact page (used automatically for the page with the slug "contact").
 *
 * @package Psychetherapy
 */

get_header();

$psychetherapy_phone    = psychetherapy_opt( 'pt_phone' );
$psychetherapy_email    = psychetherapy_opt( 'pt_email' );
$psychetherapy_whatsapp = preg_replace( '/\D/', '', (string) psychetherapy_opt( 'pt_whatsapp' ) );
$psychetherapy_notice   = psychetherapy_contact_notice();
$psychetherapy_old      = psychetherapy_contact_old();
$psychetherapy_back     = get_permalink();
?>
<main id="main">
	<header class="pt-page-head pt-contact-head">
		<div class="pt-wrap">
			<p class="pt-eyebrow"><?php esc_html_e( 'Get in touch', 'psychetherapy' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="pt-contact-head__intro"><?php echo esc_html( psychetherapy_opt( 'pt_contact_intro' ) ); ?></p>
		</div>
	</header>

	<div class="pt-wrap">
		<div class="pt-contact">

			<ul class="pt-contact__quick" aria-label="<?php esc_attr_e( 'Quick ways to contact me', 'psychetherapy' ); ?>">
				<?php if ( $psychetherapy_phone ) : ?>
					<li>
						<a class="pt-tile" href="<?php echo esc_attr( psychetherapy_tel_href( $psychetherapy_phone ) ); ?>">
							<svg class="pt-tile__icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 7 7L16 14l5 2v3a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>
							<span class="pt-tile__label"><?php esc_html_e( 'Call', 'psychetherapy' ); ?></span>
							<span class="pt-tile__detail"><?php echo esc_html( $psychetherapy_phone ); ?></span>
						</a>
					</li>
				<?php endif; ?>
				<?php if ( $psychetherapy_whatsapp ) : ?>
					<li>
						<a class="pt-tile" href="<?php echo esc_url( 'https://wa.me/' . $psychetherapy_whatsapp ); ?>">
							<svg class="pt-tile__icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20l1.3-3.9A8.5 8.5 0 1 1 8 19l-4 1z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-1.8-1.8l.8-1-1-2L9 9.5z"/></svg>
							<span class="pt-tile__label"><?php esc_html_e( 'WhatsApp', 'psychetherapy' ); ?></span>
							<span class="pt-tile__detail"><?php esc_html_e( 'Send a message', 'psychetherapy' ); ?></span>
						</a>
					</li>
				<?php endif; ?>
				<?php if ( $psychetherapy_email ) : ?>
					<li>
						<a class="pt-tile" href="mailto:<?php echo esc_attr( antispambot( $psychetherapy_email ) ); ?>">
							<svg class="pt-tile__icon" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
							<span class="pt-tile__label"><?php esc_html_e( 'Email', 'psychetherapy' ); ?></span>
							<span class="pt-tile__detail"><?php echo esc_html( antispambot( $psychetherapy_email ) ); ?></span>
						</a>
					</li>
				<?php endif; ?>
			</ul>

			<section class="pt-contact__form" id="pt-contact-form" aria-labelledby="pt-form-title" tabindex="-1">
				<h2 id="pt-form-title"><?php esc_html_e( 'Send a message', 'psychetherapy' ); ?></h2>
				<p class="pt-form-note"><?php esc_html_e( 'I aim to reply within 24 hours, Monday to Friday.', 'psychetherapy' ); ?></p>

				<?php if ( $psychetherapy_notice ) : ?>
					<div class="pt-notice pt-notice--<?php echo esc_attr( $psychetherapy_notice[0] ); ?>" role="<?php echo 'error' === $psychetherapy_notice[0] ? 'alert' : 'status'; ?>">
						<?php echo esc_html( $psychetherapy_notice[1] ); ?>
					</div>
				<?php endif; ?>

				<?php if ( psychetherapy_opt( 'pt_contact_shortcode' ) ) : ?>
					<?php echo do_shortcode( psychetherapy_opt( 'pt_contact_shortcode' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php elseif ( empty( $_GET['pt_sent'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
					<form class="pt-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="pt_contact">
						<input type="hidden" name="pt_back" value="<?php echo esc_url( $psychetherapy_back ); ?>">
						<input type="hidden" name="pt_started" value="<?php echo esc_attr( time() ); ?>">
						<?php wp_nonce_field( 'pt_contact', 'pt_contact_nonce' ); ?>
						<div class="pt-hp" aria-hidden="true">
							<label for="pt_website"><?php esc_html_e( 'Leave this empty', 'psychetherapy' ); ?></label>
							<input type="text" id="pt_website" name="pt_website" tabindex="-1" autocomplete="off">
						</div>

						<div class="pt-form__row">
							<div class="pt-field">
								<label for="pt_name"><?php esc_html_e( 'Your name', 'psychetherapy' ); ?> <span class="pt-req" aria-hidden="true">*</span></label>
								<input type="text" id="pt_name" name="pt_name" required autocomplete="name" value="<?php echo esc_attr( $psychetherapy_old['name'] ); ?>">
							</div>
							<div class="pt-field">
								<label for="pt_email"><?php esc_html_e( 'Email', 'psychetherapy' ); ?> <span class="pt-req" aria-hidden="true">*</span></label>
								<input type="email" id="pt_email" name="pt_email" required autocomplete="email" inputmode="email" value="<?php echo esc_attr( $psychetherapy_old['email'] ); ?>">
							</div>
						</div>

						<div class="pt-form__row">
							<div class="pt-field">
								<label for="pt_phone"><?php esc_html_e( 'Phone', 'psychetherapy' ); ?> <span class="pt-optional"><?php esc_html_e( '(optional)', 'psychetherapy' ); ?></span></label>
								<input type="tel" id="pt_phone" name="pt_phone" autocomplete="tel" inputmode="tel" value="<?php echo esc_attr( $psychetherapy_old['phone'] ); ?>">
							</div>
							<div class="pt-field">
								<label for="pt_topic"><?php esc_html_e( 'What can I help with?', 'psychetherapy' ); ?></label>
								<select id="pt_topic" name="pt_topic">
									<?php foreach ( psychetherapy_contact_topics() as $psychetherapy_key => $psychetherapy_label ) : ?>
										<option value="<?php echo esc_attr( $psychetherapy_key ); ?>" <?php selected( $psychetherapy_old['topic'], $psychetherapy_key ); ?>><?php echo esc_html( $psychetherapy_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<fieldset class="pt-field pt-choices">
							<legend><?php esc_html_e( 'How would you like me to reply?', 'psychetherapy' ); ?></legend>
							<?php foreach ( psychetherapy_contact_methods() as $psychetherapy_key => $psychetherapy_label ) : ?>
								<label class="pt-choice">
									<input type="radio" name="pt_method" value="<?php echo esc_attr( $psychetherapy_key ); ?>" <?php checked( $psychetherapy_old['method'], $psychetherapy_key ); ?>>
									<span><?php echo esc_html( $psychetherapy_label ); ?></span>
								</label>
							<?php endforeach; ?>
						</fieldset>

						<div class="pt-field">
							<label for="pt_message"><?php esc_html_e( 'Your message', 'psychetherapy' ); ?> <span class="pt-req" aria-hidden="true">*</span></label>
							<textarea id="pt_message" name="pt_message" rows="6" required aria-describedby="pt_message_hint"><?php echo esc_textarea( $psychetherapy_old['message'] ); ?></textarea>
							<p class="pt-hint" id="pt_message_hint"><?php esc_html_e( 'Share as much or as little as you like. A line or two is fine.', 'psychetherapy' ); ?></p>
						</div>

						<label class="pt-consent">
							<input type="checkbox" name="pt_consent" value="1" required <?php checked( $psychetherapy_old['consent'] ); ?>>
							<span>
								<?php esc_html_e( 'I’m happy for Psychetherapy to use these details to reply to me.', 'psychetherapy' ); ?>
								<?php if ( get_privacy_policy_url() ) : ?>
									<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy policy', 'psychetherapy' ); ?></a>
								<?php endif; ?>
							</span>
						</label>

						<button type="submit" class="pt-btn pt-btn--primary pt-form__submit"><?php esc_html_e( 'Send message', 'psychetherapy' ); ?></button>
					</form>
				<?php endif; ?>
			</section>

			<aside class="pt-contact__info" aria-label="<?php esc_attr_e( 'Opening hours and other details', 'psychetherapy' ); ?>">
				<div class="pt-info-card">
					<h2><?php esc_html_e( 'When and where', 'psychetherapy' ); ?></h2>
					<dl>
						<?php if ( psychetherapy_opt( 'pt_hours' ) ) : ?>
							<div><dt><?php esc_html_e( 'Hours', 'psychetherapy' ); ?></dt><dd><?php echo esc_html( psychetherapy_opt( 'pt_hours' ) ); ?></dd></div>
						<?php endif; ?>
						<?php if ( psychetherapy_location_line( true ) ) : ?>
							<div><dt><?php esc_html_e( 'Sessions', 'psychetherapy' ); ?></dt><dd><?php echo esc_html( psychetherapy_location_line( true ) ); ?></dd></div>
						<?php endif; ?>
						<div><dt><?php esc_html_e( 'Replies', 'psychetherapy' ); ?></dt><dd><?php esc_html_e( 'Usually within 24 hours', 'psychetherapy' ); ?></dd></div>
					</dl>
				</div>

				<div class="pt-info-card pt-info-card--book">
					<h2><?php esc_html_e( 'Prefer to pick a time?', 'psychetherapy' ); ?></h2>
					<p><?php esc_html_e( 'Book a free 20-minute consultation by phone or video. No pressure and nothing to prepare.', 'psychetherapy' ); ?></p>
					<?php if ( psychetherapy_opt( 'pt_booking_url' ) ) : ?>
						<a class="pt-btn pt-btn--light" href="<?php echo esc_url( psychetherapy_opt( 'pt_booking_url' ) ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book free consultation', 'psychetherapy' ); ?></a>
					<?php else : ?>
						<a class="pt-btn pt-btn--light" href="#pt-contact-form"><?php esc_html_e( 'Ask for a consultation', 'psychetherapy' ); ?></a>
					<?php endif; ?>
				</div>

				<div class="pt-info-card pt-info-card--crisis" role="note">
					<h2><?php esc_html_e( 'Need help right now?', 'psychetherapy' ); ?></h2>
					<p><?php esc_html_e( 'I don’t provide a crisis service. If you need urgent support:', 'psychetherapy' ); ?></p>
					<ul>
						<li><?php esc_html_e( 'Samaritans, free, 24/7:', 'psychetherapy' ); ?> <a href="tel:116123">116 123</a></li>
						<li><?php esc_html_e( 'NHS urgent mental health help:', 'psychetherapy' ); ?> <a href="tel:111">111</a></li>
						<li><?php esc_html_e( 'In an emergency, call', 'psychetherapy' ); ?> <a href="tel:999">999</a> <?php esc_html_e( 'or go to A&E', 'psychetherapy' ); ?></li>
					</ul>
				</div>

				<?php if ( psychetherapy_opt( 'pt_facebook' ) || psychetherapy_opt( 'pt_instagram' ) ) : ?>
					<p class="pt-contact__social">
						<?php esc_html_e( 'Follow along:', 'psychetherapy' ); ?>
						<?php if ( psychetherapy_opt( 'pt_facebook' ) ) : ?>
							<a href="<?php echo esc_url( psychetherapy_opt( 'pt_facebook' ) ); ?>">Facebook</a>
						<?php endif; ?>
						<?php if ( psychetherapy_opt( 'pt_instagram' ) ) : ?>
							<a href="<?php echo esc_url( psychetherapy_opt( 'pt_instagram' ) ); ?>">Instagram</a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</aside>
		</div>
	</div>
	<div style="height:88px"></div>
</main>
<?php
get_footer();
