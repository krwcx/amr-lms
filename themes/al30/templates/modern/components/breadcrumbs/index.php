<?php
/**
 * View: Breadcrumbs.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Breadcrumbs $breadcrumbs Breadcrumbs.
 * @var Template    $this        Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Breadcrumbs\Breadcrumbs;
use AmrLms\Core\Template\Template;

if ( $breadcrumbs->is_empty() ) {
	return;
}

?>
<nav
	aria-label="<?php esc_html_e( 'Breadcrumbs', 'amrlms' ); ?>"
	class="al-breadcrumbs al-breadcrumbs--modern"
>
	<ol class="al-breadcrumbs__items">
		<?php foreach ( $breadcrumbs as $breadcrumb ) : ?>
			<?php $this->template( 'modern/components/breadcrumbs/breadcrumb', [ 'breadcrumb' => $breadcrumb ] ); ?>
		<?php endforeach; ?>
	</ol>
</nav>
