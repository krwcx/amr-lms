<?php
/**
 * AmrLms Data Upgrades for Group Leader Role.
 *
 * @since 2.5.6
 * @package AmrLms\Data_Upgrades
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Admin_Data_Upgrades' ) ) && ( ! class_exists( 'AmrLms_Admin_Data_Upgrades_Group_Leader_Role' ) ) ) {

	/**
	 * Class AmrLms Data Upgrades for Group Leader Role.
	 *
	 * @since 2.5.6
	 * @uses AmrLms_Admin_Data_Upgrades
	 */
	class AmrLms_Admin_Data_Upgrades_Group_Leader_Role extends AmrLms_Admin_Data_Upgrades {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.5.6
		 */
		protected function __construct() {
			$this->data_slug = 'group-leader-role';
			parent::__construct();
			add_action( 'init', array( $this, 'create_group_leader_role' ) );
			parent::register_upgrade_action();
		}

		/**
		 * Create Group Leader Role
		 * Checks to see if settings needs to be updated.
		 *
		 * @since 2.5.6
		 */
		public function create_group_leader_role() {

			if ( is_admin() ) {
				$gl_role_created = $this->get_data_settings( 'gl_role_created' );
				if ( ( defined( 'AMRLMS_ACTIVATED' ) && AMRLMS_ACTIVATED ) || ( ! $gl_role_created ) ) {

					amrlms_add_group_admin_role();

					$this->set_data_settings( 'gl_role_created', time() );
				}
			}
		}

		// End of functions.
	}
}

add_action(
	'amrlms_data_upgrades_init',
	function() {
		AmrLms_Admin_Data_Upgrades_Group_Leader_Role::add_instance();
	}
);
