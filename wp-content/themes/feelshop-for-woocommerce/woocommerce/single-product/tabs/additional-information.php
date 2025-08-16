<?php
/**
 * Single Product Additional Information tab.
 *
 * @package feelshop-for-woocommerce
 */

global $post, $product;
$heading = apply_filters('woocommerce_product_additional_information_heading', __('Additional information', 'woocommerce'));
?>

<?php if (!empty($heading)) { ?>
    <h2>
        <?php echo $heading; ?>
    </h2>
<?php } ?>
    <div class="woocommerce-tab-content">
        <?php do_action('woocommerce_product_additional_information', $product); ?>
    </div>
