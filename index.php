<?php
/**
 * Blog, archives and search results.
 *
 * @package Psychetherapy
 */

get_header();

if ( is_home() && get_option( 'page_for_posts' ) ) {
	$psychetherapy_title = get_the_title( get_option( 'page_for_posts' ) );
	$psychetherapy_intro = __( 'Gentle, practical ideas for looking after your mind, body and spirit.', 'psychetherapy' );
} elseif ( is_search() ) {
	/* translators: %s: search term */
	$psychetherapy_title = sprintf( __( 'Search results for “%s”', 'psychetherapy' ), get_search_query() );
	$psychetherapy_intro = '';
} elseif ( is_archive() ) {
	$psychetherapy_title = get_the_archive_title();
	$psychetherapy_intro = wp_strip_all_tags( get_the_archive_description() );
} else {
	$psychetherapy_title = __( 'Blog', 'psychetherapy' );
	$psychetherapy_intro = '';
}
?>
<main id="main">
	<?php
	psychetherapy_page_hero(
		array(
			'eyebrow' => is_home() ? __( 'Articles & ideas', 'psychetherapy' ) : '',
			'title'   => $psychetherapy_title,
			'intro'   => $psychetherapy_intro,
		)
	);
	?>
	<div style="height:48px"></div>
	<div class="pt-content">
		<div class="pt-wrap">
			<?php if ( have_posts() ) : ?>
				<div class="pt-post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					?>
				</div>
				<nav class="pt-pagination" aria-label="<?php esc_attr_e( 'More articles', 'psychetherapy' ); ?>">
					<?php echo paginate_links(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</nav>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found. Try another search.', 'psychetherapy' ); ?></p>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</div>
	</div>
	<?php psychetherapy_cta_band(); ?>
</main>
<?php
get_footer();
