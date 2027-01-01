/**
 * Amr LMS Block al-courseinfo
 *
 * @since 2.5.9
 * @package Amr LMS
 */

/**
 * Amr LMS block functions
 */
import {
	amrlms_get_post_edit_meta,
	amrlms_get_custom_label,
} from '../amrlms.js';

/**
 * Internal block libraries
 */
import { __, _x, sprintf} from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, PanelRow, Disabled } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useMemo } from "@wordpress/element";

const block_key   = 'amrlms/al-courseinfo';
const block_title = sprintf(
	// translators: placeholder: Course.
	_x( 'Amr LMS %s Info [courseinfo]', 'placeholder: Course', 'amrlms' ), amrlms_get_custom_label( 'course' )
);
registerBlockType(
	block_key,
	{
		title: block_title,
		description: sprintf(
			// translators: placeholder: Course.
			_x('This block displays %s related information', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course') ),
		icon: 'analytics',
		category: 'amrlms-blocks',
		supports: {
			customClassName: false,
		},
		apiVersion: 3,
		attributes: {
			show: {
				type: 'string',
			},
			course_id: {
				type: 'string',
				default: '',
			},
			user_id: {
				type: 'string',
				default: '',
			},
			format: {
				type: 'string',
			},
			seconds_format: {
				type: 'string',
			},
			decimals: {
				type: 'string',
			},
			preview_show: {
				type: 'boolean',
				default: 1
			},
			preview_user_id: {
				type: 'string',
				default: '',
			},
			editing_post_meta: {
				type: 'object'
			}
		},
		edit: props => {
			const { attributes: { course_id, show, user_id, format, seconds_format, decimals, preview_show, preview_user_id },
				setAttributes } = props;

			const blockProps = useBlockProps();

			const fieal_show = (
				<SelectControl
					key="show"
					value={show || 'course_title'}
					label={__('Show', 'amrlms')}
					options={[
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Title', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_title',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s URL', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_url',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Points', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Price', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_price',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Price Type', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_price_type',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Enrolled Users Count', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'course_users_count',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('Total User %s Points', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'user_course_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('Total User %s Time', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'user_course_time',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Completed On (date)', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'completed_on',
						},
						{
							label: sprintf(
								// translators: placeholder: Course.
								_x('%s Enrolled On (date)', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')),
							value: 'enrolled_on',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Cumulative %s Score', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'cumulative_score',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Cumulative %s Points', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'cumulative_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Possible Cumulative %s Total Points', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'cumulative_total_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Cumulative %s Percentage', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'cumulative_percentage',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Cumulative %s Time Spent', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'cumulative_timespent',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Aggregate %s Percentage', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'aggregate_percentage',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Aggregate %s Score', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'aggregate_score',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Aggregate %s Points', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'aggregate_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Possible Aggregate %s Total Points', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'aggregate_total_points',
						},
						{
							label: sprintf(
								// translators: placeholder: Quizzes.
								_x('Aggregate %s Time Spent', 'placeholder: Quizzes', 'amrlms'), amrlms_get_custom_label('quizzes')),
							value: 'aggregate_timespent',
						},
					]}
					onChange={show => setAttributes({ show })}
				/>
			);

			const fieal_course_id = (
				<TextControl
					label={sprintf(
						// translators: placeholder: Course.
						_x('%s ID', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course'))}
					help={sprintf(
						// translators: placeholders: Course, Course.
						_x('Enter single %1$s ID. Leave blank if used within a %2$s or certificate.', 'placeholders: Course, Course', 'amrlms'), amrlms_get_custom_label('course'), amrlms_get_custom_label('course'))}
					value={course_id || ''}
					type={'number'}
					onChange={ function( new_course_id ) {
						if ( new_course_id != "" && new_course_id < 0 ) {
							setAttributes({ course_id: "0" });
						} else {
							setAttributes({ course_id: new_course_id });
						}
					}}
				/>
			);

			let fieal_user_id = '';

			if ( ['user_course_points', 'user_course_time', 'completed_on', 'enrolled_on', 'cumulative_score', 'cumulative_points', 'cumulative_total_points', 'cumulative_percentage', 'cumulative_timespent', 'aggregate_percentage', 'aggregate_score', 'aggregate_points', 'aggregate_total_points', 'aggregate_timespent'].includes(show) ) {
				fieal_user_id = (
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
						}}					/>
				);
			}

			let fieal_format = '';
			if ( (show == 'completed_on') || (show == 'enrolled_on') ) {
				fieal_format = (
					<TextControl
						label={__('Format', 'amrlms')}
						help={__('This can be used to change the date format. Default: "F j, Y, g:i a.', 'amrlms')}
						value={format || ''}
						onChange={format => setAttributes({ format })}
					/>
				);
			}

			let fieal_seconds_format = '';
			if (show == 'user_course_time') {
				fieal_seconds_format = (
					<SelectControl
						key="seconds_format"
						value={seconds_format}
						label={__('Seconds Format', 'amrlms')}
						options={[
							{
								label: __('Time - 20min 49sec', 'amrlms'),
								value: 'time',
							},
							{
								label: __('Seconds - 1436', 'amrlms'),
								value: 'seconds',
							},
						]}
						onChange={seconds_format => setAttributes({ seconds_format })}
					/>
				);
			}

			let fieal_decimals = '';
			if ( (show == 'course_points') || (show == 'user_course_points') ) {
				fieal_decimals = (
					<TextControl
						label={__('Decimals', 'amrlms')}
						help={__('Number of decimal places to show. Default is 2.', 'amrlms')}
						value={decimals || ''}
						type={'number'}
						onChange={ function( new_decimals ) {
							if ( new_decimals != "" && new_decimals < 0 ) {
								setAttributes({ decimals: "0" });
							} else {
								setAttributes({ decimals: new_decimals });
							}
						}}					/>
				);
			}

			const panel_preview = (
				<PanelBody title={__("Preview", "amrlms")} initialOpen={false}>
					<ToggleControl
						label={__("Show Preview", "amrlms")}
						checked={!!preview_show}
						onChange={(preview_show) => setAttributes({ preview_show })}
					/>

					<PanelRow className="amrlms-block-error-message">
						{__("Preview settings are not saved.", "amrlms")}
					</PanelRow>

					<TextControl
						label={__("Preview User ID", "amrlms")}
						help={__("Enter a User ID to test preview", "amrlms")}
						value={preview_user_id || ""}
						type={"number"}
						onChange={function (preview_new_user_id) {
							if (preview_new_user_id != "" && preview_new_user_id < 0) {
								setAttributes({ preview_user_id: "0" });
							} else {
								setAttributes({ preview_user_id: preview_new_user_id });
							}
						}}
					/>
				</PanelBody>
			);

			const inspectorControls = (
				<InspectorControls key="controls">
					<PanelBody
						title={ __( 'Settings', 'amrlms' ) }
					>
						{ fieal_course_id }
						{ fieal_user_id }
						{ fieal_show }
						{ fieal_format }
						{fieal_seconds_format}
						{ fieal_decimals }
					</PanelBody>
					{ panel_preview }
				</InspectorControls>
			);

			function get_default_message() {
				return sprintf(
					// translators: placeholder: block_title.
					_x('%s block output shown here', 'placeholder: block_title', 'amrlms'), block_title
				);
			}

			function empty_response_placeholder_function(props) {
				return get_default_message();
			}

			function do_serverside_render(attributes) {
				if (attributes.preview_show == true) {
					// We add the meta so the server knowns what is being edited.
					attributes.editing_post_meta = amrlms_get_post_edit_meta();

					return <ServerSideRender
						block={block_key}
						attributes={attributes}
						key={block_key}
						EmptyResponsePlaceholder={ empty_response_placeholder_function }
					/>
				} else {
					return get_default_message();
				}
			}

		return (
			<div { ...blockProps }>
				{ inspectorControls }
				<Disabled>
					{ useMemo(() => do_serverside_render(props.attributes), [props.attributes]) }
				</Disabled>
			</div>
		);
		},
		save: function (props) {
			delete (props.attributes.example_show);
			delete(props.attributes.editing_post_meta);
		}
	},
);
