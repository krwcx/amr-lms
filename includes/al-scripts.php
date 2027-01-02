<?php
/**
 * Scripts & Styles
 *
 * @since 2.1.0
 *
 * @package AmrLms\Scripts
 */

use AmrLms\Core\Template\Template;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues styles for front-end.
 *
 * Fires on `wp_enqueue_scripts` hook.
 *
 * @global array $amrlms_assets_loaded An array of loaded styles and scripts.
 *
 * @since 2.1.0
 */
function amrlms_load_resources() {
	global $amrlms_assets_loaded;

	if ( ! amrlms_should_load_front_assets() ) {
		return;
	}

	wp_enqueue_style(
		'amrlms_style',
		AMRLMS_LMS_PLUGIN_URL . 'assets/css/style' . amrlms_min_asset() . '.css',
		array(),
		AMRLMS_SCRIPT_VERSION_TOKEN
	);
	wp_style_add_data( 'amrlms_style', 'rtl', 'replace' );
	$amrlms_assets_loaded['styles']['amrlms_style'] = __FUNCTION__;

	/**
	 * General AmrLms frontend styles under the new plugin structure.
	 *
	 * It contains styles for the frontend facing AmrLms pages and components.
	 *
	 * @since 4.13.0
	 */
	wp_enqueue_style(
		'amrlms',
		AMRLMS_LMS_PLUGIN_URL . 'src/assets/dist/css/styles.css',
		[ 'dashicons' ],
		AMRLMS_SCRIPT_VERSION_TOKEN
	);
	wp_style_add_data( 'amrlms', 'rtl', 'replace' );
	$amrlms_assets_loaded['styles']['amrlms'] = __FUNCTION__;

	wp_enqueue_style(
		'amrlms_front_css',
		AMRLMS_LMS_PLUGIN_URL . 'assets/css/front' . amrlms_min_asset() . '.css',
		array(),
		AMRLMS_SCRIPT_VERSION_TOKEN
	);
	wp_style_add_data( 'amrlms_front_css', 'rtl', 'replace' );
	$amrlms_assets_loaded['styles']['amrlms_front_css'] = __FUNCTION__;

	if ( ! is_admin() ) {
		wp_enqueue_style(
			'jquery-dropdown-css',
			AMRLMS_LMS_PLUGIN_URL . 'assets/css/jquery.dropdown.min.css',
			array(),
			AMRLMS_SCRIPT_VERSION_TOKEN
		);
		wp_style_add_data( 'jquery-dropdown-css', 'rtl', 'replace' );
		$amrlms_assets_loaded['styles']['jquery-dropdown-css'] = __FUNCTION__;
	}

	$filepath = amrlms_LMS::get_template( 'amrlms_pager.css', null, null, true );
	if ( ! empty( $filepath ) ) {
		wp_enqueue_style( 'amrlms_pager_css', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
		wp_style_add_data( 'amrlms_pager_css', 'rtl', 'replace' );
		$amrlms_assets_loaded['styles']['amrlms_pager_css'] = __FUNCTION__;
	}

	$filepath = amrlms_LMS::get_template( 'amrlms_pager.js', null, null, true );
	if ( ! empty( $filepath ) ) {
		wp_enqueue_script( 'amrlms_pager_js', amrlms_template_url_from_path( $filepath ), array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
		$amrlms_assets_loaded['scripts']['amrlms_pager_js'] = __FUNCTION__;
	}

	$filepath = amrlms_LMS::get_template( 'amrlms_template_style.css', null, null, true );
	if ( ! empty( $filepath ) ) {
		wp_enqueue_style( 'amrlms_template_style_css', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
		wp_style_add_data( 'amrlms_template_style_css', 'rtl', 'replace' );
		$amrlms_assets_loaded['styles']['amrlms_template_style_css'] = __FUNCTION__;
	}

	/**
	 * Store page styles: only needed on the pages selected as Amr LMS store pages
	 * (checkout, account, login, registration and orders).
	 *
	 * The stylesheet is direction-agnostic (logical properties), so no RTL
	 * replacement file is needed.
	 */
	if ( function_exists( 'amrlms_is_commerce_page' ) && amrlms_is_commerce_page() ) {
		wp_enqueue_style(
			'amrlms-commerce',
			AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-commerce' . amrlms_min_asset() . '.css',
			array( 'amrlms' ),
			AMRLMS_SCRIPT_VERSION_TOKEN
		);
		$amrlms_assets_loaded['styles']['amrlms-commerce'] = __FUNCTION__;

		/*
		 * Not tracked in `$amrlms_assets_loaded` on purpose: `amrlms_unload_resources()`
		 * dequeues every tracked script on pages that do not contain a legacy LMS
		 * shortcode, which would strip this one on the store pages.
		 */
		wp_enqueue_script(
			'amrlms-login-register',
			AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-login-register.js',
			array(),
			AMRLMS_SCRIPT_VERSION_TOKEN,
			true
		);
	}

	$filepath = AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-payments' . amrlms_min_asset() . '.js';
	if ( ! empty( $filepath ) ) {
		wp_register_script(
			'amrlms-payments',
			$filepath,
			[ 'jquery', 'wp-i18n' ],
			AMRLMS_SCRIPT_VERSION_TOKEN,
			true
		);
		$amrlms_assets_loaded['scripts']['amrlms-payments'] = __FUNCTION__;
		wp_localize_script(
			'amrlms-payments',
			'amrlms_payments',
			array(
				'ajaxurl'                               => admin_url( 'admin-ajax.php' ),
				/**
				 * Filters the payment form redirect alert countdown.
				 *
				 * @since 4.21.3
				 *
				 * @param int $countdown The countdown value. Default is 5 seconds.
				 *
				 * @return int The countdown value in seconds.
				 */
				'payment_form_redirect_alert_countdown' => apply_filters(
					'amrlms_payment_form_redirect_alert_countdown',
					5
				),
				'payment_form_submitted_alert'          => Template::get_template(
					'modules/alert.php',
					[
						'type'    => 'success',
						'icon'    => 'alert',
						'message' => sprintf(
							// Translators: %s: countdown value, %s: countdown unit label.
							esc_html__( 'Form submitted successfully! Redirecting to payment in %1$s %2$s...', 'amrlms' ),
							'<span aria-live="polite" id="al-payments-redirect-alert-countdown-value" role="timer"></span>',
							'<span id="al-payments-redirect-alert-countdown-unit-label"></span>'
						),
						'role'    => 'alert',
					],
				),
				'messages'                              => array(
					'successful_transaction' => is_user_logged_in()
						? sprintf(
							// Translators: %s: order label.
							esc_html__( 'Your %s was successful.', 'amrlms' ),
							amrlms_get_custom_label_lower( 'order' )
						)
						: sprintf(
							// Translators: %s: order label.
							esc_html__( 'Your %s was successful. Please log in to access your content.', 'amrlms' ),
							amrlms_get_custom_label_lower( 'order' )
						),
				),
			)
		);
	}

	$filepath = AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-password-strength-meter.js';
	if ( ! empty( $filepath ) ) {
		wp_register_script( 'amrlms-password-strength-meter', $filepath, array( 'jquery', 'password-strength-meter' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
		$amrlms_assets_loaded['scripts']['amrlms-password-strength-meter'] = __FUNCTION__;
	}

	/**
	 * This filter is documented in includes/al-misc-functions.php.
	 *
	 * Only lessons, topics and quizzes can contain lesson videos, so the stylesheet
	 * is not needed on course/group pages and other LMS post types.
	 */
	$video_post_types = array_filter(
		array(
			amrlms_get_post_type_slug( 'lesson' ),
			amrlms_get_post_type_slug( 'topic' ),
			amrlms_get_post_type_slug( 'quiz' ),
		)
	);

	if (
		( ! empty( $video_post_types ) && is_singular( $video_post_types ) )
		&& ( true === apply_filters( 'amrlms_responsive_video', true, get_post_type(), get_the_ID() ) )
	) {
		$filepath = amrlms_LMS::get_template( 'amrlms_lesson_video.css', null, null, true );
		if ( ! empty( $filepath ) ) {
			wp_enqueue_style( 'amrlms_lesson_video', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
			$amrlms_assets_loaded['styles']['amrlms_lesson_video'] = __FUNCTION__;
		}
	}

	if ( ! isset( $amrlms_assets_loaded['scripts']['amrlms_template_script_js'] ) ) {
		// First check if the theme has the file amrlms/amrlms_template_script.js or amrlms_template_script.js file.
		$filepath = amrlms_LMS::get_template( 'amrlms_template_script.js', null, null, true );
		if ( ! empty( $filepath ) ) {
			wp_enqueue_script( 'amrlms_template_script_js', amrlms_template_url_from_path( $filepath ), array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
			$amrlms_assets_loaded['scripts']['amrlms_template_script_js'] = __FUNCTION__;

			$data            = array();
			$data['ajaxurl'] = admin_url( 'admin-ajax.php' );
			$data            = array( 'json' => wp_json_encode( $data ) );
			wp_localize_script( 'amrlms_template_script_js', 'amrlms_data', $data );
		}
	}

	// This will be dequeued via the get_footer hook if the button was not used.
	if ( ! is_admin() ) {
		wp_enqueue_script( 'jquery-dropdown-js', AMRLMS_LMS_PLUGIN_URL . 'assets/js/jquery.dropdown.min.js', array( 'jquery' ), AMRLMS_SCRIPT_VERSION_TOKEN, true );
		$amrlms_assets_loaded['scripts']['jquery-dropdown-js'] = __FUNCTION__;
	}
}

/**
 * Filters AmrLms resources load priority.
 *
 * @param string $priority Resources load priority.
 */
add_action( 'wp_enqueue_scripts', 'amrlms_load_resources', apply_filters( 'amrlms_load_resources_priority', '10' ) );

/**
 * Dequeues scripts.
 *
 * @global array $amrlms_assets_loaded
 * @global array $amrlms_shortcode_used
 * @global array $amrlms_post_types
 */
function amrlms_should_load_front_assets() {
	$post_types = function_exists( 'amrlms_get_post_types' ) ? (array) amrlms_get_post_types() : array();
	$load       = false;

	if (
		( ! empty( $post_types ) && ( is_singular( $post_types ) || is_post_type_archive( $post_types ) ) )
		|| is_customize_preview()
	) {
		$load = true;
	}

	if ( ! $load && ! empty( $post_types ) ) {
		$taxonomies = get_object_taxonomies( $post_types );

		if ( ! empty( $taxonomies ) && is_tax( $taxonomies ) ) {
			$load = true;
		}
	}

	// Pages selected as Amr LMS store pages in the settings (checkout, account, login, ...).
	if ( ! $load && is_page() && function_exists( 'amrlms_is_commerce_page' ) && amrlms_is_commerce_page() ) {
		$load = true;
	}

	if ( ! $load ) {
		$post = get_post();

		if ( $post instanceof WP_Post ) {
			// Content that embeds LMS shortcodes or blocks.
			foreach ( amrlms_get_front_asset_shortcodes() as $shortcode ) {
				if ( has_shortcode( $post->post_content, $shortcode ) ) {
					$load = true;
					break;
				}
			}

			if ( ! $load && false !== strpos( $post->post_content, '<!-- wp:amrlms/' ) ) {
				$load = true;
			}

			// Elementor documents that contain LMS widgets or LMS shortcode widgets.
			if ( ! $load ) {
				$elementor_data = get_post_meta( $post->ID, '_elementor_data', true );

				if (
					is_string( $elementor_data )
					&& preg_match( '/"widgetType":"(al-[a-z0-9_-]+|amrlms[a-z0-9_-]*|shortcode)"/i', $elementor_data )
					&& preg_match( '/(al_course|al_lesson|al_topic|al_quiz|al_group|al_profile|al_infobar|al_materials|al_navigation|al_propanel|al_reports|al_notifications|courseinfo|groupinfo|quizinfo|\[amrlms_|\[al_|\[ld_)/i', $elementor_data )
				) {
					$load = true;
				}
			}
		}
	}

	/**
	 * Filters whether the Amr LMS front-end styles and scripts are loaded on the current request.
	 *
	 * @since 4.23.0
	 *
	 * @param bool $load Whether to load the LMS assets.
	 */
	return (bool) apply_filters( 'amrlms_load_front_assets', $load );
}

/**
 * Returns the shortcodes that require the Amr LMS front-end assets.
 *
 * @since 4.23.0
 *
 * @return string[]
 */
function amrlms_get_front_asset_shortcodes() {
	$shortcodes = array(
		'al_certificate',
		'al_course_certificate',
		'al_course_expire_status',
		'al_course_info',
		'al_course_list',
		'al_course_resume',
		'al_group',
		'al_group_list',
		'al_infobar',
		'al_lesson_list',
		'al_materials',
		'al_navigation',
		'al_notifications',
		'al_profile',
		'al_propanel',
		'al_quiz',
		'al_quiz_complete',
		'al_quiz_list',
		'al_reports',
		'al_topic_list',
		'al_user_course_points',
		'amrlms_course_grid',
		'amrlms_course_progress',
		'amrlms_group_user_list',
		'amrlms_user_status',
		'course_complete',
		'course_content',
		'course_inprogress',
		'course_notstarted',
		'courseinfo',
		'groupinfo',
		'quizinfo',
		'student',
		'user_groups',
		'usermeta',
		'visitor',
		'al_login',
		'amrlms_login',
		'al_registration',
		'amrlms_registration',
		'al-login-register',
		'al_login_register',
		'al_checkout',
		'al-checkout',
		'al_account',
		'al-account',
		'al_purchase_history',
		'al-purchase-history',
		'LDAdvQuiz',
		'LDAdvQuiz_toplist',
	);

	/**
	 * Filters the shortcodes that require the Amr LMS front-end assets.
	 *
	 * @since 4.23.0
	 *
	 * @param string[] $shortcodes Shortcode tags.
	 */
	return (array) apply_filters( 'amrlms_front_asset_shortcodes', $shortcodes );
}

function amrlms_unload_resources() {
	global $amrlms_shortcode_used;
	global $amrlms_assets_loaded;

	// If we are showing a known AMR LMS post type then leave it all.
	global $amrlms_post_types;
	if ( ( is_singular( $amrlms_post_types ) ) || ( false !== $amrlms_shortcode_used ) ) {
		return;
	}

	if ( ( isset( $amrlms_assets_loaded['scripts'] ) ) && ( ! empty( $amrlms_assets_loaded['scripts'] ) ) ) {
		foreach ( $amrlms_assets_loaded['scripts'] as $script_tag => $function_loaded ) {
			// We *should* check these scripts to ensure we dequeue only ones set to load in the footer. Oh well.
			wp_dequeue_script( $script_tag );
		}
	}
}
add_action( 'wp_print_footer_scripts', 'amrlms_unload_resources', 1 );
