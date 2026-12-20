<?php
/**
 * Business details from SEO plugins.
 *
 * When Yoast SEO (Settings › Site representation) or Yoast Local SEO has the practice's
 * phone, email, address or social profiles filled in, the theme uses those, so the details
 * only need entering once. Anything a plugin doesn't have falls back to
 * Customizer › Psychetherapy details. Switch off under Location & contact.
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme option => array( value, plugin label ) for every detail a plugin provides.
 *
 * @return array
 */
function psychetherapy_plugin_details() {
	static $details = null;
	if ( null !== $details ) {
		return $details;
	}
	$details = array();
	$add     = function ( $key, $value, $source ) use ( &$details ) {
		$value = is_string( $value ) ? trim( $value ) : '';
		if ( '' !== $value && ! isset( $details[ $key ] ) ) {
			$details[ $key ] = array( $value, $source );
		}
	};

	// Yoast Local SEO (single location). Most specific, so it is read first.
	if ( defined( 'WPSEO_LOCAL_VERSION' ) ) {
		$local = get_option( 'wpseo_local' );
		if ( is_array( $local ) ) {
			$source = 'Yoast Local SEO';
			$street = trim( ( $local['location_address'] ?? '' ) . ', ' . ( $local['location_address_2'] ?? '' ), ', ' );
			$add( 'pt_street', $street, $source );
			$add( 'pt_town', $local['location_city'] ?? '', $source );
			$add( 'pt_area', $local['location_state'] ?? '', $source );
			$add( 'pt_postcode', $local['location_zipcode'] ?? '', $source );
			$add( 'pt_phone', $local['location_phone'] ?? '', $source );
			$add( 'pt_email', $local['location_email'] ?? '', $source );
		}
	}

	// Yoast SEO: Settings › Site representation (organisation details and other profiles).
	if ( defined( 'WPSEO_VERSION' ) ) {
		$source = 'Yoast SEO';
		$titles = get_option( 'wpseo_titles' );
		if ( is_array( $titles ) && 'person' !== ( $titles['company_or_person'] ?? 'company' ) ) {
			$add( 'pt_phone', $titles['org-phone'] ?? '', $source );
			$add( 'pt_email', $titles['org-email'] ?? '', $source );
		}
		$social = get_option( 'wpseo_social' );
		if ( is_array( $social ) ) {
			$add( 'pt_facebook', $social['facebook_site'] ?? '', $source );
			foreach ( (array) ( $social['other_social_urls'] ?? array() ) as $url ) {
				if ( is_string( $url ) && false !== stripos( $url, 'instagram.com' ) ) {
					$add( 'pt_instagram', $url, $source );
				}
			}
		}
	}

	if ( isset( $details['pt_email'] ) && ! is_email( $details['pt_email'][0] ) ) {
		unset( $details['pt_email'] );
	}
	foreach ( array( 'pt_facebook', 'pt_instagram' ) as $key ) {
		if ( isset( $details[ $key ] ) && ! preg_match( '#^https?://#i', esc_url_raw( $details[ $key ][0] ) ) ) {
			unset( $details[ $key ] );
		}
	}

	return apply_filters( 'psychetherapy_plugin_details', $details );
}

/**
 * Use plugin values for theme options when switched on.
 *
 * @param string $key Option.
 * @return string|null Plugin value, or null to use the Customizer.
 */
function psychetherapy_plugin_value( $key ) {
	if ( 0 === strpos( $key, 'pt_use_plugin' ) || ! get_theme_mod( 'pt_use_plugin_details', true ) ) {
		return null;
	}
	$details = psychetherapy_plugin_details();
	return isset( $details[ $key ] ) ? $details[ $key ][0] : null;
}

/**
 * In the Customizer, say which fields are coming from a plugin.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function psychetherapy_plugin_details_customizer( $wp_customize ) {
	$plugins = array();
	if ( defined( 'WPSEO_VERSION' ) ) {
		$plugins[] = 'Yoast SEO';
	}
	if ( defined( 'WPSEO_LOCAL_VERSION' ) ) {
		$plugins[] = 'Yoast Local SEO';
	}

	$wp_customize->add_setting(
		'pt_use_plugin_details',
		array(
			'default'           => true,
			'sanitize_callback' => 'psychetherapy_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'pt_use_plugin_details',
		array(
			'section'     => 'pt_location',
			'priority'    => 1,
			'type'        => 'checkbox',
			'label'       => __( 'Use business details from my SEO plugin', 'psychetherapy' ),
			'description' => $plugins
				/* translators: %s: plugin names */
				? sprintf( __( 'Found: %s. Phone, email, address and social links filled in there are used instead of the boxes below.', 'psychetherapy' ), implode( ', ', $plugins ) )
				: __( 'No supported plugin found (Yoast SEO or Yoast Local SEO). The boxes below are used.', 'psychetherapy' ),
		)
	);

	foreach ( psychetherapy_plugin_details() as $key => $detail ) {
		$control = $wp_customize->get_control( $key );
		if ( $control ) {
			/* translators: 1: plugin name, 2: value */
			$note                  = sprintf( __( 'Using %1$s: “%2$s”. This box is only used if that is cleared or the option above is unticked.', 'psychetherapy' ), $detail[1], $detail[0] );
			$control->description = trim( $note . ' ' . $control->description );
		}
	}
}
add_action( 'customize_register', 'psychetherapy_plugin_details_customizer', 20 );
