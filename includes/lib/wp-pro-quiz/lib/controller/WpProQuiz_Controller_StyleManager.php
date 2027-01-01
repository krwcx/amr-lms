<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.ValidVariableName,WordPress.NamingConventions.ValidFunctionName,WordPress.NamingConventions.ValidHookName,PSR2.Classes.PropertyDeclaration.Underscore
class WpProQuiz_Controller_StyleManager extends WpProQuiz_Controller_Controller {

	public function route() {
		$this->show();
	}

	private function show() {
		global $amrlms_assets_loaded;

		$filepath = amrlms_LMS::get_template( 'amrlms_quiz_front.css', null, null, true );
		if ( ! empty( $filepath ) ) {
			wp_enqueue_style( 'amrlms_quiz_front_css', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
			wp_style_add_data( 'amrlms_quiz_front_css', 'rtl', 'replace' );
			$amrlms_assets_loaded['styles']['amrlms_quiz_front_css'] = __FUNCTION__;
		}

		$view = new WpProQuiz_View_StyleManager();

		$view->show();
	}
}
