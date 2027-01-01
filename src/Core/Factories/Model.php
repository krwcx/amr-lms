<?php
/**
 * A factory class for creating models from posts.
 *
 * @since 4.6.0
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

namespace AmrLms\Core\Factories;

use InvalidArgumentException;
use AMRLMS_Post_Types;
use AmrLms\Core\Models\Course;
use AmrLms\Core\Models\Group;
use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Models\Post;
use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Models\Topic;
use WP_Post;

// TODO: Add tests.

/**
 * A factory class for creating models from posts.
 *
 * @since 4.6.0
 */
class Model {
	/**
	 * Creates a model from a post based on the post type.
	 *
	 * @since 4.6.0
	 *
	 * @param WP_Post $post Post.
	 *
	 * @throws InvalidArgumentException If the post type is invalid.
	 *
	 * @return Post
	 */
	public static function create_from_post( WP_Post $post ): Post {
		switch ( AMRLMS_Post_Types::get_post_type_key( $post->post_type ) ) {
			case AMRLMS_Post_Types::COURSE:
				return Course::create_from_post( $post );
			case AMRLMS_Post_Types::GROUP:
				return Group::create_from_post( $post );
			case AMRLMS_Post_Types::LESSON:
				return Lesson::create_from_post( $post );
			case AMRLMS_Post_Types::TOPIC:
				return Topic::create_from_post( $post );
			case AMRLMS_Post_Types::QUIZ:
				return Quiz::create_from_post( $post );
			default:
				throw new InvalidArgumentException( 'Invalid post type' );
		}
	}
}
