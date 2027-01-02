<?php
/**
 * AmrLms global includes
 *
 * @since 4.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core utility functions
 */
require_once dirname( __FILE__ ) . '/includes/al-core-functions.php';

/**
 * AmrLms Database utility class.
 */
require_once dirname( __FILE__ ) . '/includes/class-amrlms-db.php';

/**
 * AmrLms Post Types utility class.
 */
require_once dirname( __FILE__ ) . '/includes/class-amrlms-post-types.php';

/**
 * AmrLms Transients utility class.
 */
require_once dirname( __FILE__ ) . '/includes/class-amrlms-transients.php';


/**
 * The module base class; handles settings, options, menus, metaboxes, etc.
 */
require_once dirname( __FILE__ ) . '/includes/class-al-semper-fi-module.php';

/**
 * Misc functions
 */
require_once trailingslashit( __DIR__ ) . 'includes/al-misc-functions.php';

/**
 * amrlms_LMS
 */
require_once dirname( __FILE__ ) . '/includes/class-al-lms.php';

/**
 * Register CPT's and Taxonomies
 */
require_once dirname( __FILE__ ) . '/includes/class-al-cpt.php';

/**
 * Search
 */
if ( ( defined( 'AMRLMS_FILTER_SEARCH' ) ) && ( AMRLMS_FILTER_SEARCH === true ) ) {
	require_once dirname( __FILE__ ) . '/includes/class-al-search.php';
}

/**
 * AmrLms Admin File Download handler
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-file-download-handler.php';
AmrLms_Admin_File_Download_Handler::init();

/**
 * Register CPT's and Taxonomies
 */
require_once dirname( __FILE__ ) . '/includes/class-al-cpt-instance.php';

/**
 * AmrLms Menus and Tabs logic
 */
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/admin/class-amrlms-admin-menus-tabs.php';

/**
 * Widget loader.
 */
require_once dirname( __FILE__ ) . '/includes/widgets/widgets-loader.php';

/**
 * Course Legacy functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-functions-legacy.php';

/**
 * Course functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-functions.php';

/**
 * Course Steps functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-steps-functions.php';

/**
 * Course User functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-user-functions.php';

/**
 * Course Activity functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-activity-functions.php';

/**
 * Course navigation
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-navigation.php';

/**
 * Course progress functions
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-progress.php';

/**
 * Course info and navigation widgets
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-info-widget.php';

/**
 * Course metaboxes.
 */
require_once dirname( __FILE__ ) . '/includes/course/al-course-metaboxes.php';

/**
 * Quiz metaboxes.
 */
require_once dirname( __FILE__ ) . '/includes/quiz/al-quiz-metaboxes.php';

/**
 * Quiz and Question functions
 */
require_once dirname( __FILE__ ) . '/includes/quiz/al-quiz-functions.php';

/**
 * Implements WP Pro Quiz
 */
require_once dirname( __FILE__ ) . '/includes/quiz/al-quiz-pro.php';

/**
 * Quiz essay question functions
 */
require_once dirname( __FILE__ ) . '/includes/quiz/al-quiz-essays.php';

/**
 * Load scripts & styles
 */
require_once dirname( __FILE__ ) . '/includes/al-scripts.php';

/**
 * Customizations to wp editor for AmrLms
 */
require_once dirname( __FILE__ ) . '/includes/al-wp-editor.php';

/**
 * Handles assignment uploads and includes helper functions for assignments
 */
require_once dirname( __FILE__ ) . '/includes/al-assignment-uploads.php';

/**
 * Group functions
 */
require_once dirname( __FILE__ ) . '/includes/al-groups.php';

/**
 * Exam functions
 */
require_once dirname( __FILE__ ) . '/includes/exam/al-exam-functions.php';

/**
 * Coupon functions
 */
require_once dirname( __FILE__ ) . '/includes/coupon/al-coupon-functions.php';
amrlms_coupons_init();

/**
 * Group Membership functions
 */
require_once dirname( __FILE__ ) . '/includes/group/al-groups-membership.php';

/**
 * User functions
 */
require_once dirname( __FILE__ ) . '/includes/al-users.php';

/**
 * Certificate functions
 */
require_once dirname( __FILE__ ) . '/includes/al-certificates.php';

/**
 * WP-admin functions
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-admin.php';

/**
 * Course Builder Helpers.
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-course-builder-helpers.php';

/**
 * Quiz Builder Helpers.
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-quiz-builder-helpers.php';

/**
 * Gutenberg Customization.
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-gutenberg.php';

/**
 * AmrLms Settings Page Base
 */
require_once dirname( __FILE__ ) . '/includes/settings/settings-loader.php';


/**
 * AmrLms Emails Functions
 */
require_once dirname( __FILE__ ) . '/includes/payments/al-emails-functions.php';

/**
 * AmrLms Payments Functions
 */
require_once dirname( __FILE__ ) . '/includes/payments/al-payments-functions.php';

/**
 * AmrLms Purchase Functions
 */
require_once dirname( __FILE__ ) . '/includes/al-purchase-functions.php';

/**
 * AmrLms Transactions Functions
 */
require_once dirname( __FILE__ ) . '/includes/payments/al-transaction-functions.php';

/**
 * AmrLms Native Commerce: cart, payment gateway API, orders, checkout and registration.
 */
require_once dirname( __FILE__ ) . '/includes/payments/class-amrlms-cart.php';
require_once dirname( __FILE__ ) . '/includes/payments/class-amrlms-payment-gateway.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-order-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-order-emails-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-migration-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/admin/class-amrlms-orders-admin.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-checkout-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-geolocation-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-account-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-account-endpoints.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-account-tabs.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-commerce-settings-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/al-auth-functions.php';
require_once dirname( __FILE__ ) . '/includes/payments/gateways/class-amrlms-gateway-manual.php';

/**
 * AmrLms Loggers.
 */
require_once dirname( __FILE__ ) . '/includes/loggers/init.php';

/**
 * AmrLms DTO.
 */
require_once dirname( __FILE__ ) . '/includes/dto/init.php';

/**
 * AmrLms Helpers.
 */
require_once dirname( __FILE__ ) . '/includes/helpers/init.php';

/**
 * AmrLms Shortcodes Base
 */
require_once dirname( __FILE__ ) . '/includes/shortcodes/shortcodes-loader.php';

/**
 * Custom label
 */
require_once dirname( __FILE__ ) . '/includes/class-al-custom-label.php';

/**
 * Binary Selector
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-binary-selector.php';

/**
 * Data/System Upgrades
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-data-upgrades.php';

/**
 * Reports
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-settings-data-reports.php';

/**
 * Reports Functions
 */
require_once dirname( __FILE__ ) . '/includes/al-reports.php';

/**
 * Permalinks
 */
require_once dirname( __FILE__ ) . '/includes/class-al-permalinks.php';

/**
 * GDPR
 */
require_once dirname( __FILE__ ) . '/includes/class-al-gdpr.php';

/**
 * Site Health
 */
require_once dirname( __FILE__ ) . '/includes/site-health/class-site-health.php';
AmrLms_Site_Health::init();

/**
 * Per-user access expiry (Course / Group / Course content).
 */
require_once dirname( __FILE__ ) . '/includes/class-al-user-access-expiry.php';

/**
 * Purchase Invoice Functions
 */
require_once dirname( __FILE__ ) . '/includes/payments/al-purchase-invoice-functions.php';

/**
 * Translations
 */
if ( ( defined( 'AMRLMS_TRANSLATIONS' ) ) && ( AMRLMS_TRANSLATIONS === true ) ) {
	require_once dirname( __FILE__ ) . '/includes/class-al-translations.php';

	if ( ! defined( 'AMRLMS_TRANSLATIONS_URL_BASE' ) ) {
		/**
		 * Define Amr LMS - Set the Translation server URL.
		 *
		 * @since 2.5.2
		 * @internal
		 * @var string $value Default is 'https://translations.amrlms.com'.
		 */
		define( 'AMRLMS_TRANSLATIONS_URL_BASE', 'https://translations.amrlms.com' );
	}
	if ( ! defined( 'AMRLMS_TRANSLATIONS_URL_CACHE' ) ) {
		/**
		 * Define Amr LMS - Set the Translation cache timeout.
		 *
		 * This controls how often the plugin will call out to the translations
		 * server to check for updates.
		 *
		 * @since 2.5.2
		 *
		 * @var string $value Default is number of seconds in a 24 hour period (86.400).
		 */
		define( 'AMRLMS_TRANSLATIONS_URL_CACHE', DAY_IN_SECONDS );
	}
}

/**
 * Registers Shortcodes.
 */
require_once dirname( __FILE__ ) . '/includes/settings/class-al-shortcodes-tinymce.php';

/**
 * Add Support for Themes.
 */
require_once AMRLMS_LMS_PLUGIN_DIR . 'themes/themes-loader.php';

/**
 * Add Support for the AMR LMS LMS Post Factory.
 */
require_once AMRLMS_LMS_PLUGIN_DIR . '/includes/classes/class-loader.php';

/**
 * Support for the AmrLms action scheduler wrapper
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-action-scheduler.php';
AmrLms_Admin_Action_Scheduler::init_al_scheduler();

/**
 * Support for the AmrLms background report export engine.
 *
 * Wired after the action scheduler wrapper (the engine builds one) and after the reports base
 * class (loaded above), so the chunk dispatcher is registered.
 */
require_once __DIR__ . '/includes/admin/class-amrlms-admin-background-export.php';
AmrLms_Admin_Background_Export::init();

/**
 * Add Support for the Admin filters.
 */
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/admin/classes-filters/class-amrlms-admin-filters.php';

/**
 * Add Support for the AMR LMS Bulk edit.
 */
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/admin/classes-bulk-edit-actions/class-amrlms-admin-bulk-edit-actions.php';

/**
 * Registers REST API Hooks.
 */
require_once dirname( __FILE__ ) . '/includes/rest-api/class-al-rest-api.php';

/**
 * Load our Import/Export Utilities
 */
require_once dirname( __FILE__ ) . '/includes/import/import-loader.php';

/**
 * Support for Video Progression
 */
if ( ( defined( 'AMRLMS_LESSON_VIDEO' ) ) && ( AMRLMS_LESSON_VIDEO === true ) ) {
	require_once dirname( __FILE__ ) . '/includes/course/al-course-video.php';
}

/**
 * Support for cloning utilities
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-cloning.php';

/**
 * Import/Export
 */
require_once dirname( __FILE__ ) . '/includes/admin/al-import-export.php';

/**
 * Support for Course and/or Quiz Builder
 */
require_once dirname( __FILE__ ) . '/includes/admin/class-amrlms-admin-builder.php';

/**
 * Support for Gutenberg Editor
 */
if ( ( defined( 'AMRLMS_GUTENBERG' ) ) && ( AMRLMS_GUTENBERG === true ) ) {
	require_once dirname( __FILE__ ) . '/includes/gutenberg/index.php';
}

/**
 * AmrLms Deprecated Functions/Classes
 */
require_once dirname( __FILE__ ) . '/includes/deprecated/deprecated-functions.php';
