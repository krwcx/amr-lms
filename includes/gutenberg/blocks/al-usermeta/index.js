/**
 * Amr LMS Block al-usermeta
 *
 * @since 2.5.9
 * @package Amr LMS
 */

/**
 * Amr LMS block functions
 */
 import {
	amrlms_get_post_edit_meta
} from '../amrlms.js';

/**
 * Internal block libraries
 */
import { __, _x, sprintf } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, PanelRow, SelectControl, TextControl, ToggleControl, Disabled } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useMemo } from "@wordpress/element";

const block_key   = 'amrlms/al-usermeta';
const block_title = __('Amr LMS User meta', 'amrlms');

registerBlockType(block_key, {
	title: block_title,
	description: __("This block displays User meta field", "amrlms"),
	icon: "id",
	category: "amrlms-blocks",
	example: {
		attributes: {
			example_show: 1,
		},
	},
	supports: {
		customClassName: false,
	},
	apiVersion: 3,
	attributes: {
		field: {
			type: "string",
			default: "user_login",
		},
		user_id: {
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
		editing_post_meta: {
			type: "object",
		},
	},
	edit: (props) => {
		const {
			attributes: { field, user_id, preview_show, preview_user_id },
			setAttributes,
		} = props;

		const blockProps = useBlockProps();

		const fieal_field = (
			<SelectControl
				key="field"
				value={field}
				label={__("Field", "amrlms")}
				options={[
					{
						label: __("User Login", "amrlms"),
						value: "user_login",
					},
					{
						label: __("User First Name", "amrlms"),
						value: "first_name",
					},
					{
						label: __("User Last Name", "amrlms"),
						value: "last_name",
					},
					{
						label: __("User First and Last Name", "amrlms"),
						value: "first_last_name",
					},
					{
						label: __("User Display Name", "amrlms"),
						value: "display_name",
					},
					{
						label: __("User Nicename", "amrlms"),
						value: "user_nicename",
					},
					{
						label: __("User Nickname", "amrlms"),
						value: "nickname",
					},
					{
						label: __("User Email", "amrlms"),
						value: "user_email",
					},
					{
						label: __("User URL", "amrlms"),
						value: "user_url",
					},
					{
						label: __("User Description", "amrlms"),
						value: "description",
					},
				]}
				onChange={(field) => setAttributes({ field })}
			/>
		);

		const fieal_user_id = (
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
		);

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
				<PanelBody title={__("Settings", "amrlms")}>
					{fieal_user_id}
					{fieal_field}
				</PanelBody>
				{panel_preview}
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
