<?php
/**
 * AmrLms AL30 Displays the breadcrumbs.
 *
 * @since 3.0.0
 * @version 4.21.3
 *
 * @var WP_Post $post The post object.
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The $post var should be passed if from the calling template as of AMR LMS 4.0.0.
if ( ! isset( $post ) ) {
	$post = get_post();
}

/**
 * Fires before the breadcrumbs.
 *
 * @since 3.0.0
 */
do_action( 'amrlms-breadcrumbs-before' ); ?>

<ol class="al-breadcrumbs-segments">
	<?php
	$breadcrumbs = amrlms_get_breadcrumbs( $post );

	/**
	 * Filter Breadcrumb keys
	 *
	 * @since 3.0.0
	 *
	 * @param array $keys Array of post type keys.
	 */
	$keys = apply_filters(
		'amrlms_breadcrumbs_keys',
		array(
			'course',
			'lesson',
			'topic',
			'current',
		)
	);

	foreach ( $keys as $key ) :
		if ( isset( $breadcrumbs[ $key ] ) ) :
			?>
			<li>
				<?php if ( $key === 'current' ) : ?>
					<a href="" aria-current="page">
						<?php echo esc_html( wp_strip_all_tags( $breadcrumbs[ $key ]['title'] ) ); ?>
					</a>
				<?php else: ?>
					<a href="<?php echo esc_url( $breadcrumbs[ $key ]['permalink'] ); ?>">
						<?php echo esc_html( wp_strip_all_tags( $breadcrumbs[ $key ]['title'] ) ); ?>
					</a>
				<?php endif; ?>
			</li>
			<?php
		endif;
	endforeach;
	?>
</ol>

<?php
/**
 * Fires after the breadcrumbs.
 *
 * @since 3.0.0
 */
do_action( 'amrlms-breadcrumbs-after' ); ?>
