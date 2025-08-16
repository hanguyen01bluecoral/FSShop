<?php
/**
 * The template for displaying header top content page.
 *
 * @package feelshop-for-woocommerce
 */

if (is_user_logged_in()) {
    
}

$site_name = get_bloginfo('name');
$site_url = get_home_url(null, '/');

?>

<?php do_action('feelshop_before_header_top'); ?>

    <div class="header-top container">
        <div class="logo-primary">
            <a class="logo" href="<?php echo esc_url($site_url); ?>" title="<?php echo esc_attr($site_name); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" class="object-cover" alt="<?php echo esc_attr($site_name); ?>" />
            </a>
        </div>
        <div class="search-form">
            <?php get_search_form(); ?>
        </div>
        <div class="group-service">

            <span class="icon-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <g clip-path="url(#clip0_2521_29274)">
                        <path d="M3 10C3 10.9193 3.18106 11.8295 3.53284 12.6788C3.88463 13.5281 4.40024 14.2997 5.05025 14.9497C5.70026 15.5998 6.47194 16.1154 7.32122 16.4672C8.1705 16.8189 9.08075 17 10 17C10.9193 17 11.8295 16.8189 12.6788 16.4672C13.5281 16.1154 14.2997 15.5998 14.9497 14.9497C15.5998 14.2997 16.1154 13.5281 16.4672 12.6788C16.8189 11.8295 17 10.9193 17 10C17 9.08075 16.8189 8.1705 16.4672 7.32122C16.1154 6.47194 15.5998 5.70026 14.9497 5.05025C14.2997 4.40024 13.5281 3.88463 12.6788 3.53284C11.8295 3.18106 10.9193 3 10 3C9.08075 3 8.1705 3.18106 7.32122 3.53284C6.47194 3.88463 5.70026 4.40024 5.05025 5.05025C4.40024 5.70026 3.88463 6.47194 3.53284 7.32122C3.18106 8.1705 3 9.08075 3 10Z" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 21L15 15" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_2521_29274">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </span>

            <?php do_action('feelshop_header_top'); ?>

            <span class="menu-hamburger">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <g clip-path="url(#clip0_2521_30533)">
                        <path d="M4 6H20" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4 12H20" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4 18H12" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_2521_30533">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </span>

            <span class="menu-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <g clip-path="url(#clip0_2521_34528)">
                        <path d="M18 6L6 18" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6 6L18 18" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_2521_34528">
                            <rect width="24" height="24" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </span>
        </div>
    </div>
   
<?php do_action('feelshop_after_header_top');
