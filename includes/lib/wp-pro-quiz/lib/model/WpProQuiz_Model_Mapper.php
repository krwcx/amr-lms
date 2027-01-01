<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.ValidVariableName,WordPress.NamingConventions.ValidFunctionName,WordPress.NamingConventions.ValidHookName,PSR2.Classes.PropertyDeclaration.Underscore
class WpProQuiz_Model_Mapper {
	/**
	 * WordPress Datenbank Object
	 * @var wpdb
	 */
	protected $_wpdb;

	/**
	 * @var string
	 */
	protected $_prefix;

	/**
	 * @var string
	 */
	protected $_tableQuestion;
	protected $_tableMaster;
	protected $_tableLock;
	protected $_tableStatistic;
	protected $_tableToplist;
	protected $_tablePrerequisite;
	protected $_tableCategory;
	protected $_tableStatisticRef;
	protected $_tableForm;
	protected $_tableTemplate;

	// Our reference between the ProQuiz and the Quiz (post_type)
	protected $_quiz_post_id;

	public function __construct() {
		global $wpdb;

		$this->_wpdb = $wpdb;
		//$this->_prefix = $wpdb->prefix . 'wp_pro_quiz_';
		$this->_prefix = AMRLMS_DB::get_table_prefix( 'wpproquiz' );

		$this->_tableQuestion     = AMRLMS_DB::get_table_name( 'quiz_question' );
		$this->_tableMaster       = AMRLMS_DB::get_table_name( 'quiz_master' );
		$this->_tableLock         = AMRLMS_DB::get_table_name( 'quiz_lock' );
		$this->_tableStatistic    = AMRLMS_DB::get_table_name( 'quiz_statistic' );
		$this->_tableToplist      = AMRLMS_DB::get_table_name( 'quiz_toplist' );
		$this->_tablePrerequisite = AMRLMS_DB::get_table_name( 'quiz_prerequisite' );
		$this->_tableCategory     = AMRLMS_DB::get_table_name( 'quiz_category' );
		$this->_tableStatisticRef = AMRLMS_DB::get_table_name( 'quiz_statistic_ref' );
		$this->_tableForm         = AMRLMS_DB::get_table_name( 'quiz_form' );
		$this->_tableTemplate     = AMRLMS_DB::get_table_name( 'quiz_template' );
	}

	public function getInsertId() {
		return $this->_wpdb->insert_id;
	}
}
