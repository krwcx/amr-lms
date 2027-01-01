<?php
/**
 * Class to extend Exception to AMRLMS_Exception.
 *
 * @package AmrLms\Exception
 * @since 3.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; }

// phpcs:ignore Generic.Files.OneObjectStructurePerFile.MultipleFound, Squiz.Commenting.ClassComment.Missing
class AMRLMS_Exception extends Exception {}

// phpcs:ignore Generic.Files.OneObjectStructurePerFile.MultipleFound, Squiz.Commenting.ClassComment.Missing
class AMRLMS_Exception_NotFound extends AMRLMS_Exception {}
