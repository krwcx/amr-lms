<?php
/**
 * AmrLms scalar constants
 *
 * @since 4.5.0.1
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define Amr LMS - Set the settings database version.
 *
 * This define controls logic specific to the Activity database tables schema.
 *
 * @since 2.3.0
 * @internal Will be set by Amr LMS.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_SETTINGS_DB_VERSION', '2.5' );

/**
 * Define Amr LMS - Set the settings database upgrade trigger version.
 *
 * This define controls admin prompts to perform a data upgrades.
 *
 * @since 2.3.1
 * @internal Will be set by AmrLms.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_SETTINGS_TRIGGER_UPGRADE_VERSION', '2.5' );

/**
 * Define Amr LMS - Set the text domain.
 *
 * This define is used when loading the text domain files.
 * Should NOT be used for actual text domain string markers.
 *
 * @since 2.3.2
 * @internal Will be set by Amr LMS.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_LMS_TEXT_DOMAIN', 'amrlms' );

/**
 * Define Amr LMS - Set the minimum supported PHP version.
 *
 * @since 3.3.0.2
 * @internal Will be set by Amr LMS.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_MIN_PHP_VERSION', '7.4' );

/**
 * Define Amr LMS - Set the minimum supported MySQL version.
 *
 * @since 3.3.0.2
 * @internal Will be set by Amr LMS.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_MIN_MYSQL_VERSION', '5.6' );

/**
 * Define Amr LMS - Set the minimum supported MariaDB version.
 *
 * @since 3.4.0
 * @internal Will be set by Amr LMS.
 *
 * @var string $value PHP version x.x.x or x.x.x.x format.
 */
define( 'AMRLMS_MIN_MARIA_VERSION', '10.0' );

if ( ! defined( 'AMRLMS_LMS_LIBRARY_DIR' ) ) {
	/**
	 * Define Amr LMS - Set the plugin includes/lib path.
	 *
	 * Will be set based on the AmrLms define `AMRLMS_LMS_PLUGIN_DIR`.
	 *
	 * @since 2.1.4
	 * @uses AMRLMS_LMS_PLUGIN_DIR
	 *
	 * @var string $value Directory path to plugin includes/lib internal directory.
	 */
	define( 'AMRLMS_LMS_LIBRARY_DIR', trailingslashit( AMRLMS_LMS_PLUGIN_DIR ) . 'includes/lib' );
}

if ( ! defined( 'AMRLMS_LMS_LIBRARY_URL' ) ) {
	/**
	 * Define Amr LMS - Set the plugin includes/lib relative URL.
	 *
	 * Will be set based on the AmrLms define `AMRLMS_LMS_PLUGIN_URL`.
	 *
	 * @since 2.1.4
	 * @uses AMRLMS_LMS_PLUGIN_URL
	 *
	 * @var string $value URL to plugin includes/lib directory.
	 */
	define( 'AMRLMS_LMS_LIBRARY_URL', trailingslashit( AMRLMS_LMS_PLUGIN_URL ) . 'includes/lib' );
}

if ( ! defined( 'AMRLMS_OBJECT_CACHE_ENABLED' ) ) {
	/**
	 * Define Amr LMS - Enabled support for object cache used for temporary storage.
	 *
	 * @since 3.4.1
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will enable object storage support. Default.
	 *    @type bool false Will disable object cache support.
	 * }
	 */
	define( 'AMRLMS_OBJECT_CACHE_ENABLED', true );
}

if ( ! defined( 'AMRLMS_TRANSIENTS_DISABLED' ) ) {
	/**
	 * Define Amr LMS - Enabled support for Transients used for temporary storage.
	 *
	 * @since 2.3.3 Initial value `false`.
	 * @since 3.4.0 Set to `true` as default to disable transients.
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will disable transient storage. Default.
	 *    @type bool false Will enable transient storage.
	 * }
	 */
	define( 'AMRLMS_TRANSIENTS_DISABLED', true );
}

if ( ! defined( 'AMRLMS_REPORT_TRANSIENT_STORAGE' ) ) {
	/**
	 * Define Amr LMS - Controls the Course/Quiz Report transient cache storage used.
	 *
	 * @since 3.4.1
	 * @deprecated 3.5.0 Use {@see 'AMRLMS_TRANSIENT_CACHE_STORAGE'} instead.
	 *
	 * @var string|bool $value {
	 *    Only one of the following values.
	 *    @type bool   false     Default as of 3.5.0.
	 *    @type string 'options' Will use the `wp_options` table.
	 *    @type string 'file'    Will save cache data in file within `wp-content/uploads/amrlms/reports/`.
	 * }
	 */
	define( 'AMRLMS_REPORT_TRANSIENT_STORAGE', false );
}

if ( ! defined( 'AMRLMS_TRANSIENT_CACHE_STORAGE' ) ) {
	$amrlms_default_resource_transient_storage = 'file';
	if ( ( defined( 'AMRLMS_REPORT_TRANSIENT_STORAGE' ) ) && ( is_string( AMRLMS_REPORT_TRANSIENT_STORAGE ) ) ) {
		$amrlms_default_resource_transient_storage = esc_attr( AMRLMS_REPORT_TRANSIENT_STORAGE );
		if ( ! in_array( $amrlms_default_resource_transient_storage, array( 'file', 'options' ), true ) ) {
			$amrlms_default_resource_transient_storage = 'file';
		}
	}

	/**
	 * Define Amr LMS - Controls Resource transient cache storage used.
	 *
	 * This is used for Data Upgrades, Reports, and other processing.
	 *
	 * @since 3.5.0
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string options Will use the wp_options table. Default.
	 *    @type string file    Will save cache data in file within `wp-content/uploads/amrlms/reports/`.
	 * }
	 */
	define( 'AMRLMS_TRANSIENT_CACHE_STORAGE', $amrlms_default_resource_transient_storage );
}

if ( ! defined( 'AMRLMS_DEBUG' ) ) {
	/**
	 * Define Amr LMS - Enable debug message output.
	 *
	 * @since 2.5.9
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will output debug message similar to the WordPress WP_DEBUG define.
	 *    @type bool false Default
	 * }
	 */
	define( 'AMRLMS_DEBUG', false );
}

if ( ! defined( 'AMRLMS_ERROR_REPORTING_ZERO' ) ) {
	/**
	 * Define Amr LMS - Enable legacy error handling logic where the PHP
	 * error_reporting(0) was set.
	 *
	 * @since 3.4.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Enable the function error_reporting(0) to be used. Legacy.
	 *    @type bool false Default.
	 * }
	 */
	define( 'AMRLMS_ERROR_REPORTING_ZERO', false );
}

if ( ! defined( 'AMRLMS_SCRIPT_DEBUG' ) ) {
	if ( ( defined( 'SCRIPT_DEBUG' ) ) && ( SCRIPT_DEBUG === true ) ) {
		$amrlms_define_script_debug_value = true;
	} else {
		$amrlms_define_script_debug_value = false;
	}

	/**
	 * Define Amr LMS - Enable load of non-minified CSS/JS assets.
	 *
	 * If the WordPress SCRIPT_DEBUG or AmrLms AMRLMS_SCRIPT_DEBUG
	 * are set then AMRLMS_SCRIPT_DEBUG will also be set to (bool) true.
	 *
	 * @since 2.2.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  The non-minified versions of CSS/JS assets will be used.
	 *    @type bool false The minified CSS/JS assets will be used. Default.
	 * }
	 */
	define( 'AMRLMS_SCRIPT_DEBUG', $amrlms_define_script_debug_value );
}

if ( ! defined( 'AMRLMS_COURSE_FUNCTIONS_LEGACY' ) ) {
	/**
	 * Define Amr LMS - Enabled legacy Course Progression and Query logic.
	 *
	 * This define will be removed in a future release.
	 *
	 * @since 3.4.0
	 * @deprecated 5.0.0 Not used anymore.
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  The AMR LMS 3.3.x legacy course progression and query logic will be used.
	 *    @type bool false The AMR LMS 3.4.x improved course progression and query logic will be used. Default.
	 * }
	 */
	define( 'AMRLMS_COURSE_FUNCTIONS_LEGACY', false );
}

if ( ! defined( 'AMRLMS_BUILDER_STEPS_UPDATE_POST' ) ) {
	/**
	 * Define Amr LMS - Enables Controls the method used to update the builder step.
	 *
	 * @since 3.2.3
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Use the function `wp_update_post()` function.
	 *    @type bool false Use the default `wpdb::update()` and `clean_post_cache()` functions. Default.
	 * }
	 */
	define( 'AMRLMS_BUILDER_STEPS_UPDATE_POST', false );
}

if ( ! defined( 'AMRLMS_SCRIPT_VERSION_TOKEN' ) ) {
	$amrlms_define_script_version_token_value = constant( 'AMRLMS_VERSION' );

	if ( defined( 'AMRLMS_SCRIPT_DEBUG' ) && ( AMRLMS_SCRIPT_DEBUG === true ) ) {
		$amrlms_define_script_version_token_value .= '-' . time();
	}

	/**
	 * Define Amr LMS - Sets a unique value to be appended to CSS/JS URLS.
	 *
	 * The default value is the plugin version `AMRLMS_VERSION`. If `AMRLMS_SCRIPT_DEBUG`
	 * is set to `true` the value will also append a timestamp ensuring a unique URL for each
	 * request.
	 *
	 * @since 2.5.0
	 *
	 * @uses AMRLMS_SCRIPT_DEBUG
	 * @uses AMRLMS_VERSION
	 *
	 * @var string $value Default is define `AMRLMS_VERSION` value.
	 */
	define( 'AMRLMS_SCRIPT_VERSION_TOKEN', $amrlms_define_script_version_token_value );
}

if ( ! defined( 'AMRLMS_FILTER_PRIORITY_THE_CONTENT' ) ) {
	/**
	 * Define Amr LMS - Sets the priority when AmrLms hooks into the WordPress filter
	 * 'the_content' filter for the main course posts.
	 *
	 * @since 3.1.4
	 *
	 * @var int $value Default is 30.
	 */
	define( 'AMRLMS_FILTER_PRIORITY_THE_CONTENT', 30 );
}

if ( ! defined( 'AMRLMS_REST_API_ENABLED' ) ) {
	/**
	 * Define Amr LMS - Enable support REST API.
	 *
	 * @since 2.5.8
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_REST_API_ENABLED', true );
}

if ( ! defined( 'AMRLMS_BLOCK_WORDPRESS_CPT_ROUTES' ) ) {
	/**
	 * Define Amr LMS - Enable AmrLms additional restrictions for the AMR LMS WordPress CPT routes (wp/v2/<amrlms_post_types>)
	 *
	 * If enabled, the AmrLms REST API controllers will add additional permission checks to the default WordPress REST API controllers.
	 *
	 * If disabled, the default WordPress REST API controllers logic will be used, which has less restrictions by default.
	 *
	 * @since 3.2.0
	 * @deprecated 4.10.3 We always want to have a good level of security. It can always be modified by custom code if needed.
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_BLOCK_WORDPRESS_CPT_ROUTES', true );
}

if ( ! defined( 'AMRLMS_LESSON_VIDEO' ) ) {
	/**
	 * Define Amr LMS - Enable support for Lesson/Topic Video Progression.
	 *
	 * @since 2.4.5
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_LESSON_VIDEO', true );
}

if ( ! defined( 'AMRLMS_COURSE_BUILDER' ) ) {
	/**
	 * Define Amr LMS - Enable support for Course Builder.
	 *
	 * @since 2.5.0
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_COURSE_BUILDER', true );
}

/**
 * Define Amr LMS
 *
 * @ignore
 */
if ( ! defined( 'AMRLMS_COURSE_STEPS_PRELOAD' ) ) {
	define( 'AMRLMS_COURSE_STEPS_PRELOAD', true );
}

if ( ! defined( 'AMRLMS_QUIZ_BUILDER' ) ) {
	/**
	 * Define Amr LMS - Enable support for Quiz Builder.
	 *
	 * @since 2.6.0
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_QUIZ_BUILDER', true );
}

if ( ! defined( 'AMRLMS_BUILDER_DEBUG' ) ) {
	/**
	 * Define Amr LMS - Enable load of non-minified CSS/JS assets for Builders.
	 *
	 * @since 3.0.0
	 *
	 * @var bool $value Default is false.
	 */
	define( 'AMRLMS_BUILDER_DEBUG', false );
}

if ( ! defined( 'AMRLMS_GUTENBERG' ) ) {
	/**
	 * Define Amr LMS - Enable support for Gutenberg Editor.
	 *
	 * @since 2.5.8
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_GUTENBERG', true );
}

if ( ! defined( 'AMRLMS_GUTENBERG_CONTENT_PARSE_LEGACY' ) ) {
	/**
	 * Define Amr LMS - Use legacy content parse for Gutenberg block rendering.
	 *
	 * @since 4.0.0
	 *
	 * @var bool $value Default is false.
	 */
	define( 'AMRLMS_GUTENBERG_CONTENT_PARSE_LEGACY', false );
}

if ( ! defined( 'AMRLMS_TRANSLATIONS' ) ) {
	/**
	 * Define Amr LMS - Enable support for Translations downloads via GlotPress.
	 *
	 * @since 2.5.2
	 *
	 * @var bool $value Default is false. Remote translation updates are disabled.
	 */
	define( 'AMRLMS_TRANSLATIONS', false );
}

if ( ! defined( 'AMRLMS_HTTP_REMOTE_GET_TIMEOUT' ) ) {
	/**
	 * Define Amr LMS - Set timeout (seconds) on HTTP GET requests.
	 *
	 * @since 3.1.0
	 *
	 * @var int $value Default is 15.
	 */
	define( 'AMRLMS_HTTP_REMOTE_GET_TIMEOUT', 15 );
}

if ( ! defined( 'AMRLMS_HTTP_REMOTE_POST_TIMEOUT' ) ) {
	/**
	 * Define Amr LMS - Set timeout (seconds) on HTTP POST requests.
	 *
	 * @since 3.1.0
	 *
	 * @var int $value Default is 15.
	 */
	define( 'AMRLMS_HTTP_REMOTE_POST_TIMEOUT', 15 );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_QUESTION_POINTS' ) ) {
	/**
	 * Define Amr LMS - Set the default quiz question points.
	 *
	 * @since 2.1.6
	 * @since 4.25.1 Changed from int to float.
	 *
	 * @var float $value Default is 1.0.
	 */
	define( 'AMRLMS_LMS_DEFAULT_QUESTION_POINTS', 1. );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_ANSWER_POINTS' ) ) {
	/**
	 * Define Amr LMS - Set the default quiz question answer points.
	 *
	 * @since 2.1.6
	 *
	 * @var int $value Default is 0.
	 */
	define( 'AMRLMS_LMS_DEFAULT_ANSWER_POINTS', 0 );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_LAZY_LOAD_PER_PAGE' ) ) {
	/**
	 * Define Amr LMS - Set the number of items to lazy load per AJAX request.
	 *
	 * @since 2.2.1
	 *
	 * @var int $value Default is 5000.
	 */
	define( 'AMRLMS_LMS_DEFAULT_LAZY_LOAD_PER_PAGE', 5000 );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_DATA_UPGRADE_BATCH_SIZE' ) ) {
	/**
	 * Define Amr LMS - Set the number of items for Data Upgrade batch.
	 *
	 * @since 2.6.0
	 *
	 * @var int $value Default is 1000.
	 */
	define( 'AMRLMS_LMS_DEFAULT_DATA_UPGRADE_BATCH_SIZE', 1000 );
}

if ( ! defined( 'AMRLMS_LMS_COURSE_STEPS_LOAD_BATCH_SIZE' ) ) {
	/**
	 * Define Amr LMS - Set the number of course steps objects load batch size.
	 *
	 * Used when loading course step WP_Post objects. On a very large course attempting
	 * to load too many post objects via a single query can impact server performance.
	 *
	 * @since 3.4.0
	 *
	 * @var int $value Default is 500.
	 */
	define( 'AMRLMS_LMS_COURSE_STEPS_LOAD_BATCH_SIZE', 500 );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE' ) ) {
	/**
	 * Define Amr LMS - Set the default number of items per page.
	 *
	 * @since 2.5.5
	 *
	 * @var int $value Default is 20.
	 */
	define( 'AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE', 20 );
}

if ( ! defined( 'AMRLMS_LMS_DEFAULT_CB_INSERT_CHUNK_SIZE' ) ) {
	/**
	 * Define Amr LMS - Set the number of items to insert/update when saving builder data.
	 *
	 * This value controls the query insert/update logic and does not limit the number of steps.
	 *
	 * @since 2.5.0
	 *
	 * @var int $value Default is 10.
	 */
	define( 'AMRLMS_LMS_DEFAULT_CB_INSERT_CHUNK_SIZE', 10 );
}

if ( ! defined( 'AMRLMS_ADMIN_CAPABILITY_CHECK' ) ) {
	/**
	 * Define Amr LMS - Set the Administrator role capability check.
	 *
	 * The value should match a role capability used to determine if a user is
	 * and Administrator user. Default is 'manage_options'.
	 *
	 * @since 2.3.0
	 *
	 * @var string $value Default is 'manage_options'.
	 */
	define( 'AMRLMS_ADMIN_CAPABILITY_CHECK', 'manage_options' );
}

if ( ! defined( 'AMRLMS_GROUP_LEADER_CAPABILITY_CHECK' ) ) {
	/**
	 * Define Amr LMS - Set the Group Leader role capability check.
	 *
	 * The value should match a role capability used to determine if a user is
	 * a Group Leader user. Default is 'group_leader'.
	 *
	 * @since 2.3.0
	 *
	 * @var string $value Default is 'group_leader'.
	 */
	define( 'AMRLMS_GROUP_LEADER_CAPABILITY_CHECK', 'group_leader' );
}

if ( ! defined( 'AMRLMS_GROUP_LEADER_DASHBOARD_ACCESS' ) ) {

	/**
	 * Define Amr LMS - Control Group Leader access to WP Dashboard with WooCommerce.
	 *
	 * Used by `amrlms_check_group_leader_access`
	 *
	 * @since 2.3.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will allow Group Leader access to WP Dashboard. Default.
	 *    @type bool false Will prevent Group Leader access to WP Dashboard.
	 * }
	 */
	define( 'AMRLMS_GROUP_LEADER_DASHBOARD_ACCESS', true );
}

if ( ! defined( 'AMRLMS_DEFAULT_THEME' ) ) {
	/**
	 * Define Amr LMS - Set the default template used.
	 *
	 * This value is used to set the default theme on new installs.
	 *
	 * @since 3.0.0
	 *
	 * @var string $value Default is 'al30'.
	 */
	define( 'AMRLMS_DEFAULT_THEME', 'al30' );
}

if ( ! defined( 'AMRLMS_LEGACY_THEME' ) ) {
	/**
	 * Define Amr LMS - Set the legacy template slug.
	 *
	 * @since 3.0.0
	 *
	 * @var string $value Default is 'legacy'.
	 */
	define( 'AMRLMS_LEGACY_THEME', 'legacy' );
}

if ( ! defined( 'AMRLMS_DEFAULT_COURSE_PRICE_TYPE' ) ) {
	/**
	 * Define Amr LMS - Set the default course price type.
	 *
	 * @since 3.2.0 Default is 'open'.
	 * @since 4.9.0   Default is 'free'.
	 *
	 * @var string $value {
	 *    Possible values one of the following.
	 *    @type string open      Price Type 'open'.
	 *    @type string free      Price Type 'free'. Default.
	 *    @type string paynow    Price Type 'paynow'.
	 *    @type string subscribe Price Type 'subscribe'.
	 *    @type string closed    Price Type 'closed'.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_COURSE_PRICE_TYPE', 'free' );
}

if ( ! defined( 'AMRLMS_DEFAULT_COURSE_ORDER' ) ) {
	/**
	 * Define Amr LMS - Set the default course steps order. NOT USED
	 *
	 * @since 3.2.0
	 * @ignore
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string ASC  Sort values Ascending. Default.
	 *    @type string DESC Sort values Descending.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_COURSE_ORDER', 'ASC' );
}

if ( ! defined( 'AMRLMS_DEFAULT_COURSE_ORDERBY' ) ) {
	/**
	 * Define Amr LMS - Set the default course steps order by. NOT USED.
	 *
	 * @since 3.2.0
	 * @ignore
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string date       Sort values by Date. Default.
	 *    @type string menu_order Sort values by menu_order.
	 *    @type string title      Sort values by title.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_COURSE_ORDERBY', 'date' );
}

if ( ! defined( 'AMRLMS_COURSE_STEP_READ_CHECK' ) ) {
	/**
	 * Define Amr LMS - Enable logic to check if user can read course step WP_Post.
	 *
	 * @since 3.4.0.2
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_COURSE_STEP_READ_CHECK', true );
}

if ( ! defined( 'AMRLMS_DEFAULT_GROUP_PRICE_TYPE' ) ) {
	/**
	 * Define Amr LMS - Set the default group price type.
	 *
	 * @since 3.2.0
	 *
	 * @var string $value {
	 *    Possible values one of the following.
	 *    @type string closed    Price Type 'closed'. Default.
	 *    @type string free      Price Type 'free'.
	 *    @type string paynow    Price Type 'paynow'.
	 *    @type string subscribe Price Type 'subscribe'.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_GROUP_PRICE_TYPE', 'closed' );
}

if ( ! defined( 'AMRLMS_DEFAULT_GROUP_ORDER' ) ) {
	/**
	 * Define Amr LMS - Set the default groups courses display order.
	 *
	 * @since 3.2.0
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string ASC  Sort values Ascending. Default.
	 *    @type string DESC Sort values Descending.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_GROUP_ORDER', 'ASC' );
}

if ( ! defined( 'AMRLMS_DEFAULT_GROUP_ORDERBY' ) ) {
	/**
	 * Define Amr LMS - Set the default groups courses display order by.
	 *
	 * @since 3.2.0
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string date       Sort values by Date. Default.
	 *    @type string menu_order Sort values by menu_order.
	 *    @type string title      Sort values by title.
	 * }
	 */
	define( 'AMRLMS_DEFAULT_GROUP_ORDERBY', 'date' );
}

if ( ! defined( 'AMRLMS_QUIZ_RESULT_MESSAGE_MAX' ) ) {
	/**
	 * Define Amr LMS - Set the maximum number of items used for the
	 * Quiz Result Message setting field.
	 *
	 * @since 3.0.0
	 *
	 * @var int $value Default is 15.
	 */
	define( 'AMRLMS_QUIZ_RESULT_MESSAGE_MAX', 15 );
}

if ( ! defined( 'AMRLMS_QUIZ_RESUME_COOKIE_SEND_TIMER_MIN' ) ) {
	/**
	 * Define Amr LMS - Set the minimum second for sending quiz resume data to server.
	 *
	 * @since 3.6.1
	 *
	 * @var int $value Default is 5.
	 */
	define( 'AMRLMS_QUIZ_RESUME_COOKIE_SEND_TIMER_MIN', 5 );
}

if ( ! defined( 'AMRLMS_QUIZ_RESUME_COOKIE_SEND_TIMER_DEFAULT' ) ) {
	/**
	 * Define Amr LMS - Set the default second for sending quiz resume data to server.
	 *
	 * @since 3.6.1
	 *
	 * @var int $value Default is 20.
	 */
	define( 'AMRLMS_QUIZ_RESUME_COOKIE_SEND_TIMER_DEFAULT', 20 );
}

if ( ! defined( 'AMRLMS_QUIZ_ANSWER_MESSAGE_HTML_TYPE' ) ) {
	/**
	 * Define Amr LMS - Set the Quiz answer message wrapper
	 * HTML element type.
	 *
	 * @since 3.5.0
	 *
	 * @var string $value Default is 'div'.
	 */
	define( 'AMRLMS_QUIZ_ANSWER_MESSAGE_HTML_TYPE', 'div' );
}


if ( ! defined( 'AMRLMS_QUIZ_EXPORT_LEGACY' ) ) {
	/**
	 * Define Amr LMS - Use the legacy WPProQuiz import/export logic
	 * using unserialize/serialize instead of newer json_decode/json_encode.
	 *
	 * @since 3.2.0
	 *
	 * @var bool $value Default is false.
	 */
	define( 'AMRLMS_QUIZ_EXPORT_LEGACY', false );
}

if ( ! defined( 'AMRLMS_QUIZ_PREREQUISITE_ALT' ) ) {
	/**
	 * Define Amr LMS - Controls the Quiz Prerequisite
	 * handling.
	 *
	 * If `true` the user must pass the prerequisite
	 * quizzes. If `false` the user must have only taken
	 * the prerequisite quizzes but not required to pass
	 * them.
	 *
	 * @since 2.5.7
	 *
	 * @var bool $value Default is false.
	 */
	define( 'AMRLMS_QUIZ_PREREQUISITE_ALT', true );
}


if ( ! defined( 'AMRLMS_ADMIN_POPUP_STYLE' ) ) {
	/**
	 * Define Amr LMS - Set the popup method used for items like the
	 * TinyMCE popup used for shortcodes.
	 *
	 * @since 3.0.7
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string 'jQuery-dialog' Default.
	 *    @type string 'thickbox'      Legacy thickbox popup.
	 * }
	 */
	define( 'AMRLMS_ADMIN_POPUP_STYLE', 'jQuery-dialog' );
}

if ( ! defined( 'AMRLMS_USE_WP_SAFE_REDIRECT' ) ) {
	/**
	 * Define Amr LMS - Controls handling of redirects.
	 *
	 * @since 3.3.0.2
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Use the WP function `wp_safe_redirect`. Default.
	 *    @type bool false Use the WP function `wp_redirect`.
	 * }
	 */
	define( 'AMRLMS_USE_WP_SAFE_REDIRECT', true );
}

if ( ! defined( 'AMRLMS_DISABLE_TEMPLATE_CONTENT_OUTSIDE_LOOP' ) ) {
	/**
	 * Define Amr LMS - Controls filtering of 'the_content' outside of the 'loop'.
	 *
	 * @since 3.2.3
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  If called outside the WP loop, content will not be processed. Default.
	 *    @type bool false Content will be processed.
	 * }
	 */
	define( 'AMRLMS_DISABLE_TEMPLATE_CONTENT_OUTSIDE_LOOP', true );
}

if ( ! defined( 'AMRLMS_TEMPLATE_CONTENT_METHOD' ) ) {
	/**
	 * Define Amr LMS - Controls the method the template content is rendered.
	 * Supported by AL30 theme only (classic variant only).
	 *
	 * @since 4.0.0
	 *
	 * @var string $value {
	 *    Only one of the following values.
	 *    @type string 'template'  Content will be rendered via the template. This is the legacy/default method.
	 *    @type string 'shortcode' Content will be rendered via shortcodes.
	 * }
	 */
	define( 'AMRLMS_TEMPLATE_CONTENT_METHOD', 'shortcode' );
}

if ( ! defined( 'AMRLMS_GROUP_ENROLLED_COURSE_FROM_USER_REGISTRATION' ) ) {
	/**
	 * Define Amr LMS - Control the determination of the user's Group enrollment time.
	 *
	 * @since 3.2.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Use the user's registration for the Group enrollment time, if newer. Default.
	 *    @type bool false
	 * }
	 */
	define( 'AMRLMS_GROUP_ENROLLED_COURSE_FROM_USER_REGISTRATION', true );
}

if ( ! defined( 'AMRLMS_SELECT2_LIB' ) ) {
	/**
	 * Define Amr LMS - Enable use of the Select2 jQuery library.
	 *
	 * The Select2 library is used on post type listings and within admin setting
	 * used by AmrLms.
	 *
	 * @since 3.0.0
	 *
	 * @var bool $value Default is true.
	 */
	define( 'AMRLMS_SELECT2_LIB', true );
}

if ( ! defined( 'AMRLMS_SELECT2_LIB_AJAX_FETCH' ) ) {
	/**
	 * Define Amr LMS - Enable fetch logic as part of the Select2 library.
	 *
	 * Possible value:
	 * true (bool) Will enable callbacks to the server via AJAX to load selector
	 * items. This can improve performance. Default.
	 *
	 * The `AMRLMS_SELECT2_LIB` define must be true.
	 *
	 * @since 3.2.3
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will enable callbacks to the server via AJAX to load selector. Default.
	 *    @type bool false
	 * }
	 */
	define( 'AMRLMS_SELECT2_LIB_AJAX_FETCH', true );
}

if ( ! defined( 'AMRLMS_SETTINGS_METABOXES_LEGACY' ) ) {
	/**
	 * Define Amr LMS - Enable legacy Post Type Settings Metaboxes.
	 *
	 * @since 3.0.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will use metabox containers when showing the settings outside of the post type editor. Default is true. Must be set to true.
	 *    @type bool false Not supported.
	 * }
	 */
	define( 'AMRLMS_SETTINGS_METABOXES_LEGACY', true );
}

if ( ! defined( 'AMRLMS_SETTINGS_METABOXES_LEGACY_QUIZ' ) ) {
	/**
	 * Define Amr LMS - Enable legacy WPProQuiz Post Type Settings Metaboxes.
	 *
	 * @since 3.0.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will show the legacy WPProQuiz linear listing of settings.
	 *    @type bool false Will display Quiz Post settings using newer metabox containers. Default.
	 * }
	 */
	define( 'AMRLMS_SETTINGS_METABOXES_LEGACY_QUIZ', false );
}

if ( ! defined( 'AMRLMS_SETTINGS_HEADER_PANEL' ) ) {
	/**
	 * Define Amr LMS - Enable the new (3.0.0) Header Panel.
	 *
	 * @since 3.0.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will show the AmrLms header panel on related admin pages. Default is true. Must be set to true.
	 *    @type bool false Not supported.
	 * }
	 */
	define( 'AMRLMS_SETTINGS_HEADER_PANEL', true );
}

if ( ! defined( 'AMRLMS_SHOW_MARK_INCOMPLETE' ) ) {
	/**
	 * Define Amr LMS - Enable the Mark Incomplete button on course steps. Beta.
	 *
	 * @since 3.1.4
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will display a button on completed course steps allowing the user. BETA.
	 *    @type bool false Default.
	 * }
	 */
	define( 'AMRLMS_SHOW_MARK_INCOMPLETE', false );
}

if ( ! defined( 'AMRLMS_FILTER_SEARCH' ) ) {
	/**
	 * Define Amr LMS - Enable search filter logic.
	 *
	 * @since 3.2.0
	 *
	 * @var bool $value {
	 *    Only one of the following values.
	 *    @type bool true  Will enable some logic to hook into the WP search processing.
	 *                     The logic can help filter display items to only show lessons, topics, etc.
	 *                     the user has access to. Default.
	 *    @type bool false
	 * }
	 */
	define( 'AMRLMS_FILTER_SEARCH', true );
}

if ( ! defined( 'AMRLMS_LMS_DATABASE_PREFIX_SUB' ) ) {
	/**
	 * Define Amr LMS - Set the default database prefix.
	 *
	 * This prefix is appended to the WP table prefix.
	 *
	 * @since 3.1.0
	 *
	 * @var string $value Default is 'amrlms_'.
	 */
	define( 'AMRLMS_LMS_DATABASE_PREFIX_SUB', 'amrlms_' );
}

if ( ! defined( 'AMRLMS_PROQUIZ_DATABASE_PREFIX_SUB_DEFAULT' ) ) {
	/**
	 * Define Amr LMS - Set the default WPProQuiz database prefix.
	 *
	 * This prefix is appended to the WP table prefix.
	 *
	 * @since 3.1.0
	 *
	 * @var string $value Default is 'wp_'.
	 */
	define( 'AMRLMS_PROQUIZ_DATABASE_PREFIX_SUB_DEFAULT', 'wp_' );
}

