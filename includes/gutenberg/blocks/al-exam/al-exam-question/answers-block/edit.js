/**
 * Amr LMS Block al-question-answers-block Edit
 *
 * @since 4.0.0
 * @package Amr LMS
 */

/**
 * Amr LMS block functions
 */
import AnswerTypeBlock from "./question-types";

const Edit = ( props ) => {
    const {
        attributes: {
            answers
        },
        setAttributes,
        context,
        clientId
    } = props;

    const questionType = "amrlms/question_type" in context  && context[ "amrlms/question_type" ] ?
        context[ "amrlms/question_type" ] :
        "single";

    const RenderBlock = AnswerTypeBlock[ questionType ];
    setAttributes( { question_type: questionType } );

    return <RenderBlock
                clientId={ clientId }
                type={ questionType }
                attributes={ [ ...answers ] }
                setAttributes={ ( newAnswers ) =>
                    setAttributes( { answers: [ ...newAnswers ] } )
                }
            />
}

export default Edit;
