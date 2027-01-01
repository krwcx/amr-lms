/**
 * Amr LMS Block al-exam-question Edit
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { __, _x, sprintf } from "@wordpress/i18n";
import { InnerBlocks, PlainText, InspectorControls } from "@wordpress/block-editor";
import { PanelBody, PanelRow, SelectControl } from "@wordpress/components";
import { useSelect } from "@wordpress/data";
import { Fragment, useContext, useState } from "@wordpress/element";
import { AiFillWarning } from "react-icons/ai";

/**
 * Amr LMS block functions
 */
import { amrlms_get_custom_label } from "../../amrlms.js";
import { ExamContext } from "../exam-context";

const question_types = [
    { label: __( "Single", "amrlms" ), value: "single" },
    { label: __( "Multiple", "amrlms" ), value: "multiple" },
]

const empty_title = __( "The Question is empty.", "amrlms" );

const Edit = ( props ) => {
    const {
        attributes: {
            question_title = "",
            question_type = ""
        },
        setAttributes,
        clientId
    } = props;
    const [ allowValidations, setAllowValidations ] = useState( false );
    const [ hasBeenSelected, setHasBeenSelected ] = useState( false );

    /*
     * Note: this is kind of a hack since
     * hasSelectedInnerBlock is not working properly.
     * It is not detecting when description-block is selected
     * even with deep as true|false
     */
    const { innerBlocksClientIds, selectedBlockClientId } = useSelect( ( select ) => {
        return {
            innerBlocksClientIds: select( "core/block-editor" ).getClientIdsOfDescendants( [ clientId ] ),
            selectedBlockClientId: select('core/block-editor').getSelectedBlockClientId()
        }
    } );
    const hasSelectedInnerBlock = innerBlocksClientIds.includes( selectedBlockClientId ) || selectedBlockClientId === clientId;

    const { blockOrder } = useContext( ExamContext );
    const isLastQuestionBlock = blockOrder.lastIndexOf( clientId ) === blockOrder.length - 1;

    const template = [
        [ "amrlms/al-question-description", {} ],
        [ "amrlms/al-question-answers-block", {} ],
        [ "amrlms/al-correct-answer-message-block", {} ],
        [ "amrlms/al-incorrect-answer-message-block", {} ],
    ];

    if ( hasBeenSelected === false ) {
        if ( hasSelectedInnerBlock === true ) {
            setHasBeenSelected( true );
        }
    }

    if ( hasBeenSelected === true && allowValidations === false ) {
        if ( hasSelectedInnerBlock === false ) {
            setAllowValidations( true );
        }
    }

    if ( question_type === "" ) {
        setAttributes( { question_type: "single" } );
    }

    const classAllowValidations = allowValidations ? 'amrlms-exam-question-allow-validations' : '';

    return (
        <Fragment>
            <InspectorControls>
                <PanelBody
					title={
						sprintf(
							// translators: placeholder: Question type.
							_x( "%s type", "placeholder: Question type", "amrlms" ),
							amrlms_get_custom_label( "question" )
						)
					}
					initialOpen={ true }
				>
                    <PanelRow>
                        <SelectControl
                            value={ question_type }
                            options={ question_types }
                            onChange={ question_type => setAttributes( { question_type } ) }
                        />
                    </PanelRow>
                </PanelBody>
            </InspectorControls>
            <PlainText
                className="amrlms-exam-question"
                value={ question_title }
                placeholder={ __( "Question", "amrlms" ) }
                onChange={ question_title => setAttributes( { question_title } ) }
            />
            { 0 === question_title.length &&
                <div className={`${classAllowValidations} amrlms-exam-question-empty-title`}>
                    <AiFillWarning fill="red"/>
                    <span>{ empty_title }</span>
                </div>
            }
            <div className={`${classAllowValidations} amrlms-exam-question-flexbox`}>
                <InnerBlocks
                    template={ template }
				    templateLock={ "all" }
                />
            </div>
			{ ! isLastQuestionBlock && <hr /> }
        </Fragment>
    )
}

export default Edit;
