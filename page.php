<?php
/**
 * Single page.
 *
 * Pages built with Elementor keep their own layout (no extra title or width limit).
 *
 * @package Psychetherapy
 */

get_header();
?>
<main id="main">
	<?php
	while ( have_posts() ) :
		the_post();
		$psychetherapy_builder = 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( ! $psychetherapy_builder ) : ?>
				<?php
				psychetherapy_page_hero(
					array(
						'title' => get_the_title(),
						'intro' => has_excerpt() ? get_the_excerpt() : '',
					)
				);
				?>
				<div style="height:48px"></div>
			<?php endif; ?>
			<div class="pt-content">
				<div class="<?php echo $psychetherapy_builder ? '' : 'pt-wrap'; ?>">
					<div class="<?php echo $psychetherapy_builder ? 'pt-full' : 'pt-prose'; ?>">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
				</div>
			</div>
		</article>
		<?php
	endwhile;
	?>
	<?php
	if ( ! is_page( array( 'contact', 'privacy-policy' ) ) && ! ( function_exists( 'is_privacy_policy' ) && is_privacy_policy() ) ) {
		psychetherapy_cta_band();
	} else {
		echo '<div style="height:88px"></div>';
	}
	?>
</main>
<?php
get_footer();
