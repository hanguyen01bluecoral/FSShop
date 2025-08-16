<?php
/**
 * The template for displaying product archives, including the main shop page which is a post type archive
 *
 * @package feelshop-for-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header('shop'); 

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action('woocommerce_before_main_content');
?>

    <div class="theme-shop container">
        <h1 class="woocommerce-products-header__title page-title">
            <?php woocommerce_page_title(); ?>
        </h1>
    </div>
    <div class="theme-shop-content">
        <div class="block-filter">
            <div class="button-shop-filter">
                <svg class="" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                    <path d="M22.0242 7.14292H8.92894M6.54799 7.14292H2.97656M22.0242 19.0477H8.92894M6.54799 19.0477H2.97656M16.0718 13.0953H2.97656M22.0242 13.0953H18.4528M7.73847 4.76196C8.0542 4.76196 8.357 4.88739 8.58026 5.11065C8.80352 5.3339 8.92894 5.63671 8.92894 5.95244V8.33339C8.92894 8.64913 8.80352 8.95193 8.58026 9.17518C8.357 9.39844 8.0542 9.52387 7.73847 9.52387C7.42273 9.52387 7.11993 9.39844 6.89667 9.17518C6.67342 8.95193 6.54799 8.64913 6.54799 8.33339V5.95244C6.54799 5.63671 6.67342 5.3339 6.89667 5.11065C7.11993 4.88739 7.42273 4.76196 7.73847 4.76196V4.76196ZM7.73847 16.6667C8.0542 16.6667 8.357 16.7921 8.58026 17.0154C8.80352 17.2387 8.92894 17.5415 8.92894 17.8572V20.2382C8.92894 20.5539 8.80352 20.8567 8.58026 21.0799C8.357 21.3032 8.0542 21.4286 7.73847 21.4286C7.42273 21.4286 7.11993 21.3032 6.89667 21.0799C6.67342 20.8567 6.54799 20.5539 6.54799 20.2382V17.8572C6.54799 17.5415 6.67342 17.2387 6.89667 17.0154C7.11993 16.7921 7.42273 16.6667 7.73847 16.6667ZM17.2623 10.7143C17.578 10.7143 17.8808 10.8398 18.1041 11.063C18.3273 11.2863 18.4528 11.5891 18.4528 11.9048V14.2858C18.4528 14.6015 18.3273 14.9043 18.1041 15.1276C17.8808 15.3508 17.578 15.4762 17.2623 15.4762C16.9465 15.4762 16.6437 15.3508 16.4205 15.1276C16.1972 14.9043 16.0718 14.6015 16.0718 14.2858V11.9048C16.0718 11.5891 16.1972 11.2863 16.4205 11.063C16.6437 10.8398 16.9465 10.7143 17.2623 10.7143V10.7143Z" stroke="#3449B7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

                <p class="text-shop-filter">Filter</p>

                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <g clip-path="url(#clip0_1956_42459)">
                    <path d="M6 4.5L10 8.5L6 12.5" stroke="#3449B7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_1956_42459">
                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)"/>
                    </clipPath>
                    </defs>
                </svg>
            </div>

            <div class="shop-filter">
                <div class="close-shop-filter">
                    <div class="block-close">
                            <svg class="" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                                <path d="M22.0242 7.14292H8.92894M6.54799 7.14292H2.97656M22.0242 19.0477H8.92894M6.54799 19.0477H2.97656M16.0718 13.0953H2.97656M22.0242 13.0953H18.4528M7.73847 4.76196C8.0542 4.76196 8.357 4.88739 8.58026 5.11065C8.80352 5.3339 8.92894 5.63671 8.92894 5.95244V8.33339C8.92894 8.64913 8.80352 8.95193 8.58026 9.17518C8.357 9.39844 8.0542 9.52387 7.73847 9.52387C7.42273 9.52387 7.11993 9.39844 6.89667 9.17518C6.67342 8.95193 6.54799 8.64913 6.54799 8.33339V5.95244C6.54799 5.63671 6.67342 5.3339 6.89667 5.11065C7.11993 4.88739 7.42273 4.76196 7.73847 4.76196V4.76196ZM7.73847 16.6667C8.0542 16.6667 8.357 16.7921 8.58026 17.0154C8.80352 17.2387 8.92894 17.5415 8.92894 17.8572V20.2382C8.92894 20.5539 8.80352 20.8567 8.58026 21.0799C8.357 21.3032 8.0542 21.4286 7.73847 21.4286C7.42273 21.4286 7.11993 21.3032 6.89667 21.0799C6.67342 20.8567 6.54799 20.5539 6.54799 20.2382V17.8572C6.54799 17.5415 6.67342 17.2387 6.89667 17.0154C7.11993 16.7921 7.42273 16.6667 7.73847 16.6667ZM17.2623 10.7143C17.578 10.7143 17.8808 10.8398 18.1041 11.063C18.3273 11.2863 18.4528 11.5891 18.4528 11.9048V14.2858C18.4528 14.6015 18.3273 14.9043 18.1041 15.1276C17.8808 15.3508 17.578 15.4762 17.2623 15.4762C16.9465 15.4762 16.6437 15.3508 16.4205 15.1276C16.1972 14.9043 16.0718 14.6015 16.0718 14.2858V11.9048C16.0718 11.5891 16.1972 11.2863 16.4205 11.063C16.6437 10.8398 16.9465 10.7143 17.2623 10.7143V10.7143Z" stroke="#3449B7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <p class="text-shop-filter">Filter</p>
                    </div>

                    <svg class="close-filter" xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                        <g clip-path="url(#clip0_541_80973)">
                            <path d="M18 6.5L6 18.5" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6 6.5L18 18.5" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_541_80973">
                            <rect width="24" height="24" fill="white" transform="translate(0 0.5)"/>
                            </clipPath>
                        </defs>
                    </svg>
                </div>

                <div class="sort-by">
                    <div class="sort-by-header">
                        <p class="sort-by-title">Sort by</p>
                        <svg class="sort-by-close" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.3746 12.998H5.42188V10.998H18.3746V12.998Z" fill="#2D2D2D"/>
                        </svg>

                        <svg class="sort-by-open" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.2803 12.998H12.6184V18.998H10.7312V12.998H5.06934V10.998H10.7312V4.99805H12.6184V10.998H18.2803V12.998Z" fill="#2D2D2D"/>
                        </svg>
                    </div>

                    <div class="sort-by-content">
                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort">
                            <span class="custom-checkbox"></span>
                            Price: Low to High
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort1">
                            <span class="custom-checkbox"></span>
                            Price: Low to High
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort2">
                            <span class="custom-checkbox"></span>
                            Price: Low to High
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort3">
                            <span class="custom-checkbox"></span>
                            Price: Low to High
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort4">
                            <span class="custom-checkbox"></span>
                            Discount (Highest to Lowest)
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort5">
                            <span class="custom-checkbox"></span>
                            Discount (Highest to Lowest)
                        </label>
                    </div>
                </div>

                <div class="sort-by sidebar">
                    <span class="sort-by-title">Price</span>
                    <div class="range_container">
                        <div class="sliders_control">
                            <input id="fromSlider" type="range" value="120" min="0" max="500" step="1" />
                            <input id="toSlider" type="range" value="260" min="0" max="500" step="1" />
                        </div>

                        <div class="values_container">
                            <input id="minValue" type="text" value="120" min="0" max="500" step="1" readonly />

                            <input id="maxValue" type="text" value="260" min="0" max="500" step="1" readonly />
                        </div>

                        <div id="scale" class="scale" data-steps="50"></div>
                    </div>
                </div>

                <div class="sort-by">
                    <div class="sort-by-header">
                        <p class="sort-by-title">Rating</p>
                        <svg class="sort-by-close" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.3746 12.998H5.42188V10.998H18.3746V12.998Z" fill="#2D2D2D"/>
                        </svg>

                        <svg class="sort-by-open" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.2803 12.998H12.6184V18.998H10.7312V12.998H5.06934V10.998H10.7312V4.99805H12.6184V10.998H18.2803V12.998Z" fill="#2D2D2D"/>
                        </svg>
                    </div>

                    <div class="sort-by-content">
                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort">
                            <span class="custom-checkbox"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort1">
                            <span class="custom-checkbox"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort1">
                            <span class="custom-checkbox"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort1">
                            <span class="custom-checkbox"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </label>

                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort1">
                            <span class="custom-checkbox"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89531)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#3449B7" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89531">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_915_89543)">
                                <path d="M8.00087 11.8333L3.8862 13.9966L4.6722 9.41459L1.33887 6.16993L5.93887 5.50326L7.9962 1.33459L10.0535 5.50326L14.6535 6.16993L11.3202 9.41459L12.1062 13.9966L8.00087 11.8333Z" fill="#D8D8D8" stroke="#D8D8D8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_915_89543">
                                <rect width="16" height="16" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </label>
                    </div>
                </div>

                <div class="sort-by">
                    <div class="sort-by-header">
                        <p class="sort-by-title">Category</p>
                        <svg class="sort-by-close" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.3746 12.998H5.42188V10.998H18.3746V12.998Z" fill="#2D2D2D"/>
                        </svg>

                        <svg class="sort-by-open" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.2803 12.998H12.6184V18.998H10.7312V12.998H5.06934V10.998H10.7312V4.99805H12.6184V10.998H18.2803V12.998Z" fill="#2D2D2D"/>
                        </svg>
                    </div>

                    <div class="sort-by-content">
                        
                    </div>
                </div>

                <div class="sort-by">
                    <div class="sort-by-header">
                        <p class="sort-by-title">Color</p>
                        <svg class="sort-by-close" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.3746 12.998H5.42188V10.998H18.3746V12.998Z" fill="#2D2D2D"/>
                        </svg>

                        <svg class="sort-by-open" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.2803 12.998H12.6184V18.998H10.7312V12.998H5.06934V10.998H10.7312V4.99805H12.6184V10.998H18.2803V12.998Z" fill="#2D2D2D"/>
                        </svg>
                    </div>

                    <div class="sort-by-content">
                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort">
                            <span class="custom-checkbox"></span>
                            Purplex
                        </label>
                    </div>
                </div>

                <div class="sort-by">
                    <div class="sort-by-header">
                        <p class="sort-by-title">Material</p>
                        <svg class="sort-by-close" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.3746 12.998H5.42188V10.998H18.3746V12.998Z" fill="#2D2D2D"/>
                        </svg>

                        <svg class="sort-by-open" xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
                            <path d="M18.2803 12.998H12.6184V18.998H10.7312V12.998H5.06934V10.998H10.7312V4.99805H12.6184V10.998H18.2803V12.998Z" fill="#2D2D2D"/>
                        </svg>
                    </div>

                    <div class="sort-by-content">
                        <label class="checkbox-container">
                            <input type="checkbox" id="price-sort">
                            <span class="custom-checkbox"></span>
                            Titanium
                        </label>
                    </div>
                </div>

                <span class="button-filter">
                    Filter
                </span>
            </div>
        </div>
        <div class="theme-shop-products">
            <?php if (woocommerce_product_loop()) {
                do_action('woocommerce_before_shop_loop');

                woocommerce_product_loop_start();

                if (wc_get_loop_prop('total')) {
                    while (have_posts()) {
                        the_post();

                        /**
                        * Hook: woocommerce_shop_loop.
                        */
                        do_action('woocommerce_shop_loop');

                        wc_get_template_part('content', 'product');
                    }
                }

                woocommerce_product_loop_end();

                /**
                 * Hook: woocommerce_after_shop_loop.
                 *
                 * @hooked woocommerce_pagination - 10
                 */
                do_action( 'woocommerce_after_shop_loop' );
            } else {
                /**
                 * Hook: woocommerce_no_products_found.
                 *
                 * @hooked wc_no_products_found - 10
                 */
                do_action('woocommerce_no_products_found');
            } ?>
        </div>
    </div>

<?php 
/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action('woocommerce_after_main_content');

get_footer('shop');
