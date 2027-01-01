<?php
/**
 * AmrLms AL30 Displays a user's profile search results.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="al-item-search al-profile-search-string">
	<div class="al-item-search-wrapper">
		<span class="al-text">
		<?php
		echo sprintf(
			// translators: placeholder: search term.
			esc_html_x( 'You searched for "%s"', 'placeholder: search term', 'amrlms' ),
			esc_html( $amrlms_profile_search_query )
		);
		?>
		</span>
		<a class="al-reset-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Reset', 'amrlms' ); ?></a>
	</div>
</div> <!--/.al-profile-search-string-->
