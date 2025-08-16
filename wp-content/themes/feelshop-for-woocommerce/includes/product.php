<?php
/**
 * Product object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

class Product extends BaseObject {

    /**
    * Class Construct
    */
    public function __construct(\FeelshopTheme\Includes\Theme $theme) {
        parent::__construct($theme);
    }

    function hooks(): void {
        // change loop column number
        add_filter('loop_shop_columns', [$this, 'get_loop_shop_columns'], 999);
        return;
    }

    function get_formatted_product_data(\WC_Product $product): array {
        try {
            return [
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'url' => get_permalink($product->get_id()),
                'url_cart' => get_home_url(null, $product->add_to_cart_url()),
                'cart' => get_product_data_cart_button($product),
                'image' => $product->get_image('woocommerce_thumbnail', [
                    'alt' => esc_attr($product->get_name()),
                ]),
                'sku' => $product->get_sku(),
                'price' => $product->get_price(),
                'price_display' => wc_price($product->get_price()),
                'sale_price' => $product->get_sale_price(),
                'sale_price_display' => wc_price($product->get_regular_price()),
                'rating' => $product->get_average_rating(),
                'manage_stock' => $product->get_manage_stock(),
                'stock_quantity' => $product->get_stock_quantity(),
                'stock_status' => $product->get_stock_status(),
            ];
        } catch (\Exception $e) {
            error_log($e->getMessage());
        }
        return [];
    }

    function get_loop_shop_columns(): int {
        return 4;
    }

}
