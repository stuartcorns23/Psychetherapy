<?php
/**
 * FAQs: an editable list of questions (Dashboard › FAQs), grouped by topic,
 * shown on the FAQs page and under matching services.
 *
 * @package Psychetherapy
 */

/**
 * Register the FAQ type and its topics.
 */
function psychetherapy_register_faqs() {
	register_post_type(
		'pt_faq',
		array(
			'labels'              => array(
				'name'          => __( 'FAQs', 'psychetherapy' ),
				'singular_name' => __( 'FAQ', 'psychetherapy' ),
				'add_new_item'  => __( 'Add a question', 'psychetherapy' ),
				'edit_item'     => __( 'Edit question', 'psychetherapy' ),
				'all_items'     => __( 'All questions', 'psychetherapy' ),
				'menu_name'     => __( 'FAQs', 'psychetherapy' ),
			),
			'description'         => __( 'Questions and answers. The title is the question and the content is the answer.', 'psychetherapy' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-editor-help',
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'             => false,
		)
	);

	register_taxonomy(
		'pt_faq_topic',
		'pt_faq',
		array(
			'labels'            => array(
				'name'          => __( 'Topics', 'psychetherapy' ),
				'singular_name' => __( 'Topic', 'psychetherapy' ),
				'add_new_item'  => __( 'Add topic', 'psychetherapy' ),
			),
			'description'       => __( 'Give a topic the same slug as a service (e.g. counselling) to show its questions on that service page.', 'psychetherapy' ),
			'public'            => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'psychetherapy_register_faqs' );

/**
 * Show the order number in the FAQ list so it is easy to rearrange.
 *
 * @param array $columns Columns.
 * @return array
 */
function psychetherapy_faq_columns( $columns ) {
	$columns['menu_order'] = __( 'Order', 'psychetherapy' );
	return $columns;
}
add_filter( 'manage_pt_faq_posts_columns', 'psychetherapy_faq_columns' );

/**
 * Output the order column.
 *
 * @param string $column  Column.
 * @param int    $post_id Post.
 */
function psychetherapy_faq_column( $column, $post_id ) {
	if ( 'menu_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_pt_faq_posts_custom_column', 'psychetherapy_faq_column', 10, 2 );

/**
 * Topics in display order. Term order uses a "pt_order" meta, defaulting to the seed order.
 *
 * @return WP_Term[]
 */
function psychetherapy_faq_topics() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'pt_faq_topic',
			'hide_empty' => true,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'pt_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'pt_order', true );
			return $oa === $ob ? strcmp( $a->name, $b->name ) : $oa - $ob;
		}
	);
	return $terms;
}

/**
 * Get published FAQs, optionally for one topic.
 *
 * @param string|int $topic Term slug or id, or '' for all.
 * @param int        $limit Max number, -1 for all.
 * @return WP_Post[]
 */
function psychetherapy_get_faqs( $topic = '', $limit = -1 ) {
	$args = array(
		'post_type'      => 'pt_faq',
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $topic ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'pt_faq_topic',
				'field'    => is_numeric( $topic ) ? 'term_id' : 'slug',
				'terms'    => $topic,
			),
		);
	}
	return get_posts( $args );
}

/**
 * Print a list of questions as accordions, and remember them for the FAQPage schema.
 *
 * @param WP_Post[] $faqs  Questions.
 * @param bool      $first_open Open the first question.
 */
function psychetherapy_faq_list( $faqs, $first_open = false ) {
	global $psychetherapy_faq_schema;
	if ( ! is_array( $psychetherapy_faq_schema ) ) {
		$psychetherapy_faq_schema = array();
	}
	echo '<div class="pt-faq-list">';
	foreach ( $faqs as $i => $faq ) {
		$answer = apply_filters( 'the_content', $faq->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		$psychetherapy_faq_schema[ $faq->ID ] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( get_the_title( $faq ) ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => trim( wp_strip_all_tags( $answer ) ),
			),
		);
		printf(
			'<details class="pt-faq" id="faq-%1$s"%2$s><summary><span>%3$s</span><svg class="pt-faq__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></summary><div class="pt-faq__answer">%4$s</div></details>',
			esc_attr( $faq->post_name ? $faq->post_name : $faq->ID ),
			( $first_open && 0 === $i ) ? ' open' : '',
			esc_html( get_the_title( $faq ) ),
			wp_kses_post( $answer )
		);
	}
	echo '</div>';
}

/**
 * Print FAQPage JSON-LD for the questions shown on this page.
 */
function psychetherapy_faq_schema() {
	global $psychetherapy_faq_schema;
	if ( empty( $psychetherapy_faq_schema ) ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_values( $psychetherapy_faq_schema ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_footer', 'psychetherapy_faq_schema', 5 );

/**
 * Add the starting questions once (on activation or theme update), if there are none yet.
 */
function psychetherapy_faqs_seed() {
	if ( get_option( 'psychetherapy_faqs_seeded' ) ) {
		return;
	}
	psychetherapy_register_faqs();
	$existing = get_posts( array( 'post_type' => 'pt_faq', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( ! $existing ) {
		$topic_ids = array();
		$order     = 0;
		foreach ( psychetherapy_default_faqs() as $slug => $group ) {
			$term = term_exists( $slug, 'pt_faq_topic' );
			if ( ! $term ) {
				$term = wp_insert_term( $group['name'], 'pt_faq_topic', array( 'slug' => $slug ) );
			}
			if ( is_wp_error( $term ) ) {
				continue;
			}
			$topic_ids[ $slug ] = (int) $term['term_id'];
			update_term_meta( $topic_ids[ $slug ], 'pt_order', $order++ );

			foreach ( $group['items'] as $i => $item ) {
				$id = wp_insert_post(
					array(
						'post_type'    => 'pt_faq',
						'post_status'  => 'publish',
						'post_title'   => $item[0],
						'post_content' => $item[1],
						'menu_order'   => $i,
					)
				);
				if ( $id && ! is_wp_error( $id ) ) {
					wp_set_object_terms( $id, $topic_ids[ $slug ], 'pt_faq_topic' );
				}
			}
		}
	}
	update_option( 'psychetherapy_faqs_seeded', 1 );
}
add_action( 'after_switch_theme', 'psychetherapy_faqs_seed', 20 );

/**
 * Starting questions: the four from the current FAQ page plus the ones clients usually ask.
 * Topic slugs "counselling" and "reiki-healing" match the services so they show there too.
 *
 * @return array
 */
function psychetherapy_default_faqs() {
	$p = function ( $text ) {
		return '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';
	};
	return array(
		'general'       => array(
			'name'  => 'Getting started',
			'items' => array(
				array( 'Is counselling right for me?', $p( 'If something is weighing on you, whether it’s a recent event, a long-standing pattern or a feeling you can’t quite name, counselling can help. You don’t need to be in crisis or know exactly what to say. The free consultation is a relaxed chance to talk it through and decide together whether working with me feels right for you.' ) ),
				array( 'Do I need a referral from my GP?', $p( 'No. You can contact me directly to book your free consultation. You’re welcome to let your GP know you’re having counselling, but it isn’t required.' ) ),
				array( 'What can you help with?', $p( 'I work with adults on a wide range of difficulties, including anxiety, stress, low mood and depression, grief and loss, relationship and family issues, trauma, low self-esteem, anger and life changes. If you’re unsure whether I can help with what you’re going through, just ask.' ) ),
				array( 'Is what I say confidential?', $p( 'Yes. Our sessions are confidential and I work within the NCPS ethical framework. The only rare exceptions are if I believed you or someone else were at serious risk of harm, or if the law required me to share information. I’ll explain this fully at the start, and wherever possible I would talk to you first.' ) ),
				array( 'Do you offer a crisis service?', $p( 'No, I’m not able to offer emergency support. If you need help urgently, call Samaritans free any time on <a href="tel:116123">116 123</a>, call NHS 111, or in an emergency call 999 or go to A&amp;E.' ) ),
			),
		),
		'counselling'   => array(
			'name'  => 'Counselling',
			'items' => array(
				array( 'How long is a counselling session?', $p( 'Each session lasts one hour.' ) ),
				array( 'How many sessions will I need?', $p( 'It’s different for everyone. We start with an introductory package of three sessions, then review together how things are going and whether you’d like to continue. Some people find a few sessions are enough; others prefer longer-term support.' ) ),
				array( 'What happens in the first session?', $p( 'We’ll go through how we’ll work together, including confidentiality, and you can share as much or as little as you like about what has brought you to counselling. There’s no pressure; we go at your pace.' ) ),
			),
		),
		'reiki-healing' => array(
			'name'  => 'Reiki',
			'items' => array(
				array( 'What is Reiki?', $p( 'Reiki is a gentle Japanese relaxation technique. A practitioner places their hands lightly on or just above the body to encourage a deep sense of calm and wellbeing.' ) ),
				array( 'What should I expect during a Reiki session?', $p( 'You’ll lie comfortably on a treatment couch, fully clothed, while I place my hands lightly on or just above you in a series of positions. Many people feel warmth, tingling or deep relaxation; some simply enjoy the quiet. Sessions last 45–60 minutes.' ) ),
				array( 'Do I need to undress?', $p( 'No. You stay fully clothed throughout. Wearing something loose and comfortable is ideal.' ) ),
				array( 'Can I combine Reiki with counselling?', $p( 'Yes. Some clients like to use Reiki alongside counselling as a way to relax and unwind. We can talk about what would suit you during your free consultation.' ) ),
				array( 'Is Reiki a replacement for medical treatment?', $p( 'No. Reiki is a complementary therapy and should never replace medical advice or treatment. Please keep seeing your GP or healthcare team about any health concerns.' ) ),
			),
		),
		'booking'       => array(
			'name'  => 'Booking & payment',
			'items' => array(
				array( 'How much does it cost?', $p( 'Counselling is £45 per one-hour session and Reiki is £35 per 45–60 minute session. Your first consultation is free.' ) ),
				array( 'How do I pay?', $p( 'Payment details are confirmed when you book. For Reiki, you can pay in cash on the day or by bank transfer at least 24 hours before your session.' ) ),
				array( 'What if I need to cancel or rearrange?', $p( 'Please give at least 48 hours’ notice if you need to cancel or move a session, so the time can be offered to someone else.' ) ),
				array( 'How do I book?', $p( 'Get in touch by phone, WhatsApp, email or the contact form to arrange your free 20–30 minute consultation. From there we can book your first session at a time that suits you.' ) ),
			),
		),
	);
}
