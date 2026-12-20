<?php
/**
 * Service card used on the Services archive and "Other services".
 *
 * @package Psychetherapy
 */

$psychetherapy_heading = ( isset( $args['heading'] ) && 'h3' === $args['heading'] ) ? 'h3' : 'h2';
?>
<article id="service-<?php the_ID(); ?>" <?php post_class( 'pt-service-card' ); ?>>
	<a class="pt-service-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'psychetherapy-card', array( 'alt' => '' ) );
		}
		?>
	</a>
	<div class="pt-service-card__body">
		<<?php echo $psychetherapy_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="pt-service-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $psychetherapy_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php if ( has_excerpt() ) : ?>
			<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<?php psychetherapy_service_price( get_the_ID() ); ?>
		<?php
		$psychetherapy_chips = array_filter( array( get_post_meta( get_the_ID(), 'pt_duration', true ), get_post_meta( get_the_ID(), 'pt_format', true ) ) );
		if ( $psychetherapy_chips ) :
			?>
			<ul class="pt-chips">
				<?php foreach ( $psychetherapy_chips as $psychetherapy_chip ) : ?>
					<li><?php echo esc_html( $psychetherapy_chip ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="pt-card__link" href="<?php the_permalink(); ?>">
			<?php
			/* translators: %s: service name */
			printf( esc_html__( 'More about %s', 'psychetherapy' ), esc_html( get_the_title() ) );
			?>
			<span aria-hidden="true">→</span>
		</a>
	</div>
</article>
