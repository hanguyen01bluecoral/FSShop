<?php
/**
 * The template for displaying product content within loops
 *
 * @package feelshop-for-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product, $theme;

// Ensure visibility.
if (empty($product) || ! $product->is_visible()) {
	return;
}
?>

    <div class="shop-wrapper-product" <?php wc_product_class('', $product); ?>>
        <?php wc_get_template('loop/product.php', [
            'item' => $theme->product->get_formatted_product_data($product),
        ]); ?>
    </div>
