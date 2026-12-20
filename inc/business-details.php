<?php
/**
 * Business details from plugins.
 *
 * When the Business Details plugin (Settings › Business Details), Yoast Local SEO or
 * Yoast SEO (Settings › Site representation) has the practice's phone, email, address,
 * hours or social profiles filled in, the theme uses those, so the details only need
 * entering once. The Business Details plugin is read first. Anything a plugin doesn't have falls back to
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

	// Business Details plugin (stuartcorns23/WordpressPluginBusinessDetails).
	if ( function_exists( 'bd_get_details' ) && defined( 'BD_OPTION' ) && get_option( BD_OPTION ) ) {
		$bd     = bd_get_details();
		$source = 'Business Details';
		$add( 'pt_street', trim( $bd['address_1'] . ', ' . $bd['address_2'], ', ' ), $source );
		$add( 'pt_town', $bd['city'], $source );
		$add( 'pt_area', $bd['county'], $source );
		$add( 'pt_postcode', $bd['postcode'], $source );
		$add( 'pt_phone', $bd['phone'] ? $bd['phone'] : $bd['mobile'], $source );
		$add( 'pt_email', $bd['email'], $source );
		$add( 'pt_whatsapp', psychetherapy_uk_international( $bd['mobile'] ), $source );
		$add( 'pt_hours', psychetherapy_hours_summary( $bd['hours'], $bd['hours_note'] ), $source );
		$add( 'pt_facebook', $bd['social']['facebook'] ?? '', $source );
		$add( 'pt_instagram', $bd['social']['instagram'] ?? '', $source );
		if ( function_exists( 'bd_google_configured' ) && bd_google_configured() && function_exists( 'bd_get_google_reviews' ) ) {
			$reviews = bd_get_google_reviews();
			if ( $reviews && ! empty( $reviews['count'] ) ) {
				$add(
					'pt_rating_text',
					sprintf(
						/* translators: 1: stars, 2: rating, 3: number of reviews */
						_n( '%1$s %2$s from %3$s Google review', '%1$s %2$s from %3$s Google reviews', (int) $reviews['count'], 'psychetherapy' ),
						str_repeat( '★', max( 0, min( 5, (int) round( $reviews['rating'] ) ) ) ),
						number_format_i18n( $reviews['rating'], 1 ),
						number_format_i18n( $reviews['count'] )
					),
					$source
				);
			}
		}
	}

	// Yoast Local SEO (single location).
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
 * Turn a UK mobile (07…) into international digits for WhatsApp (447…).
 *
 * @param string $number Phone number.
 * @return string
 */
function psychetherapy_uk_international( $number ) {
	$digits = preg_replace( '/\D/', '', (string) $number );
	if ( preg_match( '/^07\d{9}$/', $digits ) ) {
		return '44' . substr( $digits, 1 );
	}
	if ( preg_match( '/^447\d{9}$/', $digits ) ) {
		return $digits;
	}
	return '';
}

/**
 * Short opening-hours line from the Business Details plugin, e.g. "Mon–Fri 9am–5pm · Sat 10am–2pm".
 *
 * @param array  $hours Day => array( closed, open, close ).
 * @param string $note  Extra note.
 * @return string
 */
function psychetherapy_hours_summary( $hours, $note = '' ) {
	$short = array(
		'monday'    => __( 'Mon', 'psychetherapy' ),
		'tuesday'   => __( 'Tue', 'psychetherapy' ),
		'wednesday' => __( 'Wed', 'psychetherapy' ),
		'thursday'  => __( 'Thu', 'psychetherapy' ),
		'friday'    => __( 'Fri', 'psychetherapy' ),
		'saturday'  => __( 'Sat', 'psychetherapy' ),
		'sunday'    => __( 'Sun', 'psychetherapy' ),
	);
	$time = function ( $t ) {
		$ts = strtotime( '1970-01-01 ' . $t . ' UTC' );
		if ( false === $ts ) {
			return $t;
		}
		return gmdate( '00' === gmdate( 'i', $ts ) ? 'ga' : 'g:ia', $ts );
	};

	$groups = array();
	foreach ( $short as $day => $label ) {
		$h = isset( $hours[ $day ] ) ? (array) $hours[ $day ] : array();
		if ( ! empty( $h['closed'] ) || empty( $h['open'] ) || empty( $h['close'] ) ) {
			$groups[] = null;
			continue;
		}
		$range = $time( $h['open'] ) . '–' . $time( $h['close'] );
		$last  = end( $groups );
		if ( $last && $last['range'] === $range ) {
			$groups[ key( $groups ) ]['to'] = $label;
		} else {
			$groups[] = array( 'from' => $label, 'to' => '', 'range' => $range );
		}
	}

	$parts = array();
	foreach ( array_filter( $groups ) as $g ) {
		$parts[] = ( $g['to'] ? $g['from'] . '–' . $g['to'] : $g['from'] ) . ' ' . $g['range'];
	}
	$line = implode( ' · ', $parts );
	$note = trim( (string) $note );
	if ( $note ) {
		$line = $line ? $line . '. ' . $note : $note;
	}
	return $line;
}

/**
 * Opening hours as schema.org OpeningHoursSpecification, from the Business Details plugin.
 *
 * @return array
 */
function psychetherapy_plugin_opening_hours() {
	if ( ! get_theme_mod( 'pt_use_plugin_details', true ) || ! function_exists( 'bd_get_details' ) || ! defined( 'BD_OPTION' ) || ! get_option( BD_OPTION ) ) {
		return array();
	}
	$out = array();
	foreach ( bd_get_details()['hours'] as $day => $h ) {
		if ( empty( $h['closed'] ) && ! empty( $h['open'] ) && ! empty( $h['close'] ) ) {
			$out[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => ucfirst( $day ),
				'opens'     => $h['open'],
				'closes'    => $h['close'],
			);
		}
	}
	return $out;
}

/**
 * The theme prints a fuller business schema on the homepage, so skip the plugin's copy there
 * to avoid Google seeing two businesses.
 */
function psychetherapy_dedupe_plugin_schema() {
	if ( is_front_page() && get_theme_mod( 'pt_use_plugin_details', true ) && has_action( 'wp_head', 'bd_output_schema' ) ) {
		remove_action( 'wp_head', 'bd_output_schema' );
	}
}
add_action( 'template_redirect', 'psychetherapy_dedupe_plugin_schema' );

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
	if ( function_exists( 'bd_get_details' ) ) {
		$plugins[] = 'Business Details';
	}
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
			'label'       => __( 'Use details from my Business Details / SEO plugin', 'psychetherapy' ),
			'description' => $plugins
				/* translators: %s: plugin names */
				? sprintf( __( 'Found: %s. Phone, email, address, hours and social links filled in there are used instead of the boxes below.', 'psychetherapy' ), implode( ', ', $plugins ) )
				: __( 'No supported plugin found (Business Details, Yoast SEO or Yoast Local SEO). The boxes below are used.', 'psychetherapy' ),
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
