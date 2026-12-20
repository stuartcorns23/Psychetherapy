<?php
/**
 * Template Name: FAQs
 *
 * Used automatically for the page with the slug "faqs", or pick it under Page › Template.
 * Questions come from Dashboard › FAQs, grouped by topic. Any text written in the page
 * itself (not built with Elementor) appears above the questions.
 *
 * @package Psychetherapy
 */

get_header();

$psychetherapy_topics = psychetherapy_faq_topics();
$psychetherapy_groups = array();
foreach ( $psychetherapy_topics as $psychetherapy_topic ) {
	$psychetherapy_faqs = psychetherapy_get_faqs( $psychetherapy_topic->term_id );
	if ( $psychetherapy_faqs ) {
		$psychetherapy_groups[] = array( $psychetherapy_topic, $psychetherapy_faqs );
	}
}
$psychetherapy_loose = get_posts(
	array(
		'post_type'      => 'pt_faq',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'pt_faq_topic',
				'operator' => 'NOT EXISTS',
			),
		),
	)
);
if ( $psychetherapy_loose ) {
	$psychetherapy_groups[] = array( (object) array( 'name' => __( 'More questions', 'psychetherapy' ), 'slug' => 'more' ), $psychetherapy_loose );
}
?>
<main id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		$psychetherapy_builder = 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );

		psychetherapy_page_hero(
			array(
				'eyebrow' => __( 'Questions & answers', 'psychetherapy' ),
				'title'   => __( 'Frequently asked questions', 'psychetherapy' ),
				'intro'   => has_excerpt() ? get_the_excerpt() : __( 'Answers to the things people most often ask before starting counselling or Reiki. If yours isn’t here, just get in touch.', 'psychetherapy' ),
				'class'   => 'pt-band--faqs',
				'extra'   => function () use ( $psychetherapy_groups ) {
					if ( count( $psychetherapy_groups ) < 2 ) {
						return;
					}
					echo '<nav class="pt-faq-nav" aria-label="' . esc_attr__( 'Question topics', 'psychetherapy' ) . '"><ul class="pt-chips">';
					foreach ( $psychetherapy_groups as $group ) {
						printf( '<li><a href="#topic-%s">%s</a></li>', esc_attr( $group[0]->slug ), esc_html( $group[0]->name ) );
					}
					echo '</ul></nav>';
				},
			)
		);

		if ( ! $psychetherapy_builder && trim( get_the_content() ) ) :
			?>
			<div class="pt-wrap pt-faqs__intro pt-prose"><?php the_content(); ?></div>
			<?php
		endif;
	endwhile;
	?>

	<div class="pt-wrap pt-faqs">
		<div class="pt-faqs__main">
			<?php if ( $psychetherapy_groups ) : ?>
				<?php foreach ( $psychetherapy_groups as $psychetherapy_index => $psychetherapy_group ) : ?>
					<section class="pt-faq-group" id="topic-<?php echo esc_attr( $psychetherapy_group[0]->slug ); ?>" aria-labelledby="topic-<?php echo esc_attr( $psychetherapy_group[0]->slug ); ?>-title">
						<h2 id="topic-<?php echo esc_attr( $psychetherapy_group[0]->slug ); ?>-title"><?php echo esc_html( $psychetherapy_group[0]->name ); ?></h2>
						<?php psychetherapy_faq_list( $psychetherapy_group[1], 0 === $psychetherapy_index ); ?>
					</section>
				<?php endforeach; ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Questions will appear here once they are added under Dashboard › FAQs.', 'psychetherapy' ); ?></p>
			<?php endif; ?>
		</div>

		<aside class="pt-faqs__aside" aria-label="<?php esc_attr_e( 'Still have a question?', 'psychetherapy' ); ?>">
			<div class="pt-info-card pt-faqs__ask">
				<h2><?php esc_html_e( 'Still have a question?', 'psychetherapy' ); ?></h2>
				<p><?php esc_html_e( 'I’m happy to answer anything before you book. There’s no obligation.', 'psychetherapy' ); ?></p>
				<a class="pt-btn pt-btn--primary" href="<?php echo esc_url( psychetherapy_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Ask me a question', 'psychetherapy' ); ?></a>
				<?php if ( psychetherapy_opt( 'pt_phone' ) ) : ?>
					<p class="pt-details__call">
						<?php esc_html_e( 'Or call', 'psychetherapy' ); ?>
						<a href="<?php echo esc_attr( psychetherapy_tel_href( psychetherapy_opt( 'pt_phone' ) ) ); ?>"><?php echo esc_html( psychetherapy_opt( 'pt_phone' ) ); ?></a>
					</p>
				<?php endif; ?>
			</div>
			<p class="pt-details__crisis">
				<?php esc_html_e( 'Need urgent help? I don’t offer a crisis service. Call Samaritans free on', 'psychetherapy' ); ?>
				<a href="tel:116123">116 123</a>.
			</p>
		</aside>
	</div>

	<?php psychetherapy_cta_band(); ?>
</main>
<?php
get_footer();
