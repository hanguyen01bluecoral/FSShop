<?php
/**
 * The template for displaying login modal.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

<div class="ovelay-modal hidden">
    <div class="modal">
        <span class="close-modal">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <g clip-path="url(#clip0_2497_3018)">
                    <path d="M18 6L6 18" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 6L18 18" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <defs>
                    <clipPath id="clip0_2497_3018">
                        <rect width="24" height="24" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </span>

        <div class="modal-login">
        <?php if (!empty($login_title)) { ?>
            <h2>
                <?php echo $login_title; ?>
            </h2>
        <?php } ?>
        <?php if (!empty($login_subtitle)) { ?>
            <p>
                <?php echo $login_subtitle; ?>
            </p>
        <?php } ?>

            <div class="label-info hidden">
                <div class="label-info-content">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 1.875C10 1.875 11.6526 1.875 13.1628 2.51376C13.1628 2.51376 14.621 3.13053 15.7452 4.25476C15.7452 4.25476 16.8695 5.37899 17.4862 6.83719C17.4862 6.83719 18.125 8.34739 18.125 10C18.125 10 18.125 11.6526 17.4862 13.1628C17.4862 13.1628 16.8695 14.621 15.7452 15.7452C15.7452 15.7452 14.621 16.8695 13.1628 17.4862C13.1628 17.4862 11.6526 18.125 10 18.125C10 18.125 8.34739 18.125 6.83719 17.4862C6.83719 17.4862 5.37899 16.8695 4.25476 15.7452C4.25476 15.7452 3.13053 14.621 2.51376 13.1628C2.51376 13.1628 1.875 11.6526 1.875 10C1.875 10 1.875 8.34739 2.51376 6.83719C2.51376 6.83719 3.13053 5.37899 4.25476 4.25476C4.25476 4.25476 5.37899 3.13053 6.83719 2.51376C6.83719 2.51376 8.34739 1.875 10 1.875ZM10 3.125C10 3.125 8.60087 3.125 7.32413 3.66501C7.32413 3.66501 6.09047 4.18681 5.13864 5.13864C5.13864 5.13864 4.18681 6.09047 3.66502 7.32413C3.66502 7.32413 3.125 8.60087 3.125 10C3.125 10 3.125 11.3991 3.66502 12.6759C3.66502 12.6759 4.18681 13.9095 5.13864 14.8614C5.13864 14.8614 6.09047 15.8132 7.32413 16.335C7.32413 16.335 8.60087 16.875 10 16.875C10 16.875 11.3991 16.875 12.6759 16.335C12.6759 16.335 13.9095 15.8132 14.8614 14.8614C14.8614 14.8614 15.8132 13.9095 16.335 12.6759C16.335 12.6759 16.875 11.3991 16.875 10C16.875 10 16.875 8.60087 16.335 7.32413C16.335 7.32413 15.8132 6.09047 14.8614 5.13864C14.8614 5.13864 13.9095 4.18681 12.6759 3.66501C12.6759 3.66501 11.3991 3.125 10 3.125Z" fill="#BA0000"/>
                        <path d="M9.375 6.25V10.625C9.375 10.9702 9.65482 11.25 10 11.25C10.3452 11.25 10.625 10.9702 10.625 10.625V6.25C10.625 5.90482 10.3452 5.625 10 5.625C9.65482 5.625 9.375 5.90482 9.375 6.25Z" fill="#BA0000"/>
                        <path d="M10.9375 13.4375C10.9375 13.9553 10.5177 14.375 10 14.375C9.48227 14.375 9.0625 13.9553 9.0625 13.4375C9.0625 12.9197 9.48227 12.5 10 12.5C10.5177 12.5 10.9375 12.9197 10.9375 13.4375Z" fill="#BA0000"/>
                    </svg>
                    <p class="info-title">
                        <?php _e('Email or password is invalid.', 'feelshop-for-woocommerce'); ?>
                    </p>
                </div>
                <span class="close-label-info">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" fill="#1F2937"/>
                    </svg>
                </span>
            </div>

            <form class="modal-form" method="POST">
                <div class="modal-form-item">
                    <input type="email" id="signin_email" name="signin_email" required />
                    <label for="signin_email">
                        <?php _e('Email', 'feelshop-for-woocommerce'); ?>
                    </label>
                    <span class="error">
                        <?php _e('Email address cannot be null or empty.', 'feelshop-for-woocommerce'); ?>
                        <svg class="err-icon-input" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="#C3363E"/>
                        </svg>
                    </span>
                </div>
                <div class="modal-form-item">
                    <input type="password" id="signin_password" name="signin_password" required />
                    <label for="signin_password">
                        <?php _e('Password', 'feelshop-for-woocommerce'); ?>
                    </label>
                    <svg class="pwd-eye" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_3106_11245)">
                            <path d="M10.5856 10.5869C10.2105 10.9621 9.99991 11.4708 10 12.0013C10.0001 12.5317 10.2109 13.0404 10.5861 13.4154C10.9612 13.7904 11.47 14.0011 12.0004 14.001C12.5309 14.0009 13.0395 13.7901 13.4146 13.4149" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16.681 16.673C15.2782 17.5507 13.6547 18.0109 12 18C8.4 18 5.4 16 3 12C4.272 9.88003 5.712 8.32203 7.32 7.32603M10.18 6.18003C10.779 6.05876 11.3888 5.99845 12 6.00003C15.6 6.00003 18.6 8.00003 21 12C20.334 13.11 19.621 14.067 18.862 14.87" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 3L21 21" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_3106_11245">
                            <rect width="24" height="24" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>

                    <svg class="pwd-eye-open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_3106_25459)">
                            <path d="M10 12C10 12.5304 10.2107 13.0391 10.5858 13.4142C10.9609 13.7893 11.4696 14 12 14C12.5304 14 13.0391 13.7893 13.4142 13.4142C13.7893 13.0391 14 12.5304 14 12C14 11.4696 13.7893 10.9609 13.4142 10.5858C13.0391 10.2107 12.5304 10 12 10C11.4696 10 10.9609 10.2107 10.5858 10.5858C10.2107 10.9609 10 11.4696 10 12Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21 12C18.6 16 15.6 18 12 18C8.4 18 5.4 16 3 12C5.4 8 8.4 6 12 6C15.6 6 18.6 8 21 12Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_3106_25459">
                            <rect width="24" height="24" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>

                    <span class="error">
                        <?php _e('Password cannot be null or empty.', 'feelshop-for-woocommerce'); ?>
                        <svg class="err-icon-input1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="#C3363E"/>
                        </svg>
                    </span>
                </div>
                
                <?php if (function_exists('wc_get_account_endpoint_url')) { ?>
                    <div class="modal-items-check">
                        <div class="modal-remember">
                            <input type="checkbox" name="remember" id="remember" />
                            <label for="remember">
                                <?php _e('Remember me', 'feelshop-for-woocommerce'); ?>
                            </label>
                        </div>
                        <div class="modal-form-item">
                            <a href="<?php echo wc_get_account_endpoint_url('lost-password'); ?>" class="button" title="<?php echo esc_attr($forgot_button); ?>">
                                <?php echo $forgot_button; ?>
                            </a>
                        </div>
                    </div>
                <?php } ?>

                <?php wp_nonce_field('fsfw_signin', '_signin_nonce'); ?>

                <a href="javascript:;" class="button" title="<?php echo esc_attr($login_button); ?>">
                    <?php echo $login_button; ?>
                </a>

                <div class="social-login">
                    <?php get_template_part('template-parts/modal', 'login-social', $args); ?>
                </div>
                <p>
                    <?php echo sprintf(
                        __('Don\'t have an account? <a href="javascript:;" class="link-signup">%s</a>', 'feelshop-for-woocommerce'),
                        __('Sign up', 'feelshop-for-woocommerce')
                    ); ?>
                </p>
            </form>
        </div>
        <div class="modal-register">
        <?php if (!empty($register_title)) { ?>
            <h2>
                <?php echo $register_title; ?>
            </h2>
        <?php } ?>
        <?php if (!empty($register_subtitle)) { ?>
            <p>
                <?php echo $register_subtitle; ?>
            </p>
        <?php } ?>
            <form class="modal-form" method="POST">
                <div class="modal-form-item">
                    <input type="email" id="signup_email" name="signup_email" required />
                    <label for="signup_email">
                        <?php _e('Email', 'feelshop-for-woocommerce'); ?>
                    </label>
                    <span class="error">
                        <?php _e('Email address cannot be null or empty.', 'feelshop-for-woocommerce'); ?>
                    </span>
                </div>
                <div class="modal-form-item">
                    <input type="password" id="signup_password" name="signup_password" required />
                    <label for="signup_password">
                        <?php _e('Password', 'feelshop-for-woocommerce'); ?>
                    </label>
                    <span class="error">
                        <?php _e('Password cannot be null or empty.', 'feelshop-for-woocommerce'); ?>
                    </span>
                </div>
                <div class="modal-form-item">
                    <input type="password" id="signup_password2" name="signup_password2" required />
                    <label for="signup_password2">
                        <?php _e('Confirm Password', 'feelshop-for-woocommerce'); ?>
                    </label>
                    <span class="error">
                        <?php _e('Confirm password is not matched.', 'feelshop-for-woocommerce'); ?>
                    </span>
                </div>
                <div class="modal-form-item">
                    <input type="text" id="signup_phone" name="signup_phone" />
                    <label for="signup_phone">
                        <?php _e('Phone number', 'feelshop-for-woocommerce'); ?>
                    </label>
                </div>

            <?php if (function_exists('wc_get_account_endpoint_url')) { ?>
                <div class="modal-items-check">
                    <div class="modal-remember"></div>
                    <div class="modal-form-item">
                        <a href="<?php echo wc_get_account_endpoint_url('lost-password'); ?>" class="button" title="<?php echo esc_attr($forgot_button); ?>">
                            <?php echo $forgot_button; ?>
                        </a>
                    </div>
                </div>
            <?php } ?>

                <?php wp_nonce_field('fsfw_signup', '_signup_nonce'); ?>

                <a href="javascript:;" class="button" title="<?php echo esc_attr($register_button); ?>">
                    <?php echo $register_button; ?>
                </a>

                <div class="social-login">
                    <?php get_template_part('template-parts/modal', 'login-social', $args); ?>
                </div>
                <p>
                    <?php echo sprintf(
                        __('Already have an account? <a href="javascript:;" class="link-signin">%s</a>', 'feelshop-for-woocommerce'),
                        __('Sign in', 'feelshop-for-woocommerce')
                    ); ?>
                </p>
            </form>
        </div>

        <div class="thankyou hidden">
            <h2 class="thank-heading">
                <?php _e('Create an account', 'feelshop-for-woocommerce'); ?>
            </h2>
            <div class="thankyou-container">
                <div class="thank-content">
                    <svg xmlns="http://www.w3.org/2000/svg" width="33" height="32" viewBox="0 0 33 32" fill="none">
                        <g clip-path="url(#clip0_535_34371)">
                            <path d="M4.5 16C4.5 17.5759 4.81039 19.1363 5.41345 20.5922C6.0165 22.0481 6.90042 23.371 8.01472 24.4853C9.12902 25.5996 10.4519 26.4835 11.9078 27.0866C13.3637 27.6896 14.9241 28 16.5 28C18.0759 28 19.6363 27.6896 21.0922 27.0866C22.5481 26.4835 23.871 25.5996 24.9853 24.4853C26.0996 23.371 26.9835 22.0481 27.5866 20.5922C28.1896 19.1363 28.5 17.5759 28.5 16C28.5 14.4241 28.1896 12.8637 27.5866 11.4078C26.9835 9.95189 26.0996 8.62902 24.9853 7.51472C23.871 6.40042 22.5481 5.5165 21.0922 4.91345C19.6363 4.31039 18.0759 4 16.5 4C14.9241 4 13.3637 4.31039 11.9078 4.91345C10.4519 5.5165 9.12902 6.40042 8.01472 7.51472C6.90042 8.62902 6.0165 9.95189 5.41345 11.4078C4.81039 12.8637 4.5 14.4241 4.5 16Z" fill="#71C259" stroke="#71C259" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12.5 15.9999L15.1667 18.6666L20.5 13.3333" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_535_34371">
                                <rect width="32" height="32" fill="white" transform="translate(0.5)"/>
                            </clipPath>
                        </defs>
                    </svg>

                    <p class="thank-title">
                        <?php _e('Your account was created successfully!', 'feelshop-for-woocommerce'); ?>
                    </p>
                </div>
                <p>
                    <?php echo sprintf(
                        __('Your login details have been sent to your email address %s. Please check your inbox to complete registration process.', 'feelshop-for-woocommerce'),
                       '<span class="thank-email"></span>'
                    ); ?>
                </p>
            </div>
        </div>
    </div>
</div>
