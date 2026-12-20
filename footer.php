<?php
/**
 * Site footer.
 *
 * @package Psychetherapy
 */

$psychetherapy_phone    = psychetherapy_opt( 'pt_phone' );
$psychetherapy_email    = psychetherapy_opt( 'pt_email' );
$psychetherapy_whatsapp = psychetherapy_opt( 'pt_whatsapp' );
?>
<footer class="pt-footer">
	<div class="pt-wrap">
		<div class="pt-footer__grid">
			<div>
				<?php
				$psychetherapy_imgs  = psychetherapy_default_images();
				$psychetherapy_white = psychetherapy_upload_url( $psychetherapy_imgs['logo_white'] );
				if ( $psychetherapy_white ) {
					printf( '<img class="pt-footer__logo" src="%s" alt="%s" width="220" height="43">', esc_url( $psychetherapy_white ), esc_attr( get_bloginfo( 'name' ) ) );
				} else {
					echo '<span class="pt-footer__brand">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
				<span><?php esc_html_e( 'Balance. Clarity. Transformation. Your journey to inner peace starts here.', 'psychetherapy' ); ?></span>
				<?php if ( psychetherapy_location_line( true ) ) : ?>
					<span><?php echo esc_html( psychetherapy_location_line( true ) ); ?></span>
				<?php endif; ?>
				<div class="pt-social">
					<?php if ( psychetherapy_opt( 'pt_facebook' ) ) : ?>
						<a href="<?php echo esc_url( psychetherapy_opt( 'pt_facebook' ) ); ?>">Facebook</a>
					<?php endif; ?>
					<?php if ( psychetherapy_opt( 'pt_instagram' ) ) : ?>
						<a href="<?php echo esc_url( psychetherapy_opt( 'pt_instagram' ) ); ?>">Instagram</a>
					<?php endif; ?>
				</div>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Quick links', 'psychetherapy' ); ?>">
				<span class="pt-footer__title"><?php esc_html_e( 'Quick links', 'psychetherapy' ); ?></span>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'menu_class'     => 'pt-footer__links',
						'fallback_cb'    => 'psychetherapy_footer_fallback',
					)
				);
				?>
			</nav>
			<div>
				<span class="pt-footer__title"><?php esc_html_e( 'Get in touch', 'psychetherapy' ); ?></span>
				<?php if ( $psychetherapy_email ) : ?>
					<a href="mailto:<?php echo esc_attr( antispambot( $psychetherapy_email ) ); ?>"><?php echo esc_html( antispambot( $psychetherapy_email ) ); ?></a>
				<?php endif; ?>
				<?php if ( $psychetherapy_phone ) : ?>
					<a href="<?php echo esc_attr( psychetherapy_tel_href( $psychetherapy_phone ) ); ?>"><?php echo esc_html( $psychetherapy_phone ); ?></a>
				<?php endif; ?>
				<?php if ( $psychetherapy_whatsapp ) : ?>
					<a href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $psychetherapy_whatsapp ) ); ?>"><?php esc_html_e( 'Message on WhatsApp', 'psychetherapy' ); ?></a>
				<?php endif; ?>
				<?php if ( psychetherapy_opt( 'pt_hours' ) ) : ?>
					<span><?php echo esc_html( psychetherapy_opt( 'pt_hours' ) ); ?></span>
				<?php endif; ?>
			</div>
			<div>
				<span class="pt-footer__title"><?php esc_html_e( 'Need urgent help?', 'psychetherapy' ); ?></span>
				<span><?php esc_html_e( 'I don’t offer a crisis service. Call Samaritans free on 116 123, NHS 111, or 999 in an emergency.', 'psychetherapy' ); ?></span>
			</div>
			<?php if ( is_active_sidebar( 'footer-extra' ) ) : ?>
				<div><?php dynamic_sidebar( 'footer-extra' ); ?></div>
			<?php endif; ?>
		</div>
		<div class="pt-footer__bottom">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
