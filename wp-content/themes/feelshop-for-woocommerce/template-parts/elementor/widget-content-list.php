<?php
/**
 * The template for displaying elementor widget.
 *
 * @package feelshop-for-woocommerce
 */

extract($params);
if (empty($items)) {
    return;
}
?>

    <!-- Content List -->
    <div class="feelshop-content-list">
        <div class="content-list">
            <?php foreach ($items as $i => $item) {
                $item_image = $item['image'];
                $item_url = $item['url'];
                $item_title = (!empty($item['title'])) ? $item['title'] : '';
                $item_description = (!empty($item['description'])) ? $item['description'] : ''; ?>
                <div class="content-items">
                    <!-- <img class="item-image" <?php echo $this->get_item_image_attributes($item_image); ?> /> -->
                     <div class="item-image">
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="18" viewBox="0 0 23 18" fill="none">
                            <path d="M1.64863 6.63594L1.32267 7.58133L1.64863 6.63594ZM1.64863 11.3641L1.32267 10.4187L1.64863 11.3641ZM21.0181 11.3641L21.3441 10.4187L21.0181 11.3641ZM21.0181 6.63594L20.6922 5.69056L21.0181 6.63594ZM5.33337 0C2.57195 0 0.333374 2.23858 0.333374 5H2.33337C2.33337 3.34315 3.67652 2 5.33337 2V0ZM17.3334 0H5.33337V2H17.3334V0ZM22.3334 5C22.3334 2.23858 20.0948 0 17.3334 0V2C18.9902 2 20.3334 3.34315 20.3334 5H22.3334ZM22.3334 6.22305V5H20.3334V6.22305H22.3334ZM20.3334 9C20.3334 8.3444 20.7546 7.78458 21.3441 7.58133L20.6922 5.69056C19.3208 6.16338 18.3334 7.46508 18.3334 9H20.3334ZM21.3441 10.4187C20.7546 10.2154 20.3334 9.6556 20.3334 9H18.3334C18.3334 10.5349 19.3208 11.8366 20.6922 12.3094L21.3441 10.4187ZM22.3334 13V11.777H20.3334V13H22.3334ZM17.3334 18C20.0948 18 22.3334 15.7614 22.3334 13H20.3334C20.3334 14.6569 18.9902 16 17.3334 16V18ZM5.33337 18H17.3334V16H5.33337V18ZM0.333374 13C0.333374 15.7614 2.57195 18 5.33337 18V16C3.67652 16 2.33337 14.6569 2.33337 13H0.333374ZM0.333374 11.777V13H2.33337V11.777H0.333374ZM1.97459 12.3094C3.34593 11.8366 4.33337 10.5349 4.33337 9H2.33337C2.33337 9.6556 1.91218 10.2154 1.32267 10.4187L1.97459 12.3094ZM4.33337 9C4.33337 7.46508 3.34593 6.16338 1.97459 5.69056L1.32267 7.58133C1.91218 7.78458 2.33337 8.3444 2.33337 9H4.33337ZM0.333374 5V6.22305H2.33337V5H0.333374ZM1.97459 5.69056C2.12361 5.74194 2.33337 5.91284 2.33337 6.22305H0.333374C0.333374 6.91373 0.813948 7.40593 1.32267 7.58133L1.97459 5.69056ZM2.33337 11.777C2.33337 12.0872 2.12361 12.2581 1.97459 12.3094L1.32267 10.4187C0.813947 10.5941 0.333374 11.0863 0.333374 11.777H2.33337ZM20.6922 12.3094C20.5431 12.2581 20.3334 12.0872 20.3334 11.777H22.3334C22.3334 11.0863 21.8528 10.5941 21.3441 10.4187L20.6922 12.3094ZM20.3334 6.22305C20.3334 5.91284 20.5431 5.74194 20.6922 5.69056L21.3441 7.58133C21.8528 7.40593 22.3334 6.91373 22.3334 6.22305H20.3334Z" fill="white"/>
                            <path d="M14.3334 4L14.3334 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.3334 10.5L14.3334 7.5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14.3334 17L14.3334 14" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="item-image-title">Coupon</p>
                     </div>
                    <div class="content-desc">
                        <h3 class="content-title">
                            <?php if (!empty($item_url['url'])) { ?>
                                <a <?php echo $this->get_item_link_attributes($item_url); ?>>
                            <?php } ?>

                                <?php echo $item_title; ?>

                            <?php if (!empty($item_url['url'])) { ?>
                                </a>
                            <?php } ?>
                        </h3>

                        <?php if (!empty($item_description)) { ?>
                            <p class="description">
                                <?php echo $item_description; ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <!-- end Header Content Repeater -->
