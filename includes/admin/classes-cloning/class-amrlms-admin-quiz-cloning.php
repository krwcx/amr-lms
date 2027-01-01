<?php
/**
 * AmrLms Admin Quiz Cloning.
 *
 * @since 4.2.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'AmrLms_Admin_Cloning' ) && ! class_exists( 'AmrLms_Admin_Quiz_Cloning' ) ) {
	/**
	 * Class AmrLms Admin Quiz Cloning.
	 *
	 * @since 4.2.0
	 */
	class AmrLms_Admin_Quiz_Cloning extends AmrLms_Admin_Cloning {
		/**
		 * Returns the post type slug for cloning.
		 *
		 * @since 4.2.0
		 *
		 * @return string The Quiz post type slug.
		 */
		public function get_cloning_object(): string {
			return 'quiz';
		}

		/**
		 * Clones the Quiz.
		 *
		 * @since 4.2.0
		 *
		 * @param WP_Post $al_object The AmrLms WP_Post quiz.
		 * @param array   $args      The copy arguments.
		 *
		 * @return int|WP_Error The new quiz ID or WP_Error.
		 */
		public function clone( WP_Post $al_object, array $args = array() ) {
			$defaults_args = array(
				'copy_name'     => $this->get_default_copy_name( $al_object ),
				'quiz_exporter' => new WpProQuiz_Helper_Export(),
				'quiz_importer' => new WpProQuiz_Helper_Import(),
				'user_id'       => get_current_user_id(),
			);
			$args          = wp_parse_args( $args, $defaults_args );

			// get the export data.
			$export_obj   = $args['quiz_exporter'];
			$quiz_content = $export_obj->export( array( $al_object->ID ) );

			// import the new quiz.
			$import_obj = $args['quiz_importer'];
			$import_obj->setImportString( $quiz_content );
			$result = $import_obj->saveImport();

			if ( false === $result ) {
				return new WP_Error(
					'amrlms_cloning_quiz_error',
					sprintf(
						// translators: placeholder: Quiz name, Quiz error.
						__( 'Error cloning quiz %1$s: %2$s', 'amrlms' ),
						'<b>' . $al_object->post_title . '</b>',
						$import_obj->getError()
					)
				);
			}

			// change the quiz data.
			$new_quiz_id = $import_obj->import_post_id;
			$quiz_data   = array(
				'ID'             => $new_quiz_id,
				'post_title'     => $args['copy_name'],
				'post_status'    => $al_object->post_status,
				'post_author'    => $args['user_id'],
				'comment_status' => $al_object->comment_status,
				'ping_status'    => $al_object->ping_status,
				'post_excerpt'   => $al_object->post_excerpt,
				'post_parent'    => $al_object->post_parent,
				'post_password'  => $al_object->post_password,
				'to_ping'        => $al_object->to_ping,
				'menu_order'     => $al_object->menu_order,
			);
			// future posts.
			if ( 'future' === $al_object->post_status ) {
				$quiz_data['post_date']     = $al_object->post_date;
				$quiz_data['post_date_gmt'] = $al_object->post_date_gmt;
			}
			wp_update_post( $quiz_data );

			// featured image.
			$this->clone_featured_image( $al_object, $new_quiz_id );

			// quiz taxonomies.
			$this->clone_post_taxonomies( $al_object, $new_quiz_id );

			// set course/lesson association.
			$settings_option                     = get_post_meta( $new_quiz_id, '_amrlms-quiz', true );
			$settings_option['amrlms-quiz_course'] = ! empty( $args['new_course_id'] ) ? $args['new_course_id'] : 0;
			$settings_option['amrlms-quiz_lesson'] = ! empty( $args['new_lesson_id'] ) ? $args['new_lesson_id'] : 0;
			update_post_meta( $new_quiz_id, '_amrlms-quiz', $settings_option );

			// course_id and lesson_id meta.
			if ( ! empty( $args['new_course_id'] ) ) {
				update_post_meta( $new_quiz_id, 'course_id', $args['new_course_id'] );
			} else {
				delete_post_meta( $new_quiz_id, 'course_id' );
			}

			if ( ! empty( $args['new_lesson_id'] ) ) {
				update_post_meta( $new_quiz_id, 'lesson_id', $args['new_lesson_id'] );
			} else {
				delete_post_meta( $new_quiz_id, 'lesson_id' );
			}

			return $new_quiz_id;
		}
	}
}
