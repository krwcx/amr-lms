<?php
/**
 * AmrLms Settings Sections Loader.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-al-settings-section-side-submit.php';
require_once __DIR__ . '/class-al-settings-section-side-quick-links.php';

// Course Options.
require_once __DIR__ . '/class-al-settings-section-courses-management-display.php';
require_once __DIR__ . '/class-al-settings-section-courses-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-courses-cpt.php';

// Lessons Options.
require_once __DIR__ . '/class-al-settings-section-lessons-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-lessons-cpt.php';

// Topics Options.
require_once __DIR__ . '/class-al-settings-section-topics-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-topics-cpt.php';

// Quizzes Options.
require_once __DIR__ . '/class-al-settings-section-quizzes-management-display.php';
require_once __DIR__ . '/class-al-settings-section-quizzes-email-settings.php';
require_once __DIR__ . '/class-al-settings-section-quizzes-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-quizzes-cpt.php';

// Question Options.
require_once __DIR__ . '/class-al-settings-section-questions-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-questions-management-display.php';

// Certificate Options.
require_once __DIR__ . '/class-al-settings-section-certificates-cpt.php';
require_once __DIR__ . '/class-al-settings-section-certificates-styles.php';

// Groups.
require_once __DIR__ . '/class-al-settings-section-groups-group-leader-user.php';
require_once __DIR__ . '/class-al-settings-section-groups-management-display.php';
require_once __DIR__ . '/class-al-settings-section-groups-cpt.php';
require_once __DIR__ . '/class-al-settings-section-groups-taxonomies.php';
require_once __DIR__ . '/class-al-settings-section-groups-membership.php';


// Settings General tab.
require_once __DIR__ . '/class-al-settings-section-courses-themes.php';
require_once __DIR__ . '/class-al-settings-section-general-appearance.php';
require_once __DIR__ . '/class-al-settings-section-general-per-page.php';
require_once __DIR__ . '/class-al-settings-section-general-admin-user.php';
require_once __DIR__ . '/class-al-settings-section-general-user-profile-expiry.php';

// Registration.

// Emails.
require_once __DIR__ . '/class-al-settings-section-emails-list.php';
require_once __DIR__ . '/class-al-settings-section-emails-sender-settings.php';

// Emails sub-sections.
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-new-user-registration.php';
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-course-purchase-success.php';
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-group-purchase-success.php';
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-purchase-invoice.php';
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-order-confirmation.php';
require_once __DIR__ . '/settings-sections-emails/class-al-settings-section-emails-new-order.php';

// Payments tab.

// Payments sub-sections.

// Support tab.
require_once __DIR__ . '/class-al-settings-section-support-amrlms.php';
require_once __DIR__ . '/class-al-settings-section-support-server.php';
require_once __DIR__ . '/class-al-settings-section-support-wordpress.php';
require_once __DIR__ . '/class-al-settings-section-support-templates.php';
require_once __DIR__ . '/class-al-settings-section-support-database-tables.php';
require_once __DIR__ . '/class-al-settings-section-support-wordpress-themes.php';
require_once __DIR__ . '/class-al-settings-section-support-wordpress-plugins.php';
require_once __DIR__ . '/class-al-settings-section-support-copy-system-info.php';
require_once __DIR__ . '/class-al-settings-section-support-data-reset.php';

// Translations tab.
if ( ( defined( 'AMRLMS_TRANSLATIONS' ) ) && ( AMRLMS_TRANSLATIONS === true ) ) {
	require_once __DIR__ . '/class-al-settings-section-translations-refresh.php';
	require_once __DIR__ . '/class-al-settings-section-translations-amrlms.php';
}

// Advanced Page ( 3.6.0).
require_once __DIR__ . '/class-al-settings-section-custom-labels.php';
require_once __DIR__ . '/class-al-settings-section-bulk-edit.php';
require_once __DIR__ . '/class-al-settings-section-data-upgrades.php';
require_once __DIR__ . '/class-al-settings-section-import-export.php';
require_once __DIR__ . '/class-al-settings-section-logs.php';
if ( ( defined( 'AMRLMS_REST_API_ENABLED' ) ) && ( true === AMRLMS_REST_API_ENABLED ) ) {
	require_once __DIR__ . '/class-al-settings-section-general-rest-api.php';
}
require_once __DIR__ . '/class-al-settings-section-ai-integrations.php';

// Experiments.
require_once __DIR__ . '/class-al-settings-section-experiments-list.php';

// Payments ( 5.5.0) - general payment settings, checkout options, geolocation,
// store pages and one section per registered payment gateway.
require_once __DIR__ . '/class-al-settings-section-payments-general.php';
require_once __DIR__ . '/class-al-settings-section-payments-checkout.php';
require_once __DIR__ . '/class-al-settings-section-payments-geolocation.php';
require_once __DIR__ . '/class-al-settings-section-payments-pages.php';
require_once __DIR__ . '/class-al-settings-section-payment-gateway.php';

// Account / Login & Registration ( 5.5.0).
require_once __DIR__ . '/class-al-settings-section-account-login.php';
require_once __DIR__ . '/class-al-settings-section-account-endpoints.php';
require_once __DIR__ . '/class-al-settings-section-account-reviews.php';

// Assignments.
require_once __DIR__ . '/class-al-settings-section-assignments-cpt.php';

// Shows settings section on the WP Settings > Permalinks page.
require_once __DIR__ . '/class-al-settings-section-permalinks.php';
require_once __DIR__ . '/class-al-settings-section-permalinks-taxonomies.php';
