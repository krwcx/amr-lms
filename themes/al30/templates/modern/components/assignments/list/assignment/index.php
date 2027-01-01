<?php
/**
 * View: Assignment.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Assignment;
use AmrLms\Core\Template\Template;

?>

<div class="al-assignments__list-item">
	<?php $this->template( 'modern/components/assignments/list/assignment/title' ); ?>

	<?php $this->template( 'modern/components/assignments/list/assignment/actions' ); ?>
</div>
