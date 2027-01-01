<?php
/**
 * Content in numbers widget.
 *
 * @since 4.9.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Mappers\Dashboards\Course\Widgets;

use AMRLMS_Post_Types;
use AmrLms\Core\Template\Dashboards\Widgets\Interfaces;
use AmrLms\Core\Template\Dashboards\Widgets\Traits\Supports_Post;
use AmrLms\Core\Template\Dashboards\Widgets\Types\DTO\Values_Item;
use AmrLms\Core\Template\Dashboards\Widgets\Types\Values;
use AmrLms_Custom_Label;
use AmrLms_DTO_Validation_Exception;

/**
 * Content in numbers widget.
 *
 * @since 4.9.0
 */
class Content_Numbers extends Values implements Interfaces\Requires_Post {
	use Supports_Post;

	/**
	 * Loads required data.
	 *
	 * @since 4.9.0
	 *
	 * @return void
	 */
	protected function load_data(): void {
		$items_data = [
			[
				'label' => AmrLms_Custom_Label::get_label( 'lessons' ),
				'value' => $this->get_course_children_count_by_type( AMRLMS_Post_Types::LESSON ),
			],
			[
				'label' => AmrLms_Custom_Label::get_label( 'topics' ),
				'value' => $this->get_course_children_count_by_type( AMRLMS_Post_Types::TOPIC ),
			],
			[
				'label' => AmrLms_Custom_Label::get_label( 'quizzes' ),
				'value' => $this->get_course_children_count_by_type( AMRLMS_Post_Types::QUIZ ),
			],
		];

		$items = [];

		foreach ( $items_data as $item ) {
			try {
				$items[] = new Values_Item( $item );
			} catch ( AmrLms_DTO_Validation_Exception $e ) {
				continue;
			}
		}

		$this->set_items( $items );
	}

	/**
	 * Returns a number of children of a course by a post type.
	 *
	 * @since 4.9.0
	 *
	 * @param string $post_type_key Post type key.
	 *
	 * @return int
	 */
	private function get_course_children_count_by_type( string $post_type_key ): int {
		/**
		 * It's not efficient as it loads objects, but it's the safest way to get the number of children now.
		 *
		 * The logic is complex (shared steps, etc.), and we can't rely on the database normally.
		 */
		$children = amrlms_course_get_children_of_step(
			$this->get_post()->ID,
			0,
			AMRLMS_Post_Types::get_post_type_slug( $post_type_key ),
			'ids',
			true
		);

		return count( $children );
	}
}
