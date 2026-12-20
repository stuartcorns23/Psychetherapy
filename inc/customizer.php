<?php
/**
 * Customizer settings: practice details used across the theme.
 *
 * Appearance › Customize › Psychetherapy details.
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every theme option.
 *
 * @return array
 */
function psychetherapy_defaults() {
	return array(
		'pt_town'               => '',
		'pt_area'               => '',
		'pt_street'             => '',
		'pt_postcode'           => '',
		'pt_online'             => true,
		'pt_phone'              => '07957 559791',
		'pt_email'              => 'info@psychetherapy.co.uk',
		'pt_whatsapp'           => '447957559791',
		'pt_hours'              => 'Mon–Fri, 9am–5pm',
		'pt_booking_url'        => '',
		'pt_topbar'             => 'Free 20-minute consultation by phone or video',
		'pt_hero_heading'       => 'Nurturing Minds & Healing Hearts',
		'pt_hero_lead'          => 'As a Reiki healer and counselling therapist, I provide a compassionate and supportive space for anyone seeking balance, clarity and emotional well-being.',
		'pt_hero_more'          => 'Going through mental health difficulties can feel like a lonely journey, but it doesn’t have to be. Whether you’re navigating stress, anxiety, past traumas, grief, or simply seeking a deeper connection with yourself, my holistic approach brings together mind, body and spirit to guide you towards healing and inner peace.',
		'pt_counselling_benefits' => "Gain a deeper understanding of yourself and your emotions\nDevelop coping strategies to manage stress, anxiety and depression\nImprove communication, relationships and boundary-setting\nReceive support to address past traumas and unresolved issues\nBuild confidence, resilience and adaptability\nEnhance problem-solving, decision-making and personal growth",
		'pt_reiki_benefits'     => "Promotes deep relaxation and reduces stress\nSupports emotional balance and mental clarity\nEnhances overall well-being and inner peace\nEncourages rest and the body’s natural recovery\nReleases tension and helps energy flow\nHelps you feel more comfortable and at ease\nA gentle way to recharge and care for yourself\nEncourages spiritual growth and connection\nComplements traditional medical treatment",
		'pt_show_signature'     => true,
		'pt_hero_image'         => 0,
		'pt_hero_wash'          => 0,
		'pt_about_image'        => 0,
		'pt_signature_image'    => 0,
		'pt_about_text'         => "Hello, I’m Suki Dosanjh, a certified psychotherapist accredited by the National Counselling Psychotherapy Society and a dedicated Reiki healer.\n\nMy journey is driven by a passion for helping others find balance and well-being. I’m a caring and empathetic person who is always ready to lend a listening ear, and I firmly believe in the transformative power of positivity and the importance of nurturing a healthy mind.\n\nWhether you’re seeking therapeutic counselling or exploring the healing benefits of Reiki, I’m here to support you on your journey towards a healthier, more joyful life.",
		'pt_credentials'        => 'Suki Dosanjh · Cert. Hyp CS, Prof. Dip Psy C · Reiki Levels 1–3',
		'pt_ncps_number'        => '',
		'pt_price_counselling'  => '45',
		'pt_price_reiki'        => '35',
		'pt_package_note'       => '3- and 6-session packages available',
		'pt_reviews_shortcode'  => '',
		'pt_contact_shortcode'  => '',
		'pt_service_redirects'  => true,
		'pt_contact_intro'      => 'Taking the first step can feel like a big one. Send me a message, call or WhatsApp, whichever feels easiest. Everything you share is confidential.',
		'pt_rating_text'        => '★★★★★ 5-star reviews',
		'pt_facebook'           => 'https://www.facebook.com/psychetherapy1',
		'pt_instagram'          => 'https://www.instagram.com/psychetherapy_/',
	);
}

/**
 * Get a theme option with its default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function psychetherapy_opt( $key ) {
	$defaults = psychetherapy_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	if ( function_exists( 'psychetherapy_plugin_value' ) ) {
		$plugin = psychetherapy_plugin_value( $key );
		if ( null !== $plugin ) {
			return $plugin;
		}
	}
	return get_theme_mod( $key, $default );
}

/**
 * Register Customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function psychetherapy_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'psychetherapy',
		array(
			'title'    => __( 'Psychetherapy details', 'psychetherapy' ),
			'priority' => 25,
		)
	);

	$sections = array(
		'pt_location' => __( 'Location & contact', 'psychetherapy' ),
		'pt_booking'  => __( 'Booking & prices', 'psychetherapy' ),
		'pt_home'     => __( 'Homepage', 'psychetherapy' ),
		'pt_social'   => __( 'Reviews & social', 'psychetherapy' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'psychetherapy' ) );
	}

	$fields = array(
		// key => array( section, label, type, description ).
		'pt_town'              => array( 'pt_location', __( 'Town or city', 'psychetherapy' ), 'text', __( 'Shown in the hero, footer and Google schema. Important for local search.', 'psychetherapy' ) ),
		'pt_area'              => array( 'pt_location', __( 'County / region', 'psychetherapy' ), 'text', '' ),
		'pt_street'            => array( 'pt_location', __( 'Street address (optional)', 'psychetherapy' ), 'text', __( 'Only used in Google schema. Leave blank to keep it private.', 'psychetherapy' ) ),
		'pt_postcode'          => array( 'pt_location', __( 'Postcode (optional)', 'psychetherapy' ), 'text', '' ),
		'pt_online'            => array( 'pt_location', __( 'Offer online sessions', 'psychetherapy' ), 'checkbox', '' ),
		'pt_phone'             => array( 'pt_location', __( 'Phone', 'psychetherapy' ), 'text', '' ),
		'pt_email'             => array( 'pt_location', __( 'Email', 'psychetherapy' ), 'email', '' ),
		'pt_whatsapp'          => array( 'pt_location', __( 'WhatsApp number (international, digits only)', 'psychetherapy' ), 'text', __( 'e.g. 447957559791. Leave blank to hide.', 'psychetherapy' ) ),
		'pt_hours'             => array( 'pt_location', __( 'Opening hours', 'psychetherapy' ), 'text', '' ),
		'pt_booking_url'       => array( 'pt_booking', __( 'Booking link', 'psychetherapy' ), 'url', __( 'Your Calendly / Acuity / Cal.com link. If blank, booking buttons go to the Contact page.', 'psychetherapy' ) ),
		'pt_topbar'            => array( 'pt_booking', __( 'Top bar message', 'psychetherapy' ), 'text', __( 'Leave blank to hide the bar.', 'psychetherapy' ) ),
		'pt_service_redirects' => array( 'pt_booking', __( 'Send the old Our Services, Counselling and Reiki Healing pages to the new Services pages', 'psychetherapy' ), 'checkbox', __( 'Permanent (301) redirects, good for Google. Untick to keep the old pages.', 'psychetherapy' ) ),
		'pt_price_counselling' => array( 'pt_booking', __( 'Counselling price (£, per 60 min)', 'psychetherapy' ), 'text', '' ),
		'pt_price_reiki'       => array( 'pt_booking', __( 'Reiki price (£, per session)', 'psychetherapy' ), 'text', '' ),
		'pt_package_note'      => array( 'pt_booking', __( 'Package note', 'psychetherapy' ), 'text', __( 'e.g. 3 sessions £125 · 6 sessions £240', 'psychetherapy' ) ),
		'pt_contact_intro'     => array( 'pt_location', __( 'Contact page intro', 'psychetherapy' ), 'textarea', '' ),
		'pt_contact_shortcode' => array( 'pt_location', __( 'Contact form shortcode (optional)', 'psychetherapy' ), 'text', __( 'Leave blank to use the built-in form, which emails the address above. Paste a form plugin shortcode to use that instead.', 'psychetherapy' ) ),
		'pt_hero_heading'      => array( 'pt_home', __( 'Hero heading', 'psychetherapy' ), 'textarea', '' ),
		'pt_hero_lead'         => array( 'pt_home', __( 'Hero intro', 'psychetherapy' ), 'textarea', '' ),
		'pt_hero_more'         => array( 'pt_home', __( 'Hero second paragraph', 'psychetherapy' ), 'textarea', '' ),
		'pt_counselling_benefits' => array( 'pt_home', __( 'Benefits of counselling (one per line)', 'psychetherapy' ), 'textarea', '' ),
		'pt_reiki_benefits'    => array( 'pt_home', __( 'Benefits of Reiki (one per line)', 'psychetherapy' ), 'textarea', __( 'Tip: avoid medical claims such as curing pain or boosting immunity; UK advertising rules are strict for complementary therapies.', 'psychetherapy' ) ),
		'pt_about_text'        => array( 'pt_home', __( '“Meet Suki” text (blank line between paragraphs)', 'psychetherapy' ), 'textarea', '' ),
		'pt_show_signature'    => array( 'pt_home', __( 'Show Suki’s signature', 'psychetherapy' ), 'checkbox', '' ),
		'pt_credentials'       => array( 'pt_home', __( 'Qualifications line', 'psychetherapy' ), 'text', '' ),
		'pt_ncps_number'       => array( 'pt_home', __( 'NCPS membership number', 'psychetherapy' ), 'text', '' ),
		'pt_reviews_shortcode' => array( 'pt_social', __( 'Reviews shortcode (optional)', 'psychetherapy' ), 'text', __( 'Paste your Trustindex shortcode to show live Google reviews instead of the three quotes.', 'psychetherapy' ) ),
		'pt_rating_text'       => array( 'pt_social', __( 'Rating line', 'psychetherapy' ), 'text', '' ),
		'pt_facebook'          => array( 'pt_social', __( 'Facebook URL', 'psychetherapy' ), 'url', '' ),
		'pt_instagram'         => array( 'pt_social', __( 'Instagram URL', 'psychetherapy' ), 'url', '' ),
	);

	$defaults = psychetherapy_defaults();

	foreach ( $fields as $key => $field ) {
		list( $section, $label, $type, $description ) = $field;

		switch ( $type ) {
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'email':
				$sanitize = 'sanitize_email';
				break;
			case 'checkbox':
				$sanitize = 'psychetherapy_sanitize_checkbox';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'section'     => $section,
				'label'       => $label,
				'type'        => $type,
				'description' => $description,
			)
		);
	}

	$images = array(
		'pt_hero_image'      => __( 'Hero photo (defaults to your therapy room photo)', 'psychetherapy' ),
		'pt_hero_wash'       => __( 'Hero background wash (defaults to the watercolour)', 'psychetherapy' ),
		'pt_about_image'     => __( '“Meet Suki” photo (defaults to your portrait)', 'psychetherapy' ),
		'pt_signature_image' => __( 'Signature image', 'psychetherapy' ),
	);
	foreach ( $images as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$key,
				array(
					'section'   => 'pt_home',
					'label'     => $label,
					'mime_type' => 'image',
				)
			)
		);
	}
}
add_action( 'customize_register', 'psychetherapy_customize_register' );

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function psychetherapy_sanitize_checkbox( $value ) {
	return (bool) $value;
}
