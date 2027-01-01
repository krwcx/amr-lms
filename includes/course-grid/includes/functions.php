<?php
/**
 * Course Grid module functions.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

use AmrLms\Course_Grid;
use AmrLms\Course_Grid\Utilities;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prepares post attributes for the course grid template.
 *
 * This function gathers all necessary information about a post to display
 * in the course grid, including pricing, duration, students count, completion status,
 * and other metadata needed for proper display in the grid layout.
 *
 * @since 4.21.4
 *
 * @param WP_Post|int $post The post object or post ID.
 * @param array       $atts The shortcode attributes.
 * @param array       $args Additional arguments.
 *
 * @return array      Array of post attributes for template display.
 */
function amrlms_course_grid_prepare_template_post_attributes( $post, $atts = [], $args = [] ) {
	if ( is_numeric( $post ) ) {
		$post = get_post( $post );
	}

	$user_id = get_current_user_id();

	// Default values.
	$students              = array();
	$duration              = '';
	$trial_price           = 0;
	$trial_duration        = '';
	$subscription_duration = '';
	$reviews               = '';
	$categories            = '';
	$tags                  = '';
	$author                = array();
	$total_steps           = 0;
	$courses               = array();
	$lessons               = array();
	$topics                = array();
	$quizzes               = array();
	$forums                = array();

	$course_options = null;
	if ( $post->post_type == 'amrlms-courses' ) {
		$course_options = get_post_meta( $post->ID, '_amrlms-courses', true );
	}

	if ( defined( 'AMRLMS_VERSION' ) ) {
		$course_id = $args['course_id'] ?? null;
		$course_id = $course_id ?? amrlms_get_course_id( $post->ID );

		if ( $post->post_type == 'amrlms-courses' ) {
			$total_steps    = amrlms_get_course_steps_count( $post->ID );
			$students_count = amrlms_course_grid_count_students( $post->ID );
			$lessons_data   = amrlms_course_get_steps_by_type( $post->ID, 'amrlms-lessons' );
			$topics_data    = amrlms_course_get_steps_by_type( $post->ID, 'amrlms-topic' );
			$quizzes_data   = amrlms_course_get_steps_by_type( $post->ID, 'amrlms-quiz' );
		} elseif ( $post->post_type == 'groups' ) {
			$students_count = amrlms_course_grid_count_students( $post->ID );
			$courses        = amrlms_group_enrolled_courses( $post->ID );
		} elseif ( $post->post_type == 'amrlms-lessons' ) {
			$students_count = amrlms_course_grid_count_students( $course_id );
			$topics_data    = amrlms_course_get_children_of_step( $course_id, $post->ID, 'amrlms-topic' );
			$quizzes_data   = amrlms_course_get_children_of_step( $course_id, $post->ID, 'amrlms-quiz' );
		} elseif ( $post->post_type == 'amrlms-topic' ) {
			$students_count = amrlms_course_grid_count_students( $course_id );
			$quizzes_data   = amrlms_course_get_children_of_step( $course_id, $post->ID, 'amrlms-quiz' );
		}
	}

	$ribbon_text = get_post_meta( $post->ID, '_amrlms_course_grid_custom_ribbon_text', true );
	$ribbon_text = ! empty( $ribbon_text ) ? $ribbon_text : '';

	$description = get_post_meta( $post->ID, '_amrlms_course_grid_short_description', true );

	$description = wpautop( do_shortcode( htmlspecialchars_decode( $description ) ) );

	if ( ! empty( $atts['description_char_max'] ) ) {
		$description = strlen( $description ) > $atts['description_char_max'] ? mb_strimwidth( $description, 0, $atts['description_char_max'] ) . '...' : $description;
	}

	$video = get_post_meta( $post->ID, '_amrlms_course_grid_enable_video_preview', true );

	$embed_code = get_post_meta( $post->ID, '_amrlms_course_grid_video_embed_code', true );

	// Retrieve oembed HTML if a URL is provided.
	if ( preg_match( '/^http/', $embed_code ) ) {
		$embed_code = wp_oembed_get(
			$embed_code,
			array(
				'height' => 600,
				'width'  => 400,
			)
		);
	}

	if ( defined( 'AMRLMS_VERSION' ) && amrlms_course_grid_is_amrlms_post_type( $post->post_type ) ) {
		$button_link = amrlms_get_step_permalink( $post->ID, $course_id );
	} else {
		$button_link = get_permalink( $post->ID );
	}

	/**
	 * Filters the button link URL for course grid items.
	 *
	 * @since 4.21.4
	 *
	 * @param string $button_link The URL that the button will link to.
	 * @param int    $post_id     The ID of the current post.
	 *
	 * @return string Modified button link URL.
	 */
	$button_link = apply_filters( 'amrlms_course_grid_custom_button_link', $button_link, $post->ID );

	$duration = Utilities::get_duration( $post->ID, 'output' );

	switch ( $post->post_type ) {
		case 'amrlms-courses':
			$cat_taxonomies = [ 'category', 'al_course_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_course_tag' ];
			break;

		case 'amrlms-lessons':
			$cat_taxonomies = [ 'category', 'al_lesson_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_lesson_tag' ];
			break;

		case 'amrlms-topic':
			$cat_taxonomies = [ 'category', 'al_topic_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_topic_tag' ];
			break;

		case 'amrlms-quiz':
			$cat_taxonomies = [ 'category', 'al_quiz_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_quiz_tag' ];
			break;

		case 'amrlms-question':
			$cat_taxonomies = [ 'category', 'al_question_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_question_tag' ];
			break;

		case 'groups':
			$cat_taxonomies = [ 'category', 'al_group_category' ];
			$tag_taxonomies = [ 'post_tag', 'al_group_tag' ];
			break;

		default:
			$cat_taxonomies = [ 'category' ];
			$tag_taxonomies = [ 'post_tag' ];
			break;
	}

	if ( isset( $cat_taxonomies ) ) {
		$categories_from_db = get_terms(
			[
				'taxonomy'   => $cat_taxonomies,
				'object_ids' => $post->ID,
				'orderby'    => 'name',
				'fields'     => 'names',
			]
		);

		if ( ! is_wp_error( $categories_from_db ) && is_array( $categories_from_db ) ) {
			$categories = implode( ', ', $categories_from_db );
		}
	}

	if ( isset( $tag_taxonomies ) ) {
		$tags_from_db = get_terms(
			[
				'taxonomy'   => $tag_taxonomies,
				'object_ids' => $post->ID,
				'orderby'    => 'name',
				'fields'     => 'names',
			]
		);

		if ( ! is_wp_error( $tags_from_db ) && is_array( $tags_from_db ) ) {
			$tags = implode( ', ', $tags_from_db );
		}
	}

	if ( defined( 'AMRLMS_VERSION' ) ) {
		if ( isset( $students_count ) ) {
			$students = [
				'count' => $students_count,
			];
		}

		if ( isset( $lessons_data ) && is_array( $lessons_data ) ) {
			$lessons = [
				'count' => count( $lessons_data ),
				'list'  => $lessons_data,
			];
		}

		if ( isset( $topics_data ) && is_array( $topics_data ) ) {
			$topics = [
				'count' => count( $topics_data ),
				'list'  => $topics_data,
			];
		}

		if ( isset( $quizzes_data ) && is_array( $quizzes_data ) ) {
			$quizzes = [
				'count' => count( $quizzes_data ),
				'list'  => $quizzes_data,
			];
		}
	}

	if ( function_exists( 'bbpress' ) && defined( 'AMRLMS_BBPRESS_VERSION' ) ) {
		global $wpdb;

		$meta_key = false;
		if ( $post->post_type == 'amrlms-courses' ) {
			$meta_key = '_al_associated_courses';
		} elseif ( $post->post_type == 'groups' ) {
			$meta_key = '_al_associated_groups';
		}

		$forums_data = false;
		if ( $meta_key ) {
			$forums_data = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}postmeta WHERE meta_key = %s AND meta_value LIKE '%%:%d;%%'", $meta_key, $post->ID ) );
		}

		if ( is_array( $forums_data ) && ! empty( $forums_data ) ) {
			$forums = [
				'count' => count( $forums_data ),
				'list'  => [],
			];

			foreach ( $forums_data as $forum ) {
				$forums['list'][] = $forum->post_id;
			}
		}
	}

	$currency = '';

	if ( function_exists( 'amrlms_get_currency_symbol' ) ) {
		$currency = amrlms_get_currency_symbol();
	}

	/**
	 * Filters the currency symbol used in course grid display.
	 *
	 * @since 4.21.4
	 *
	 * @param string $currency Currency symbol.
	 * @param int    $post_id  Post ID.
	 *
	 * @return string Modified currency symbol.
	 */
	$currency = apply_filters( 'amrlms_course_grid_currency', $currency, $post->ID );

	$price      = '';
	$price_type = '';
	$price_text = '';
	if ( function_exists( 'amrlms_get_course_price' ) && function_exists( 'amrlms_get_group_price' ) ) {
		if ( $post->post_type == 'amrlms-courses' ) {
			$price_args = amrlms_get_course_price( $post->ID );
		} elseif ( $post->post_type == 'groups' ) {
			$price_args = amrlms_get_group_price( $post->ID );
		}

		if ( ! empty( $price_args ) ) {
			$price      = $price_args['price'];
			$price_type = $price_args['type'];

			/**
			 * Filters the format for displaying price text in the course grid.
			 *
			 * Default format is '{currency}{price}' where placeholders are replaced with actual values.
			 *
			 * @since 4.21.4
			 *
			 * @param string $format The price format string with placeholders.
			 *
			 * @return string Modified price format.
			 */
			$price_format = apply_filters( 'amrlms_course_grid_price_text_format', '{currency}{price}' );

			if ( is_numeric( $price ) && ! empty( $price ) ) {
				$price = Utilities::format_price( $price, 'output' );

				$price_text = str_replace( [ '{currency}', '{price}' ], [ $currency, $price ], $price_format );
			} elseif ( is_string( $price ) && ! empty( $price ) ) {
				if ( preg_match( '/(((\d+),?)*(\d+)(\.?\d+)?)/', $price ) ) {
					$price = Utilities::format_price( $price, 'output' );

					$price_text = str_replace( [ '{currency}', '{price}' ], [ $currency, $price ], $price_format );
				} else {
					$price_text = $price;
				}
			} elseif ( empty( $price ) ) {
				if ( 'closed' === $price_type || 'open' === $price_type ) {
					$price_text = '';
				} else {
					$price_text = __( 'Free', 'amrlms' );
				}
			}

			if ( $price_type == 'subscribe' ) {
				$trial_price = $price_args['trial_price'] ?? false;

				$trial_duration = isset( $price_args['trial_interval'] ) && isset( $price_args['trial_frequency'] ) ? $price_args['trial_interval'] . ' ' . $price_args['trial_frequency'] : false;

				if ( isset( $price_args['interval'] ) && isset( $price_args['frequency'] ) ) {
					$subscription_duration = $price_args['interval'] > 1 ? $price_args['interval'] . ' ' . $price_args['frequency'] : $price_args['frequency'];

					$price_text = sprintf( '%s%s', $price_text, $subscription_duration ? '/' . $subscription_duration : '' );
				}
			}
		}
	}

	$price_html = '';
	$wc_product = null;

	if ( $post->post_type == 'amrlms-courses' && function_exists( 'amrlms_get_course_product' ) ) {
		$wc_product = amrlms_get_course_product( $post->ID );
	} elseif ( $post->post_type == 'groups' && function_exists( 'amrlms_get_group_product' ) ) {
		$wc_product = amrlms_get_group_product( $post->ID );
	}

	if ( $wc_product ) {
		$price_html = $wc_product->get_price_html();
	}

	if ( empty( $price ) ) {
		$price = __( 'Free', 'amrlms' );
	}

	/**
	 * Filters the course or group price value.
	 *
	 * @since 4.21.4
	 *
	 * @param mixed $price   The price value (can be numeric or string).
	 * @param int   $post_id The ID of the current post.
	 *
	 * @return mixed Modified price value.
	 */
	$price = apply_filters( 'amrlms_course_grid_price', $price, $post->ID );

	/**
	 * Filters the reviews for the course grid.
	 *
	 * @since 4.21.4
	 *
	 * @param mixed $reviews The reviews data for the course.
	 * @param int   $post_id The ID of the current post.
	 *
	 * @return mixed Modified reviews data.
	 */
	$reviews = apply_filters( 'amrlms_course_grid_reviews', $reviews, $post->ID );

	$user_object = get_user_by( 'ID', $post->post_author );

	/**
	 * Filters the author data for the course grid.
	 *
	 * @since 4.21.4
	 *
	 * @param array $author    The author data containing name and avatar.
	 * @param int   $post_id   The ID of the current post.
	 * @param int   $author_id The ID of the post author.
	 *
	 * @return array Modified author data.
	 */
	$author = apply_filters(
		'amrlms_course_grid_author',
		[
			'name'   => $user_object->display_name,
			'avatar' => get_avatar_url( $post->post_author ),
		],
		$post->ID,
		$post->post_author
	);

	$is_completed = false;
	$ribbon_class = 'ribbon';

	$has_access = false;
	if ( defined( 'AMRLMS_VERSION' ) ) {
		if ( $post->post_type == 'amrlms-courses' ) {
			$has_access   = amrlms_lms_has_access( $post->ID, $user_id );
			$is_completed = amrlms_course_completed( $user_id, $post->ID );
		} elseif ( $post->post_type == 'groups' ) {
			$has_access   = amrlms_is_user_in_group( $user_id, $post->ID );
			$is_completed = amrlms_get_user_group_completed_timestamp( $post->ID, $user_id );
		} elseif ( $post->post_type == 'amrlms-lessons' ) {
			$parent_course_id = amrlms_get_course_id( $post->ID );
			$has_access       = is_user_logged_in() && ! empty( $parent_course_id ) ? amrlms_lms_has_access( $post->ID, $user_id ) : false;
			$is_completed     = amrlms_is_lesson_complete( $user_id, $post->ID, $parent_course_id );
		} elseif ( $post->post_type == 'amrlms-topic' ) {
			$parent_course_id = amrlms_get_course_id( $post->ID );
			$has_access       = is_user_logged_in() && ! empty( $parent_course_id ) ? amrlms_lms_has_access( $post->ID, $user_id ) : false;
			$is_completed     = amrlms_is_topic_complete( $user_id, $post->ID, $parent_course_id );
		}

		if ( in_array( $post->post_type, [ 'amrlms-courses', 'groups' ] ) ) {
			if ( $price_type != 'open' && empty( $ribbon_text ) ) {
				if ( $has_access && ! $is_completed ) {
					$ribbon_class .= ' enrolled';
					$ribbon_text   = __( 'Enrolled', 'amrlms' );
				} elseif ( $has_access && $is_completed ) {
					$ribbon_class .= ' completed';
					$ribbon_text   = __( 'Completed', 'amrlms' );
				} elseif ( ! empty( $price ) ) {
					$ribbon_text = $price_text;
				} elseif ( $price_type == 'free' ) {
					$ribbon_class .= ' free';
					$ribbon_text   = __( 'Free', 'amrlms' );
				} else {
					$ribbon_class .= ' available';
					$ribbon_text   = __( 'Available', 'amrlms' );
				}
			} elseif ( $price_type == 'open' && empty( $ribbon_text ) ) {
				if ( is_user_logged_in() && ! $is_completed ) {
					$ribbon_class .= ' enrolled';
					$ribbon_text   = __( 'Enrolled', 'amrlms' );
				} elseif ( is_user_logged_in() && $is_completed ) {
					$ribbon_class .= ' completed';
					$ribbon_text   = __( 'Completed', 'amrlms' );
				} else {
					$ribbon_class .= ' free';
					$ribbon_text   = __( 'Free', 'amrlms' );
				}
			}
		} elseif ( in_array( $post->post_type, [ 'amrlms-lessons', 'amrlms-topic' ] ) ) {
			$has_started = false;

			if ( $post->post_type == 'amrlms-lessons' ) {
				$activity_type = 'lesson';
			} elseif ( $post->post_type == 'amrlms-topic' ) {
				$activity_type = 'topic';
			}

			$activity = amrlms_get_user_activity(
				[
					'course_id'     => $course_id,
					'user_id'       => $user_id,
					'post_id'       => $post->ID,
					'activity_type' => $activity_type,
				]
			);

			if ( ! empty( $activity ) ) {
				if ( ! empty( $activity->activity_started ) && ! $activity->activity_completed ) {
					$has_started = true;
				}
			}

			if ( $has_access && $is_completed ) {
				$ribbon_class .= ' enrolled completed';
				$ribbon_text   = __( 'Completed', 'amrlms' );
			} elseif ( $has_access && ! $has_started ) {
				$ribbon_class .= ' enrolled not-started';
				$ribbon_text   = __( 'Not started', 'amrlms' );
			} elseif ( $has_access && $has_started ) {
				$ribbon_class .= ' enrolled in-progress';
				$ribbon_text   = __( 'In progress', 'amrlms' );
			} elseif ( amrlms_is_sample( $post->ID ) ) {
				$ribbon_class .= ' free';
				$ribbon_text   = __( 'Free', 'amrlms' );
			} else {
				$ribbon_class .= ' not-enrolled';
				$ribbon_text   = '';
			}
		}
	}

	$button_text = get_post_meta( $post->ID, '_amrlms_course_grid_custom_button_text', true );

	if ( empty( $button_text ) ) {
		if ( in_array( $post->post_type, [ 'amrlms-courses', 'groups' ] ) && ! $has_access ) {
			$button_text = __( 'Enroll Now', 'amrlms' );
		} elseif ( in_array( $post->post_type, [ 'amrlms-courses', 'groups' ] ) && $has_access ) {
			$button_text = __( 'Continue Study', 'amrlms' );
		} else {
			$button_text = __( 'See More', 'amrlms' );
		}
	}

	/**
	 * Filters the button text for course grid items.
	 *
	 * @since 4.21.4
	 *
	 * @param string $button_text The text displayed on the course grid button.
	 * @param int    $post_id     The ID of the current post.
	 *
	 * @return string Modified button text.
	 */
	$button_text = apply_filters( 'amrlms_course_grid_custom_button_text', $button_text, $post->ID );

	/**
	 * Filters the individual course ribbon text.
	 *
	 * @since 4.21.4
	 *
	 * @param string $ribbon_text Returned ribbon text
	 * @param int    $post_id     Course ID
	 * @param string $price_type  Course price type
	 *
	 * @return string Ribbon text.
	 */
	$ribbon_text = apply_filters( 'amrlms_course_grid_ribbon_text', $ribbon_text, $post->ID, $price_type );

	/**
	 * Filters the individual course ribbon class names.
	 *
	 * @since 4.21.4
	 *
	 * @param string $ribbon_class   Returned class names
	 * @param int    $post_id        Course ID
	 * @param array  $course_options Course's options
	 *
	 * @return string Ribbon class names.
	 */
	$ribbon_class = apply_filters( 'amrlms_course_grid_ribbon_class', $ribbon_class, $post->ID, $course_options );

	$post_atts = [
		'user_id'               => $user_id,
		'post_type'             => $post->post_type,
		'title'                 => $post->post_title,
		'description'           => $description,
		'price'                 => $price,
		'currency'              => $currency,
		'price_text'            => $price_text,
		'video'                 => $video,
		'video_embed_code'      => $embed_code,
		'button_link'           => $button_link,
		'button_text'           => $button_text,
		'ribbon_text'           => $ribbon_text,
		'ribbon_class'          => $ribbon_class,
		'students'              => $students,
		'duration'              => $duration,
		'trial_price'           => $trial_price,
		'trial_duration'        => $trial_duration,
		'subscription_duration' => $subscription_duration,
		'reviews'               => $reviews,
		'categories'            => $categories,
		'tags'                  => $tags,
		'author'                => $author,
		'total_steps'           => $total_steps,
		'courses'               => $courses,
		'lessons'               => $lessons,
		'topics'                => $topics,
		'quizzes'               => $quizzes,
		'forums'                => $forums,
	];

	/**
	 * Filters the post attributes for course grid template.
	 *
	 * @since 4.21.4
	 *
	 * @param array<string, mixed>  $post_atts Array of post attributes prepared for template display.
	 * @param WP_Post               $post      The post object.
	 * @param array<string, mixed>  $atts      The shortcode attributes.
	 *
	 * @return array<string, mixed> Modified post attributes.
	 */
	return apply_filters( 'amrlms_course_grid_template_post_attributes', $post_atts, $post, $atts );
}

/**
 * Loads the appropriate course grid card template.
 *
 * This function retrieves and includes the template file based on the card layout
 * specified in the attributes. It prepares post attributes for display in the template.
 *
 * @since 4.21.4
 *
 * @param array   $atts The shortcode attributes, must contain 'card' key for template selection.
 * @param WP_Post $post The post object for which to load the card template.
 *
 * @return void
 */
function amrlms_course_grid_load_card_template( $atts, $post ) {
	$template = Utilities::get_card_layout( $atts['card'] );

	if ( $template ) {
		$post_atts = amrlms_course_grid_prepare_template_post_attributes( $post, $atts );

		/**
		 * Filters the shortcode attributes to use for the course grid card template.
		 *
		 * Some arguments are set at at the shortcode-level, but may be desirable to modify at the card-level.
		 *
		 * @since 4.22.0
		 *
		 * @param array<string, mixed> $atts The shortcode attributes.
		 * @param WP_Post              $post The post object.
		 * @param array<string, mixed> $post_atts The post attributes.
		 *
		 * @return array<string, mixed> Modified shortcode attributes.
		 */
		$atts = apply_filters(
			'amrlms_course_grid_template_post_shortcode_attributes',
			$atts,
			$post,
			$post_atts
		);

		extract( $post_atts );

		include $template;
	}
}

/**
 * Loads required CSS and JS resources for Course Grid.
 *
 * This function enqueues the necessary skin assets from the Course Grid module.
 * It also handles loading legacy v1 skin assets for backward compatibility.
 *
 * @since 4.21.4
 *
 * @return void
 */
function amrlms_course_grid_load_resources() {
	Course_Grid::instance()->skins->enqueue_skin_assets();

	// Check and load legacy v1 skin assets
	$skin       = 'legacy-v1';
	$style_file = AmrLms\Course_Grid\Utilities::get_skin_style( $skin );

	if ( $style_file ) {
		wp_enqueue_style( 'amrlms-course-grid-skin-' . $skin, $style_file, [], AMRLMS_VERSION );
	}
}

/**
 * Checks if a post type is a AmrLms post type.
 *
 * This function determines whether a given post type belongs to AmrLms by
 * comparing it against a list of known AmrLms post types.
 *
 * @since 4.21.4
 *
 * @param string $post_type The post type to check.
 *
 * @return boolean True if it's a AmrLms post type, false otherwise.
 */
function amrlms_course_grid_is_amrlms_post_type( $post_type ) {
	if ( in_array( $post_type, [ 'groups', 'amrlms-courses', 'amrlms-lesson', 'amrlms-topic', 'amrlms-quiz', 'amrlms-certificates', 'al-exam' ] ) ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Loads inline script data for localization.
 *
 * This function adds translation data to the wp-i18n script to enable
 * localization of JavaScript strings in the Course Grid module. It ensures
 * the data is only loaded once per page load.
 *
 * @since 4.21.4
 *
 * @return void
 */
function amrlms_course_grid_load_inline_script_locale_data() {
	static $loaded = false;

	if ( false === $loaded ) {
		$loaded = true;

		// Get locale data
		$translations = get_translations_for_domain( 'amrlms' );

		$locale_data = array(
			'' => array(
				'domain' => 'amrlms',
				'lang'   => is_admin() ? get_user_locale() : get_locale(),
			),
		);

		if ( ! empty( $translations->headers['Plural-Forms'] ) ) {
			$locale_data['']['plural_forms'] = $translations->headers['Plural-Forms'];
		}

		foreach ( $translations->entries as $msgid => $entry ) {
			$locale_data[ $msgid ] = $entry->translations;
		}

		// Add inline locale data
		wp_add_inline_script(
			'wp-i18n',
			'wp.i18n.setLocaleData( ' . wp_json_encode( $locale_data ) . ', "amrlms" );'
		);
	}
}

/**
 * Counts enrolled students for a AmrLms course or group.
 *
 * This function retrieves the number of users enrolled in a specific course or group.
 * It uses caching to improve performance for repeated calls.
 *
 * @since 4.21.4
 *
 * @param int $post_id The ID of the course or group.
 *
 * @return int|bool The number of enrolled students, or false if not a valid course/group.
 */
function amrlms_course_grid_count_students( $post_id ) {
	$count = wp_cache_get( $post_id . '_students_count', 'al_cg' );

	if ( false === $count ) {
		global $wpdb;

		$post_type = get_post_type( $post_id );
		if ( 'amrlms-courses' === $post_type ) {
			$meta_key = 'course_%d_access_from';
		} elseif ( 'groups' === $post_type ) {
			$meta_key = 'amrlms_group_users_%d';
		} else {
			return false;
		}

		$query = "SELECT COUNT(*) FROM {$wpdb->base_prefix}usermeta WHERE meta_key = '{$meta_key}'";
		$query = $wpdb->prepare( $query, $post_id );
		$count = $wpdb->get_var( $query );

		wp_cache_set( $post_id . '_students_count', $count, 'al_cg', HOUR_IN_SECONDS );
	}

	return $count;
}
