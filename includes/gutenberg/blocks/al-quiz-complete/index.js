/**
 * Amr LMS Block al-quiz-complete
 *
 * @since 3.2
 * @package Amr LMS
 */

/**
 * Amr LMS block functions
 */
import {
	amrlms_get_post_edit_meta,
	amrlms_get_custom_label,
	amrlms_get_integer_value
} from '../amrlms.js';

/**
 * Internal block libraries
 */
import { __, _x, sprintf } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';

const block_key   = 'amrlms/al-quiz-complete';
const block_title = sprintf(
	// translators: placeholder: Quiz.
	_x('Amr LMS %s Complete', 'placeholder: Quiz', 'amrlms'), amrlms_get_custom_label('quiz')
);

registerBlockType(
	block_key,
	{
		title: block_title,
		description: sprintf(
			// translators: placeholder: Quiz.
			_x('This block shows the content if the user has completed the %s.', 'placeholder: Quiz', 'amrlms'), amrlms_get_custom_label('quiz')),
		icon: 'star-filled',
		category: 'amrlms-blocks',
		supports: {
			customClassName: false,
		},
		apiVersion: 3,
		attributes: {
			course_id: {
				type: 'string',
				default: '',
			},
			quiz_id: {
				type: 'string',
				default: '',
			},
			user_id: {
				type: 'string',
				default: '',
			},
			autop: {
				type: 'boolean',
				default: true
			},
		},
		edit: props => {
			const { attributes: { course_id, quiz_id, user_id, autop }, setAttributes } = props;

			const blockProps = useBlockProps();

			const inspectorControls = (
				<InspectorControls key="controls">
					<PanelBody
						title={__('Settings', 'amrlms')}
					>
						<TextControl
							label={sprintf(
								// translators: placeholder: Quiz.
								_x('%s ID', 'placeholder: Quiz', 'amrlms'), amrlms_get_custom_label('quiz'))}
							help={sprintf(
								// translators: placeholders: Quiz, Quiz.
								_x('Enter single %1$s ID. Leave blank if used within a %2$s.', 'placeholders: Quiz, Quiz', 'amrlms'), amrlms_get_custom_label('quiz'), amrlms_get_custom_label('quiz'))}
							value={quiz_id || ''}
							type={'number'}
							onChange={ function( new_quiz_id ) {
								if ( new_quiz_id != "" && new_quiz_id < 0 ) {
									setAttributes({ quiz_id: "0" });
								} else {
									setAttributes({ quiz_id: new_quiz_id });
								}
							}}						/>
						<TextControl
							label={sprintf(
								// translators: placeholder: Course.
								_x('%s ID', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course') )}
							help={sprintf(
								// translators: placeholders: Course, Course.
								_x('Enter single %1$s ID. Leave blank if used within a %2$s.', 'placeholders: Course, Course', 'amrlms'), amrlms_get_custom_label('course'), amrlms_get_custom_label('course' ) ) }
							value={course_id || ''}
							type={'number'}
							onChange={ function( new_course_id ) {
								if ( new_course_id != "" && new_course_id < 0 ) {
									setAttributes({ course_id: "0" });
								} else {
									setAttributes({ course_id: new_course_id });
								}
							}}						/>
						<TextControl
							label={__('User ID', 'amrlms')}
							help={__('Enter specific User ID. Leave blank for current User.', 'amrlms')}
							value={user_id || ''}
							type={'number'}
							onChange={ function( new_user_id ) {
								if ( new_user_id != "" && new_user_id < 0 ) {
									setAttributes({ user_id: "0" });
								} else {
									setAttributes({ user_id: new_user_id });
								}
							}}						/>
						<ToggleControl
							label={__('Auto Paragraph', 'amrlms')}
							checked={!!autop}
							onChange={autop => setAttributes({ autop })}
						/>
					</PanelBody>
				</InspectorControls>
			);

			let al_block_error_message = '';
			let preview_quiz_id = amrlms_get_integer_value(quiz_id);
			if (preview_quiz_id === 0) {
				if ( 'amrlms-quiz' === amrlms_get_post_edit_meta('post_type') ) {
					preview_quiz_id = amrlms_get_post_edit_meta('post_id');
					preview_quiz_id = amrlms_get_integer_value(preview_quiz_id);
				}
				if (preview_quiz_id == 0) {
					al_block_error_message = sprintf(
						// translators: placeholders: Quiz, Quiz.
						_x('%1$s ID is required when not used within a %2$s.', 'placeholders: Quiz, Quiz', 'amrlms'), amrlms_get_custom_label('quiz'), amrlms_get_custom_label('quiz'));
				}
			}

			if (al_block_error_message.length) {
				al_block_error_message = (<span className="amrlms-block-error-message">{al_block_error_message}</span>);
			}

			return (
				<div { ...blockProps }>
					{ inspectorControls }
					<span className="amrlms-inner-header">{block_title}</span>
					<div className="amrlms-block-inner">
						{al_block_error_message}
						<InnerBlocks />
					</div>
				</div>
			);
		},
		save: props => {
			return (
				<InnerBlocks.Content />
			);
		}
	},
);
