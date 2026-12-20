<?php
/**
 * Homepage.
 *
 * Text, prices, photos and location come from Appearance › Customize › Psychetherapy details.
 *
 * @package Psychetherapy
 */

get_header();

$psychetherapy_town     = psychetherapy_opt( 'pt_town' );
$psychetherapy_location = psychetherapy_location_line();
$psychetherapy_ncps     = psychetherapy_opt( 'pt_ncps_number' );
$psychetherapy_book     = esc_url( psychetherapy_booking_url() );
$psychetherapy_battrs   = psychetherapy_booking_attrs();
?>
<main id="main">

	<section class="pt-hero" aria-labelledby="pt-hero-title">
		<div class="pt-wrap pt-hero__inner">
			<div class="pt-hero__copy">
				<p class="pt-eyebrow">
					<?php
					echo esc_html(
						$psychetherapy_location
							? sprintf( /* translators: %s: location */ __( 'Counselling & Reiki · %s', 'psychetherapy' ), $psychetherapy_location )
							: __( 'Counselling & Reiki', 'psychetherapy' )
					);
					?>
				</p>
				<h1 id="pt-hero-title"><?php echo esc_html( psychetherapy_opt( 'pt_hero_heading' ) ); ?></h1>
				<p class="pt-hero__lead"><?php echo esc_html( psychetherapy_opt( 'pt_hero_lead' ) ); ?></p>
				<?php if ( psychetherapy_opt( 'pt_hero_more' ) ) : ?>
					<p class="pt-hero__more"><?php echo esc_html( psychetherapy_opt( 'pt_hero_more' ) ); ?></p>
				<?php endif; ?>
				<div class="pt-btn-row">
					<a class="pt-btn pt-btn--primary" href="<?php echo $psychetherapy_book; // phpcs:ignore WordPress.Security.EscapeOutput ?>"<?php echo $psychetherapy_battrs; // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book your free consultation', 'psychetherapy' ); ?></a>
					<a class="pt-btn pt-btn--outline" href="#services"><?php esc_html_e( 'Services & prices', 'psychetherapy' ); ?></a>
				</div>
				<ul class="pt-hero__trust">
					<li><?php esc_html_e( 'NCPS accredited', 'psychetherapy' ); ?></li>
					<li><?php esc_html_e( '5-star client reviews', 'psychetherapy' ); ?></li>
					<li><?php echo esc_html( psychetherapy_opt( 'pt_online' ) ? __( 'In person or online', 'psychetherapy' ) : __( 'Private, confidential sessions', 'psychetherapy' ) ); ?></li>
				</ul>
			</div>
			<div class="pt-hero__media">
				<?php $psychetherapy_wash = psychetherapy_image_url( 'pt_hero_wash' ); ?>
				<div class="pt-hero__wash" aria-hidden="true"<?php echo $psychetherapy_wash ? ' style="background-image:url(' . esc_url( $psychetherapy_wash ) . ')"' : ''; ?>></div>
				<?php psychetherapy_option_image( 'pt_hero_image', __( 'The calm, private therapy room at Psychetherapy', 'psychetherapy' ), 'pt-hero__placeholder', 'large', true ); ?>
			</div>
		</div>
	</section>

	<?php
	psychetherapy_benefits(
		__( 'Just a few benefits of counselling', 'psychetherapy' ),
		psychetherapy_lines( 'pt_counselling_benefits' ),
		array( '2025/03/emotions.svg', '2025/03/stress-management-1.svg', '2025/03/communication.png', '2025/03/depression.png', '2025/03/love-yourself.png', '2025/03/growth.png' ),
		'',
		'pt-counselling-benefits'
	);
	?>

	<?php $psychetherapy_about_bg = psychetherapy_image_url( 'pt_hero_wash' ); ?>
	<section class="pt-section pt-about" aria-labelledby="pt-about-title"<?php echo $psychetherapy_about_bg ? ' style="background-image:url(' . esc_url( $psychetherapy_about_bg ) . ')"' : ''; ?>>
		<div class="pt-wrap pt-split">
			<div class="pt-split__media">
				<?php psychetherapy_option_image( 'pt_about_image', __( 'Suki Dosanjh, psychotherapist and Reiki healer', 'psychetherapy' ), 'pt-split__placeholder', 'medium_large' ); ?>
			</div>
			<div class="pt-split__copy">
				<h2 id="pt-about-title"><?php esc_html_e( 'Meet Suki', 'psychetherapy' ); ?></h2>
				<?php echo wp_kses_post( wpautop( esc_html( psychetherapy_opt( 'pt_about_text' ) ) ) ); ?>
				<?php
				$psychetherapy_sig = psychetherapy_opt( 'pt_show_signature' ) ? psychetherapy_image_url( 'pt_signature_image', 'medium' ) : '';
				if ( $psychetherapy_sig ) {
					printf( '<img class="pt-signature" src="%s" alt="%s" loading="lazy">', esc_url( $psychetherapy_sig ), esc_attr__( 'Suki Dosanjh’s signature', 'psychetherapy' ) );
				}
				?>
				<p class="pt-credentials">
					<?php
					echo esc_html( psychetherapy_opt( 'pt_credentials' ) );
					if ( $psychetherapy_ncps ) {
						echo ' · ' . esc_html( sprintf( /* translators: %s: membership number */ __( 'NCPS member %s', 'psychetherapy' ), $psychetherapy_ncps ) );
					}
					?>
				</p>
				<a href="<?php echo esc_url( psychetherapy_page_url( 'about' ) ); ?>"><strong><?php esc_html_e( 'Read more about me', 'psychetherapy' ); ?></strong> <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<?php
	psychetherapy_benefits(
		__( 'The benefits of Reiki', 'psychetherapy' ),
		psychetherapy_lines( 'pt_reiki_benefits' ),
		array( '2025/03/mental-wellbeing.png', '2025/03/stress-management-1.svg', '2025/03/inner-peace.png', '2025/03/body-health.png', '2025/03/stress-management-1.svg', '2025/03/pain-discomfort.png', '2025/03/medical-treatment.png', '2025/03/inner-body.png', '2025/03/medices.png' ),
		'pink',
		'pt-reiki-benefits'
	);
	?>

	<section class="pt-section pt-section--white" id="services" aria-labelledby="pt-services-title">
		<div class="pt-wrap">
			<div class="pt-section__intro">
				<h2 id="pt-services-title"><?php esc_html_e( 'Our services & prices', 'psychetherapy' ); ?></h2>
				<p><?php esc_html_e( 'Clear prices, no pressure. Every journey starts with a free chat to see if we’re a good fit.', 'psychetherapy' ); ?></p>
			</div>
			<div class="pt-cards">
				<article class="pt-card">
					<h3><?php esc_html_e( 'Counselling', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'Talking therapy for anxiety, depression, bereavement, loss, trauma and everyday overwhelm.', 'psychetherapy' ); ?></p>
					<?php if ( psychetherapy_opt( 'pt_price_counselling' ) ) : ?>
						<p class="pt-price">£<?php echo esc_html( psychetherapy_opt( 'pt_price_counselling' ) ); ?> <small><?php esc_html_e( 'per 60-minute session', 'psychetherapy' ); ?></small></p>
					<?php endif; ?>
					<?php if ( psychetherapy_opt( 'pt_package_note' ) ) : ?>
						<p class="pt-card__note"><?php echo esc_html( psychetherapy_opt( 'pt_package_note' ) ); ?></p>
					<?php endif; ?>
					<a class="pt-card__link" href="<?php echo esc_url( psychetherapy_service_url( 'counselling', 'counselling' ) ); ?>"><?php esc_html_e( 'About counselling', 'psychetherapy' ); ?> <span aria-hidden="true">→</span></a>
				</article>
				<article class="pt-card pt-card--sage">
					<h3><?php esc_html_e( 'Reiki healing', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'A gentle, fully clothed relaxation therapy to help you unwind, rest and feel more balanced.', 'psychetherapy' ); ?></p>
					<?php if ( psychetherapy_opt( 'pt_price_reiki' ) ) : ?>
						<p class="pt-price">£<?php echo esc_html( psychetherapy_opt( 'pt_price_reiki' ) ); ?> <small><?php esc_html_e( 'per 45–60 minute session', 'psychetherapy' ); ?></small></p>
					<?php endif; ?>
					<p class="pt-card__note"><?php esc_html_e( 'Can be combined with counselling', 'psychetherapy' ); ?></p>
					<a class="pt-card__link" href="<?php echo esc_url( psychetherapy_service_url( 'reiki-healing', 'reiki-healing' ) ); ?>"><?php esc_html_e( 'About Reiki', 'psychetherapy' ); ?> <span aria-hidden="true">→</span></a>
				</article>
				<article class="pt-card pt-card--dark">
					<h3><?php esc_html_e( 'Free consultation', 'psychetherapy' ); ?></h3>
					<p><?php esc_html_e( 'A 20–30 minute phone or video call to talk about what’s going on and how I can support you.', 'psychetherapy' ); ?></p>
					<p class="pt-price"><?php esc_html_e( 'Free', 'psychetherapy' ); ?> <small><?php esc_html_e( 'no obligation', 'psychetherapy' ); ?></small></p>
					<p class="pt-card__note"><?php esc_html_e( 'No referral needed', 'psychetherapy' ); ?></p>
					<a class="pt-card__link" href="<?php echo $psychetherapy_book; // phpcs:ignore WordPress.Security.EscapeOutput ?>"<?php echo $psychetherapy_battrs; // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book a time', 'psychetherapy' ); ?> <span aria-hidden="true">→</span></a>
				</article>
			</div>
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
					<p>
						<?php
						echo esc_html(
							$psychetherapy_town
								? sprintf( /* translators: %s: town */ __( 'In person in %s or online, weekly or at a rhythm that works for you.', 'psychetherapy' ), $psychetherapy_town )
								: __( 'Weekly or at a rhythm that works for you.', 'psychetherapy' )
						);
						?>
					</p>
				</li>
			</ol>
		</div>
	</section>

	<section class="pt-section pt-section--sand" aria-labelledby="pt-reviews-title">
		<div class="pt-wrap">
			<div class="pt-reviews__head">
				<h2 id="pt-reviews-title"><?php esc_html_e( 'What our clients say', 'psychetherapy' ); ?></h2>
				<?php if ( psychetherapy_opt( 'pt_rating_text' ) ) : ?>
					<p class="pt-reviews__rating"><?php echo esc_html( psychetherapy_opt( 'pt_rating_text' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( psychetherapy_opt( 'pt_reviews_shortcode' ) ) : ?>
				<?php echo do_shortcode( psychetherapy_opt( 'pt_reviews_shortcode' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php else : ?>
				<div class="pt-quotes">
					<figure class="pt-quote">
						<span class="pt-quote__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'psychetherapy' ); ?>">★★★★★</span>
						<blockquote><?php esc_html_e( '“Professional, non-judgemental and great at listening. Today I feel 100% more confident and able to cope better.”', 'psychetherapy' ); ?></blockquote>
						<figcaption><?php esc_html_e( 'Amy G. · Counselling', 'psychetherapy' ); ?></figcaption>
					</figure>
					<figure class="pt-quote">
						<span class="pt-quote__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'psychetherapy' ); ?>">★★★★★</span>
						<blockquote><?php esc_html_e( '“Suki offers a very calming and warm space. I felt safe and informed about what to expect.”', 'psychetherapy' ); ?></blockquote>
						<figcaption><?php esc_html_e( 'Nikki P. · Reiki', 'psychetherapy' ); ?></figcaption>
					</figure>
					<figure class="pt-quote">
						<span class="pt-quote__stars" role="img" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'psychetherapy' ); ?>">★★★★★</span>
						<blockquote><?php esc_html_e( '“A calm, caring and welcoming presence that immediately put me at ease. Highly recommend!”', 'psychetherapy' ); ?></blockquote>
						<figcaption><?php esc_html_e( 'Kiren D. · Reiki', 'psychetherapy' ); ?></figcaption>
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
	$psychetherapy_posts = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $psychetherapy_posts->have_posts() ) :
		?>
		<section class="pt-section pt-section--white" aria-labelledby="pt-blog-title">
			<div class="pt-wrap">
				<div class="pt-reviews__head">
					<h2 id="pt-blog-title"><?php esc_html_e( 'Our Blog', 'psychetherapy' ); ?></h2>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><strong><?php esc_html_e( 'All articles', 'psychetherapy' ); ?></strong> <span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
				<div class="pt-post-grid">
					<?php
					while ( $psychetherapy_posts->have_posts() ) :
						$psychetherapy_posts->the_post();
						get_template_part( 'template-parts/card', null, array( 'heading' => 'h3' ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php psychetherapy_cta_band(); ?>
</main>
<?php
get_footer();
