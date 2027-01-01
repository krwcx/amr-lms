<?php
/**
 * View: Virtual Instructor default message.
 *
 * @since 4.13.0
 * @version 4.15.1
 *
 * @var Chat_Message $message Chat message object.
 * @var Template     $this    Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Modules\AI\Chat_Message;
use AmrLms\Core\Template\Template;
?>
<div class="al-virtual-instructor-chatbox__message al-virtual-instructor-chatbox__message--<?php echo esc_attr( $message->role ); ?>">
	<p class="al-virtual-instructor-chatbox__message-text">
		<span class="al-virtual-instructor-chatbox__message-content">
			<?php echo esc_html( $message->content ); ?>
		</span>
	</p>
</div>


