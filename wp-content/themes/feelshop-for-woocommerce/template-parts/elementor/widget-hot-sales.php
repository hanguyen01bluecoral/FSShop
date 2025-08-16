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

    <!-- Hot sales -->
    <div class="feelshop-hotsales">
        <div class="date-time">
            <?php if (!empty($title)) { ?>
                <div class="box-hotsale">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <g clip-path="url(#clip0_436_12097)">
                            <path d="M18 18C21 13.56 18 7.5 16.5 6C16.5 10.557 13.8405 13.1115 12 15C10.161 16.89 9 19.86 9 22.5C9 24.8869 9.94821 27.1761 11.636 28.864C13.3239 30.5518 15.6131 31.5 18 31.5C20.3869 31.5 22.6761 30.5518 24.364 28.864C26.0518 27.1761 27 24.8869 27 22.5C27 20.202 25.416 16.59 24 15C21.321 19.5 19.8135 19.5 18 18Z" fill="white" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_436_12097">
                                <rect width="36" height="36" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <h1 class="title-hot-sale"><?php echo $title; ?></h1>
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                        <g clip-path="url(#clip0_436_12097)">
                            <path d="M18 18C21 13.56 18 7.5 16.5 6C16.5 10.557 13.8405 13.1115 12 15C10.161 16.89 9 19.86 9 22.5C9 24.8869 9.94821 27.1761 11.636 28.864C13.3239 30.5518 15.6131 31.5 18 31.5C20.3869 31.5 22.6761 30.5518 24.364 28.864C26.0518 27.1761 27 24.8869 27 22.5C27 20.202 25.416 16.59 24 15C21.321 19.5 19.8135 19.5 18 18Z" fill="white" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_436_12097">
                                <rect width="36" height="36" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </div>
            <?php } ?>
            <?php if (!empty($end_date)) { ?>
                <div class="box-time">
                    <div class="format-time"
                        data-label-day="<?php echo __('Day', 'feelshop-for-woocommerce'); ?>"
                        data-label-hr="<?php echo __('Hour', 'feelshop-for-woocommerce'); ?>"
                        data-label-min="<?php echo __('Minute', 'feelshop-for-woocommerce'); ?>"
                        data-label-sec="<?php echo __('Second', 'feelshop-for-woocommerce'); ?>"
                       >
                    </div>
                    <div class="time"
                        data-time="<?php echo $end_time; ?>"
                        data-date="<?php echo $end_date; ?>">
                        <!-- <p class="end-title">Ends in:</p> -->
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="slide-sales">
            <div class="swiper w-pagination" data-slider data-name="sale-slider" data-pagination="true" data-options='{
                "speed": 1000,
                "loop": true,
                "slidesPerView": 2.4,
                "spaceBetween": 16,
                "breakpoints": {
                "768": {
                    "slidesPerView": 5.5,
                    "spaceBetween": 20
                },
                "1024": {
                    "slidesPerView":5.5,
                    "spaceBetween": 20
                },
                "1280": {
                    "slidesPerView": 5.5  ,
                    "spaceBetween": 20
                }
                }
            }'>
                <div class="swiper-wrapper">
                    <?php foreach ($items as $i => $item) { ?>
                        <div class="swiper-slide group-hotsale">
                            <div class="hotsale">
                                <?php wc_get_template('loop/product.php', [
                                    'item' => $item,
                                ]); ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <button data-slider-prev data-name="sale-slider" class="sales-button-prev">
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
            <button data-slider-next data-name="sale-slider" class="sales-button-next">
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
    <!-- end Hot sales -->
     