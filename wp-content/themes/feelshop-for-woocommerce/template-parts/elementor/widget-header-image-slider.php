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

    <!-- Header Image Slider -->
    <div class="banner herobanner" data-parallax-container>
        <div class="swiper" data-slider data-name="herobanner" data-pagination="true" data-options='{
            "speed": 1000,
            "autoplay": {
                "delay": 5000,
                "disableOnInteraction": false
            },
            "loop": true,
            "effect": "fade",
            "fadeEffect": { "crossFade": true }
        }'>
            <div class="swiper-wrapper">
                <?php foreach ($items as $i => $item) {
                    $item_image = $item['image'];
                    $item_image_mobile = (!empty($item['image_mobile']['url'])) ? $item['image_mobile'] : $item_image; 
                    $item_url = $item['url']; ?>
                    <div class="swiper-slide">
                    <?php if (!empty($item_url['url'])) { ?>
                        <a <?php echo $this->get_item_link_attributes($item_url); ?>>
                    <?php } ?>

                        <img class="img-banner" <?php echo $this->get_item_image_attributes($item_image);?> height="700"/>
                        <img class="img-banner-mobile" <?php echo $this->get_item_image_attributes($item_image_mobile, 'mobile'); ?> />

                    <?php if (!empty($item_url['url'])) { ?>
                        </a>
                    <?php } ?>
                    </div>
                <?php } ?>
            </div>
            <div class="swiper-pagination wow fadeInUp" data-wow-durition="1s" data-wow-delay=".1s" data-name="herobanner"></div>
        </div>
        <button data-slider-prev data-name="herobanner" class="banner-button-prev">
            <div class="prev-arr">
                <svg class="" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <g clip-path="url(#clip0_632_8053)">
                        <path d="M15 6L9 12L15 18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_632_8053">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
        </button>
        <button data-slider-next data-name="herobanner" class="banner-button-next">
            <div class="next-arr">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <g clip-path="url(#clip0_632_20569)">
                        <path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_632_20569">
                            <rect width="20" height="20" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
        </button>
    </div>
    <!-- end Header Image Slider -->
     