<?php
/**
 * View: Lesson Accordion Topics - Pagination.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var array{topic: array{paged: int, pages_total: int}} $pagination Pagination data.
 * @var Models\Lesson                                     $lesson     Lesson model object.
 * @var Template                                          $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models;
use AmrLms\Core\Template\Template;

$this->template(
	'modern/lesson/accordion/pagination',
	[
		'label'             => sprintf(
			// translators: %s: Topics custom label.
			__( '%s Pagination', 'amrlms' ),
			amrlms_get_custom_label( 'topics' ),
		),
		'paged'             => $pagination[ AMRLMS_Post_Types::TOPIC ]['paged'],
		'pages_total'       => $pagination[ AMRLMS_Post_Types::TOPIC ]['pages_total'],
		'pagination_source' => AMRLMS_Post_Types::TOPIC,
		'parent'            => $lesson,
	]
);
