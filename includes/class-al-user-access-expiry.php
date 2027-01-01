<?php
/**
 * AmrLms User Access Expiry.
 *
 * Provides per-user access expiry for enrolled Courses, Groups and Course content
 * (Lessons / Topics). The expiry dates are managed from the WordPress User Profile
 * screen when the "User Profile Access Expiry" setting is enabled.
 *
 * Unlike the Course-level expire access setting, these dates apply to a single
 * user and work even when the Course itself does not have an expiry date.
 *
 * @since 1.0.1
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_User_Access_Expiry' ) ) {

	/**
	 * Class AmrLms User Access Expiry.
	 *
	 * @since 1.0.1
	 */
	class AmrLms_User_Access_Expiry {

		/**
		 * User meta key prefix for a Course expiry.
		 *
		 * @var string
		 */
		const META_PREFIX = 'amrlms_user_access_expiry_';

		/**
		 * Object type: Course.
		 *
		 * @var string
		 */
		const TYPE_COURSE = 'course';

		/**
		 * Object type: Group.
		 *
		 * @var string
		 */
		const TYPE_GROUP = 'group';

		/**
		 * Object type: Lesson.
		 *
		 * @var string
		 */
		const TYPE_LESSON = 'lesson';

		/**
		 * Object type: Topic.
		 *
		 * @var string
		 */
		const TYPE_TOPIC = 'topic';

		/**
		 * Gets the Courses the given user is enrolled in (explicit or via Group).
		 *
		 * Unlike amrlms_user_get_enrolled_courses() this excludes open Courses the
		 * user is not explicitly enrolled in so the profile UI stays manageable.
		 *
		 * @since 1.0.1
		 *
		 * @param int $user_id User ID.
		 *
		 * @return int[] Course IDs.
		 */
		public static function get_user_enrolled_course_ids( $user_id ) {
			$user_id = absint( $user_id );

			if ( empty( $user_id ) ) {
				return array();
			}

			$course_ids = array();

			if ( function_exists( 'amrlms_get_user_courses_from_meta' ) ) {
				$course_ids = array_merge( $course_ids, (array) amrlms_get_user_courses_from_meta( $user_id ) );
			}

			if ( function_exists( 'amrlms_get_user_groups_courses_ids' ) ) {
				$course_ids = array_merge( $course_ids, (array) amrlms_get_user_groups_courses_ids( $user_id ) );
			}

			if ( function_exists( 'amrlms_use_legacy_course_access_list' ) && amrlms_use_legacy_course_access_list() && function_exists( 'amrlms_get_user_course_access_list' ) ) {
				$course_ids = array_merge( $course_ids, (array) amrlms_get_user_course_access_list( $user_id ) );
			}

			$course_ids = array_map( 'absint', $course_ids );
			$course_ids = array_unique( array_filter( $course_ids ) );

			$course_ids = array_filter(
				$course_ids,
				function ( $course_id ) {
					return ( amrlms_get_post_type_slug( 'course' ) === get_post_type( $course_id ) );
				}
			);

			sort( $course_ids );

			return array_values( $course_ids );
		}

		/**
		 * Gets the Groups the given user is a member of.
		 *
		 * @since 1.0.1
		 *
		 * @param int $user_id User ID.
		 *
		 * @return int[] Group IDs.
		 */
		public static function get_user_enrolled_group_ids( $user_id ) {
			$user_id = absint( $user_id );

			if ( empty( $user_id ) || ! function_exists( 'amrlms_get_users_group_ids' ) ) {
				return array();
			}

			$group_ids = array_map( 'absint', (array) amrlms_get_users_group_ids( $user_id, true ) );
			$group_ids = array_unique( array_filter( $group_ids ) );

			sort( $group_ids );

			return array_values( $group_ids );
		}

		/**
		 * Gets the Lessons and Topics of a Course for the profile UI.
		 *
		 * @since 1.0.1
		 *
		 * @param int $course_id Course ID.
		 *
		 * @return array<int, array{id:int, title:string, type:string}> Content items.
		 */
		public static function get_course_content_items( $course_id ) {
			$course_id = absint( $course_id );
			$items     = array();

			if ( empty( $course_id ) || ! function_exists( 'amrlms_course_get_lessons' ) ) {
				return $items;
			}

			$lessons = amrlms_course_get_lessons(
				$course_id,
				array(
					'return_type' => 'WP_Post',
					'per_page'    => 0,
					'nopaging'    => true,
				)
			);

			if ( empty( $lessons ) || ! is_array( $lessons ) ) {
				return $items;
			}

			foreach ( $lessons as $lesson ) {
				$lesson_id = is_object( $lesson ) && isset( $lesson->ID ) ? absint( $lesson->ID ) : absint( $lesson );

				if ( empty( $lesson_id ) ) {
					continue;
				}

				$items[] = array(
					'id'    => $lesson_id,
					'title' => get_the_title( $lesson_id ),
					'type'  => self::TYPE_LESSON,
				);

				if ( ! function_exists( 'amrlms_course_get_topics' ) ) {
					continue;
				}

				$topics = amrlms_course_get_topics(
					$course_id,
					$lesson_id,
					array(
						'return_type' => 'WP_Post',
						'per_page'    => 0,
						'nopaging'    => true,
					)
				);

				if ( empty( $topics ) || ! is_array( $topics ) ) {
					continue;
				}

				foreach ( $topics as $topic ) {
					$topic_id = is_object( $topic ) && isset( $topic->ID ) ? absint( $topic->ID ) : absint( $topic );

					if ( empty( $topic_id ) ) {
						continue;
					}

					$items[] = array(
						'id'    => $topic_id,
						'title' => get_the_title( $topic_id ),
						'type'  => self::TYPE_TOPIC,
					);
				}
			}

			return $items;
		}

		/**
		 * Hook up the filters.
		 *
		 * @since 1.0.1
		 */
		public static function init() {
			add_filter( 'al_course_access_expires_on', array( __CLASS__, 'filter_course_access_expires_on' ), 20, 3 );
			add_filter( 'amrlms_lms_has_access', array( __CLASS__, 'filter_lms_has_access' ), 20, 3 );
			add_filter( 'amrlms_user_group_enrolled_to_course', array( __CLASS__, 'filter_user_group_enrolled_to_course' ), 20, 3 );
		}

		/**
		 * Checks whether the User Profile Access Expiry feature is enabled.
		 *
		 * @since 1.0.1
		 *
		 * @return bool True when enabled.
		 */
		public static function is_enabled() {
			$setting = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_User_Profile_Expiry', 'enabled' );

			return ( 'yes' === $setting );
		}

		/**
		 * Checks whether a per-user Course expiry should also expire Course content.
		 *
		 * @since 1.0.1
		 *
		 * @return bool True when content should be expired too.
		 */
		public static function is_content_expiry_enabled() {
			$setting = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_User_Profile_Expiry', 'expire_content' );

			return ( 'yes' === $setting );
		}

		/**
		 * Builds the user meta key for an object.
		 *
		 * @since 1.0.1
		 *
		 * @param string $type      Object type. See TYPE_* constants.
		 * @param int    $object_id Object ID.
		 *
		 * @return string Meta key.
		 */
		public static function get_meta_key( $type, $object_id ) {
			return self::META_PREFIX . sanitize_key( $type ) . '_' . absint( $object_id );
		}

		/**
		 * Gets the per-user expiry timestamp (UTC) for an object.
		 *
		 * @since 1.0.1
		 *
		 * @param int    $user_id   User ID.
		 * @param string $type      Object type. See TYPE_* constants.
		 * @param int    $object_id Object ID.
		 *
		 * @return int Expiry timestamp. 0 when not set.
		 */
		public static function get_expiry( $user_id, $type, $object_id ) {
			$user_id   = absint( $user_id );
			$object_id = absint( $object_id );

			if ( empty( $user_id ) || empty( $object_id ) ) {
				return 0;
			}

			$value = get_user_meta( $user_id, self::get_meta_key( $type, $object_id ), true );
			$value = absint( $value );

			return $value;
		}

		/**
		 * Sets the per-user expiry timestamp (UTC) for an object.
		 *
		 * @since 1.0.1
		 *
		 * @param int    $user_id   User ID.
		 * @param string $type      Object type. See TYPE_* constants.
		 * @param int    $object_id Object ID.
		 * @param int    $timestamp Expiry timestamp (UTC). 0 to clear.
		 *
		 * @return void
		 */
		public static function set_expiry( $user_id, $type, $object_id, $timestamp ) {
			$user_id   = absint( $user_id );
			$object_id = absint( $object_id );

			if ( empty( $user_id ) || empty( $object_id ) ) {
				return;
			}

			$meta_key = self::get_meta_key( $type, $object_id );

			if ( empty( $timestamp ) ) {
				delete_user_meta( $user_id, $meta_key );
				return;
			}

			update_user_meta( $user_id, $meta_key, absint( $timestamp ) );
		}

		/**
		 * Checks whether a timestamp has passed.
		 *
		 * @since 1.0.1
		 *
		 * @param int $timestamp Expiry timestamp (UTC).
		 *
		 * @return bool True when expired.
		 */
		public static function is_expired( $timestamp ) {
			return ( ! empty( $timestamp ) && ( time() >= absint( $timestamp ) ) );
		}

		/**
		 * Converts a date (YYYY-MM-DD) to a UTC timestamp set to the end of the day
		 * in the site timezone.
		 *
		 * @since 1.0.1
		 *
		 * @param string $date Date string. Expected format Y-m-d.
		 *
		 * @return int Timestamp (UTC) or 0 on failure.
		 */
		public static function get_timestamp_from_date( $date ) {
			$date = trim( (string) $date );

			if ( '' === $date ) {
				return 0;
			}

			$timestamp = strtotime( $date . ' 23:59:59' );

			if ( empty( $timestamp ) ) {
				return 0;
			}

			$gmt_date = get_gmt_from_date( gmdate( 'Y-m-d H:i:s', $timestamp ), 'Y-m-d H:i:s' );

			return empty( $gmt_date ) ? 0 : (int) strtotime( $gmt_date );
		}

		/**
		 * Converts a UTC timestamp to a date (Y-m-d) in the site timezone.
		 *
		 * @since 1.0.1
		 *
		 * @param int $timestamp Expiry timestamp (UTC).
		 *
		 * @return string Date string or empty string.
		 */
		public static function get_date_from_timestamp( $timestamp ) {
			$timestamp = absint( $timestamp );

			if ( empty( $timestamp ) ) {
				return '';
			}

			$local_date = get_date_from_gmt( gmdate( 'Y-m-d H:i:s', $timestamp ), 'Y-m-d' );

			return empty( $local_date ) ? '' : $local_date;
		}

		/**
		 * Applies per-user Course expiry to the Course access expiry timestamp.
		 *
		 * Fires on filter 'al_course_access_expires_on'.
		 *
		 * @since 1.0.1
		 *
		 * @param int $course_access_upto Course expiry timestamp. 0 if not set.
		 * @param int $course_id          Course ID.
		 * @param int $user_id            User ID.
		 *
		 * @return int Modified expiry timestamp.
		 */
		public static function filter_course_access_expires_on( $course_access_upto, $course_id, $user_id ) {
			if ( ! self::is_enabled() ) {
				return $course_access_upto;
			}

			$custom_expiry = self::get_expiry( $user_id, self::TYPE_COURSE, $course_id );

			if ( ! empty( $custom_expiry ) ) {
				return $custom_expiry;
			}

			return $course_access_upto;
		}

		/**
		 * Denies access to Course content (Lessons / Topics) when either the content
		 * itself or its parent Course has a per-user expiry that has passed.
		 *
		 * Fires on filter 'amrlms_lms_has_access'.
		 *
		 * @since 1.0.1
		 *
		 * @param bool $has_access Whether the user has access.
		 * @param int  $post_id    Post ID being checked.
		 * @param int  $user_id    User ID.
		 *
		 * @return bool Modified access.
		 */
		public static function filter_lms_has_access( $has_access, $post_id, $user_id ) {
			if ( ! self::is_enabled() ) {
				return $has_access;
			}

			$user_id = absint( $user_id );

			if ( empty( $user_id ) || empty( $post_id ) ) {
				return $has_access;
			}

			$post_type = get_post_type( $post_id );

			if ( in_array( $post_type, array( amrlms_get_post_type_slug( 'lesson' ), amrlms_get_post_type_slug( 'topic' ) ), true ) ) {
				$type = ( amrlms_get_post_type_slug( 'topic' ) === $post_type ) ? self::TYPE_TOPIC : self::TYPE_LESSON;

				$content_expiry = self::get_expiry( $user_id, $type, $post_id );

				if ( ! empty( $content_expiry ) ) {
					if ( self::is_expired( $content_expiry ) ) {
						return false;
					}

					return $has_access;
				}

				if ( self::is_content_expiry_enabled() ) {
					$course_id = amrlms_get_course_id( $post_id );

					if ( ! empty( $course_id ) ) {
						$course_expiry = self::get_expiry( $user_id, self::TYPE_COURSE, $course_id );

						if ( ! empty( $course_expiry ) && self::is_expired( $course_expiry ) ) {
							return false;
						}
					}
				}
			}

			return $has_access;
		}

		/**
		 * Denies Group-based Course access when the Group has a per-user expiry that
		 * has passed.
		 *
		 * Fires on filter 'amrlms_user_group_enrolled_to_course'.
		 *
		 * @since 1.0.1
		 *
		 * @param bool $has_access Whether the user has access to the course via a group.
		 * @param int  $user_id    User ID.
		 * @param int  $course_id  Course ID.
		 *
		 * @return bool Modified access.
		 */
		public static function filter_user_group_enrolled_to_course( $has_access, $user_id, $course_id ) {
			if ( ! self::is_enabled() || empty( $has_access ) ) {
				return $has_access;
			}

			$user_id = absint( $user_id );

			if ( empty( $user_id ) ) {
				return $has_access;
			}

			$user_group_ids = amrlms_get_users_group_ids( $user_id );

			if ( empty( $user_group_ids ) ) {
				return $has_access;
			}

			$course_group_ids = amrlms_get_course_groups( $course_id );

			if ( empty( $course_group_ids ) ) {
				return $has_access;
			}

			$course_group_ids = array_map( 'absint', array_intersect( $course_group_ids, $user_group_ids ) );

			if ( empty( $course_group_ids ) ) {
				return $has_access;
			}

			$has_expired_group = false;

			foreach ( $course_group_ids as $group_id ) {
				$group_expiry = self::get_expiry( $user_id, self::TYPE_GROUP, $group_id );

				// No per-user expiry on this group: it still grants access.
				if ( empty( $group_expiry ) ) {
					return $has_access;
				}

				// A group with a future expiry still grants access.
				if ( ! self::is_expired( $group_expiry ) ) {
					return $has_access;
				}

				$has_expired_group = true;
			}

			// Every group granting access has an expired per-user expiry.
			return $has_expired_group ? false : $has_access;
		}
	}
}

add_action( 'amrlms_files_included', array( 'AmrLms_User_Access_Expiry', 'init' ) );
