<?php
/**
 * Page not found.
 *
 * @package Psychetherapy
 */

get_header();
?>
<main id="main">
	<header class="pt-page-head">
		<div class="pt-wrap"><div class="pt-prose">
			<h1><?php esc_html_e( 'Sorry, that page isn’t here', 'psychetherapy' ); ?></h1>
			<p><?php esc_html_e( 'It may have moved. You can head back to the homepage, or book a free consultation if that’s what you were looking for.', 'psychetherapy' ); ?></p>
			<div class="pt-btn-row" style="margin-top:24px">
				<a class="pt-btn pt-btn--primary" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book free consultation', 'psychetherapy' ); ?></a>
				<a class="pt-btn pt-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to homepage', 'psychetherapy' ); ?></a>
			</div>
		</div></div>
	</header>
	<div style="height:88px"></div>
</main>
<?php
get_footer();
