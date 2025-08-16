<?php
/**
 * The template for displaying header sidecart.
 *
 * @package feelshop-for-woocommerce
 */

$count = \WC()->cart->get_cart_contents_count();
?>

    <!-- Header top cart icon -->
    <div class="cart sidecart-button" aria-label="<?php _e('Cart', 'feelshop-for-woocommerce'); ?>">
        <a class="icon-cart" href="<?php echo wc_get_page_permalink('cart'); ?>" title="<?php _e('Cart', 'feelshop-for-woocommerce'); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cart.svg" class="object-cover" alt="<?php _e('Cart', 'feelshop-for-woocommerce'); ?>" />
        </a>

        <?php if ($count > 0) { ?>
            <div class="number-cart" aria-label="<?php echo sprintf(_n('%s item in cart', '%s items in cart', $count, 'feelshop-for-woocommerce'), $count); ?>">
                <span><?php echo $count; ?></span>
            </div>
        <?php } ?>
    </div>
    <!-- end Header top cart icon -->
