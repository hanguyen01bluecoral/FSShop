<?php
/**
 * Cart object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

use \FeelshopTheme\Includes\Traits as Traits;

class Cart extends BaseObject {

    /**
    * Class Construct
    */
    public function __construct(\FeelshopTheme\Includes\Theme $theme) {
        parent::__construct($theme);
    }

    function hooks(): void {
        // show variation data at cart
        add_filter('woocommerce_product_variation_title_include_attributes', '__return_false');
        return;
    }

}