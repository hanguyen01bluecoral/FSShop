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

    <!-- Categories -->
    <div class="feelshop-categories">        
        <div class="slide-info">
            <div class="swiper w-pagination" data-slider data-name="sport-slider" data-pagination="true" data-options='{
                "speed": 1000,
                "loop": true,
                "slidesPerView": 3.2,
                "spaceBetween": 8,
                "breakpoints": {
                "768": {
                    "slidesPerView": 3.2,
                    "spaceBetween": 20
                },
                "1024": {
                    "slidesPerView":7.2,
                    "spaceBetween": 20
                },
                "1280": {
                    "slidesPerView": 7.2  ,
                    "spaceBetween": 20
                }
                }
            }'>
                <div class="swiper-wrapper">
                    <?php foreach ($items as $i => $item) {
                        $item_image = $item['image'];
                        $item_url = $item['url'];
                        $item_name = $item['name']; ?>
                        <div class="swiper-slide info-item">
                            <a class="category-content" href="<?php echo esc_attr($item_url); ?>" title="<?php echo esc_attr($item_name); ?>">
                                <img class="info-image" src="<?php echo esc_attr($item_image); ?>" alt="<?php echo esc_attr($item_name); ?>" />
                                <div class="info-ovelay"></div>
                            </a>
                            <p class="info-title">
                                <?php echo $item_name; ?>
                            </p>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <button data-slider-prev data-name="sport-slider" class="info-button-prev">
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
            <button data-slider-next data-name="sport-slider" class="info-button-next">
            <div class="next-arr ">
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
    </div>
    <!-- end Categories -->
     