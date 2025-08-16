<?php
/**
 * Single Product Description tab.
 *
 * @package feelshop-for-woocommerce
 */

global $post, $product;
$heading = apply_filters('woocommerce_product_description_heading', __('Description', 'woocommerce'));
?>

<?php if (!empty($heading)) { ?>
    <h2>
        <?php echo $heading; ?>
    </h2>
<?php } ?>
    <div class="woocommerce-tab-content">
        <?php the_content(); ?>
    </div>
