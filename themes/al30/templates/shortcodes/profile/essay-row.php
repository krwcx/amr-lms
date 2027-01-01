<?php
/**
 * AmrLms AL30 Displays a user's profile essay row.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Essay Row
 */

$meta     = get_post_meta( $essay->ID );
$comments = get_comment_count( $essay->ID );
$details  = amrlms_get_essay_details( $essay->ID );

/**
 * Filters list of profile essay columns.
 *
 * @since 3.0.0
 * @version 4.21.3
 *
 * @param array $essay_columns An Associative array of essay columns with slug as key and content as value.
 */
$essay_columns = apply_filters(
	'amrlms-profile-essay-column',
	array(
		'comments' => '<a aria-label="' . esc_attr__(
			sprintf(
				// translators: %1$d: comment count, %2$s: assignment title.
				_nx(
					'See %1$d comment for %2$s.',
					'See %1$d comments for %2$s.',
					get_comments_number( $essay->ID ),
					'Label for the link to the comments for the assignment.',
					'amrlms'
				),
				get_comments_number( $essay->ID ),
				$essay->post_title
			)
		) . '" href="' . get_permalink( $essay->ID ) . '"><span class="al-icon al-icon-comments"></span> ' . $comments['all'] . '</a>',
		'status'   => amrlms_status_bubble( $details['status'], 'essay', false ),
		'points'   => $details['points']['awarded'] . '/' . $details['points']['total'],
	)
); ?>

<div
	class="al-table-list-item"
	role="row"
>
	<div class="al-table-list-item-preview">
		<div class="al-table-list-columns">
			<div
				class="al-table-list-title"
				role="rowheader"
			>
				<a
					aria-label="<?php echo esc_attr__( 'Go to the essay page.', 'amrlms' ); ?>"
					href="<?php echo esc_url( get_permalink( $essay->ID ) ); ?>"
				>
					<?php echo wp_kses_post( get_the_title( $essay->ID ) ); ?>
				</a>
			</div>

			<?php
			if ( $essay_columns ) :
				foreach ( $essay_columns as $slug => $content ) :
				?>

				<div
					class="al-table-list-column <?php echo esc_attr( 'al-table-list-column-' . $slug ); ?>"
					role="cell"
					tabindex="0"
				>
					<?php echo wp_kses_post( $content ); ?>
				</div>

				<?php
				endforeach;
			endif;
			?>
		</div> <!--/.al-table-list-columns-->
	</div> <!--/.al-table-list-item-preview-->
</div> <!--/.al-table-list-item-->
