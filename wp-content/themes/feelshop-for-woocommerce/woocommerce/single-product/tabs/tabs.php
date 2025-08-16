<?php
/**
 * Single Product tabs.
 *
 * @package feelshop-for-woocommerce
 */

$product_tabs = apply_filters('woocommerce_product_tabs', []);

if (empty($product_tabs)) {
	return;
} 
?>

    <section class="woocommerce-tabs">
        <?php foreach ($product_tabs as $key => $product_tab) { ?>
            <div id="tab-<?php echo esc_attr($key); ?>" class="woocommerce-tab-item woocommerce-tab-item-<?php echo esc_attr($key); ?>">
                <?php if (isset($product_tab['callback'])) {
                    call_user_func($product_tab['callback'], $key, $product_tab);
                } ?>
            </div>
        <?php } ?>

        <?php do_action('woocommerce_product_after_tabs'); ?>
    </section>
