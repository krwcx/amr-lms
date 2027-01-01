<?php
/**
 * Quiz creation AI error component caused by empty API key.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Modules\AI\Quiz_Creation
 *
 * @var string $al_error AmrLms error message.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="notice notice-error">
	<p>
		<?php echo wp_kses_post( $al_error ); ?>
	</p>
</div>
