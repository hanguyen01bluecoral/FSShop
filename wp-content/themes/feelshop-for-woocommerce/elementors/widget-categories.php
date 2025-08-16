<?php
/**
 * Widget Categories.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetCategories extends WidgetBase {

    public function get_name() {
        return 'feelshop-categories';
    }

    public function get_title() {
        return __('Categories', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-product-categories';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'category',
            'categories',
            'woocommerce',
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

        $this->add_control('categories', [
            'label' => esc_html__('Categories', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $this->get_list_categories(apply_filters('feelshop_widget_get_categories', [
                'category',
                'product_cat',
            ])),
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['categories'])) {
            return;
        }
        $categories = [];
        $cats = get_terms([
            'taxonomy' => apply_filters('feelshop_widget_get_categories', [
                'category',
                'product_cat',
            ]),
            'hide_empty' => false,
            'orderby' => 'name',
            'include' => $settings['categories'],
        ]);
        foreach ($cats as $cat) {
            $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $image = (!empty($thumbnail_id)) ? wp_get_attachment_url($thumbnail_id) : $this->get_woocommerce_default_image();
            $categories[] = [
                'term_id' => $cat->term_id,
                'name' => $cat->name,
                'taxonomy' => $cat->taxonomy,
                'url' => get_term_link($cat),
                'image' => $image,
            ];
        }
        ob_start();
        $this->render_template('widget-categories', [
            'items' => $categories,
        ]);
        echo ob_get_clean();
    }

}
