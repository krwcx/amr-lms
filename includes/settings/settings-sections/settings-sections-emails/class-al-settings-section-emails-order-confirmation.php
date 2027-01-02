<?php
/**
 * AmrLms Settings Section for the Email Order Confirmation Metabox.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Emails_Order_Confirmation' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Emails Order Confirmation Metabox.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Emails_Order_Confirmation extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id            = 'amrlms_lms_emails';
			$this->setting_option_key          = 'amrlms_settings_emails_order_confirmation';
			$this->setting_fieal_prefix        = 'amrlms_settings_emails_order_confirmation';
			$this->settings_section_key        = 'settings_emails_order_confirmation';
			$this->settings_parent_section_key = 'settings_emails_list';
			$this->settings_section_label      = esc_html__( 'Order Confirmation', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			$new_settings = ! $this->setting_option_initialized && empty( $this->setting_option_values );

			if ( ! isset( $this->setting_option_values['enabled'] ) ) {
				$this->setting_option_values['enabled'] = true === $new_settings ? 'yes' : '';
			}

			if ( ! isset( $this->setting_option_values['recipients'] ) ) {
				$this->setting_option_values['recipients'] = esc_html__( 'Customer', 'amrlms' );
			}

			if ( ! isset( $this->setting_option_values['subject'] ) || '' === $this->setting_option_values['subject'] ) {
				$this->setting_option_values['subject'] = __( 'Your order #{order_id} is confirmed', 'amrlms' );
			}

			if ( ! isset( $this->setting_option_values['message'] ) || '' === $this->setting_option_values['message'] ) {
				$this->setting_option_values['message'] = __( '<p>Hi {customer_first_name},</p><p>Thank you for your purchase. Your order #{order_id} is confirmed.</p>{order_items}<p><strong>Total:</strong> {order_total}</p><p><a href="{order_url}">View your order</a></p><p>{site_title}</p>', 'amrlms' );
			}

			if ( ! isset( $this->setting_option_values['content_type'] ) ) {
				$this->setting_option_values['content_type'] = 'text/html';
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array();

			$this->setting_option_fields['enabled'] = array(
				'name'    => 'enabled',
				'type'    => 'checkbox-switch',
				'label'   => esc_html__( 'Active', 'amrlms' ),
				'value'   => $this->setting_option_values['enabled'],
				'default' => '',
				'options' => array(
					'on' => '',
					''   => '',
				),
			);

			$this->setting_option_fields['recipients'] = array(
				'name'  => 'recipients',
				'label' => esc_html__( 'Recipient(s)', 'amrlms' ),
				'type'  => 'html',
				'value' => $this->setting_option_values['recipients'],
			);

			$this->setting_option_fields['subject'] = array(
				'name'    => 'subject',
				'label'   => esc_html__( 'Subject', 'amrlms' ),
				'type'    => 'text',
				'class'   => '-medium',
				'value'   => $this->setting_option_values['subject'],
				'default' => '',
			);

			$this->setting_option_fields['message'] = array(
				'name'              => 'message',
				'label'             => esc_html__( 'Message', 'amrlms' ),
				'type'              => 'wpeditor',
				'value'             => $this->setting_option_values['message'],
				'default'           => '',
				'editor_args'       => array(
					'textarea_name' => $this->setting_option_key . '[message]',
					'textarea_rows' => 8,
				),
				'label_description' => '<div class="al-metabox-description"><p>' . esc_html__( 'Sent to the customer when the order is marked as paid.', 'amrlms' ) . '</p><p><strong>' . esc_html__( 'Placeholders', 'amrlms' ) . ':</strong> <code>{customer_name}</code>, <code>{customer_first_name}</code>, <code>{customer_email}</code>, <code>{order_id}</code>, <code>{order_total}</code>, <code>{order_items}</code>, <code>{order_url}</code>, <code>{order_date}</code>, <code>{payment_method}</code>, <code>{site_title}</code>, <code>{site_url}</code></p></div>',
			);

			$this->setting_option_fields['content_type'] = array(
				'name'    => 'content_type',
				'type'    => 'select',
				'label'   => esc_html__( 'Content Type', 'amrlms' ),
				'value'   => $this->setting_option_values['content_type'],
				'default' => 'text/html',
				'options' => array(
					'text/html'  => esc_html__( 'HTML/Text', 'amrlms' ),
					'text/plain' => esc_html__( 'Text only', 'amrlms' ),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Filter the section saved values.
		 *
		 * @since 5.5.0
		 *
		 * @param array  $value                An array of setting fields values.
		 * @param array  $oal_value            An array of setting fields old values.
		 * @param string $settings_section_key Settings section key.
		 * @param string $settings_screen_id   Settings screen ID.
		 *
		 * @return array
		 */
		public function filter_section_save_fields( $value, $oal_value, $settings_section_key, $settings_screen_id ) {
			if ( $settings_section_key === $this->settings_section_key ) {
				if ( ! isset( $value['enabled'] ) ) {
					$value['enabled'] = '';
				}

				if ( isset( $_POST['amrlms_settings_emails_list_nonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
					if ( ! is_array( $oal_value ) ) {
						$oal_value = array();
					}

					foreach ( $value as $value_idx => $value_val ) {
						$oal_value[ $value_idx ] = $value_val;
					}

					$value = $oal_value;
				}
			}

			return $value;
		}
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Emails_Order_Confirmation::add_section_instance();
	}
);
