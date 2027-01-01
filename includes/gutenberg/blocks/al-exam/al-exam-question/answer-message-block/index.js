/**
 * Amr LMS Block al-incorrect-answer-message-block al-incorrect-answer-message-block
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { __ } from "@wordpress/i18n";
import { registerBlockType } from "@wordpress/blocks";
import { InnerBlocks } from "@wordpress/block-editor";
import { Fragment } from "@wordpress/element";
import { MdQuiz } from "react-icons/md";

const settings = {
    icon: <MdQuiz />,
    parent: [ "amrlms/al-exam-question" ],
    category: "amrlms-blocks",
    supports: {
        inserter: false,
        html: false
    },
    apiVersion: 3,
    save: () => <InnerBlocks.Content />
};

const allowedBlocks = [
    'core/image',
    'core/paragraph',
];

export const IncorrectAnswerMessage = registerBlockType(
    "amrlms/al-incorrect-answer-message-block", {
        ...settings,
        title: __( "Incorrect answer message", "amrlms" ),
        description: __( "Incorrect answer message", "amrlms" ),
        edit: () => {
            const template = [ [ "core/paragraph", {
                placeholder: __( "Add a message for incorrect answer (Optional)", "amrlms" )
            } ] ];
            return (
				<Fragment>
					<div>{ __( "Incorrect Answer Message", "amrlms" ) }</div>
					<InnerBlocks
						allowedBlocks={ allowedBlocks }
						template={ template }
						templateLock={ false }
					/>
				</Fragment>
			)
        }
    }
);

export const CorrectAnswerMessage = registerBlockType(
    "amrlms/al-correct-answer-message-block", {
        ...settings,
        title: __( "Correct answer message", "amrlms" ),
        description: __( "Correct answer message", "amrlms" ),
        edit: () => {
            const template = [ [ "core/paragraph", {
                placeholder: __( "Add a message for correct answer (Optional)", "amrlms" )
            } ] ];
            return  (
				<Fragment>
					<div>{ __( "Correct Answer Message", "amrlms" ) }</div>
					<InnerBlocks
						allowedBlocks={ allowedBlocks }
						template={ template }
						templateLock={ false }
					/>
				</Fragment>
			)
        }
    }
);
