<?php
/**
 * Search form.
 *
 * @package Psychetherapy
 */

$psychetherapy_id = wp_unique_id( 'pt-search-' );
?>
<form role="search" method="get" class="pt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $psychetherapy_id ); ?>"><?php esc_html_e( 'Search for:', 'psychetherapy' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $psychetherapy_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles', 'psychetherapy' ); ?>">
	<button type="submit" class="pt-btn pt-btn--primary"><?php esc_html_e( 'Search', 'psychetherapy' ); ?></button>
</form>
