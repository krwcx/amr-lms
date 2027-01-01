/**
 * Amr LMS Block al-exam Edit
 *
 * @since 4.0.0
 * @package Amr LMS
 */

import { InnerBlocks, ButtonBlockAppender } from "@wordpress/block-editor";
import { useSelect } from "@wordpress/data";
import { useMemo } from "@wordpress/element";

/**
 * Amr LMS block functions
 */
import { ExamContext } from "./exam-context";

const Edit = ( props ) => {
	const {
		attributes: { al_version = "" },
		setAttributes,
		clientId
	} = props;

	const template = [
		[ "amrlms/al-exam-question", {} ],
	];

	const blockOrder = useSelect( ( select ) => {
        return select( "core/block-editor" ).getBlockOrder( clientId );
    }, [] );

	const examContext = useMemo(
		() => ( {
			blockOrder
		} ), [
			clientId,
			blockOrder
		]
	);

    if ( al_version === "" ) {
		setAttributes( { al_version: amrlms_settings.version } );
	}

	return <ExamContext.Provider value={ examContext }>
		<InnerBlocks
			allowedBlocks={ [ "amrlms/al-exam-question" ] }
			template={ template }
			renderAppender={ () =>
				<ButtonBlockAppender
					className="al-exam-block-appender"
					rootClientId={ clientId }
				/>
			}
			templateInsertUpdatesSelection={ true }
		/>
	</ExamContext.Provider>
};

export default Edit;
