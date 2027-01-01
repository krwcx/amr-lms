<?php
/**
 * AmrLms Admin filter factory.
 *
 * @since 4.2.0
 *
 * @package AmrLms\Filters
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Admin_Filter_Factory' ) ) {
	/**
	 * AmrLms admin filter factory class.
	 *
	 * @since 4.2.0
	 */
	class AmrLms_Admin_Filter_Factory {
		/**
		 * Available filter types.
		 *
		 * @since 4.2.0
		 *
		 * @var array
		 */
		protected static $filter_types = array(
			AmrLms_Admin_Filters::TYPE_POST_ID          => AmrLms_Admin_Filter_Post_ID::class,
			AmrLms_Admin_Filters::TYPE_POST_TITLE       => AmrLms_Admin_Filter_Post_Title::class,
			AmrLms_Admin_Filters::TYPE_POST_STATUS      => AmrLms_Admin_Filter_Post_Status::class,
			AmrLms_Admin_Filters::TYPE_META_SWITCH      => AmrLms_Admin_Filter_Meta_Switch::class,
			AmrLms_Admin_Filters::TYPE_META_SELECT      => AmrLms_Admin_Filter_Meta_Select::class,
			AmrLms_Admin_Filters::TYPE_META_SELECT_AJAX => AmrLms_Admin_Filter_Meta_Select_Ajax::class,
			AmrLms_Admin_Filters::TYPE_SHARED_STEPS     => AmrLms_Admin_Filter_Shared_Steps::class,
		);

		/**
		 * Returns AmrLms_Admin_Filter instance.
		 *
		 * @since 4.2.0
		 *
		 * @param string $type Filter type.
		 * @param mixed  ...$args Filter Parameters.
		 *
		 * @return AmrLms_Admin_Filter
		 */
		public static function create_filter( string $type, ...$args ): AmrLms_Admin_Filter {
			/**
			 * Filters admin filter types.
			 *
			 * @since 4.2.0
			 *
			 * @param array $filter_types Admin filters.
			 */
			$filter_types = apply_filters( 'amrlms_filter_types', self::$filter_types );

			if ( ! isset( $filter_types[ $type ] ) ) {
				// translators: placeholder: field type.
				wp_die( sprintf( esc_html__( 'Amr LMS admin filter with the "%s" type not found.', 'amrlms' ), esc_attr( $type ) ) );
			}

			return new $filter_types[ $type ]( ...$args );
		}
	}
}
