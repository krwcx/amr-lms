/**
 * Amr LMS Block al-exam
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { __, _x, sprintf } from "@wordpress/i18n";
import { registerBlockType } from "@wordpress/blocks";
import { InnerBlocks } from "@wordpress/block-editor";

/**
 * Amr LMS block functions
 */
import { amrlms_get_custom_label } from "../amrlms.js";
import Edit from "./edit";

registerBlockType( 'amrlms/al-exam', {
	title: sprintf(
		// translators: placeholder: Challenge Exam.
		_x( "Amr LMS %s", "placeholder: Challenge Exam", "amrlms" ),
		amrlms_get_custom_label( "exam" )
	),
	description: sprintf(
		// translators: placeholder: Create a Challenge Exam.
		_x( "Create a %s", "placeholder: Create a Challenge Exam", "amrlms" ),
		amrlms_get_custom_label( "exam" )
	),
	icon: "editor-help",
	category: "amrlms-blocks",
	supports: {
		html: false,
	},
	apiVersion: 3,
	attributes: {
		al_version: {
			type: "string",
		},
	},
	edit: Edit,
	save: () => <InnerBlocks.Content />,
} );
