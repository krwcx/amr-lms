<?php
/**
 * WordPress Post OpenAPI Schema Class.
 * This is based directly on wp/v2/posts/<id>.
 *
 * @since 4.25.2
 *
 * @package AmrLms\Core
 *
 * cspell:ignore hentry .
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Schemas;

use stdClass;

/**
 * Class that provides WordPress Post OpenAPI schema.
 *
 * @since 4.25.2
 */
class WP_Post {
	/**
	 * Returns the OpenAPI response schema for a WordPress Post.
	 *
	 * @since 4.25.2
	 *
	 * @return array{
	 *     type: string,
	 *     properties: array<string,array<string,mixed>>,
	 *     required: array<string>,
	 * }
	 */
	public static function get_schema(): array {
		return [
			'type'       => 'object',
			'properties' => [
				'id'             => [
					'type'        => 'integer',
					'description' => __( 'The post ID.', 'amrlms' ),
					'example'     => 123,
					'readOnly'    => true,
				],
				'date'           => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'The date the post was published.', 'amrlms' ),
					'example'     => '2024-01-15T10:30:00Z',
				],
				'date_gmt'       => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'The date the post was published in GMT.', 'amrlms' ),
					'example'     => '2024-01-15T10:30:00Z',
				],
				'guid'           => [
					'type'        => 'object',
					'description' => __( 'The globally unique identifier for the post.', 'amrlms' ),
					'readOnly'    => true,
					'properties'  => [
						'raw'      => [
							'type'        => 'string',
							'description' => __( 'The raw GUID.', 'amrlms' ),
							'example'     => 'https://example.com/?p=123',
							'readOnly'    => true,
						],
						'rendered' => [
							'type'        => 'string',
							'description' => __( 'The rendered GUID.', 'amrlms' ),
							'example'     => 'https://example.com/?p=123',
							'readOnly'    => true,
						],
					],
				],
				'modified'       => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'The date the post was last modified.', 'amrlms' ),
					'example'     => '2024-01-15T10:30:00Z',
					'readOnly'    => true,
				],
				'modified_gmt'   => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'The date the post was last modified in GMT.', 'amrlms' ),
					'example'     => '2024-01-15T10:30:00Z',
					'readOnly'    => true,
				],
				'slug'           => [
					'type'        => 'string',
					'description' => __( 'The post slug.', 'amrlms' ),
					'example'     => 'sample-post',
				],
				'status'         => [
					'type'        => 'string',
					'description' => __( 'The post status.', 'amrlms' ),
					'enum'        => [ 'publish', 'future', 'draft', 'pending', 'private' ],
					'example'     => 'publish',
				],
				'type'           => [
					'type'        => 'string',
					'description' => __( 'The post type.', 'amrlms' ),
					'example'     => 'post',
					'readOnly'    => true,
				],
				'link'           => [
					'type'        => 'string',
					'format'      => 'uri',
					'description' => __( 'URL to the post.', 'amrlms' ),
					'example'     => 'https://example.com/sample-post/',
				],
				'title'          => [
					'type'        => 'object',
					'description' => __( 'The post title.', 'amrlms' ),
					'properties'  => [
						'raw'      => [
							'type'        => 'string',
							'description' => __( 'The raw title.', 'amrlms' ),
							'example'     => 'Sample Post Title',
						],
						'rendered' => [
							'type'        => 'string',
							'description' => __( 'The rendered title.', 'amrlms' ),
							'example'     => 'Sample Post Title',
							'readOnly'    => true,
						],
					],
				],
				'content'        => [
					'type'        => 'object',
					'description' => __( 'The post content.', 'amrlms' ),
					'properties'  => [
						'raw'       => [
							'type'        => 'string',
							'description' => __( 'The raw content.', 'amrlms' ),
							'example'     => 'This is the post content...',
						],
						'rendered'  => [
							'type'        => 'string',
							'description' => __( 'The rendered content.', 'amrlms' ),
							'example'     => '<p>This is the post content...</p>',
							'readOnly'    => true,
						],
						'protected' => [
							'type'        => 'boolean',
							'description' => __( 'Whether the content is protected.', 'amrlms' ),
							'example'     => false,
							'readOnly'    => true,
						],
					],
				],
				'excerpt'        => [
					'type'        => 'object',
					'description' => __( 'The post excerpt.', 'amrlms' ),
					'properties'  => [
						'raw'       => [
							'type'        => 'string',
							'description' => __( 'The raw excerpt.', 'amrlms' ),
							'example'     => 'This is the post excerpt...',
						],
						'rendered'  => [
							'type'        => 'string',
							'description' => __( 'The rendered excerpt.', 'amrlms' ),
							'example'     => '<p>This is the post excerpt...</p>',
							'readOnly'    => true,
						],
						'protected' => [
							'type'        => 'boolean',
							'description' => __( 'Whether the excerpt is protected.', 'amrlms' ),
							'example'     => false,
							'readOnly'    => true,
						],
					],
				],
				'author'         => [
					'type'        => 'integer',
					'description' => __( 'The ID of the post author.', 'amrlms' ),
					'example'     => 1,
				],
				'featured_media' => [
					'type'        => 'integer',
					'description' => __( 'The ID of the featured media.', 'amrlms' ),
					'example'     => 456,
				],
				'comment_status' => [
					'type'        => 'string',
					'description' => __( 'The comment status.', 'amrlms' ),
					'enum'        => [ 'open', 'closed' ],
					'example'     => 'open',
				],
				'ping_status'    => [
					'type'        => 'string',
					'description' => __( 'The ping status.', 'amrlms' ),
					'enum'        => [ 'open', 'closed' ],
					'example'     => 'open',
				],
				'sticky'         => [
					'type'        => 'boolean',
					'description' => __( 'Whether the post is sticky.', 'amrlms' ),
					'example'     => false,
				],
				'template'       => [
					'type'        => 'string',
					'description' => __( 'The post template.', 'amrlms' ),
					'example'     => '',
				],
				'format'         => [
					'type'        => 'string',
					'description' => __( 'The post format.', 'amrlms' ),
					'enum'        => [ 'standard', 'aside', 'chat', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio' ],
					'example'     => 'standard',
				],
				'meta'           => [
					'type'        => 'object',
					'description' => __( 'Meta fields.', 'amrlms' ),
					'properties'  => new stdClass(),
				],
				'class_list'     => [
					'type'        => 'array',
					'description' => __( 'CSS classes for the post.', 'amrlms' ),
					'items'       => [
						'type' => 'string',
					],
					'example'     => [ 'post-123', 'post', 'type-post', 'status-publish', 'hentry' ],
				],
				'_links'         => [
					'type'        => 'object',
					'description' => __( 'HAL links for the post.', 'amrlms' ),
					'properties'  => [
						'self'       => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
									],
								],
							],
						],
						'collection' => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
									],
								],
							],
						],
						'author'     => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
									],
								],
							],
						],
					],
				],
			],
			'required'   => [
				'id',
				'date',
				'date_gmt',
				'guid',
				'modified',
				'modified_gmt',
				'slug',
				'status',
				'type',
				'link',
				'title',
				'content',
				'excerpt',
				'author',
				'featured_media',
				'comment_status',
				'ping_status',
				'sticky',
				'template',
				'format',
				'meta',
				'class_list',
				'_links',
			],
		];
	}
}
