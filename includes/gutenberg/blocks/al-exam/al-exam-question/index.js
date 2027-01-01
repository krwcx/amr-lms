/**
 * Amr LMS Block al-exam-question
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { __, _x, sprintf} from "@wordpress/i18n";
import { registerBlockType } from "@wordpress/blocks";
import { InnerBlocks } from "@wordpress/block-editor";
import { MdAssignment } from "react-icons/md";

/**
 * Amr LMS block functions
 */
import { amrlms_get_custom_label } from "../../amrlms.js";
import Edit from "./edit";

registerBlockType( 'amrlms/al-exam-question', {
	title: sprintf(
        // translators: placeholder: Challenge Exam Question.
        _x(
			"%s Question",
			"placeholder: Challenge Exam Question",
			"amrlms"
		),
		amrlms_get_custom_label( "exam" )
    ),
	description: sprintf(
        // translators: placeholder: Create a question for your Challenge Exam.
        _x(
			"Create a question for your %s",
			"placeholder: Create a question for your Challenge Exam",
			"amrlms"
		),
		amrlms_get_custom_label( "exam" )
    ),
	icon: <MdAssignment />,
	category: "amrlms-blocks",
	parent: [ "amrlms/al-exam" ],
	supports: {
		html: false,
	},
	apiVersion: 3,
	providesContext: {
		"amrlms/question_type": "question_type",
	},
	attributes: {
		question_title: {
			type: "string",
		},
		question_type: {
			type: "string",
		}
	},
	edit: Edit,
	save: () => <InnerBlocks.Content />,
});
