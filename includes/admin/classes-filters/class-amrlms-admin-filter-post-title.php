<?php
/**
 * AmrLms Admin Filter Post Title.
 *
 * @since 4.2.0
 *
 * @package AmrLms\Filters
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Admin_Filter_Post' ) &&
	! class_exists( 'AmrLms_Admin_Filter_Post_Title' )
) {
	/**
	 * Filters by post title.
	 *
	 * @since 4.2.0
	 */
	class AmrLms_Admin_Filter_Post_Title extends AmrLms_Admin_Filter_Post {
		/**
		 * Construct.
		 *
		 * @since 4.2.0
		 *
		 * @param string $post_label The post type label.
		 */
		public function __construct( string $post_label ) {
			parent::__construct( 'post_title', $post_label . ' ' . __( 'Title', 'amrlms' ) );
		}

		/**
		 * Echoes the input HTML.
		 *
		 * @since 4.2.0
		 *
		 * @return void
		 */
		public function display(): void {
			?>
			<input
				type="text"
				name="<?php echo esc_attr( $this->get_parameter_name() ); ?>"
				class="<?php echo esc_attr( $this->get_input_class() ); ?>"
				placeholder="<?php esc_attr_e( 'contains this', 'amrlms' ); ?>"
				autocomplete="off"
			/>
			<?php
		}
	}
}
