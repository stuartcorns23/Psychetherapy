<?php
/**
 * Site header.
 *
 * @package Psychetherapy
 */

?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'psychetherapy' ); ?></a>

<?php $psychetherapy_topbar = psychetherapy_opt( 'pt_topbar' ); ?>
<?php if ( $psychetherapy_topbar ) : ?>
	<div class="pt-topbar">
		<?php echo esc_html( $psychetherapy_topbar ); ?> ·
		<a href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book now', 'psychetherapy' ); ?></a>
	</div>
<?php endif; ?>

<header class="pt-header">
	<div class="pt-wrap pt-header__inner">
		<?php psychetherapy_brand(); ?>

		<button class="pt-menu-toggle" type="button" aria-controls="pt-nav" aria-expanded="false">
			<svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 4h14M2 9h14M2 14h14"/></svg>
			<?php esc_html_e( 'Menu', 'psychetherapy' ); ?>
		</button>

		<div class="pt-nav-backdrop" data-pt-close hidden></div>
		<nav id="pt-nav" class="pt-nav" aria-label="<?php esc_attr_e( 'Main', 'psychetherapy' ); ?>">
			<div class="pt-nav__head">
				<span class="pt-nav__title"><?php esc_html_e( 'Menu', 'psychetherapy' ); ?></span>
				<button class="pt-menu-close" type="button" data-pt-close>
					<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3l10 10M13 3L3 13"/></svg>
					<?php esc_html_e( 'Close', 'psychetherapy' ); ?>
				</button>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'psychetherapy_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
			<a class="pt-btn pt-btn--primary" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book free consultation', 'psychetherapy' ); ?></a>
		</nav>
	</div>
</header>
