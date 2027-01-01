<?php
/**
 * Enrolled students number widget.
 *
 * @since 4.9.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Mappers\Dashboards\Course\Widgets;

use AmrLms\Core\Template\Dashboards\Widgets\Interfaces;
use AmrLms\Core\Template\Dashboards\Widgets\Traits\Supports_Post;
use AmrLms\Core\Template\Dashboards\Widgets\Types\Value;
use AmrLms\Core\Utilities\Cast;
use StellarWP\AmrLms\StellarWP\DB\DB;

/**
 * Enrolled students number widget.
 *
 * @since 4.9.0
 */
class Enrolled_Students_Number extends Value implements Interfaces\Requires_Post {
	use Supports_Post;

	/**
	 * Loads required data.
	 *
	 * @since 4.9.0
	 *
	 * @return void
	 */
	protected function load_data(): void {
		$this->set_label(
			__( 'Enrolled Students', 'amrlms' )
		);

		$this->set_value(
			$this->get_enrolled_students_number()
		);
	}

	/**
	 * Returns the number of enrolled students.
	 *
	 * @since 4.9.0
	 *
	 * @return int
	 */
	private function get_enrolled_students_number(): int {
		$course_groups_ids = amrlms_get_course_groups( $this->get_post()->ID );

		$query = DB::table( 'usermeta' )
			->select( 'user_id' )
			->where( 'meta_key', 'course_' . $this->get_post()->ID . '_access_from' );

		if ( ! empty( $course_groups_ids ) ) {
			$query->orWhereIn(
				'meta_key',
				array_map(
					function ( $course_group_id ) {
						return "amrlms_group_users_{$course_group_id}";
					},
					$course_groups_ids
				)
			);
		}

		$query->groupBy( 'user_id' );

		$count = DB::get_var(
			'SELECT COUNT(*) FROM (' . $query->getSQL() . ') AS unique_users'
		);

		return Cast::to_int( $count );
	}
}
