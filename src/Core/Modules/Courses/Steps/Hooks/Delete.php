<?php
/**
 * Course Step deletion hooks.
 *
 * @since 5.3.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Courses\Steps\Hooks;

use AMRLMS_Post_Types;
use AmrLms\Core\Utilities\Cast;
use StellarWP\AmrLms\StellarWP\DB\DB;
use StellarWP\AmrLms\StellarWP\DB\QueryBuilder\WhereQueryBuilder;
use WP_Post;

/**
 * Course Step deletion hooks.
 *
 * @since 5.3.1
 */
final class Delete {
	/**
	 * Marks the steps of every Course a Course Step belongs to dirty when the step is permanently deleted.
	 *
	 * Runs on `before_delete_post`, while the step's `al_course_<id>` meta still exists.
	 *
	 * @since 5.3.1
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    The `WP_Post` object.
	 *
	 * @return void
	 */
	public function permanently_delete( int $post_id, WP_Post $post ): void {
		if ( ! in_array( $post->post_type, AMRLMS_Post_Types::get_post_types( 'course_steps' ), true ) ) {
			return;
		}

		$course_ids = DB::get_col(
			DB::table( 'postmeta' )
				->select( 'meta_value' )
				->distinct()
				->where( 'post_id', $post->ID )
				->where(
					static function ( WhereQueryBuilder $builder ) {
						$builder
							->where( 'meta_key', 'course_id' )
							->orWhereLike( 'meta_key', 'al_course_%' );
					}
				)
				->getSQL()
		);

		foreach ( $course_ids as $course_id ) {
			amrlms_course_set_steps_dirty( Cast::to_int( $course_id ) );
		}
	}
}
