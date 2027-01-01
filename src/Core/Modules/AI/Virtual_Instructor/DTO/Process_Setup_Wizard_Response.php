<?php
/**
 * AmrLms AI Virtual Instructor Process Setup Wizard Response DTO.
 *
 * @since 4.13.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\AI\Virtual_Instructor\DTO;

use AmrLms_DTO;

/**
 * Process setup wizard response DTO.
 *
 * @since 4.13.0
 */
class Process_Setup_Wizard_Response extends AmrLms_DTO {
	/**
	 * Property types cast.
	 *
	 * @since 4.13.0
	 *
	 * @var array<string, string>
	 */
	protected $cast = [
		'status'  => 'string',
		'message' => 'string',
	];

	/**
	 * Status.
	 *
	 * @since 4.13.0
	 *
	 * @var string
	 */
	public $status;

	/**
	 * Status message of the process.
	 *
	 * @since 4.13.0
	 *
	 * @var string
	 */
	public $message;
}
