<?php
/**
 * The following class Handles Site Health data.
 *
 * @since 4.4.1
 *
 * @package AmrLms\GDPR
 */

use AmrLms\Core\Themes\AL30\Presenter_Mode\Settings as Presenter_Mode_Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Site_Health' ) ) {
	/**
	 * Handles Site Health data.
	 *
	 * @since 4.4.1
	 */
	class AmrLms_Site_Health {
		private const SITE_HEALTH_KEY = 'amrlms';

		/**
		 * Instance of this class.
		 *
		 * @since 4.4.1
		 *
		 * @var self|null
		 */
		private static $instance = null;

		/**
		 * Fields.
		 *
		 * @var array[]
		 */
		private $fields = [];

		/**
		 * Constructor.
		 *
		 * @since 4.4.1
		 *
		 * @return void
		 */
		public function __construct() {
			add_filter( 'debug_information', [ $this, 'add_site_health_info' ] );
		}

		/**
		 * Initialize the class.
		 *
		 * @since 4.4.1
		 *
		 * @return void
		 */
		public static function init(): void {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
		}

		/**
		 * Add Telemetry info to Site Health.
		 *
		 * @since 4.4.1
		 *
		 * @param array $debug_info Info.
		 *
		 * @return array Debug info.
		 */
		public function add_site_health_info( array $debug_info ): array {
			$debug_info[ self::SITE_HEALTH_KEY ] = [
				'label'  => __( 'Amr LMS', 'amrlms' ),
				'fields' => $this->get_fields(),
			];

			return $debug_info;
		}

		/**
		 * Maps the telemetry data to the Site Health fields.
		 *
		 * @since 4.4.1
		 *
		 * @return array
		 */
		private function get_fields(): array {
			if ( ! empty( $this->fields ) ) {
				return $this->fields;
			}

			$this->fields = array_merge(
				$this->map_general_fields(),
				$this->map_post_count_fields(),
				$this->map_settings_fields(),
				$this->map_statistics_fields(),
				$this->map_constant_fields()
			);

			return $this->fields;
		}

		/**
		 * Maps general fields.
		 *
		 * @since 4.4.1
		 *
		 * @return array
		 */
		private function map_general_fields(): array {
			$last_updated     = array_keys( amrlms_data_upgrades_setting( 'version_history' ) )[0] ?? 0;

			return [
				'version'           => [
					'label' => __( 'Version', 'amrlms' ),
					'value' => AMRLMS_VERSION,
				],
				'last_updated'      => [
					'label' => __( 'Last updated', 'amrlms' ),
					'value' => $last_updated > 0 ? amrlms_adjust_date_time_display( $last_updated ) : __( 'Never', 'amrlms' ),
					'debug' => $last_updated,
				],
				'previous_version'  => [
					'label' => __( 'Previous version', 'amrlms' ),
					'value' => amrlms_data_upgrades_setting( 'prior_version' ),
				],
			];
		}

		/**
		 * Maps fields with post counts.
		 *
		 * @since 4.4.1
		 *
		 * @return array[]
		 */
		private function map_post_count_fields(): array {
			$courses_label      = AmrLms_Custom_Label::label_to_lower( 'courses' );
			$groups_label       = AmrLms_Custom_Label::label_to_lower( 'groups' );
			$lessons_label      = AmrLms_Custom_Label::label_to_lower( 'lessons' );
			$topics_label       = AmrLms_Custom_Label::label_to_lower( 'topics' );
			$quizzes_label      = AmrLms_Custom_Label::label_to_lower( 'quizzes' );
			$questions_label    = AmrLms_Custom_Label::label_to_lower( 'questions' );
			$exams_label        = AmrLms_Custom_Label::label_to_lower( 'exams' );
			$certificates_label = AmrLms_Custom_Label::label_to_lower( 'certificates' );

			return [
				'course_count'      => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::COURSE ),
				],
				'group_count'       => [
					'label' => sprintf(
						/* translators: %1$s = Groups custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$groups_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::GROUP ),
				],
				'lesson_count'      => [
					'label' => sprintf(
						/* translators: %1$s = Lessons custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$lessons_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::LESSON ),
				],
				'topic_count'       => [
					'label' => sprintf(
						/* translators: %1$s = Topics custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$topics_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::TOPIC ),
				],
				'quiz_count'        => [
					'label' => sprintf(
						/* translators: %1$s = Quizzes custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$quizzes_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::QUIZ ),
				],
				'question_count'    => [
					'label' => sprintf(
						/* translators: %1$s = Questions custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$questions_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::QUESTION ),
				],
				'exam_count'        => [
					'label' => sprintf(
						/* translators: %1$s = Challenge Exams custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$exams_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::EXAM ),
				],
				'certificate_count' => [
					'label' => sprintf(
						/* translators: %1$s = Certificates custom label */
						__( 'Number of %1$s', 'amrlms' ),
						$certificates_label
					),
					'value' => $this->count_by_post_type( AMRLMS_Post_Types::CERTIFICATE ),
				],
			];
		}

		/**
		 * Maps settings fields.
		 *
		 * @since 4.4.1
		 *
		 * @return array
		 */
		private function map_settings_fields(): array {
			// Settings.

			$shared_steps_enabled        = amrlms_is_course_shared_steps_enabled();
			$focus_mode_enabled          = $this->focus_mode_is_enabled();
			$is_rtl                      = is_rtl();
			$currency_code               = amrlms_get_currency_code();
			$nested_urls_enabled         = 'yes' === AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Permalinks', 'nested_urls' );
			// Modern UI is always enabled for all post types; the Appearance setting was removed.
			$modern_course_enabled       = true;
			$modern_group_enabled        = true;// Labels.

			$course_label = AmrLms_Custom_Label::get_label( 'course' );
			$group_label  = AmrLms_Custom_Label::get_label( 'group' );

			$presenter_mode_settings = Presenter_Mode_Settings::get();

			return [
				'shared_course_steps'             => [
					'label' => sprintf(
						/* translators: %1$s = Course custom label */
						__( 'Shared %1$s steps', 'amrlms' ),
						AmrLms_Custom_Label::label_to_lower( 'course' )
					),
					'value' => $this->bool_to_on_off_string( $shared_steps_enabled ),
					'debug' => $shared_steps_enabled,
				],
				'active_template'                 => [
					'label' => __( 'Active template', 'amrlms' ),
					'value' => esc_html( AmrLms_Theme_Register::get_active_theme_name() ),
					'debug' => esc_attr( AmrLms_Theme_Register::get_active_theme_key() ),
				],
				'focus_mode'                      => [
					'label' => __( 'Focus mode', 'amrlms' ),
					'value' => $this->bool_to_on_off_string( $focus_mode_enabled ),
					'debug' => $focus_mode_enabled,
				],
				'rtl'                             => [
					'label' => __( 'RTL', 'amrlms' ),
					'value' => $this->bool_to_yes_no_string( $is_rtl ),
					'debug' => $is_rtl,
				],'currency'                        => [
					'label' => __( 'Currency', 'amrlms' ),
					'value' => $currency_code ? $currency_code : __( 'Not set', 'amrlms' ),
					'debug' => $currency_code,
				],
				'nested_urls'                     => [
					'label' => __( 'Nested URLs', 'amrlms' ),
					'value' => $this->bool_to_on_off_string( $nested_urls_enabled ),
					'debug' => $nested_urls_enabled,
				],'modern_course_enabled'           => [
					'label' => sprintf(
						/* translators: %1$s = Course custom label */
						__( 'Modern %1$s Page', 'amrlms' ),
						$course_label
					),
					'value' => $this->bool_to_on_off_string( $modern_course_enabled ),
					'debug' => $modern_course_enabled,
				],
				'presenter_mode_enabled'          => [
					'label' => __( 'Presenter Mode', 'amrlms' ),
					'value' => $this->bool_to_on_off_string( (bool) $presenter_mode_settings['presenter_mode_enabled'] ),
					'debug' => $presenter_mode_settings['presenter_mode_enabled'],
				],
				'presenter_mode_icon_position'    => [
					'label' => __( 'Presenter Mode Icon Position', 'amrlms' ),
					'value' => $presenter_mode_settings['presenter_mode_icon_position'],
					'debug' => $presenter_mode_settings['presenter_mode_icon_position'],
				],
				'modern_group_enabled'            => [
					'label' => sprintf(
						/* translators: %1$s = Group custom label */
						__( 'Modern %1$s Page', 'amrlms' ),
						$group_label
					),
					'value' => $this->bool_to_on_off_string( $modern_group_enabled ),
					'debug' => $modern_group_enabled,
				],
			];
		}

		/**
		 * Maps statistics fields.
		 *
		 * @since 4.4.1
		 *
		 * @return array
		 */
		private function map_statistics_fields(): array {
			$courses_label  = AmrLms_Custom_Label::label_to_lower( 'courses' );
			$groups_label   = AmrLms_Custom_Label::label_to_lower( 'groups' );
			$lessons_label  = AmrLms_Custom_Label::label_to_lower( 'lessons' );
			$topics_label   = AmrLms_Custom_Label::label_to_lower( 'topics' );
			$quizzes_label  = AmrLms_Custom_Label::label_to_lower( 'quizzes' );
			$question_label = AmrLms_Custom_Label::label_to_lower( 'question' );

			return [
				'course_using_free_form_progression_count' => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s using free form progression', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_disable_lesson_progression', 'on' ),
				],
				'course_using_linear_progression_count'    => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s using linear progression', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_disable_lesson_progression' ),
				],
				'course_open_count'                        => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s with open enrollment', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_price_type', AMRLMS_PRICE_TYPE_OPEN ),
				],
				'course_free_count'                        => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s with free enrollment', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_price_type', AMRLMS_PRICE_TYPE_FREE ),
				],
				'course_buynow_count'                      => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s with buy now enrollment', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_price_type', AMRLMS_PRICE_TYPE_PAYNOW ),
				],
				'course_recurring_count'                   => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s with recurring enrollment', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_price_type', AMRLMS_PRICE_TYPE_SUBSCRIBE ),
				],
				'course_closed_count'                      => [
					'label' => sprintf(
						/* translators: %1$s = Courses custom label */
						__( 'Number of %1$s with closed enrollment', 'amrlms' ),
						$courses_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::COURSE, 'course_price_type', AMRLMS_PRICE_TYPE_CLOSED ),
				],
				'group_free_count'                         => [
					'label' => sprintf(
						/* translators: %1$s = Group custom label */
						__( 'Number of %1$s with free enrollment', 'amrlms' ),
						$groups_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::GROUP, 'group_price_type', AMRLMS_PRICE_TYPE_FREE ),
				],
				'group_buynow_count'                       => [
					'label' => sprintf(
						/* translators: %1$s = Group custom label */
						__( 'Number of %1$s with buy now enrollment', 'amrlms' ),
						$groups_label,
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::GROUP, 'group_price_type', AMRLMS_PRICE_TYPE_PAYNOW ),
				],
				'group_recurring_count'                    => [
					'label' => sprintf(
						/* translators: %1$s = Group custom label */
						__( 'Number of %1$s with recurring enrollment', 'amrlms' ),
						$groups_label,
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::GROUP, 'group_price_type', AMRLMS_PRICE_TYPE_SUBSCRIBE ),
				],
				'group_closed_count'                       => [
					'label' => sprintf(
						/* translators: %1$s = Group custom label */
						__( 'Number of %1$s with closed enrollment', 'amrlms' ),
						$groups_label,
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::GROUP, 'group_price_type', AMRLMS_PRICE_TYPE_CLOSED ),
				],
				'lesson_using_video_progression_count'     => [
					'label' => sprintf(
						/* translators: %1$s = Lessons custom label */
						__( 'Number of %1$s using video progression', 'amrlms' ),
						$lessons_label,
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::LESSON, 'lesson_video_enabled', 'on' ),
				],
				'lesson_using_drip_content_count'          => [
					'label' => sprintf(
						/* translators: %1$s = Lessons custom label */
						__( 'Number of %1$s using drip content', 'amrlms' ),
						$lessons_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::LESSON, 'lesson_schedule', '[a-z_]+' ),
				],
				'topic_using_drip_content_count'           => [
					'label' => sprintf(
						/* translators: %1$s = Topics custom label */
						__( 'Number of %1$s using drip content', 'amrlms' ),
						$topics_label
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::TOPIC, 'lesson_schedule', '[a-z_]+' ),
				],
				'quiz_using_randomized_question_ordering_count' => [
					'label' => sprintf(
						/* translators: %1$s = Quizzes custom label, %2$s = Question custom label */
						__( 'Number of %1$s using randomized %2$s ordering', 'amrlms' ),
						$quizzes_label,
						$question_label,
					),
					'value' => $this->count_by_post_type_and_setting( AMRLMS_Post_Types::QUIZ, 'questionRandom', '1' ),
				],
				'enrolled_user_count'                      => [
					'label' => __( 'Number of enrolled users', 'amrlms' ),
					'value' => $this->get_enrolled_user_count(),
				],
			];
		}

		/**
		 * Maps fields with AMR LMS constants.
		 *
		 * @since 4.4.1
		 *
		 * @return array
		 */
		private function map_constant_fields(): array {
			$amrlms_debug        = defined( 'AMRLMS_DEBUG' ) && AMRLMS_DEBUG; // @phpstan-ignore-line -- Constant can be true/false.
			$amrlms_script_debug = defined( 'AMRLMS_SCRIPT_DEBUG' ) && AMRLMS_SCRIPT_DEBUG; // @phpstan-ignore-line -- Constant can be true/false.

			return [
				'AMRLMS_DEBUG'        => [
					'label' => __( 'AMRLMS_DEBUG', 'amrlms' ),
					'value' => $this->bool_to_yes_no_string( $amrlms_debug ),
					'debug' => $amrlms_debug,
				],
				'AMRLMS_SCRIPT_DEBUG' => [
					'label' => __( 'AMRLMS_SCRIPT_DEBUG', 'amrlms' ),
					'value' => $this->bool_to_yes_no_string( $amrlms_script_debug ),
					'debug' => $amrlms_script_debug,
				],
			];
		}

		/**
		 * Returns a number of published posts by a post type.
		 *
		 * @since 4.4.1
		 *
		 * @param string $post_type_key Post type key.
		 *
		 * @return int
		 */
		protected function count_by_post_type( string $post_type_key ): int {
			$post_type = AMRLMS_Post_Types::get_post_type_slug( $post_type_key );

			return wp_count_posts( $post_type )->publish;
		}

		/**
		 * Returns a number of published posts filtered by a post type and a setting.
		 *
		 * @since 4.4.1
		 *
		 * @param string $post_type_key Post type key.
		 * @param string $setting_key   Setting key to filter by.
		 * @param string $setting_value Optional. Setting value to filter by. Can be a regular expression. Default empty string.
		 *
		 * @return int
		 */
		protected function count_by_post_type_and_setting( string $post_type_key, string $setting_key, string $setting_value = '' ): int {
			$query_args = [
				'post_type'    => AMRLMS_Post_Types::get_post_type_slug( $post_type_key ),
				'post_status'  => 'publish',
				'fields'       => 'ids',
				'nopaging'     => true,
				'meta_key'     => '_' . AMRLMS_Post_Types::get_post_type_slug( $post_type_key ),
				'meta_value'   => $this->map_meta_value_from_setting( $setting_key, $setting_value ),
				'meta_compare' => 'RLIKE',
			];

			$query = new WP_Query( $query_args );

			return $query->found_posts;
		}

		/**
		 * Returns a number of enrolled users.
		 *
		 * @since 4.4.1
		 *
		 * @return int
		 */
		protected function get_enrolled_user_count(): int {
			// Get course IDs for courses with a price type "open".
			$open_course_query = new WP_Query(
				[
					'post_type'   => AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COURSE ),
					'post_status' => 'publish',
					'fields'      => 'ids',
					'meta_key'    => '_al_price_type',
					'meta_value'  => 'open',
				]
			);

			// If there is at least one open course, just return the number of users without an administrator.
			if ( $open_course_query->found_posts > 0 ) {
				return amrlms_students_enrolled_count();
			}

			// Get course IDs for all courses, except with a price type "open".
			$not_open_course_query = new WP_Query(
				[
					'post_type'    => AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COURSE ),
					'post_status'  => 'publish',
					'fields'       => 'ids',
					'nopaging'     => true,
					'meta_key'     => '_al_price_type',
					'meta_value'   => 'open',
					'meta_compare' => '!=',
				]
			);

			if ( 0 === $not_open_course_query->found_posts ) {
				return 0;
			}

			global $wpdb;

			return (int) $wpdb->get_var(
				// The 1st select is: user ids that were directly enrolled.
				// The 2nd select is: user ids that were "enrolled" via group -> course access.
				$wpdb->prepare(
					"
						SELECT count(user_id) FROM (
							SELECT user_id FROM $wpdb->usermeta WHERE meta_key LIKE %s
							UNION
							SELECT user_id FROM $wpdb->usermeta WHERE meta_key LIKE %s AND meta_value in (
								SELECT DISTINCT REPLACE( meta_key, %s, '' ) FROM $wpdb->postmeta WHERE meta_key LIKE %s
							)
						) as enrolled_users;
					",
					$wpdb->esc_like( 'course_' ) . '%' . $wpdb->esc_like( '_access_from' ),
					$wpdb->esc_like( 'amrlms_group_users_' ) . '%',
					'amrlms_group_enrolled_',
					$wpdb->esc_like( 'amrlms_group_enrolled_' ) . '%'
				)
			);
		}

		/**
		 * Converts a boolean value to the "On" or "Off" string.
		 *
		 * @since 4.4.1
		 *
		 * @param bool $value Value.
		 *
		 * @return string
		 */
		protected function bool_to_on_off_string( bool $value ): string {
			return $value ? __( 'On', 'amrlms' ) : __( 'Off', 'amrlms' );
		}

		/**
		 * Converts a boolean value to the "Yes" or "No" string.
		 *
		 * @since 4.4.1
		 *
		 * @param bool $value Value.
		 *
		 * @return string
		 */
		protected function bool_to_yes_no_string( bool $value ): string {
			return $value ? __( 'Yes', 'amrlms' ) : __( 'No', 'amrlms' );
		}

		/**
		 * Returns true if the focus mode is enabled.
		 *
		 * @since 4.4.1
		 *
		 * @return bool
		 */
		private function focus_mode_is_enabled(): bool {
			if ( amrlms_is_active_theme( 'legacy' ) ) {
				return false;
			}

			return 'yes' === AmrLms_Settings_Section::get_section_setting(
				'AmrLms_Settings_Theme_AL30',
				'focus_mode_enabled'
			);
		}

		/**
		 * Maps the regexp meta value from the setting key and value.
		 *
		 * @since 4.4.1
		 *
		 * @param string $setting_key   Setting key.
		 * @param string $setting_value Setting value.
		 *
		 * @return string
		 */
		protected function map_meta_value_from_setting( string $setting_key, string $setting_value ): string {
			// Regular expressions are explained in includes/admin/classes-filters/class-amrlms-admin-filter-meta.php.
			$regexp_part = '' !== $setting_value
				? '";.:[^;]*:?"?' . $setting_value . '"?;'
				: '";.:[^;]*:?"";';

			return $setting_key . $regexp_part;
		}
	}
}
