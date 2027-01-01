/**
 * Amr LMS Block al-user-groups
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
import { __, _x, sprintf } from '@wordpress/i18n';
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, PanelRow, TextControl, ToggleControl, Disabled } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { useMemo } from "@wordpress/element";

const block_key   = 'amrlms/al-user-groups';
const block_title = sprintf(
	// translators: placeholder: Groups.
	_x('Amr LMS User %s', 'placeholder: Groups', 'amrlms'), amrlms_get_custom_label('groups')
);
registerBlockType(
	block_key,
	{
		title: block_title,
		description: sprintf(
			// translators: placeholder: Groups.
			_x( 'This block displays the list of %s users are assigned to as users or leaders.', 'placeholder: Groups', 'amrlms'), amrlms_get_custom_label('groups')),
		icon: 'groups',
		category: 'amrlms-blocks',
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
			user_id: {
				type: 'string',
				default: ''
			},
			preview_show: {
				type: 'boolean',
				default: 1
			},
			preview_user_id: {
				type: 'string',
			},
			editing_post_meta: {
				type: 'object'
			}
		},
		edit: function (props) {
			const { attributes: { user_id, preview_user_id, preview_show },
				setAttributes } = props;

			const blockProps = useBlockProps();

				let panel_groups_not_public = '';
				if ( amrlms_settings['settings']['groups_cpt']['public'] === '' ) {
					panel_groups_not_public = (
						<PanelBody
							title={__('Warning', 'amrlms')}
							opened={true}
						>
							<TextControl
								help={sprintf(
									// translators: placeholders: Groups, Groups.
									_x('%1$s are not public, please visit the %2$s Settings page and set them to Public to enable access on the front end.', 'placeholders: Groups, Groups', 'amrlms'), amrlms_get_custom_label('groups'), amrlms_get_custom_label('groups'))}
								value={''}
								type={'hidden'}
								className={'notice notice-error'}
							/>
						</PanelBody>
					)
				}

			const inspectorControls = (
				<InspectorControls key="controls">
					{panel_groups_not_public}
					<PanelBody title={__("Settings", "amrlms")}>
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

		save: props => {
			delete (props.attributes.example_show);
			delete (props.attributes.editing_post_meta);
		}
	},
);
