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
	amrlms_get_block_legacy_support_panel,
} from "../amrlms.js";

/**
 * Internal block libraries
 */
import { __, _x, sprintf} from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
	PanelRow,
	Disabled,
} from "@wordpress/components";
import ServerSideRender from '@wordpress/server-side-render';
import { useMemo } from "@wordpress/element";

const block_key   = 'amrlms/al-certificate';
const block_title = __('Amr LMS Certificate', 'amrlms');

registerBlockType(block_key, {
	title: block_title,
	description: __(
		"This shortcode shows a Certificate download link.",
		"amrlms"
	),
	icon: "welcome-learn-more",
	category: "amrlms-blocks",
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
		quiz_id: {
			type: "string",
			default: "",
		},
		user_id: {
			type: "string",
			default: "",
		},
		display_as: {
			type: "string",
			default: "",
		},
		label: {
			type: "string",
			default: "",
		},
		class_html: {
			type: "string",
			default: "",
		},
		context: {
			type: "string",
			default: "",
		},
		callback: {
			type: "string",
			default: "",
		},
		preview_show: {
			type: "boolean",
			default: 1,
		},
		preview_user_id: {
			type: "string",
			default: "",
		},
		example_show: {
			type: "boolean",
			default: 0,
		},
		editing_post_meta: {
			type: "object",
		},
	},
	edit: (props) => {
		const {
			attributes: {
				display_type,
				course_id,
				group_id,
				quiz_id,
				user_id,
				display_as,
				label,
				class_html,
				context,
				callback,
				preview_show,
				preview_user_id,
				example_show,
			},
			title,
			setAttributes,
		} = props;

		const blockProps = useBlockProps();

		var display_type_control;
		var post_id_controls;
		var button_controls;

		// If the block is used on a Course or Group we set the 'display_as' value to 'banner'.
		if (display_as == "") {
			if (
				amrlms_get_post_edit_meta("post_type") == "amrlms-courses" ||
				amrlms_get_post_edit_meta("post_type") == "groups"
			) {
				setAttributes({ display_as: "banner" });
			}
		}

		display_type_control = (
			<SelectControl
				key="display_type"
				label={__("Display Type", "amrlms")}
				value={display_type}
				help={sprintf(
					// translators: placeholders: Course, Group, Quiz.
					_x(
						"Require if not used within a %1$s, %2$s, or %3$s. Or to override default display.",
						"placeholders: Course, Group, Quiz",
						"amrlms"
					),
					amrlms_get_custom_label("course"),
					amrlms_get_custom_label("group"),
					amrlms_get_custom_label("quiz")
				)}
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
					{
						label: amrlms_get_custom_label("quiz"),
						value: "amrlms-quiz",
					},
				]}
				onChange={(display_type) => setAttributes({ display_type })}
			/>
		);

		if ("amrlms-courses" === display_type) {
			setAttributes({ group_id: "" });
			setAttributes({ quiz_id: "" });
			post_id_controls = (
				<TextControl
					label={sprintf(
						// translators: placeholder: Course.
						_x("%s ID", "placeholder: Course", "amrlms"),
						amrlms_get_custom_label("course")
					)}
					help={sprintf(
						// translators: placeholder: Course.
						_x(
							"Enter single %s ID.",
							"placeholder: Course",
							"amrlms"
						),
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
					}}
				/>
			);

		} else if ("groups" === display_type) {
			setAttributes({ course_id: "" });
			setAttributes({ quiz_id: "" });
			post_id_controls = (
				<TextControl
					label={sprintf(
						// translators: placeholder: Group.
						_x("%s ID", "placeholder: Group", "amrlms"),
						amrlms_get_custom_label("group")
					)}
					help={sprintf(
						// translators: placeholder: Group.
						_x(
							"Enter single %s ID.",
							"placeholder: Group",
							"amrlms"
						),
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

		} else if ("amrlms-quiz" === display_type) {
			setAttributes({ group_id: "" });
			post_id_controls = (
				<React.Fragment>
					<TextControl
						label={sprintf(
							// translators: placeholder: Quiz.
							_x("%s ID", "placeholder: Quiz", "amrlms"),
							amrlms_get_custom_label("quiz")
						)}
						help={sprintf(
							// translators: placeholder: Quiz.
							_x(
								"Enter single %s ID.",
								"placeholder: Quiz",
								"amrlms"
							),
							amrlms_get_custom_label("quiz")
						)}
						value={quiz_id || ""}
						type={'number'}
						onChange={ function( new_quiz_id ) {
							if ( new_quiz_id != "" && new_quiz_id < 0 ) {
								setAttributes({ quiz_id: "0" });
							} else {
								setAttributes({ quiz_id: new_quiz_id });
							}
						}}					/>
					<TextControl
						label={sprintf(
							// translators: placeholder: Course.
							_x("%s ID", "placeholder: Course", "amrlms"),
							amrlms_get_custom_label("course")
						)}
						help={sprintf(
							// translators: placeholders: Course, Quiz, Course.
							_x(
								"Enter single %1$s ID. Required if %2$s is within a %3$s",
								"placeholders: Course, Quiz, Course",
								"amrlms"
							),
							amrlms_get_custom_label("course"),
							amrlms_get_custom_label("quiz"),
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
						}}					/>
				</React.Fragment>
			);
		}

		if (display_as == "button") {
			button_controls = (
				<React.Fragment>
					<TextControl
						label={__("Label", "amrlms")}
						help={__("Label for link shown to user", "amrlms")}
						value={label || ""}
						onChange={(label) => setAttributes({ label })}
					/>
					<TextControl
						label={__("Class", "amrlms")}
						help={__("HTML class for link element", "amrlms")}
						value={class_html || ""}
						onChange={(class_html) => setAttributes({ class_html })}
					/>
					<TextControl
						label={__("Context", "amrlms")}
						help={__(
							"User defined value to be passed into shortcode handler",
							"amrlms"
						)}
						value={context || ""}
						onChange={(context) => setAttributes({ context })}
					/>
					<TextControl
						label={__("Callback", "amrlms")}
						help={__(
							"Custom callback function to be used instead of default output",
							"amrlms"
						)}
						value={callback || ""}
						onChange={(callback) => setAttributes({ callback })}
					/>
				</React.Fragment>
			);
		}

		const inspectorControls = (
			<InspectorControls key="controls">
				{amrlms_get_block_legacy_support_panel()}
				<PanelBody title={
						__( 'Settings', 'amrlms' )
					}>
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
				</PanelBody>
				<PanelBody title={__("Advanced", "amrlms")} initialOpen={false}>
					<SelectControl
						key="display_as"
						label={__("Displayed as", "amrlms")}
						help={__("Display as Button or Banner", "amrlms")}
						value={display_as || "button"}
						options={[
							{
								label: __("Button", "amrlms"),
								value: "button",
							},
							{
								label: sprintf(
									// translators: placeholders: Course, Group.
									_x(
										"Banner (%1$s or %2$s only)",
										"placeholders: Course, Group",
										"amrlms"
									),
									amrlms_get_custom_label("course"),
									amrlms_get_custom_label("group")
								),
								value: "banner",
							},
						]}
						onChange={(display_as) => setAttributes({ display_as })}
					/>
					{button_controls}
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
						help={__("Enter a User ID for preview.", "amrlms")}
						value={preview_user_id || ""}
						type={'number'}
						onChange={ function( preview_new_user_id ) {
							if ( preview_new_user_id != "" && preview_new_user_id < 0 ) {
								setAttributes({ preview_user_id: "0" });
							} else {
								setAttributes({ preview_user_id: preview_new_user_id });
							}
						}}					/>
				</PanelBody>
			</InspectorControls>
		);

		function get_default_message() {
			return sprintf(
				// translators: placeholder: block_title.
				_x(
					"%s block output shown here",
					"placeholder: block_title",
					"amrlms"
				),
				block_title
			);
		}

		function empty_response_placeholder_function(props) {
			return get_default_message();
		}

		function do_serverside_render(attributes) {
			if (attributes.preview_show == true) {
				// We add the meta so the server knowns what is being edited.
				attributes.editing_post_meta = amrlms_get_post_edit_meta();

				return (
					<ServerSideRender
						block={block_key}
						attributes={attributes}
						key={block_key}
						EmptyResponsePlaceholder={empty_response_placeholder_function}
					/>
				);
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

	save: (props) => {
		delete props.attributes.example_show;
		delete props.attributes.editing_post_meta;
	},
});
