<?php
/**
 * Comments.
 *
 * @package Psychetherapy
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="pt-comments" aria-label="<?php esc_attr_e( 'Comments', 'psychetherapy' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2><?php comments_number( __( 'No comments', 'psychetherapy' ), __( 'One comment', 'psychetherapy' ), __( '% comments', 'psychetherapy' ) ); ?></h2>
		<ol>
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
