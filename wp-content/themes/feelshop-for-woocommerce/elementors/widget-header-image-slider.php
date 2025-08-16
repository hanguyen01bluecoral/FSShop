<?php
/**
 * Widget Header Image Slider.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetHeaderImageSlider extends WidgetBase {

    public function get_name() {
        return 'feelshop-header-image-slider';
    }

    public function get_title() {
        return __('Header Image Slider', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'header',
            'slider',
            'image',
        ];
	}

    public function get_script_depends() {
        wp_register_script('swiper-11', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', ['jquery'], '11.1.14', true);
        return [
            'swiper-11',
        ];
    }

    public function get_style_depends() {
        return [
            'swiper',
        ];
    }

    protected function register_controls() {
        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('list_content', [
            'label' => esc_html__('Slider', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::REPEATER,
            'fields' => [
                [
                    'name' => 'image',
                    'label' => 'Image',
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => Utils::get_placeholder_image_src(),
                    ],
                ],
                [
                    'name' => 'image_mobile',
                    'label' => 'Image (mobile)',
                    'type' => Controls_Manager::MEDIA,
                    'default' => [
                        'url' => '',
                    ],
                ],
                [
                    'name' => 'url',
                    'label' => 'URL',
                    'type' => Controls_Manager::URL,
                    'placeholder' => 'https://your-link.com',
                ],
            ],
            'min_items' => 1,
            'default' => [
                [
                    'image' => Utils::get_placeholder_image_src(),
                    'image_mobile' => '',
                    'link' => 'http://bluecoral.vn',
                ],
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['list_content'])) {
            return;
        }
        ob_start();
        $this->render_template('widget-header-image-slider', [
            'items' => $settings['list_content'],
        ]);
        echo ob_get_clean();
    }

}
