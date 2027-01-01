<?php
/**
 * AmrLms DTO.
 *
 * @since 4.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Basic validation.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/validation/interface-amrlms-dto-property-validator.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/validation/class-amrlms-dto-property-validation-result.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/validation/class-amrlms-dto-validation-exception.php';

// Basic DTO.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-dto.php';

// Validators.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/validation/class-amrlms-dto-property-validator-string-case.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/validation/class-amrlms-dto-property-validator-possible-values.php';

// DTOs.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-pricing-dto.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-coupon-dto.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-transaction-meta-dto.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-transaction-coupon-dto.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/dto/class-amrlms-transaction-gateway-transaction-dto.php';
