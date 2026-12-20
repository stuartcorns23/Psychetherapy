<?php
/**
 * Single blog post.
 *
 * @package Psychetherapy
 */

get_header();
?>
<main id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="pt-page-head">
				<div class="pt-wrap"><div class="pt-prose">
					<p class="pt-meta">
						<?php
						$psychetherapy_cats = get_the_category();
						if ( $psychetherapy_cats ) {
							echo esc_html( $psychetherapy_cats[0]->name ) . ' · ';
						}
						echo esc_html( get_the_date() );
						?>
					</p>
					<?php the_title( '<h1>', '</h1>' ); ?>
				</div></div>
			</header>
			<div class="pt-content">
				<div class="pt-wrap">
					<div class="pt-prose">
						<?php if ( has_post_thumbnail() ) : ?>
							<p><?php the_post_thumbnail( 'large' ); ?></p>
						<?php endif; ?>
						<?php
						the_content();
						wp_link_pages();
						?>
						<aside class="pt-post-cta" aria-label="<?php esc_attr_e( 'Book a consultation', 'psychetherapy' ); ?>">
							<h2><?php esc_html_e( 'Would it help to talk?', 'psychetherapy' ); ?></h2>
							<p><?php esc_html_e( 'If anything in this article feels familiar, a free 20-minute consultation is an easy, no-pressure first step.', 'psychetherapy' ); ?></p>
							<a class="pt-btn pt-btn--primary" href="<?php echo esc_url( psychetherapy_booking_url() ); ?>"<?php echo psychetherapy_booking_attrs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Book your free consultation', 'psychetherapy' ); ?></a>
						</aside>
						<?php
						the_post_navigation(
							array(
								'prev_text' => '← %title',
								'next_text' => '%title →',
							)
						);
						if ( comments_open() || get_comments_number() ) {
							comments_template();
						}
						?>
					</div>
				</div>
			</div>
		</article>
		<?php
	endwhile;
	?>
	<div style="height:88px"></div>
</main>
<?php
get_footer();
