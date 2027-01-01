/**
 * Amr LMS Block al-question-answers-block
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { __, _x, sprintf } from "@wordpress/i18n";
import { registerBlockType } from "@wordpress/blocks";
import { InnerBlocks } from "@wordpress/block-editor";
import { MdQuiz } from "react-icons/md";

/**
 * Amr LMS block functions
 */
import { amrlms_get_custom_label } from "../../../amrlms.js";
import Edit from "./edit";

const block_key = "amrlms/al-question-answers-block";
const block_title = sprintf(
	// translators: placeholder: Challenge Exam Question Answers.
	_x( "%s Question Answers", "placeholder: Challenge Exam Question Answers", "amrlms" ), amrlms_get_custom_label( "exam" )
);
const block_description = sprintf(
	// translators: placeholder: Challenge Exam Question Answers.
	_x( "%s Question Answers", "placeholder: Challenge Exam Question Answers", "amrlms" ), amrlms_get_custom_label( "exam" )
);

registerBlockType( block_key, {
    title: block_title,
    description: block_description,
    icon: <MdQuiz />,
    category: "amrlms-blocks",
    parent: [ "amrlms/al-exam-question" ],
    usesContext: [ "amrlms/question_type" ],
    attributes: {
        question_type: {
            type: "string",
            default: ""
        },
        answers: {
            type: "array",
            default: []
        }
    },
    supports: {
        inserter: false,
        html: false
    },
    apiVersion: 3,
    edit: Edit,
    save: () => <InnerBlocks.Content/>
} );
