/**
 * Amr LMS Block al-question-description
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
import { amrlms_get_custom_label } from "../../../amrlms.js";

const block_key = "amrlms/al-question-description";
const block_title = __( "Question Notes", "amrlms" );
const block_description = sprintf(
	// translators: placeholder: Write a description for the Challenge Exam question.
	_x(
        "Write a description for the %s question.",
        "placeholder: Write a description for the Challenge Exam question",
        "amrlms"
    ),
    amrlms_get_custom_label( "exam" )
);

registerBlockType( block_key, {
    title: block_title,
    description: block_description,
    icon: <MdAssignment />,
    parent: [ "amrlms/al-exam-question" ],
    category: "amrlms-blocks",
    supports: {
        inserter: false,
        html: false
    },
    apiVersion: 3,
    edit: () => {
        const template = [ [ "core/paragraph", {
            placeholder: __(
                "Add a Description or type '/' to choose a block (Optional)",
                "amrlms"
            )
        } ] ];
        return (
            <InnerBlocks
                templateLock={ false }
                template={ template }
            />
        );
    },
    save: () => <InnerBlocks.Content />
} );
