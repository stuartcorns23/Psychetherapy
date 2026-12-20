<?php
/**
 * Post card for blog lists.
 *
 * @package Psychetherapy
 */

$psychetherapy_tag = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'pt-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'psychetherapy-card', array( 'alt' => '' ) ); ?></a>
	<?php endif; ?>
	<div class="pt-post-card__body">
		<p class="pt-meta">
			<?php
			$psychetherapy_cats = get_the_category();
			if ( $psychetherapy_cats ) {
				echo esc_html( $psychetherapy_cats[0]->name ) . ' · ';
			}
			echo esc_html( get_the_date() );
			?>
		</p>
		<<?php echo $psychetherapy_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $psychetherapy_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php the_excerpt(); ?>
	</div>
</article>
