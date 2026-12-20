<?php
/**
 * Local business structured data (helps Google show the practice in local results).
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print ProfessionalService JSON-LD on the homepage.
 */
function psychetherapy_schema() {
	if ( ! is_front_page() ) {
		return;
	}

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'ProfessionalService',
		'@id'         => home_url( '/#practice' ),
		'name'        => get_bloginfo( 'name' ),
		'description' => __( 'Counselling, psychotherapy and Reiki healing with Suki Dosanjh, NCPS-accredited psychotherapist.', 'psychetherapy' ),
		'url'         => home_url( '/' ),
		'founder'     => array(
			'@type'    => 'Person',
			'name'     => 'Suki Dosanjh',
			'jobTitle' => 'Psychotherapist and Reiki practitioner',
		),
		'priceRange'  => '££',
	);

	$phone = psychetherapy_opt( 'pt_phone' );
	if ( $phone ) {
		$data['telephone'] = substr( psychetherapy_tel_href( $phone ), 4 );
	}
	$email = psychetherapy_opt( 'pt_email' );
	if ( $email ) {
		$data['email'] = $email;
	}
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$data['logo'] = wp_get_attachment_image_url( $logo_id, 'full' );
	}
	$hero_id = (int) psychetherapy_opt( 'pt_hero_image' );
	if ( $hero_id ) {
		$data['image'] = wp_get_attachment_image_url( $hero_id, 'large' );
	}

	$town = psychetherapy_opt( 'pt_town' );
	if ( $town ) {
		$address = array(
			'@type'           => 'PostalAddress',
			'addressLocality' => $town,
			'addressCountry'  => 'GB',
		);
		if ( psychetherapy_opt( 'pt_area' ) ) {
			$address['addressRegion'] = psychetherapy_opt( 'pt_area' );
		}
		if ( psychetherapy_opt( 'pt_street' ) ) {
			$address['streetAddress'] = psychetherapy_opt( 'pt_street' );
		}
		if ( psychetherapy_opt( 'pt_postcode' ) ) {
			$address['postalCode'] = psychetherapy_opt( 'pt_postcode' );
		}
		$data['address']    = $address;
		$data['areaServed'] = $town;
	}

	$offers = array();
	if ( psychetherapy_opt( 'pt_price_counselling' ) ) {
		$offers[] = array(
			'@type'         => 'Offer',
			'name'          => __( 'Counselling session (60 minutes)', 'psychetherapy' ),
			'price'         => psychetherapy_opt( 'pt_price_counselling' ),
			'priceCurrency' => 'GBP',
		);
	}
	if ( psychetherapy_opt( 'pt_price_reiki' ) ) {
		$offers[] = array(
			'@type'         => 'Offer',
			'name'          => __( 'Reiki healing session', 'psychetherapy' ),
			'price'         => psychetherapy_opt( 'pt_price_reiki' ),
			'priceCurrency' => 'GBP',
		);
	}
	if ( $offers ) {
		$data['makesOffer'] = $offers;
	}

	if ( function_exists( 'psychetherapy_plugin_opening_hours' ) ) {
		$opening = psychetherapy_plugin_opening_hours();
		if ( $opening ) {
			$data['openingHoursSpecification'] = $opening;
		}
	}

	$same_as = array( psychetherapy_opt( 'pt_facebook' ), psychetherapy_opt( 'pt_instagram' ) );
	if ( get_theme_mod( 'pt_use_plugin_details', true ) && function_exists( 'bd_social_links' ) ) {
		$same_as = array_merge( $same_as, array_values( bd_social_links() ) );
	}
	$same_as = array_values( array_unique( array_filter( $same_as ) ) );
	if ( $same_as ) {
		$data['sameAs'] = $same_as;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'psychetherapy_schema' );
