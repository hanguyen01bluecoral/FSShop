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

    <!-- Products at Category -->
    <div class="feelshop-product-category">
        <div class="slide-discover">
            <div class="swiper w-pagination" data-slider data-name="trending-slider" data-pagination="true" data-options='{
                "speed": 1000,
                "loop": true,
                "slidesPerView": 1.2,
                "spaceBetween": 16,
                "breakpoints": {
                "768": {
                    "slidesPerView": 4,
                    "spaceBetween": 20
                },
                "1024": {
                    "slidesPerView":4,
                    "spaceBetween": 20
                },
                "1280": {
                    "slidesPerView": 4 ,
                    "spaceBetween": 20
                }
                }
            }'>
                <div class="swiper-wrapper">
                    <?php foreach ($items as $i => $item) {
                        $item_id = $item->ID;
                        $item_title = $item->post_title;
                        $item_url = get_permalink($item_id);
                        $item_desc = get_the_excerpt($item);
                        $item_image = get_the_post_thumbnail($item_id, 'thumbnail', [
                            'class' => 'vu-custom-class',
                        ]);?>
                        <div class="swiper-slide discover">
                            <a class="discover-items" href="<?php echo esc_attr($item_url); ?>" title="<?php echo esc_attr($item_title); ?>">
                                <div class="discover-content">
                                    <div class="discover-img"><?php echo $item_image; ?></div>
                                </div>
                                <div class="discover-title">
                                    <h3 class="title-heading"><?php echo $item_title; ?></h3>
                                    <p class="discover-desc"><?php echo $item_desc; ?></p>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!-- end Products at Category -->
