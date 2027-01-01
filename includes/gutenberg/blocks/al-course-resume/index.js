/**
 * Amr LMS Block al-certificate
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

const block_key   = 'amrlms/al-course-resume';
const block_title = sprintf(
	// translators: placeholder: Course.
	_x('%s Resume', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course')
)

registerBlockType(
	block_key,
	{
		title: block_title,
		description: sprintf(
			// translators: placeholder: Course.
			_x('Return to %s link/button.', 'placeholder: Course', 'amrlms'), amrlms_get_custom_label('course' ) ),
		icon: 'welcome-learn-more',
		category: 'amrlms-blocks',
		supports: {
			customClassName: false,
		},
		apiVersion: 3,
		example: {
			attributes: {
				example_show: 1,
			},
		},
		attributes: {
			course_id: {
				type: 'string',
				default: '',
			},
			user_id: {
				type: 'string',
				default: '',
			},
			label: {
				type: 'string',
				default: '',
			},
			html_class: {
				type: 'string',
				default: '',
			},
			button: {
				type: 'string',
				default: '',
			},
			preview_show: {
				type: 'boolean',
				default: 1
			},
			preview_user_id: {
				type: 'string',
				default: '',
			},
			example_show: {
				type: 'boolean',
				default: 0
			},
			editing_post_meta: {
				type: 'object'
			}
		},
		edit: props => {
			const { attributes: { course_id, user_id, label, html_class, button, preview_show, preview_user_id, example_show }, setAttributes } = props;

			const blockProps = useBlockProps();

			const inspectorControls = (
				<InspectorControls key="controls">
					<PanelBody title={__("Settings", "amrlms")}>
						<TextControl
							label={sprintf(
								// translators: placeholder: Course.
								_x("%s ID", "placeholder: Course", "amrlms"),
								amrlms_get_custom_label("course")
							)}
							help={sprintf(
								// translators: placeholders: Course, Course.
								_x(
									"Enter single %1$s ID. Leave blank if used within a %2$s.",
									"placeholders: Course, Course",
									"amrlms"
								),
								amrlms_get_custom_label("course"),
								amrlms_get_custom_label("course")
							)}
							value={course_id || ""}
							type={"number"}
							onChange={function (new_course_id) {
								if (new_course_id != "" && new_course_id < 0) {
									setAttributes({ course_id: "0" });
								} else {
									setAttributes({ course_id: new_course_id });
								}
							}}
						/>
						<TextControl
							label={__("User ID", "amrlms")}
							help={__(
								"Enter specific User ID. Leave blank for current User.",
								"amrlms"
							)}
							value={user_id || ""}
							type={"number"}
							onChange={function (new_user_id) {
								if (new_user_id != "" && new_user_id < 0) {
									setAttributes({ user_id: "0" });
								} else {
									setAttributes({ user_id: new_user_id });
								}
							}}
						/>
						<SelectControl
							key="button"
							label={__("Show as button", "amrlms")}
							value={button}
							options={[
								{
									label: __("Yes", "amrlms"),
									value: "true",
								},
								{
									label: __("No", "amrlms"),
									value: "false",
								},
							]}
							onChange={(button) => setAttributes({ button })}
						/>
						<TextControl
							label={__("Label", "amrlms")}
							help={__("Label for link shown to user", "amrlms")}
							value={label || ""}
							onChange={(label) => setAttributes({ label })}
						/>
						<TextControl
							key="html_class"
							label={__("Class", "amrlms")}
							help={__("HTML class for link element", "amrlms")}
							value={html_class || ""}
							onChange={(html_class) => setAttributes({ html_class })}
						/>
					</PanelBody>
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
			delete (props.attributes.editing_post_meta);
		}
	},
);
