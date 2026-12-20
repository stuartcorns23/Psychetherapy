<?php
/**
 * Services archive: /services/
 *
 * @package Psychetherapy
 */

get_header();
?>
<main id="main">
	<?php
	psychetherapy_page_hero(
		array(
			'eyebrow' => __( 'Counselling & Reiki', 'psychetherapy' ),
			'title'   => __( 'Our services & prices', 'psychetherapy' ),
			'intro'   => __( 'Clear prices, no pressure. Every journey starts with a free 20-minute chat to see if we’re a good fit.', 'psychetherapy' ),
		)
	);
	?>

	<section class="pt-section" aria-label="<?php esc_attr_e( 'Services', 'psychetherapy' ); ?>">
		<div class="pt-wrap">
			<?php if ( have_posts() ) : ?>
				<div class="pt-services">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/service-card' );
					endwhile;
					?>
					<article class="pt-service-card pt-service-card--consult">
						<div class="pt-service-card__body">
							<h2 class="pt-service-card__title"><?php esc_html_e( 'Free consultation', 'psychetherapy' ); ?></h2>
							<p><?php esc_html_e( 'A 20–30 minute phone or video call to talk about what’s going on and how I can support you.', 'psychetherapy' ); ?></p>
							<p class="pt-price"><?php esc_html_e( 'Free', 'psychetherapy' ); ?> <small><?php esc_html_e( 'no obligation', 'psychetherapy' ); ?></small></p>
							<a class="pt-btn pt-btn--light" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book a time', 'psychetherapy' ); ?></a>
						</div>
					</article>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Services will appear here soon.', 'psychetherapy' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="pt-section pt-section--blush-soft" aria-labelledby="pt-steps-title">
		<div class="pt-wrap">
			<h2 id="pt-steps-title" class="pt-section__intro"><?php esc_html_e( 'What happens next', 'psychetherapy' ); ?></h2>
			<ol class="pt-steps">
				<li>
					<h3><?php esc_html_e( 'Book a free chat', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'Pick a time online, call, or send a WhatsApp. No referral needed.', 'psychetherapy' ); ?></p>
				</li>
				<li>
					<h3><?php esc_html_e( 'Talk it through', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'We’ll talk about what’s brought you here and agree what support suits you.', 'psychetherapy' ); ?></p>
				</li>
				<li>
					<h3><?php esc_html_e( 'Start your sessions', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'Weekly or at a rhythm that works for you.', 'psychetherapy' ); ?></p>
				</li>
			</ol>
		</div>
	</section>

	<?php psychetherapy_cta_band(); ?>
</main>
<?php
get_footer();
