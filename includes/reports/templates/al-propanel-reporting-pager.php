<?php
/**
 * Reporting Widget Pagination.
 *
 * @since 4.17.0
 * @version 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;
?>

<p class="al-propanel-reporting-pager-info"><button class="button button-simple first" title="<?php esc_attr_e( 'First Page', 'amrlms' ); ?>">&laquo;</button><button class="button button-simple prev" title="<?php esc_attr_e( 'Previous Page', 'amrlms' ); ?>">&lsaquo;</button><span><?php esc_html_e( 'page', 'amrlms' ); ?> <span class="pagedisplay"><span class="current_page"></span> / <span class="total_pages"></span> (<span class="total_items"></span>)</span></span><button class="button button-simple next" title="<?php esc_attr_e( 'Next Page', 'amrlms' ); ?>">&rsaquo;</button><button class="button button-simple last" title="<?php esc_attr_e( 'Last Page', 'amrlms' ); ?>">&raquo;</button></p>
