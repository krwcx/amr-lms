<?php
/**
 * View: Breadcrumbs.
 *
 * @since 4.6.0
 * @version 4.6.0
 *
 * @var Breadcrumb[] $breadcrumbs Breadcrumbs.
 * @var Template     $this        Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

use AmrLms\Core\Template\Breadcrumbs\Breadcrumb;
use AmrLms\Core\Template\Template;
?>
<nav class="al-breadcrumbs" aria-label="<?php esc_html_e( 'Breadcrumb', 'amrlms' ); ?>">
	<ol class="al-breadcrumbs__list">
		<?php foreach ( $breadcrumbs as $breadcrumb ) : ?>
			<?php $this->template( 'components/breadcrumbs/breadcrumb', [ 'breadcrumb' => $breadcrumb ] ); ?>
		<?php endforeach; ?>
	</ol>
</nav>
