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
	$defaults = psychetherapy_default_images();
	$logo     = psychetherapy_upload_url( $defaults['logo'] );
	if ( $logo ) {
		printf(
			'<a class="pt-brand" href="%s" rel="home"><img class="pt-brand__logo" src="%s" alt="%s" width="288" height="56"></a>',
			esc_url( home_url( '/' ) ),
			esc_url( $logo ),
			esc_attr( get_bloginfo( 'name' ) . ' – ' . get_bloginfo( 'description' ) )
		);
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
		'reiki-healing' => __( 'Reiki Healing', 'psychetherapy' ),
		'our-blog'      => __( 'Our Blog', 'psychetherapy' ),
		'faqs'          => __( 'FAQ’s', 'psychetherapy' ),
		'contact'       => __( 'Contact', 'psychetherapy' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $slug => $label ) {
		if ( in_array( $slug, array( 'counselling', 'reiki-healing' ), true ) ) {
			$service = get_page_by_path( $slug, OBJECT, 'pt_service' );
			if ( $service && 'publish' === $service->post_status ) {
				$current = is_single( $service->ID ) ? ' class="current-menu-item"' : '';
				printf( '<li%s><a href="%s">%s</a></li>', $current, esc_url( get_permalink( $service ) ), esc_html( $label ) );
				continue;
			}
		}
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
	echo '<ul class="pt-footer__links">';
	$links = array(
		'about'         => __( 'About', 'psychetherapy' ),
		'counselling'   => __( 'Counselling', 'psychetherapy' ),
		'reiki-healing' => __( 'Reiki Healing', 'psychetherapy' ),
		'faqs'          => __( 'FAQ’s', 'psychetherapy' ),
		'contact'       => __( 'Contact', 'psychetherapy' ),
	);
	foreach ( $links as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( $label ) );
		}
	}
	$privacy = get_privacy_policy_url();
	if ( $privacy ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $privacy ), esc_html__( 'Privacy Policy', 'psychetherapy' ) );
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
 * Images already in the Psychetherapy media library, used until another is chosen in the Customizer.
 *
 * @return array
 */
function psychetherapy_default_images() {
	return array(
		'pt_hero_image'      => '2024/01/20240103_131131-scaled-e1741094367662.jpg',
		'pt_hero_wash'       => '2023/11/landscape-7283516_1280-e1741094973254.jpg',
		'pt_about_image'     => '2025/03/s.dosanjh-e1742513451710.jpg',
		'pt_signature_image' => '2025/03/s.dosanjh.png',
		'logo'               => '2023/07/logo-1.png',
		'logo_white'         => '2024/01/logo-white.png',
	);
}

/**
 * URL of a file in wp-content/uploads, only if it exists on this site.
 *
 * @param string $relative Path under uploads.
 * @return string
 */
function psychetherapy_upload_url( $relative ) {
	$uploads = wp_get_upload_dir();
	if ( ! $relative || ! file_exists( trailingslashit( $uploads['basedir'] ) . $relative ) ) {
		return '';
	}
	return trailingslashit( $uploads['baseurl'] ) . $relative;
}

/**
 * URL for an image setting: the chosen attachment, else the original site's file.
 *
 * @param string $key  Option key.
 * @param string $size Image size.
 * @return string
 */
function psychetherapy_image_url( $key, $size = 'large' ) {
	$id = (int) psychetherapy_opt( $key );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, $size );
		if ( $url ) {
			return $url;
		}
	}
	$defaults = psychetherapy_default_images();
	return isset( $defaults[ $key ] ) ? psychetherapy_upload_url( $defaults[ $key ] ) : '';
}

/**
 * Image from a Customizer media setting (or the original site's photo), or a soft placeholder.
 *
 * @param string $key   Option key.
 * @param string $alt   Alt text.
 * @param string $class Placeholder class.
 * @param string $size  Image size.
 */
function psychetherapy_option_image( $key, $alt, $class, $size = 'large', $eager = false ) {
	$load = $eager ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array();
	$id = (int) psychetherapy_opt( $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		echo wp_get_attachment_image( $id, $size, false, array_merge( array( 'alt' => $alt ), $load ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	$url = psychetherapy_image_url( $key, $size );
	if ( $url ) {
		printf( '<img src="%s" alt="%s" %s decoding="async">', esc_url( $url ), esc_attr( $alt ), $eager ? 'fetchpriority="high"' : 'loading="lazy"' );
		return;
	}
	printf( '<div class="%s" role="img" aria-label="%s"></div>', esc_attr( $class ), esc_attr( $alt ) );
}

/**
 * Benefit list items from a one-per-line Customizer field.
 *
 * @param string $key Option key.
 * @return string[]
 */
function psychetherapy_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) psychetherapy_opt( $key ) ) ) ) );
}

/**
 * Print a benefits band, using the original site's icons where they exist.
 *
 * @param string   $title   Heading.
 * @param string[] $items   Benefit lines.
 * @param string[] $icons   Icon paths under uploads, in order.
 * @param string   $variant '' or 'pink'.
 * @param string   $id      Heading id.
 */
function psychetherapy_benefits( $title, $items, $icons, $variant, $id ) {
	if ( ! $items ) {
		return;
	}
	?>
	<section class="pt-benefits<?php echo $variant ? ' pt-benefits--' . esc_attr( $variant ) : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>">
		<div class="pt-wrap">
			<h2 id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $title ); ?></h2>
			<ul class="pt-benefits__grid">
				<?php foreach ( $items as $i => $item ) : ?>
					<li>
						<?php
						$icon = isset( $icons[ $i ] ) ? psychetherapy_upload_url( $icons[ $i ] ) : '';
						if ( $icon ) {
							printf( '<img src="%s" alt="" width="56" height="56" loading="lazy" decoding="async">', esc_url( $icon ) );
						}
						?>
						<span><?php echo esc_html( $item ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
}

/**
 * Slim hero band at the top of inner pages.
 *
 * @param array $args {
 *     @type string   $title   Heading (required).
 *     @type string   $intro   One line under the heading.
 *     @type string   $eyebrow Small label above the heading.
 *     @type callable $extra   Prints extra content (chips, buttons) under the intro.
 *     @type string   $class   Extra class.
 * }
 */
function psychetherapy_page_hero( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'   => '',
			'intro'   => '',
			'eyebrow' => '',
			'extra'   => null,
			'class'   => '',
		)
	);
	$wash = psychetherapy_image_url( 'pt_hero_wash' );
	?>
	<header class="pt-band <?php echo esc_attr( $args['class'] ); ?>"<?php echo $wash ? ' style="--pt-wash:url(' . esc_url( $wash ) . ')"' : ''; ?>>
		<div class="pt-wrap pt-band__inner">
			<?php if ( $args['eyebrow'] ) : ?>
				<p class="pt-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h1><?php echo wp_kses_post( $args['title'] ); ?></h1>
			<?php if ( $args['intro'] ) : ?>
				<p class="pt-band__intro"><?php echo esc_html( $args['intro'] ); ?></p>
			<?php endif; ?>
			<?php
			if ( is_callable( $args['extra'] ) ) {
				call_user_func( $args['extra'] );
			}
			?>
		</div>
	</header>
	<?php
}
