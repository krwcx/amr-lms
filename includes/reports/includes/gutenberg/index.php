<?php
/**
 * @package AmrLms
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Enqueue JS and CSS.
require plugin_dir_path( __FILE__ ) . 'lib/enqueue-scripts.php';
require plugin_dir_path( __FILE__ ) . 'lib/class-amrlms-propanel-gutenberg-block.php';

// Dynamic Blocks.
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-filters/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-reporting/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-link/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-activity/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-progress-chart/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-propanel-overview/index.php';
