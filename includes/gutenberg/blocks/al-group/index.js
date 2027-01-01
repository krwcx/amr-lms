/**
 * Amr LMS Block al-group
 *
 * @since 2.5.9
 * @package Amr LMS
 */

/**
 * Amr LMS block functions
 */
import {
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

const block_key   = 'amrlms/al-group';
const block_title = sprintf(
	// translators: placeholder: Group.
	_x('Amr LMS %s', 'placeholder: Group', 'amrlms'), amrlms_get_custom_label('group')
);

registerBlockType(
	block_key,
	{
		title: block_title,
		description: sprintf(
			// translators: placeholder: Group.
			_x( 'This block shows the content if the user is enrolled into the %s.', 'placeholder: Group', 'amrlms'), amrlms_get_custom_label('group')),
		icon: 'groups',
		category: 'amrlms-blocks',
		supports: {
			customClassName: false,
		},
		apiVersion: 3,
		attributes: {
			group_id: {
				type: 'string',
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
			const { attributes: { group_id, user_id, autop }, setAttributes } = props;

			const blockProps = useBlockProps();

			const inspectorControls = (
				<InspectorControls key="controls">
					<PanelBody
						title={__('Settings', 'amrlms')}
					>
						<TextControl
							label={sprintf(
								// translators: placeholder: Group.
								_x('%s ID', 'placeholder: Group', 'amrlms'), amrlms_get_custom_label('group'))}
							help={sprintf(
								// translators: placeholder: Group.
								_x('%s ID (required)', 'placeholder: Group', 'amrlms'), amrlms_get_custom_label('group'))}
							value={group_id || ''}
							type={'number'}
							onChange={ function( new_group_id ) {
								if ( new_group_id != "" && new_group_id < 0 ) {
									setAttributes({ group_id: "0" });
								} else {
									setAttributes({ group_id: new_group_id });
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
			let preview_group_id = amrlms_get_integer_value(group_id);
			if (preview_group_id == 0) {
				al_block_error_message = sprintf(
					// translators: placeholder: Group.
					_x('%s ID is required.', 'placeholder: Group', 'amrlms'), amrlms_get_custom_label('group'));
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
