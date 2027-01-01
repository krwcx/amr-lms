<?php
/**
 * View: Group Header - Progress.
 *
 * @since 4.22.0
 * @version 4.24.0
 *
 * @var bool     $has_access Whether the user has access to the group or not.
 * @var Group    $group      Group model.
 * @var WP_User  $user       Current user.
 * @var Template $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Group;
use AmrLms\Core\Template\Template;

_deprecated_file( __FILE__, '4.24.0', 'themes/al30/templates/modern/components/progress-bar' );

// Bail if user does not have access to the group. We are showing the progress only to users who have access.
if ( ! $has_access ) {
	return;
}

$this->template(
	'modern/components/progress-bar',
	[
		'label_steps' => amrlms_get_custom_label( 'courses' ),
	]
);
