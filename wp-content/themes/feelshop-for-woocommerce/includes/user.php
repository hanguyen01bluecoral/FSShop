<?php
/**
 * User object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

class User extends BaseObject {

    /**
    * Class Construct
    */
    public function __construct(\FeelshopTheme\Includes\Theme $theme) {
        parent::__construct($theme);
    }

    function hooks(): void {
        // init theme
        add_action('init', [$this, 'init']);
        // render login modal
        add_action('wp_footer', [$this, 'render_login_modal']);
        // register ajax
        $this->register_ajax($this->get_ajax());
        return;
    }

    function init(): void {
        // register theme assets
        $this->register_assets();
        return;
    }

    function get_ajax(): array {
        return [
            'fsfw_signin' => [
                'guest' => [
                    $this,
                    'ajax_signin',
                ],
            ],
            'fsfw_signup' => [
                'guest' => [
                    $this,
                    'ajax_signup',
                ],
            ],
        ];
    }

    function ajax_signin(): void {
        $this->verify_ajax_nonce('fsfw_signin');
        try {
            $email = !empty($_POST['email']) ? sanitize_text_field($_POST['email']) : '';
            $password = !empty($_POST['password']) ? sanitize_text_field($_POST['password']) : '';
            $referer = !empty($_POST['referer']) ? sanitize_text_field($_POST['referer']) : get_my_account_page();
            $remember = !empty($_POST['remember']) ? (int) $_POST['remember'] : 0;
            if (empty($email) || empty($password)) {
                $this->response_json_error([
                    'message' => __('Email or password is invalid.', 'feelshop-for-woocommerce'),
                ]);
                die();
            }
            
            do_action('feelshop_handle_before_signin');

            $user = wp_signon([
                'user_login' => $email,
                'user_password' => $password,
                'remember' => ($remember === 1),
            ], false);

            if (!is_wp_error($user)) {
                $this->response_json_success([
                    'referer' => $referer,
                ]);
                die();
            }
        } catch (\Exception $e) {
            error_log($e->getMessage());
        }
        $this->response_json_error([
            'message' => __('Email or password is invalid.', 'feelshop-for-woocommerce'),
        ]);
        die();
    }

    function ajax_signup(): void {
        $this->verify_ajax_nonce('fsfw_signup');
        try {
            $email = !empty($_POST['email']) ? sanitize_text_field($_POST['email']) : '';
            $password = !empty($_POST['password']) ? sanitize_text_field($_POST['password']) : '';
            $password2 = !empty($_POST['password2']) ? sanitize_text_field($_POST['password2']) : '';
            $phone = !empty($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
            $referer = !empty($_POST['referer']) ? sanitize_text_field($_POST['referer']) : get_my_account_page();
            if (empty($email) || empty($password)) {
                $this->response_json_error([
                    'message' => __('Email or password is invalid.', 'feelshop-for-woocommerce'),
                ]);
                die();
            }
            if ($password !== $password2) {
                $this->response_json_error([
                    'message' => __('Confirm password is not matched.', 'feelshop-for-woocommerce'),
                ]);
                die();
            }
    
            do_action('feelshop_handle_before_signup');

            $user = get_user_by('email', $email);
            if ($user) {
                $this->response_json_error([
                    'message' => __('Email is using.', 'feelshop-for-woocommerce'),
                ]);
                die();
            } 
            $user_id = wp_insert_user([
                'user_pass' => $password,
                'user_login' => $email,
                'user_email' => $email,
                'first_name' => '',
                'last_name' => '',
            ]);
            if ($user_id > 0) {
                wp_clear_auth_cookie();
                $user = wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id);
                do_action('wp_login', $user->user_login, $user);
                if (!empty($phone)) {
                    update_user_meta($user_id, 'billing_phone', $phone);
                }
                
                $this->response_json_success([
                    'referer' => $referer,
                ]);
                die();
            }
        } catch (\Exception $e) {
            error_log($e->getMessage());
        }        
        $this->response_json_error([
            'message' => __('Cannot create new user.', 'feelshop-for-woocommerce'),
        ]);
        die();
    }

    function register_assets(): void {
        if (is_user_logged_in()) {
            return;
        }
        // login script
        wp_register_script($this->domain . '-login', $this->template_uri . '/assets/js/login.js', ['jquery'], '', true);
        return;
    }

    function render_login_modal(): void {
        if (is_user_logged_in()) {
            return;
        }
        $args = [
            'login_title' => __('Sign in', 'feelshop-for-woocommerce'),
            'login_subtitle' => __('Welcome back! Please enter your details.', 'feelshop-for-woocommerce'),
            'login_button' => __('Sign in', 'feelshop-for-woocommerce'),
            'register_title' => __('Create an account', 'feelshop-for-woocommerce'),
            'register_subtitle' => '',
            'register_button' => __('Create an account', 'feelshop-for-woocommerce'),
            'forgot_button' => __('Forgot password', 'feelshop-for-woocommerce'),
            'social_facebook' => __('Sign in with Facebook', 'feelshop-for-woocommerce'),
            'social_google' => __('Sign in with Google', 'feelshop-for-woocommerce') ,
        ];
        $js = apply_filters('feelshop_get_login_js_var', [
            'ajax_url' => admin_url('admin-ajax.php'),
        ]);
        do_action('feelshop_handle_before_modal_login');
        wp_enqueue_script($this->domain . '-login');
        wp_localize_script($this->domain . '-login', 'fsfw_signin', $js);
        ob_start();
        get_template_part('template-parts/modal', 'login', $args);
        echo ob_get_clean();
        return;
    }

}
