/* eslint-disable -- TODO: Fix linting issues */

/**
 * Amr LMS ProPanel Link Block
 *
 * @since 4.17.0
 *
 * @package Amr LMS
 */

/**
 * ProPanel block functions
 */

/**
 * Internal block libraries
 */
const { __, _x, sprintf } = wp.i18n;
const {
	registerBlockType,
} = wp.blocks;

const {
	useBlockProps,
	InspectorControls,
	RichText
} = wp.blockEditor;

const {
	PanelBody
} = wp.components;

const {
	useRef
} = wp.element;

const title = _x('Amr LMS Full Report Link', 'amrlms');

registerBlockType(
	'al-propanel/al-propanel-link',
	{
		title: title,
		description: __('Use this block to place a link on the page for the full Amr LMS Report.', 'amrlms'),
		icon: 'welcome-widgets-menus',
		category: 'al-propanel-blocks',
		keywords: [ 'link' ],
		supports: {
			customClassName: false,
		},
		apiVersion: 3,
		attributes: {
			content: {
				type: 'string',
				default: __( 'Show Amr LMS Reports Full Page', 'amrlms' ),
				source: "html",
				__experimentalRole: "content"
			},
		},
		example: {
			attributes: {
				content: __( 'Show Amr LMS Reports Full Page', 'amrlms' )
			}
		},
		edit: function( props ) {
			const {
				attributes: {
					content
				},
				setAttributes
			} = props;

			const ref = useRef( null );

			const handleClick = () => {
				ref.current.focus();
			};

			const blockProps = useBlockProps( {
				onClick: handleClick
			} );

			const inspectorControls = (
				<InspectorControls>
					<PanelBody
						title=""
						initialOpen={ true }
					>
						{ __( "To change the link's text, click on it in the editor and change it to your preference.", 'amrlms' ) }
					</PanelBody>
				</InspectorControls>
			);

			return (
				<div { ...blockProps }>
					{ inspectorControls }
					<div className={ 'amrlms-block-inner' }>
						<div data-al-widget-type={ 'link' } className={ 'al-propanel-widget al-propanel-widget-link' }>
							<RichText
								identifier="content"
								tagName="a"
								value={ content }
								ref={ ref }
								onFocus={ ( event ) => event.currentTarget.setSelectionRange( event.currentTarget.value.length, event.currentTarget.value.length ) }
								onChange={ ( content ) => setAttributes( { content } ) }
								allowedFormats={
									// All the default Formats outside of core/link, since you can't put a link within a link.
									[
										'core/bold',
										'core/code',
										'core/italic',
										'core/image',
										'core/strikethrough',
										'core/underline',
										'core/subscript',
										'core/superscript',
										'core/keyboard'
									]
								}
							/>
						</div>
					</div>
				</div>
			);
		},
		save: function( props ) {
			const {
				attributes: {
					content
				},
			} = props;

			return (
				<RichText.Content value={ content } />
			);
		}
	},
);
