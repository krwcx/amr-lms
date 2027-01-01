<?php
/**
 * This contains all the classes we use
 *
 * @file
 * @package AmrLms\Certificate_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// class map, use for autoload.

$amrlms_certificate_builder_dir = dirname( __DIR__ );

$amrlms_certificate_builder_class_map = array(
	'Certificate_Builder\\Traits\\IO'                     => $amrlms_certificate_builder_dir . '/src/traits/io.php',
	'AmrLms_Certificate_Builder\\Bootstrap'            => $amrlms_certificate_builder_dir . '/src/deprecated/class-bootstrap.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Block' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-block.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Core_Columns' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-core-columns.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Core_Heading' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-core-heading.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Core_Paragraph' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-core-paragraph.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Core_Spacer' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-core-spacer.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\Fallback' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-fallback.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\AmrLms_al_Quizinfo' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-amrlms-al-quizinfo.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\AmrLms_al_Courseinfo' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-amrlms-al-courseinfo.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\AmrLms_al_Groupinfo' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-amrlms-al-groupinfo.php',
	'AmrLms_Certificate_Builder\\Component\\Builder\\Pdf\\Blocks\\AmrLms_al_Usermeta' => $amrlms_certificate_builder_dir . '/src/component/pdf/blocks/class-amrlms-al-usermeta.php',
	'AmrLms_Certificate_Builder\\Component\\PDF'       => $amrlms_certificate_builder_dir . '/src/component/class-pdf.php',
	'AmrLms_Certificate_Builder\\Component\\Pdf\\Builder\\Builder' => $amrlms_certificate_builder_dir . '/src/component/pdf/builder/builder.php',
	'AmrLms_Certificate_Builder\\Component\\Pdf\\Builder\\Html_Builder' => $amrlms_certificate_builder_dir . '/src/component/pdf/builder/class-html-builder.php',
	'AmrLms_Certificate_Builder\\Component\\Pdf\\Builder\\Style_Builder' => $amrlms_certificate_builder_dir . '/src/component/pdf/builder/class-style-builder.php',
	'AmrLms_Certificate_Builder\\Component\\Pdf\\Pdf_Content' => $amrlms_certificate_builder_dir . '/src/component/pdf/class-pdf-content.php',
	'AmrLms_Certificate_Builder\\Controller\\Certificate_Builder' => $amrlms_certificate_builder_dir . '/src/controller/class-certificate-builder.php',
	'AmrLms_Certificate_Builder\\Controller\\Fonts_Manager' => $amrlms_certificate_builder_dir . '/src/controller/class-fonts-manager.php',
	'AmrLms_Certificate_Builder\\Controller\\Switcher' => $amrlms_certificate_builder_dir . '/src/controller/class-switcher.php',
);


spl_autoload_register(
	function ( $class ) use ( $amrlms_certificate_builder_class_map ) {
		if ( isset( $amrlms_certificate_builder_class_map[ $class ] ) ) {
			require_once $amrlms_certificate_builder_class_map[ $class ];
		}
	}
);
