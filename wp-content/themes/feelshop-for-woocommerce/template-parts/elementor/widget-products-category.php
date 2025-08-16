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

    <!-- Products in Category -->
    <div class="feelshop-products-category">
        <div class="cate">
            <?php if (!empty($category)) {
                $category_image = wp_get_attachment_url(get_term_meta($category->term_id, 'thumbnail_id', true));
                $category_url = get_term_link($category); ?>
                <div class="banner-categories">
                    <!-- <img class="img-cate" src="<?php echo esc_url($category_image); ?>" alt="<?php echo esc_attr($category->name); ?>"> -->
                    <div class="img-cate"></div>
                    <div class="banner-category-content">
                        <p class="cate-text">
                            <?php echo $category->name; ?>
                        </p>
                        <a href="<?php echo esc_url($category_url); ?>" class="cate-link" title="<?php echo esc_attr($category->name); ?>">
                            <?php _e('Discover more', 'feelshop-for-woocommerce'); ?>
                        </a>
                    </div>
                </div>
            <?php } ?>

            <div class="slide-cate">
                <div class="swiper w-pagination" data-slider data-name="slide-cate" data-pagination="true" data-options='{
                    "speed": 1000,
                    "loop": true,
                    "slidesPerView": 2.4,
                    "spaceBetween": 16,
                    "breakpoints": {
                    "768": {
                        "slidesPerView": 4.5,
                        "spaceBetween": 20
                    },
                    "1024": {
                        "slidesPerView":4.5,
                        "spaceBetween": 20
                    },
                    "1280": {
                        "slidesPerView": 4.5  ,
                        "spaceBetween": 20
                    }
                    }
                }'>
                    <div class="swiper-wrapper">
                        <?php foreach ($items as $i => $item) { ?>
                            <div class="swiper-slide group-cate">
                                <div class="hotsale">
                                    <?php wc_get_template('loop/product.php', [
                                        'item' => $item,
                                    ]); ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <button data-slider-prev data-name="slide-cate" class="cate-button-prev">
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
                <button data-slider-next data-name="slide-cate" class="cate-button-next">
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
        </div>
    </div>
    <!-- end Products at Category -->
