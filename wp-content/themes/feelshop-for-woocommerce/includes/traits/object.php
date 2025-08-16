<?php
/*
*
* Object trait.
*
* @package feelshop-for-woocommerce
*/

namespace FeelshopTheme\Includes\Traits;

trait Obj {

    function register_ajax(array $list = []): void {
        if (empty($list)) {
            return;
        }
        try {
            foreach ($list as $name => $method) {
                $method_guest = $method['guest'] ?? [];
                $method_user = $method['user'] ?? [];
                if (!empty($method_guest) && method_exists($method_guest[0], $method_guest[1])) {
                    add_action('wp_ajax_nopriv_' . $name, $method_guest);
                }
                if (!empty($method_user) && method_exists($method_user[0], $method_user[1])) {
                    add_action('wp_ajax_' . $name, $method_user);
                }
            }
        } catch (\Exception $e) {
        }
        return;
    }

    function response_json_error(array $data) {
        wp_send_json(array_merge([
            'success' => false,
        ], $data));
        die();
    }

    function response_json_success(array $data) {
        wp_send_json(array_merge([
            'success' => true,
        ], $data));
        die();
    }

    function verify_ajax_nonce(string $name): void {
        $nonce = (!empty($_REQUEST['_nonce'])) ? $_REQUEST['_nonce'] : '';
        if (!wp_verify_nonce($nonce, $name)) {
            $this->response_json_error([
                'message' => __('Nonce is invalid.', 'feelshop-for-woocommerce'),
            ]);
            die();
        }
    }

}
