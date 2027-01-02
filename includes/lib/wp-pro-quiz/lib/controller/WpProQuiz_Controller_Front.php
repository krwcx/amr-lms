<?php
/**
 * Front Controller for WP Pro Quiz.
 *
 * @since 1.2.5
 *
 * @package AmrLms\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Template\Views;
use AmrLms\Core\Utilities\Cast;

// phpcs:disable WordPress.NamingConventions.ValidVariableName,WordPress.NamingConventions.ValidFunctionName,WordPress.NamingConventions.ValidHookName,PSR2.Classes.PropertyDeclaration.Underscore

/**
 * Front Controller for WP Pro Quiz.
 *
 * @since 1.2.5
 */
class WpProQuiz_Controller_Front {
	/**
	 * @var WpProQuiz_Model_GlobalSettings
	 */
	private $_settings = null;

	public function __construct() {
		$this->loadSettings();

		add_action( 'wp_enqueue_scripts', array( $this, 'loadDefaultScripts' ) );
		add_shortcode( 'LDAdvQuiz', array( $this, 'shortcode' ) );
		add_shortcode( 'LDAdvQuiz_toplist', array( $this, 'shortcodeToplist' ) );
	}

	public function loadDefaultScripts() {
		global $amrlms_assets_loaded;

		wp_enqueue_script( 'jquery' );

		if ( $this->_settings->isJsLoadInHead() ) {
			$this->loadJsScripts( false, true, true );
		}
	}

	/**
	 * Enqueues the quiz front stylesheet. Called when a quiz is actually rendered
	 * so pages without quizzes do not download the quiz styles.
	 *
	 * @since 4.23.0
	 *
	 * @return void
	 */
	private function enqueue_front_style() {
		global $amrlms_assets_loaded;

		if ( wp_style_is( 'amrlms-front-quiz', 'registered' ) ) {
			wp_enqueue_style( 'amrlms-front-quiz' );
		}

		$filepath = amrlms_LMS::get_template( 'amrlms_quiz_front.css', null, null, true );
		if ( ! empty( $filepath ) ) {
			wp_enqueue_style( 'amrlms_quiz_front_css', amrlms_template_url_from_path( $filepath ), array(), AMRLMS_SCRIPT_VERSION_TOKEN );
			wp_style_add_data( 'amrlms_quiz_front_css', 'rtl', 'replace' );
			$amrlms_assets_loaded['styles']['amrlms_quiz_front_css'] = __FUNCTION__;
		}
	}

	/**
	 * Loads the JavaScript scripts.
	 *
	 * @since 1.2.5
	 *
	 * @param bool $footer  Whether to load the scripts in the footer. Default true.
	 * @param bool $quiz    Whether to load the quiz scripts. Default true.
	 * @param bool $toplist Whether to load the toplist scripts. Default false.
	 *
	 * @return void
	 */
	private function loadJsScripts( $footer = true, $quiz = true, $toplist = false ) {
		global $amrlms_assets_loaded;

		if ( $quiz ) {
			wp_enqueue_script(
				'wpProQuiz_front_javascript',
				plugins_url( 'js/wpProQuiz_front' . amrlms_min_asset() . '.js', WPPROQUIZ_FILE ),
				[ 'jquery', 'jquery-ui-sortable', 'amrlms-sortable-script', 'wp-i18n' ],
				AMRLMS_SCRIPT_VERSION_TOKEN,
				$footer
			);
			$amrlms_assets_loaded['scripts']['wpProQuiz_front_javascript'] = __FUNCTION__;

			wp_localize_script(
				'wpProQuiz_front_javascript',
				'WpProQuizGlobal',
				[
					'ajaxurl'            => str_replace( array( 'http:', 'https:' ), array( '', '' ), admin_url( 'admin-ajax.php' ) ),
					'loadData'           => esc_html__( 'Loading', 'amrlms' ),
					// translators: placeholder: question
					'questionNotSolved'  => sprintf( esc_html_x( 'You must answer this %s.', 'placeholder: question', 'amrlms' ), amrlms_get_custom_label_lower( 'question' ) ),
					// translators: placeholder: questions, quiz.
					'questionsNotSolved' => sprintf( esc_html_x( 'You must answer all %1$s before you can complete the %2$s.', 'placeholder: questions, quiz', 'amrlms' ), amrlms_get_custom_label_lower( 'questions' ), amrlms_get_custom_label_lower( 'quiz' ) ),
					'fieldsNotFilled'    => esc_html__( 'All fields have to be filled.', 'amrlms' ),
					'correctAnswer'      => esc_html__( 'Correct', 'amrlms' ),
					'selectedAnswer'     => esc_html__( 'Your answer', 'amrlms' ),
					'incorrectAnswer'    => sprintf(
						// We are using @@AmrLms_Incorrect@@ as a placeholder to handle parsing in the wpProQuiz_front.js because that is where the answer is parsed.
						// translators: placeholder: span open, correct answer placeholder, span close.
						esc_html__( 'Incorrect, %1$sCorrect Answer: %2$s%3$s', 'amrlms' ),
						'<span class="al-quiz__cloze-results--correct-answer">',
						'@@AmrLms_Incorrect@@',
						'</span>'
					),
				]
			);

			wp_enqueue_script(
				'jquery-cookie',
				plugins_url( 'js/jquery.cookie' . amrlms_min_asset() . '.js', WPPROQUIZ_FILE ),
				array( 'jquery', 'jquery-ui-sortable' ),
				'1.4.0',
				$footer
			);
			$amrlms_assets_loaded['scripts']['jquery-cookie'] = __FUNCTION__;
		}

		if ( $toplist ) {
			wp_enqueue_script(
				'wpProQuiz_front_javascript_toplist',
				plugins_url( 'js/wpProQuiz_toplist' . amrlms_min_asset() . '.js', WPPROQUIZ_FILE ),
				array( 'jquery', 'jquery-ui-sortable' ),
				AMRLMS_SCRIPT_VERSION_TOKEN,
				$footer
			);
			$amrlms_assets_loaded['scripts']['wpProQuiz_front_javascript_toplist'] = __FUNCTION__;

			if ( ! wp_script_is( 'wpProQuiz_front_javascript' ) ) {
				wp_localize_script(
					'wpProQuiz_front_javascript_toplist',
					'WpProQuizGlobal',
					array(
						'ajaxurl'            => str_replace( array( 'http:', 'https:' ), array( '', '' ), admin_url( 'admin-ajax.php' ) ),
						'loadData'           => esc_html__( 'Loading', 'amrlms' ),
						// translators: placeholder: question
						'questionNotSolved'  => sprintf( esc_html_x( 'You must answer this %s.', 'placeholder: question', 'amrlms' ), amrlms_get_custom_label_lower( 'question' ) ),
						// translators: placeholder: questions, quiz.
						'questionsNotSolved' => sprintf( esc_html_x( 'You must answer all %1$s before you can complete the %2$s.', 'placeholder: questions, quiz', 'amrlms' ), amrlms_get_custom_label_lower( 'questions' ), amrlms_get_custom_label_lower( 'quiz' ) ),
						'fieldsNotFilled'    => esc_html__( 'All fields have to be filled.', 'amrlms' ),
					)
				);
			}
		}

		if ( ! $this->_settings->isTouchLibraryDeactivate() ) {
			wp_enqueue_script(
				'jquery-ui-touch-punch',
				plugins_url( 'js/jquery.ui.touch-punch.min.js', WPPROQUIZ_FILE ),
				array( 'jquery', 'jquery-ui-sortable' ),
				'0.2.2',
				$footer
			);
			$amrlms_assets_loaded['scripts']['jquery-ui-touch-punch'] = __FUNCTION__;
		}
	}

	public function shortcode( $attr = array(), $content = '' ) {
		global $amrlms_shortcode_used, $amrlms_shortcode_atts;
		$amrlms_shortcode_used = true;

		$this->enqueue_front_style();

		if ( ( isset( $attr[0] ) ) && ( ! empty( $attr[0] ) ) ) {
			if ( ! isset( $attr['quiz_pro_id'] ) ) {
				$attr['quiz_pro_id'] = intval( $attr[0] );
				unset( $attr[0] );
			}
		}

		$attr = shortcode_atts(
			array(
				'quiz_id'     => 0,
				'course_id'   => 0,
				'lesson_id'   => 0,
				'topic_id'    => 0,
				'quiz_pro_id' => 0,
			),
			$attr
		);
		// Just to ensure compliance.
		$attr['quiz_id']     = absint( $attr['quiz_id'] );
		$attr['course_id']   = absint( $attr['course_id'] );
		$attr['lesson_id']   = absint( $attr['lesson_id'] );
		$attr['topic_id']    = absint( $attr['topic_id'] );
		$attr['quiz_pro_id'] = absint( $attr['quiz_pro_id'] );

		if ( ! $this->_settings->isJsLoadInHead() ) {
			$this->loadJsScripts();
		}

		if ( ! empty( $attr['quiz_pro_id'] ) ) {
			ob_start();

			$amrlms_shortcode_atts['LDAdvQuiz'] = $attr;
			$this->handleShortCode( $attr );

			$content = ob_get_contents();

			ob_end_clean();
		}

		if ( $this->_settings->isAddRawShortcode() ) {
			return '[raw]' . $content . '[/raw]';
		}

		return $content;
	}

	public function handleShortCode( $atts = array() ) {
		/** This filter is documented in includes/shortcodes/al_quiz.php */
		$shoual_override = apply_filters( 'amrlms_quiz_shortcode_override_output', false, $atts, $this );

		if ( $shoual_override ) {
			/** This filter is documented in includes/shortcodes/al_quiz.php */
			echo apply_filters( 'amrlms_quiz_shortcode_output', '', $atts, $this );
			return;
		}

		$atts = shortcode_atts(
			array(
				'quiz_id'     => 0,
				'course_id'   => 0,
				'lesson_id'   => 0,
				'topic_id'    => 0,
				'quiz_pro_id' => 0,
			),
			$atts
		);
		// Just to ensure compliance.
		$atts['quiz_id']     = absint( $atts['quiz_id'] );
		$atts['course_id']   = absint( $atts['course_id'] );
		$atts['lesson_id']   = absint( $atts['lesson_id'] );
		$atts['topic_id']    = absint( $atts['topic_id'] );
		$atts['quiz_pro_id'] = absint( $atts['quiz_pro_id'] );

		$view = new WpProQuiz_View_FrontQuiz();
		$view->set_shortcode_atts( $atts );

		$quizMapper     = new WpProQuiz_Model_QuizMapper();
		$questionMapper = new WpProQuiz_Model_QuestionMapper();
		$categoryMapper = new WpProQuiz_Model_CategoryMapper();
		$formMapper     = new WpProQuiz_Model_FormMapper();

		$quiz         = $quizMapper->fetch( $atts['quiz_pro_id'] );
		$quiz_post_id = $quiz->getPostId();
		if ( ( ! empty( $atts['quiz_id'] ) ) && ( intval( $quiz_post_id ) !== intval( $atts['quiz_id'] ) ) ) {
			$quiz->setPostId( intval( $atts['quiz_id'] ) );
		}

		$maxQuestion = false;

		if ( ( $quiz->isShowMaxQuestion() ) && ( $quiz->getShowMaxQuestionValue() > 0 ) ) {
			$value = $quiz->getShowMaxQuestionValue();

			if ( $quiz->isShowMaxQuestionPercent() ) {
				$count = $questionMapper->count( $atts['quiz_pro_id'] );

				$value = ceil( $count * $value / 100 );
			}

			$question    = $questionMapper->fetchAll( $quiz, true, $value );
			$maxQuestion = true;
		} else {
			$question = $questionMapper->fetchAll( $quiz );
		}

		if ( ( empty( $quiz ) ) || ( empty( $question ) ) ) {
			echo '';

			return;
		}

		$view->quiz     = $quiz;
		$view->question = $question;

		$view->category = $categoryMapper->fetchByQuiz( $quiz );

		$view->forms = $formMapper->fetch( $atts['quiz_pro_id'] );

		if ( $maxQuestion ) {
			$view->showMaxQuestion();
		} else {
			$view->show();
		}
	}

	public function shortcodeToplist( $attr ) {
		global $amrlms_shortcode_used;
		$amrlms_shortcode_used = true;

		$this->enqueue_front_style();

		$id      = $attr[0];
		$content = '';

		if ( ! $this->_settings->isJsLoadInHead() ) {
			$this->loadJsScripts( true, false, true );
		}

		if ( is_numeric( $id ) ) {
			ob_start();

			$this->handleShortCodeToplist( $id, isset( $attr['q'] ) );

			$content = ob_get_contents();

			ob_end_clean();
		}

		if ( $this->_settings->isAddRawShortcode() && ! isset( $attr['q'] ) ) {
			return '[raw]' . $content . '[/raw]';
		}

		return $content;
	}

	private function handleShortCodeToplist( $quizId, $inQuiz = false ) {
		$quizMapper = new WpProQuiz_Model_QuizMapper();
		$view       = new WpProQuiz_View_FrontToplist();

		$quiz = $quizMapper->fetch( $quizId );

		if ( $quiz->getId() <= 0 || ! $quiz->isToplistActivated() ) {
			echo '';
			return;
		}

		$view->quiz   = $quiz;
		$view->points = $quizMapper->sumQuestionPoints( $quizId );
		$view->inQuiz = $inQuiz;
		$view->show();
	}

	private function loadSettings() {
		$mapper = new WpProQuiz_Model_GlobalSettingsMapper();

		$this->_settings = $mapper->fetchAll();
	}

	/**
	 * It's a copy of the ajaxQuizLoadData method with the security fix.
	 * Unfortunately, we could not do anything better at the moment.
	 *
	 * @since 4.12.0
	 *
	 * @param array $data Data.
	 * @param mixed $func Function.
	 *
	 * @return false|string
	 */
	public static function ajaxQuizLoadDataWithoutCorrectAnswers( $data, $func ) {
		$quiz_data = json_decode( Cast::to_string( self::ajaxQuizLoadData( $data, $func ) ), true );

		if (
			is_array( $quiz_data )
			&& ! empty( $quiz_data )
			&& ! empty( $quiz_data['json'] )
			&& is_array( $quiz_data['json'] )
		) {
			foreach ( $quiz_data['json'] as &$question ) {
				if ( isset( $question['correct'] ) ) {
					unset( $question['correct'] );
				}
			}
		}

		return wp_json_encode( $quiz_data );
	}

	/**
	 * Handles the AJAX request that loads a quiz's questions, used when the quiz displays a subset
	 * of its questions. Restores the in-progress attempt's questions (recovering answered ones and
	 * replacing any that no longer resolve) and returns the encoded quiz data for the front-end.
	 *
	 * @since 1.2.5
	 *
	 * @param array<string, mixed> $data The AJAX request data (quiz pro ID, quiz post ID, nonce).
	 * @param mixed                $func The requested function name.
	 *
	 * @return string|false|null JSON-encoded quiz data, false on encoding failure, or null when the quiz or its questions are unavailable.
	 */
	public static function ajaxQuizLoadData( $data, $func ) {
		if ( is_user_logged_in() ) {
			$user_id = get_current_user_id();
		} else {
			$user_id = 0;
		}

		if ( isset( $data['quizId'] ) ) {
			$id = Cast::to_int( $data['quizId'] );
		} else {
			$id = 0;
		}

		if ( isset( $data['quiz'] ) ) {
			$quiz_post_id = Cast::to_int( $data['quiz'] );
		} else {
			$quiz_post_id = 0;
		}

		if (
			! isset( $data['quiz_nonce'] )
			|| ! wp_verify_nonce( Cast::to_string( $data['quiz_nonce'] ), 'amrlms-quiz-nonce-' . $quiz_post_id . '-' . $id . '-' . $user_id )
		) {
			die();
		}

		if ( isset( $_POST['course_id'] ) ) {
			$amrlms_course_id = absint( $_POST['course_id'] );
		} else {
			$amrlms_course_id = (int) amrlms_get_course_id();
		}

		$view = new WpProQuiz_View_FrontQuiz();

		$quizMapper     = new WpProQuiz_Model_QuizMapper();
		$questionMapper = new WpProQuiz_Model_QuestionMapper();
		$categoryMapper = new WpProQuiz_Model_CategoryMapper();
		$formMapper     = new WpProQuiz_Model_FormMapper();

		$quiz = $quizMapper->fetch( $id );
		$quiz->setPostId( absint( $quiz_post_id ) );

		if ( $quiz->isShowMaxQuestion() && $quiz->getShowMaxQuestionValue() > 0 ) {
			$amrlms_quiz_resume_enabled = false;
			$amrlms_quiz_resume_data    = array();

			if ( ! empty( $quiz_post_id ) && $user_id ) {
				$amrlms_quiz_resume_enabled = amrlms_get_setting( $quiz_post_id, 'quiz_resume' );
				if ( true === $amrlms_quiz_resume_enabled ) {
					$amrlms_quiz_resume_activity = AMRLMS_User_Quiz_Resume::get_user_quiz_resume_activity( $user_id, $quiz_post_id, $amrlms_course_id );
					if ( ( is_a( $amrlms_quiz_resume_activity, 'AMRLMS_Model_Activity' ) ) && ( property_exists( $amrlms_quiz_resume_activity, 'activity_id' ) ) && ( ! empty( $amrlms_quiz_resume_activity->activity_id ) ) ) {
						$amrlms_quiz_resume_id = $amrlms_quiz_resume_activity->activity_id;
						if ( ( property_exists( $amrlms_quiz_resume_activity, 'activity_meta' ) ) && ( ! empty( $amrlms_quiz_resume_activity->activity_meta ) ) ) {
							$amrlms_quiz_resume_data = $amrlms_quiz_resume_activity->activity_meta;
						}
					}
				}
			}

			$value = $quiz->getShowMaxQuestionValue();

			if ( $quiz->isShowMaxQuestionPercent() ) {
				$count = $questionMapper->count( $id );

				$value = ceil( $count * $value / 100 );
			}

			/*
			 * The order to resume from: the saved subset order if the front-end persisted it,
			 * otherwise the questions that already have an answer (the numeric keys of the resume
			 * data) so an in-progress attempt is never lost when the order was not saved.
			 */
			$amrlms_resume_order = array();
			if (
				$amrlms_quiz_resume_enabled
				&& ! empty( $amrlms_quiz_resume_data['randomOrder'] )
			) {
				$amrlms_resume_order = array_map( array( Cast::class, 'to_int' ), array_values( $amrlms_quiz_resume_data['randomOrder'] ) );
			} elseif ( $amrlms_quiz_resume_enabled ) {
				foreach ( array_keys( (array) $amrlms_quiz_resume_data ) as $amrlms_resume_key ) {
					if ( is_numeric( $amrlms_resume_key ) ) {
						$amrlms_resume_order[] = Cast::to_int( $amrlms_resume_key );
					}
				}
			}

			if ( ! empty( $amrlms_resume_order ) ) {
				/*
				 * Resuming an in-progress attempt: restore the saved/answered questions, replace any
				 * that no longer resolve (deleted/updated) with other valid questions so the quiz
				 * keeps its configured number of questions, and persist the healed order so later
				 * resumes load the same set.
				 */
				$amrlms_pool = $questionMapper->fetchAll( $quiz );

				$question = WpProQuiz_Helper_QuestionOrder::get_resume_question_set( $amrlms_pool, $amrlms_resume_order, Cast::to_int( $value ) );

				$amrlms_healed_order = array();
				foreach ( $question as $amrlms_healed_question ) {
					$amrlms_healed_order[] = $amrlms_healed_question->getId();
				}

				if (
					! empty( $amrlms_healed_order )
					&& $amrlms_healed_order !== $amrlms_resume_order
				) {
					AMRLMS_User_Quiz_Resume::update_user_quiz_resume_metadata(
						$user_id,
						$quiz_post_id,
						$amrlms_course_id,
						0,
						array(
							'randomQuestions' => true,
							'randomOrder'     => $amrlms_healed_order,
						)
					);
				}
			} else {
				$question = $questionMapper->fetchAll( $quiz, true, $value );
			}
		} else {
			$question = $questionMapper->fetchAll( $quiz );
		}

		if ( empty( $quiz ) || empty( $question ) ) {
			return null;
		}

		$view->quiz     = $quiz;
		$view->question = $question;
		$view->category = $categoryMapper->fetchByQuiz( $quiz );
		$view->forms    = $formMapper->fetch( $quiz->getId() );

		return wp_json_encode( $view->getQuizData() );
	}
}
