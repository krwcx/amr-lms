/**
 * Amr LMS Block al-student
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
	amrlms_get_integer_value
} from '../amrlms.js';

/**
 * Internal block libraries
 */
import { __, _x, sprintf } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from "@wordpress/components";

const block_key   = 'amrlms/al-student';
const block_title = __('Amr LMS Student', 'amrlms');

registerBlockType(block_key, {
	title: block_title,
	description: sprintf(
		// translators: placeholder: Course.
		_x(
			"This block shows the content if the user is enrolled in the %s.",
			"placeholders: Course",
			"amrlms"
		),
		amrlms_get_custom_label("course")
	),
	icon: "welcome-learn-more",
	category: "amrlms-blocks",
	supports: {
		customClassName: false,
	},
	apiVersion: 3,
	attributes: {
		display_type: {
			type: "string",
			default: "",
		},
		course_id: {
			type: "string",
			default: "",
		},
		group_id: {
			type: "string",
			default: "",
		},
		user_id: {
			type: "string",
			default: "",
		},
		autop: {
			type: "boolean",
			default: true,
		},
	},
	edit: (props) => {
		const {
			attributes: { display_type, course_id, group_id, user_id, autop },
			setAttributes,
		} = props;

		const blockProps = useBlockProps();

		var display_type_control;
		var post_id_controls;

		display_type_control = (
			<SelectControl
				key="display_type"
				label={__("Display Type", "amrlms")}
				value={display_type}
				options={[
					{
						label: __("Select a Display Type", "amrlms"),
						value: "",
					},
					{
						label: amrlms_get_custom_label("course"),
						value: "amrlms-courses",
					},
					{
						label: amrlms_get_custom_label("group"),
						value: "groups",
					},
				]}
				help={sprintf(
					// translators: placeholders: Course, Group.
					_x(
						"Leave blank to show the default %1$s or %2$s content table.",
						"placeholders: Course, Group",
						"amrlms"
					),
					amrlms_get_custom_label("course"),
					amrlms_get_custom_label("group")
				)}
				onChange={(display_type) => setAttributes({ display_type })}
			/>
		);

		if ("amrlms-courses" === display_type) {
			setAttributes({ group_id: "" });
			post_id_controls = (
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
					type={'number'}
					onChange={ function( new_course_id ) {
						if ( new_course_id != "" && new_course_id < 0 ) {
							setAttributes({ course_id: "0" });
						} else {
							setAttributes({ course_id: new_course_id });
						}
					}}				/>
			);
		} else if ("groups" === display_type) {
			setAttributes({ course_id: "" });
			post_id_controls = (
				<TextControl
					label={sprintf(
						// translators: placeholder: Group.
						_x("%s ID", "placeholder: Group", "amrlms"),
						amrlms_get_custom_label("group")
					)}
					help={sprintf(
						// translators: placeholders: Group, Group.
						_x(
							"Enter single %1$s ID. Leave blank if used within a %2$s.",
							"placeholders: Group, Group",
							"amrlms"
						),
						amrlms_get_custom_label("group"),
						amrlms_get_custom_label("group")
					)}
					value={group_id || ""}
					type={'number'}
					onChange={ function( new_group_id ) {
						if ( new_group_id != "" && new_group_id < 0 ) {
							setAttributes({ group_id: "0" });
						} else {
							setAttributes({ group_id: new_group_id });
						}
					}}				/>
			);
		}

		const inspectorControls = (
			<InspectorControls key="controls">
				<PanelBody title={__("Settings", "amrlms")}>
					{display_type_control}
					{post_id_controls}
					<TextControl
						label={__("User ID", "amrlms")}
						help={__(
							"Enter specific User ID. Leave blank for current User.",
							"amrlms"
						)}
						value={user_id || ""}
						type={'number'}
						onChange={ function( new_user_id ) {
							if ( new_user_id != "" && new_user_id < 0 ) {
								setAttributes({ user_id: "0" });
							} else {
								setAttributes({ user_id: new_user_id });
							}
						}}					/>
					<ToggleControl
						label={__("Auto Paragraph", "amrlms")}
						checked={!!autop}
						onChange={(autop) => setAttributes({ autop })}
					/>
				</PanelBody>
			</InspectorControls>
		);

		let preview_display_type = display_type;
		if (preview_display_type === "") {
			let editing_post_meta = amrlms_get_post_edit_meta();
			if ("undefined" !== typeof editing_post_meta.post_type) {
				if (editing_post_meta.post_type === "amrlms-courses") {
					preview_display_type = "amrlms-courses";
				} else if (editing_post_meta.post_type === "groups") {
					preview_display_type = "groups";
				}
			}
		}

		let al_block_error_message = "";
		if ("amrlms-courses" === preview_display_type) {
			let preview_course_id = amrlms_get_integer_value(course_id);

			if (preview_course_id === 0) {
				preview_course_id = amrlms_get_post_edit_meta("course_id");
				preview_course_id = amrlms_get_integer_value(preview_course_id);

				if (preview_course_id == 0) {
					al_block_error_message = sprintf(
						// translators: placeholders: Course, Course.
						_x(
							"%1$s ID is required when not used within a %2$s.",
							"placeholders: Course, Course",
							"amrlms"
						),
						amrlms_get_custom_label("course"),
						amrlms_get_custom_label("course")
					);
				}
			}
		} else if ("groups" === preview_display_type) {
			let preview_group_id = amrlms_get_integer_value(group_id);

			if (preview_group_id === 0) {
				preview_group_id = amrlms_get_post_edit_meta("post_id");
				preview_group_id = amrlms_get_integer_value(preview_group_id);

				if (preview_group_id == 0) {
					al_block_error_message = sprintf(
						// translators: placeholders: Group, Group.
						_x(
							"%1$s ID is required when not used within a %2$s.",
							"placeholders: Group, Group",
							"amrlms"
						),
						amrlms_get_custom_label("group"),
						amrlms_get_custom_label("group")
					);
				}
			}
		}

		if (al_block_error_message.length) {
			al_block_error_message = (
				<span className="amrlms-block-error-message">
					{al_block_error_message}
				</span>
			);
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

	save: (props) => {
		return <InnerBlocks.Content />;
	},
});
