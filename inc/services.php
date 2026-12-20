<?php
/**
 * "Service" content type: Counselling, Reiki and any future services.
 *
 * Archive: /services/   Single: /services/{name}/
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Service post type.
 */
function psychetherapy_register_services() {
	register_post_type(
		'pt_service',
		array(
			'labels'        => array(
				'name'               => __( 'Services', 'psychetherapy' ),
				'singular_name'      => __( 'Service', 'psychetherapy' ),
				'add_new_item'       => __( 'Add new service', 'psychetherapy' ),
				'edit_item'          => __( 'Edit service', 'psychetherapy' ),
				'new_item'           => __( 'New service', 'psychetherapy' ),
				'view_item'          => __( 'View service', 'psychetherapy' ),
				'view_items'         => __( 'View services', 'psychetherapy' ),
				'search_items'       => __( 'Search services', 'psychetherapy' ),
				'not_found'          => __( 'No services found', 'psychetherapy' ),
				'all_items'          => __( 'All services', 'psychetherapy' ),
				'archives'           => __( 'Our services', 'psychetherapy' ),
				'menu_name'          => __( 'Services', 'psychetherapy' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'services',
			'rewrite'       => array( 'slug' => 'services', 'with_front' => false ),
			'menu_icon'     => 'dashicons-heart',
			'menu_position' => 21,
			'hierarchical'  => false,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'psychetherapy_register_services' );

/**
 * Service detail fields.
 *
 * @return array key => array( label, placeholder ).
 */
function psychetherapy_service_fields() {
	return array(
		'pt_price'      => array( __( 'Price', 'psychetherapy' ), __( 'e.g. £45 or Free', 'psychetherapy' ) ),
		'pt_price_unit' => array( __( 'Price is for', 'psychetherapy' ), __( 'e.g. per 60-minute session', 'psychetherapy' ) ),
		'pt_duration'   => array( __( 'Length', 'psychetherapy' ), __( 'e.g. 60 minutes', 'psychetherapy' ) ),
		'pt_format'     => array( __( 'Where', 'psychetherapy' ), __( 'e.g. In person or online', 'psychetherapy' ) ),
		'pt_payment'    => array( __( 'Payment', 'psychetherapy' ), __( 'e.g. Cash or bank transfer', 'psychetherapy' ) ),
		'pt_packages'   => array( __( 'Good to know', 'psychetherapy' ), __( 'e.g. 3- and 6-session packages available', 'psychetherapy' ) ),
	);
}

/**
 * Register meta so it is available in the REST API and block editor.
 */
function psychetherapy_register_service_meta() {
	foreach ( array_keys( psychetherapy_service_fields() ) as $key ) {
		register_post_meta(
			'pt_service',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'psychetherapy_register_service_meta' );

/**
 * "Session details" box on the edit screen.
 */
function psychetherapy_service_metabox() {
	add_meta_box( 'pt_service_details', __( 'Session details', 'psychetherapy' ), 'psychetherapy_service_metabox_html', 'pt_service', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'psychetherapy_service_metabox' );

/**
 * Meta box fields.
 *
 * @param WP_Post $post Post.
 */
function psychetherapy_service_metabox_html( $post ) {
	wp_nonce_field( 'pt_service_meta', 'pt_service_meta_nonce' );
	foreach ( psychetherapy_service_fields() as $key => $field ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" class="widefat" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s"></p>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			esc_attr( $field[1] )
		);
	}
	echo '<p class="description">' . esc_html__( 'The short description shown on cards comes from the Excerpt box. Order services with Page Attributes › Order.', 'psychetherapy' ) . '</p>';
}

/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function psychetherapy_service_save( $post_id ) {
	if ( ! isset( $_POST['pt_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['pt_service_meta_nonce'] ) ), 'pt_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( psychetherapy_service_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pt_service', 'psychetherapy_service_save' );

/**
 * Archive lists services in the order set under Page Attributes.
 *
 * @param WP_Query $query Query.
 */
function psychetherapy_service_order( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'pt_service' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$query->set( 'posts_per_page', 50 );
	}
}
add_action( 'pre_get_posts', 'psychetherapy_service_order' );

/**
 * URL of a service by slug, falling back to a page with the given slug.
 *
 * @param string $slug      Service slug.
 * @param string $page_slug Fallback page slug.
 * @return string
 */
function psychetherapy_service_url( $slug, $page_slug ) {
	$service = get_page_by_path( $slug, OBJECT, 'pt_service' );
	if ( $service && 'publish' === $service->post_status ) {
		return get_permalink( $service );
	}
	return psychetherapy_page_url( $page_slug );
}

/**
 * Print the price line for a service.
 *
 * @param int $post_id Post ID.
 */
function psychetherapy_service_price( $post_id ) {
	$price = get_post_meta( $post_id, 'pt_price', true );
	if ( ! $price ) {
		return;
	}
	$unit = get_post_meta( $post_id, 'pt_price_unit', true );
	echo '<p class="pt-price">' . esc_html( $price );
	if ( $unit ) {
		echo ' <small>' . esc_html( $unit ) . '</small>';
	}
	echo '</p>';
}

/**
 * On theme activation: register the type, refresh permalinks and add the two current services once.
 */
function psychetherapy_services_activate() {
	psychetherapy_register_services();
	psychetherapy_register_service_meta();

	if ( ! get_option( 'psychetherapy_services_seeded' ) ) {
		$existing = get_posts( array( 'post_type' => 'pt_service', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( ! $existing ) {
			foreach ( psychetherapy_default_services() as $i => $service ) {
				$id = wp_insert_post(
					array(
						'post_type'    => 'pt_service',
						'post_status'  => 'publish',
						'post_title'   => $service['title'],
						'post_name'    => $service['slug'],
						'post_excerpt' => $service['excerpt'],
						'post_content' => $service['content'],
						'menu_order'   => $i,
					)
				);
				if ( $id && ! is_wp_error( $id ) ) {
					foreach ( $service['meta'] as $key => $value ) {
						update_post_meta( $id, $key, $value );
					}
				}
			}
		}
		update_option( 'psychetherapy_services_seeded', 1 );
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'psychetherapy_services_activate' );

/**
 * Run the set-up again when the theme is updated in place (e.g. by git pull or
 * uploading a new version), because WordPress only fires after_switch_theme on activation.
 */
function psychetherapy_maybe_upgrade() {
	if ( get_option( 'psychetherapy_version' ) === PSYCHETHERAPY_VERSION ) {
		return;
	}
	psychetherapy_services_activate();
	if ( function_exists( 'psychetherapy_faqs_seed' ) ) {
		psychetherapy_faqs_seed();
	}
	flush_rewrite_rules( false );
	update_option( 'psychetherapy_version', PSYCHETHERAPY_VERSION );
}
add_action( 'init', 'psychetherapy_maybe_upgrade', 99 );

/**
 * Send the old Elementor service pages to the new Services pages (301), if switched on.
 */
function psychetherapy_service_redirects() {
	if ( ! psychetherapy_opt( 'pt_service_redirects' ) || ! is_page() ) {
		return;
	}
	$map = array(
		'my-services'   => '',
		'our-services'  => '',
		'counselling'   => 'counselling',
		'reiki-healing' => 'reiki-healing',
	);
	foreach ( $map as $page_slug => $service_slug ) {
		if ( ! is_page( $page_slug ) ) {
			continue;
		}
		if ( '' === $service_slug ) {
			$has = get_posts( array( 'post_type' => 'pt_service', 'numberposts' => 1, 'fields' => 'ids' ) );
			$url = $has ? get_post_type_archive_link( 'pt_service' ) : '';
		} else {
			$service = get_page_by_path( $service_slug, OBJECT, 'pt_service' );
			$url     = ( $service && 'publish' === $service->post_status ) ? get_permalink( $service ) : '';
		}
		if ( $url ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'psychetherapy_service_redirects' );

/**
 * Starting content, taken from the current Counselling and Reiki Healing pages.
 *
 * @return array
 */
function psychetherapy_default_services() {
	return array(
		array(
			'title'   => 'Counselling',
			'slug'    => 'counselling',
			'excerpt' => 'Compassionate, professional counselling in a safe and confidential space, to help you find clarity, healing and strength.',
			'meta'    => array(
				'pt_price'      => '£45',
				'pt_price_unit' => 'per 60-minute session',
				'pt_duration'   => '60 minutes',
				'pt_format'     => 'In person or online',
				'pt_payment'    => 'Cash or bank transfer',
				'pt_packages'   => 'Intro package of 3 sessions, or a 6-session package',
			),
			'content' => '<!-- wp:paragraph -->
<p>At Psychetherapy I offer compassionate and professional counselling to support you through life’s challenges. Sessions provide a safe and confidential space to explore your thoughts and feelings, helping you find clarity, healing and strength.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Areas I support</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li><strong>Bereavement and grief</strong>: guidance and emotional support to help you process the loss of a loved one.</li><li><strong>Loss</strong>: support through the end of a relationship, job loss or other significant life changes.</li><li><strong>Anxiety and stress</strong>: techniques and strategies to help manage overwhelming feelings and regain balance.</li><li><strong>Depression</strong>: personalised support to help you navigate low moods and emotional struggles.</li><li><strong>Trauma</strong>: support for those who have experienced trauma and other distressing life events.</li><li><strong>General emotional wellbeing</strong>: a safe space to talk and receive guidance for any personal challenge.</li></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2>How it works</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We start with a free 20–30 minute consultation by phone or video to talk about what’s brought you here and how I can best support you. Each session then lasts one hour.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Packages</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li><strong>Intro package (3 sessions)</strong>: the recommended minimum to begin your journey.</li><li><strong>6-session package</strong>: a structured approach for ongoing support. Contact me for details.</li></ul>
<!-- /wp:list -->',
		),
		array(
			'title'   => 'Reiki Healing',
			'slug'    => 'reiki-healing',
			'excerpt' => 'Private and confidential Reiki sessions designed to promote relaxation, balance and overall well-being.',
			'meta'    => array(
				'pt_price'      => '£35',
				'pt_price_unit' => 'per session',
				'pt_duration'   => '45–60 minutes',
				'pt_format'     => 'In person, private and confidential',
				'pt_payment'    => 'Cash on the day, or bank transfer 24 hours before',
				'pt_packages'   => 'Can be combined with counselling',
			),
			'content' => '<!-- wp:paragraph -->
<p>I offer private and confidential Reiki healing sessions designed to promote relaxation, balance and overall well-being. Reiki is a gentle, non-invasive energy practice that helps restore harmony to the mind, body and spirit.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>What to expect</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Reiki uses a gentle laying on of hands, starting at the top of your head. You stay fully clothed, and a pillow and blanket are provided for comfort. I then move around the body, working to clear tension and blockages within your energy system.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Each session is tailored to you, whether you’re looking to ease stress, find emotional healing or a renewed sense of harmony. Everything is explained in detail before we begin.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Booking and cancellations</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li><strong>Rescheduling</strong>: you can move your session with at least 48 hours’ notice.</li><li><strong>Deposits</strong>: a deposit may be needed to secure your booking.</li><li><strong>Payment</strong>: cash on the day, or bank transfer completed 24 hours before your session.</li></ul>
<!-- /wp:list -->',
		),
	);
}
