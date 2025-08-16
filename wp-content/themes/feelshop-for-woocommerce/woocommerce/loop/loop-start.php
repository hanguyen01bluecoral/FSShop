<?php
/**
 * The template for displaying product loop start
 *
 * @package feelshop-for-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="products columns-<?php echo esc_attr(wc_get_loop_prop('columns')); ?>">
