<?php
/**
 * The template for displaying product loop content.
 *
 * @package feelshop-for-woocommerce
 */

if (empty($item)) {
    return;
}

$item_id = $item['id'];
$item_image = $item['image'];
$item_url = $item['url'];
$item_cart = $item['cart'];
$item_name = $item['name'];
$item_image = $item['image'];
$item_price = $item['price'];
$item_price_display = $item['price_display'];
$item_sale_price = $item['sale_price'];
$item_sale_price_display = $item['sale_price_display'];
$item_rating = (float) $item['rating'];
$item_sale_price = $item['sale_price'];
$item_manage_stock = $item['manage_stock'];
$item_stock_quantity = ($item_manage_stock) ? (int) $item['stock_quantity'] : 0;
$item_stock_status = ($item_manage_stock) ? $item['stock_status'] : '';

?>

    <!-- product <?php echo $item_id; ?> -->
    <a class="product product-<?php echo esc_attr($item_id); ?>" href="<?php echo esc_attr($item_url); ?>" title="<?php echo esc_attr($item_name); ?>">
        <p class="product-img">
            <?php echo $item_image; ?>
        </p>
        <div class="product-content">
            <p class="product-name">
                <?php echo $item_name; ?>
            </p>
            <div class="product-price">
                <p class="price">
                    <?php echo $item_price_display; ?>
                </p>

            <?php if ($item_sale_price) { ?>
                <p class="price-sale">
                    <?php echo $item_sale_price_display; ?>
                </p>
            <?php } ?>
            </div>

            <?php wc_get_template('loop/product-rating.php', [
                'rating' => $item_rating,
            ]); ?>

            <?php if ($item_manage_stock) {
                wc_get_template('loop/product-stock.php', [
                    'status' => $item_stock_status,
                    'quantity' => $item_stock_quantity,
                ]); 
            } ?>
        </div>
    </a>

    <div class="cart-add">
    <?php if (!empty($item_cart)) {
        echo $item_cart;
    } ?>
    </div>
    <!-- end product <?php echo $item_id; ?> -->
