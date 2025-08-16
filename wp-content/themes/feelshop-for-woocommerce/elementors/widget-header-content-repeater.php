<?php
/**
 * Widget Header Content Repeater.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetHeaderContentRepeater extends WidgetBase {

    public function get_name() {
        return 'feelshop-header-content-repeater';
    }

    public function get_title() {
        return __('Header Content Repeater', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-columns';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'header',
            'repeater',
            'content',
        ];
	}

    protected function register_controls() {
        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('list_content', [
            'label' => esc_html__('Repeater', 'feelshop-for-woocommerce'),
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
                    'name' => 'title',
                    'label' => 'Title',
                    'type' => Controls_Manager::TEXT,
                    'placeholder' => 'Title',
                    'default' => 'Title',
                ],
                [
                    'name' => 'description',
                    'label' => 'Description',
                    'type' => Controls_Manager::TEXTAREA,
                    'placeholder' => 'Description',
                    'default' => '',
                ],
            ],
            'max_items' => 5,
            'min_items' => 1,
            'default' => [
                [
                    'image' => Utils::get_placeholder_image_src(),
                    'title' => '',
                    'description' => '',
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
        $this->render_template('widget-header-content-repeater', [
            'items' => $settings['list_content'],
        ]);
        echo ob_get_clean();
    }

}
