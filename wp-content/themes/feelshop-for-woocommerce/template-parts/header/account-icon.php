<?php
/**
 * The template for displaying header top account icon.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
$class = is_user_logged_in() ? 'user' : 'guest';
$url = is_user_logged_in() ? get_my_account_page() : 'javascript:;';
?>

    <!-- Header top account icon -->
    <div class="user" aria-label="<?php _e('Account', 'feelshop-for-woocommerce'); ?>">        
        <a class="icon-user <?php echo esc_attr($class); ?>" href="<?php echo esc_attr($url); ?>" title="<?php _e('Account', 'feelshop-for-woocommerce'); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/user.svg" class="object-cover" alt="<?php _e('Account', 'feelshop-for-woocommerce'); ?>" />
        </a>

        <div class="modal-logout hidden">
            <ul class="box-logout">
                <div class="account">
                    <div class="account-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12.3846 13.0435C14.9093 13.0435 16.956 11.019 16.956 8.52174C16.956 6.02445 14.9093 4 12.3846 4C9.85989 4 7.81319 6.02445 7.81319 8.52174C7.81319 11.019 9.85989 13.0435 12.3846 13.0435ZM12.3846 13.0435C7.81319 13.0435 5 16.5217 5 20M12.3846 13.0435C16.956 13.0435 19.7692 16.5217 19.7692 20" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p class="account-title">
                            <?php _e('Account', 'feelshop-for-woocommerce'); ?>
                        </p>
                    </div>

                    <span class="close-account">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_551_92778)">
                                <path d="M18 6L6 18" stroke="#2D2D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6 6L18 18" stroke="#2D2D2D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_551_92778">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                </div>
            <?php if (function_exists('wc_get_account_endpoint_url')) { ?>
                <li class="logout-item">
                    <a href="<?php echo wc_get_account_endpoint_url('orders'); ?>" title="<?php _e('Orders', 'woocommerce'); ?>">
                        <?php _e('Orders', 'woocommerce'); ?>       
                    </a>
                </li>
                <li class="logout-item">
                    <a href="<?php echo wc_get_account_endpoint_url('edit-account'); ?>" title="<?php _e('Account details', 'woocommerce'); ?>">
                        <?php _e('Account details', 'woocommerce'); ?>                        
                    </a>
                </li>
                <li class="logout-item">
                    <a href="<?php echo wc_get_account_endpoint_url('edit-address'); ?>" title="<?php _e('Addresses', 'woocommerce'); ?>">
                        <?php _e('Addresses', 'woocommerce'); ?>
                    </a>
                </li>
            <?php } ?>
                <li class="logout-item">
                    <a href="<?php echo wp_logout_url(); ?>" class="logout-link" title="<?php _e('Logout', 'feelshop-for-woocommerce'); ?>">
                        <?php _e('Logout', 'feelshop-for-woocommerce'); ?>
                    </a>
                </li>
            </ul>

            <div class="ovelay-logout">
            </div>
        </div>
    </div>
    <!-- end Header top account icon -->
