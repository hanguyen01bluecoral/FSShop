<?php
/**
 * Options object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

class Options extends BaseObject {

    /** @var string $option_key */
    public $option_key;

    /**
    * Class Construct
    */
    public function __construct(Theme $theme) {
        parent::__construct($theme);
        $this->option_key = $theme->domain . '_options';
    }

    function get_default_options(): array {
        return [
            // Notifications
            'notification_enabled' => 1,
            'notification_label' => __('Notification', 'feelshop-for-woocommerce'),
            'notifications' => [
                [
                    'title' => 'iPhone 16 Just Dropped',
                    'url' => '',
                    'desc' => 'And that means all new Nomad cases & accessories. Shop the collection now.',
                    'image' => 'https://checkout.141.bluecoral.vn/wp-content/themes/feelshop-for-woocommerce/assets/images/document.png',
                ],
                [
                    'title' => 'iPhone 16 Just Dropped!!',
                    'url' => '',
                    'desc' => 'And that means all new Nomad cases & accessories. Shop the collection now. Lorem ipsum',
                    'image' => 'https://checkout.141.bluecoral.vn/wp-content/themes/feelshop-for-woocommerce/assets/images/document.png',
                ],
                [
                    'title' => 'iPhone 16 Just Dropped',
                    'url' => '',
                    'desc' => 'And that means all new Nomad cases & accessories. Shop the collection now. And that means all new Nomad cases & accessories. Shop the collection now',
                    'image' => 'https://checkout.141.bluecoral.vn/wp-content/themes/feelshop-for-woocommerce/assets/images/document.png',
                ],
            ],
            // Footer copyright
            'copyright_enabled' => 1,
            'copyright_label' => 'Copyright © 2023 A Brand of Blue Coral ™',
            'policy_id' => 3,
            'policy_label' => 'Terms and Policy',
            // Footer info
            'footer_info_enabled' => 1,
            'footer_info_content' => '<p>© 2018. Công ty TNHH ADNS</p><p>GPDKKD: do sở KH &amp; ĐT TP.HCM cấp ngày .</p><p>GPMXH: 238/GP-BTTTT do Bộ Thông Tin và Truyền Thông cấp ngày.</p><p>Địa chỉ: TP.Hồ Chí Minh</p><p>Địa chỉ liên hệ và gửi chứng từ: TP.Hồ Chí Minh. Điện thoại: 0123456789.</p><p>Email: cskh@.com.</p><p>Chịu trách nhiệm nội dung: .</p><p>Email: hotrotmdt@.com.</p>',

        ];
    }

    public function get_options(): array {
        return get_option($this->option_key, $this->get_default_options());
    }

    /**
     * @return mixed
     */
    public function get_option_by_name(string $name) {
        global $theme_options;
        if (empty($theme_options)) {
            $theme_options = $this->get_options();
        }
        return (!empty($theme_options[$name])) ? $theme_options[$name] : null;
    }

    function update_options(array $values): bool {
        global $theme_options;
        $options = $this->get_options();
        $new_options = array_merge($options, $values);
        $updated = update_option($this->option_key, $new_options);
        if ($updated) {
            $theme_options = $new_options;
        }
        return $updated;
    }

}
