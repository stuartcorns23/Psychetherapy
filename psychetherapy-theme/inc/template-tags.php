<?php
/**
 * Small template helpers.
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a page by its slug, or a fallback.
 *
 * @param string $slug     Page slug.
 * @param string $fallback Fallback URL.
 * @return string
 */
function psychetherapy_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback ? $fallback : home_url( '/' . $slug . '/' );
}

/**
 * Where booking buttons go: the booking link, else the Contact page.
 *
 * @return string
 */
function psychetherapy_booking_url() {
	$url = psychetherapy_opt( 'pt_booking_url' );
	return $url ? $url : psychetherapy_page_url( 'contact' );
}

/**
 * Extra attributes for booking links (new tab for external booking tools).
 *
 * @return string
 */
function psychetherapy_booking_attrs() {
	$url = psychetherapy_opt( 'pt_booking_url' );
	if ( $url && wp_parse_url( $url, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		return ' target="_blank" rel="noopener"';
	}
	return '';
}

/**
 * tel: link for a UK number, in international format.
 *
 * @param string $phone Phone as displayed.
 * @return string
 */
function psychetherapy_tel_href( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', $phone );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '+44' . substr( $digits, 1 );
	}
	return 'tel:' . $digits;
}

/**
 * "Town and online" style line. Empty string when no town is set.
 *
 * @param bool $with_area Include county/region.
 * @return string
 */
function psychetherapy_location_line( $with_area = false ) {
	$parts = array();
	$town  = psychetherapy_opt( 'pt_town' );
	if ( $town ) {
		$parts[] = $town;
	}
	if ( $with_area && psychetherapy_opt( 'pt_area' ) ) {
		$parts[] = psychetherapy_opt( 'pt_area' );
	}
	$line = implode( ', ', $parts );
	if ( psychetherapy_opt( 'pt_online' ) ) {
		$line = $line ? sprintf( /* translators: %s: town */ __( '%s and online', 'psychetherapy' ), $line ) : __( 'In person and online', 'psychetherapy' );
	}
	return $line;
}

/**
 * Site logo or text brand.
 */
function psychetherapy_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<a class="pt-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true" fill="none" stroke="#8e4f55" stroke-width="1.8" stroke-linecap="round"><path d="M20 10v22"/><path d="M20 16c-4-8-14-9-15-3s6 9 15 6"/><path d="M20 16c4-8 14-9 15-3s-6 9-15 6"/><path d="M20 22c-3 3-10 7-11 11 4 1 9-3 11-8"/><path d="M20 22c3 3 10 7 11 11-4 1-9-3-11-8"/></svg>
		<span class="pt-brand__text">
			<span class="pt-brand__name"><?php bloginfo( 'name' ); ?></span>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<span class="pt-brand__tag"><?php bloginfo( 'description' ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/**
 * Menu shown before a "Main menu" is assigned: links to the usual pages that exist.
 */
function psychetherapy_menu_fallback() {
	$items = array(
		'about'         => __( 'About', 'psychetherapy' ),
		'counselling'   => __( 'Counselling', 'psychetherapy' ),
		'reiki-healing' => __( 'Reiki', 'psychetherapy' ),
		'faqs'          => __( 'FAQs', 'psychetherapy' ),
		'our-blog'      => __( 'Blog', 'psychetherapy' ),
		'contact'       => __( 'Contact', 'psychetherapy' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( ! $page && 'our-blog' === $slug && get_option( 'page_for_posts' ) ) {
			$page = get_post( get_option( 'page_for_posts' ) );
		}
		if ( ! $page ) {
			continue;
		}
		$current = is_page( $page->ID ) ? ' class="current-menu-item"' : '';
		printf( '<li%s><a href="%s">%s</a></li>', $current, esc_url( get_permalink( $page ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer links fallback.
 */
function psychetherapy_footer_fallback() {
	echo '<ul>';
	$privacy = get_privacy_policy_url();
	if ( $privacy ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $privacy ), esc_html__( 'Privacy policy', 'psychetherapy' ) );
	}
	$faqs = get_page_by_path( 'faqs' );
	if ( $faqs ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $faqs ) ), esc_html__( 'FAQs', 'psychetherapy' ) );
	}
	echo '</ul>';
}

/**
 * Booking call-to-action band, used on the homepage and interior pages.
 */
function psychetherapy_cta_band() {
	$phone = psychetherapy_opt( 'pt_phone' );
	?>
	<section class="pt-section" id="book" aria-labelledby="pt-cta-title">
		<div class="pt-wrap">
			<div class="pt-cta">
				<div class="pt-cta__copy">
					<h2 id="pt-cta-title"><?php esc_html_e( 'Ready to take the first step?', 'psychetherapy' ); ?></h2>
					<p><?php esc_html_e( 'Book a free 20-minute consultation. There’s no pressure and nothing to prepare.', 'psychetherapy' ); ?></p>
				</div>
				<div class="pt-btn-row">
					<a class="pt-btn pt-btn--light" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book online', 'psychetherapy' ); ?></a>
					<?php if ( $phone ) : ?>
						<a class="pt-btn pt-btn--ghost-light" href="<?php echo esc_attr( psychetherapy_tel_href( $phone ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: phone */ __( 'Call %s', 'psychetherapy' ), $phone ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Image from a Customizer media setting, or a soft placeholder.
 *
 * @param string $key   Option key.
 * @param string $alt   Alt text.
 * @param string $class Placeholder class.
 * @param string $size  Image size.
 */
function psychetherapy_option_image( $key, $alt, $class, $size = 'large' ) {
	$id = (int) psychetherapy_opt( $key );
	if ( $id ) {
		echo wp_get_attachment_image( $id, $size, false, array( 'alt' => $alt ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	printf( '<div class="%s" role="img" aria-label="%s"></div>', esc_attr( $class ), esc_attr( $alt ) );
}
