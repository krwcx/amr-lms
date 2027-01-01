<?php
/**
 * The dashboard mapper.
 *
 * @since 4.9.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Mappers\Dashboards;

use AmrLms\Core\Template\Dashboards\Sections\Section;
use WP_Post;

/**
 * The dashboard mapper.
 *
 * @phpstan-consistent-constructor
 *
 * @since 4.9.0
 */
abstract class Mapper {
	/**
	 * The model.
	 *
	 * @since 4.9.0
	 *
	 * @var WP_Post
	 */
	protected $post;

	/**
	 * Constructor.
	 *
	 * @since 4.9.0
	 *
	 * @param WP_Post $post The post.
	 */
	public function __construct( WP_Post $post ) {
		$this->post = $post;
	}

	/**
	 * Maps the sections. Returns one section because it's the root section.
	 *
	 * @since 4.9.0
	 *
	 * @return Section
	 */
	abstract public function map(): Section;
}
