<?php
/**
 * All functions.
 *
 * @package feelshop-for-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('get_product_data_cart_button')) {
    function get_product_data_cart_button(\WC_Product $_p): string {
        global $product;
        $_temp = false;
        if (!empty($product)) {
            $_temp = $product;
        }
        $product = $_p;
        ob_start(); ?>

            <div class="add-to-cart">
                <?php woocommerce_template_loop_add_to_cart(); ?>
            </div>

        <?php $button = ob_get_clean();
        if ($_temp) {
            $product = $_temp;
        }
        return apply_filters('feelshop_product_cart_button', $button, $_p);
    }
}

if (!function_exists('get_my_account_page')) {
    function get_my_account_page(): string {
        if (!function_exists('wc_get_page_permalink')) {
            return get_home_url();
        }
        return wc_get_page_permalink('myaccount');
    }
}
