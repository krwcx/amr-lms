<?php
/**
 * View: Breadcrumbs - Item.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Breadcrumb $breadcrumb Breadcrumbs Item.
 * @var Template   $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Breadcrumbs\Breadcrumb;
use AmrLms\Core\Template\Template;
?>
<li class="al-breadcrumbs__item" id="al-breadcrumbs-<?php echo esc_attr( $breadcrumb->get_id() ); ?>">
	<?php $this->template( 'modern/components/breadcrumbs/link' ); ?>

	<?php if ( ! $breadcrumb->is_last() ) : ?>
		<?php
		$this->template(
			'components/icons/slash-forward',
			[
				'classes'        => [ 'al-breadcrumbs__delimiter' ],
				'is_aria_hidden' => true,
			]
		);
		?>
	<?php endif; ?>
</li>
