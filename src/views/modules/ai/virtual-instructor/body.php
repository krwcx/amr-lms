<?php
/**
 * View: Virtual Instructor chatbox body.
 *
 * @since 4.13.0
 * @version 4.13.0
 *
 * @var Chat_Message[] $messages Messages.
 * @var Template       $this     Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Modules\AI\Chat_Message;
use AmrLms\Core\Template\Template;
?>
<div class="al-virtual-instructor-chatbox__body">
	<?php $this->template( 'modules/ai/virtual-instructor/messages', [ 'messages' => $messages ] ); ?>

	<div class="al-virtual-instructor-chatbox__loader al-virtual-instructor-chatbox__loader--hidden"></div>
</div>
