<?php
/**
 * View: Virtual Instructor error message.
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
<div class="al-virtual-instructor-chatbox__message al-virtual-instructor-chatbox__message--error">
	<p class="al-virtual-instructor-chatbox__message-text">
		<span class="al-virtual-instructor-chatbox__message-label al-virtual-instructor-chatbox__message-label--error">
			<?php esc_html_e( 'Error', 'amrlms' ); ?>:
		</span>
		<span class="al-virtual-instructor-chatbox__message-content">
			<?php echo esc_html( $message->content ); ?>
		</span>
	</p>
</div>

