<?php
/**
 * View: Assignment Details.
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

<div class="al-assignments__list-item-details">
	<?php $this->template( 'modern/components/assignments/list/assignment/details/status' ); ?>

	<?php $this->template( 'modern/components/assignments/list/assignment/details/points' ); ?>
</div>
