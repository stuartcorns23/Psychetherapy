<?php
/**
 * Single service: /services/{name}/
 *
 * @package Psychetherapy
 */

get_header();

while ( have_posts() ) :
	the_post();
	$psychetherapy_id     = get_the_ID();
	$psychetherapy_fields = psychetherapy_service_fields();
	$psychetherapy_price  = get_post_meta( $psychetherapy_id, 'pt_price', true );
	$psychetherapy_unit   = get_post_meta( $psychetherapy_id, 'pt_price_unit', true );
	?>
	<main id="main">
		<?php
		psychetherapy_page_hero(
			array(
				'eyebrow' => __( 'Our services', 'psychetherapy' ),
				'title'   => get_the_title(),
				'intro'   => has_excerpt() ? get_the_excerpt() : '',
				'class'   => 'pt-band--service',
				'extra'   => function () use ( $psychetherapy_id, $psychetherapy_price, $psychetherapy_unit ) {
					$chips = array_filter(
						array(
							$psychetherapy_price ? trim( $psychetherapy_price . ' ' . $psychetherapy_unit ) : '',
							get_post_meta( $psychetherapy_id, 'pt_duration', true ),
							get_post_meta( $psychetherapy_id, 'pt_format', true ),
						)
					);
					if ( $chips ) {
						echo '<ul class="pt-chips pt-chips--hero">';
						foreach ( $chips as $chip ) {
							echo '<li>' . esc_html( $chip ) . '</li>';
						}
						echo '</ul>';
					}
					?>
					<div class="pt-btn-row pt-band__actions">
						<a class="pt-btn pt-btn--primary" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book your free consultation', 'psychetherapy' ); ?></a>
						<a class="pt-btn pt-btn--outline" href="#pt-details"><?php esc_html_e( 'Session details', 'psychetherapy' ); ?></a>
					</div>
					<?php
				},
			)
		);
		?>

		<div class="pt-wrap pt-service">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'pt-service__main' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="pt-service__image"><?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?></figure>
				<?php endif; ?>
				<div class="pt-prose pt-service__content">
					<?php the_content(); ?>
				</div>
				<?php
				$psychetherapy_faqs = function_exists( 'psychetherapy_get_faqs' ) ? psychetherapy_get_faqs( get_post_field( 'post_name', $psychetherapy_id ), 6 ) : array();
				if ( $psychetherapy_faqs ) :
					?>
					<section class="pt-service-faqs" aria-labelledby="pt-service-faqs-title">
						<h2 id="pt-service-faqs-title"><?php esc_html_e( 'Common questions', 'psychetherapy' ); ?></h2>
						<?php psychetherapy_faq_list( $psychetherapy_faqs ); ?>
						<?php $psychetherapy_faq_page = get_page_by_path( 'faqs' ); ?>
						<?php if ( $psychetherapy_faq_page ) : ?>
							<p class="pt-service-faqs__more"><a href="<?php echo esc_url( get_permalink( $psychetherapy_faq_page ) ); ?>"><strong><?php esc_html_e( 'See all FAQs', 'psychetherapy' ); ?></strong> <span aria-hidden="true">→</span></a></p>
						<?php endif; ?>
					</section>
				<?php endif; ?>
			</article>

			<aside class="pt-service__aside" id="pt-details" aria-label="<?php esc_attr_e( 'Session details', 'psychetherapy' ); ?>">
				<div class="pt-info-card pt-details">
					<h2><?php esc_html_e( 'Session details', 'psychetherapy' ); ?></h2>
					<?php if ( $psychetherapy_price ) : ?>
						<p class="pt-price"><?php echo esc_html( $psychetherapy_price ); ?> <?php if ( $psychetherapy_unit ) : ?><small><?php echo esc_html( $psychetherapy_unit ); ?></small><?php endif; ?></p>
					<?php endif; ?>
					<dl>
						<?php
						foreach ( array( 'pt_duration', 'pt_format', 'pt_payment', 'pt_packages' ) as $psychetherapy_key ) :
							$psychetherapy_value = get_post_meta( $psychetherapy_id, $psychetherapy_key, true );
							if ( ! $psychetherapy_value ) {
								continue;
							}
							?>
							<div><dt><?php echo esc_html( $psychetherapy_fields[ $psychetherapy_key ][0] ); ?></dt><dd><?php echo esc_html( $psychetherapy_value ); ?></dd></div>
						<?php endforeach; ?>
						<div><dt><?php esc_html_e( 'First step', 'psychetherapy' ); ?></dt><dd><?php esc_html_e( 'Free 20–30 minute consultation', 'psychetherapy' ); ?></dd></div>
					</dl>
					<a class="pt-btn pt-btn--primary pt-details__btn" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book free consultation', 'psychetherapy' ); ?></a>
					<?php if ( psychetherapy_opt( 'pt_phone' ) ) : ?>
						<p class="pt-details__call">
							<?php esc_html_e( 'Or call', 'psychetherapy' ); ?>
							<a href="<?php echo esc_attr( psychetherapy_tel_href( psychetherapy_opt( 'pt_phone' ) ) ); ?>"><?php echo esc_html( psychetherapy_opt( 'pt_phone' ) ); ?></a>
						</p>
					<?php endif; ?>
				</div>
				<p class="pt-details__crisis">
					<?php esc_html_e( 'Need urgent help? I don’t offer a crisis service. Call Samaritans free on', 'psychetherapy' ); ?>
					<a href="tel:116123">116 123</a>.
				</p>
			</aside>
		</div>

		<?php
		$psychetherapy_others = new WP_Query(
			array(
				'post_type'      => 'pt_service',
				'post__not_in'   => array( $psychetherapy_id ),
				'posts_per_page' => 3,
				'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'no_found_rows'  => true,
			)
		);
		if ( $psychetherapy_others->have_posts() ) :
			?>
			<section class="pt-section pt-section--sand" aria-labelledby="pt-others-title">
				<div class="pt-wrap">
					<div class="pt-reviews__head">
						<h2 id="pt-others-title"><?php esc_html_e( 'Other services', 'psychetherapy' ); ?></h2>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'pt_service' ) ); ?>"><strong><?php esc_html_e( 'All services & prices', 'psychetherapy' ); ?></strong> <span aria-hidden="true">→</span></a>
					</div>
					<div class="pt-services">
						<?php
						while ( $psychetherapy_others->have_posts() ) :
							$psychetherapy_others->the_post();
							get_template_part( 'template-parts/service-card', null, array( 'heading' => 'h3' ) );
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
endwhile;

get_footer();
