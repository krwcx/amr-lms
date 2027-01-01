<?php
/**
 * View: Users Dashboard Widget Avatar.
 *
 * @since 4.9.0
 * @version 4.9.0
 *
 * @var WP_User  $user User.
 * @var Template $this Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
?>
<img
	class="al-dashboard-widget-users__avatar"
	src="<?php echo esc_url( (string) get_avatar_url( $user->ID ) ); ?>"
	alt="<?php echo esc_html( $user->display_name ); ?>"
>
