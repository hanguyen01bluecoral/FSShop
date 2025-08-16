<?php
/**
 * Widget Products at Category.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetProductCategory extends WidgetBase {

    public function get_name() {
        return 'feelshop-product-category';
    }

    public function get_title() {
        return __('Products in Category', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'category',
            'categories',
            'woocommerce',
            'product',
            'products',
        ];
	}

    protected function register_controls() {
        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('category', [
            'label' => esc_html__('Category', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT,
            'multiple' => true,
            'options' => $this->get_list_categories([
                'product_cat',
            ]),
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['category'])) {
            return;
        }
        ob_start();
        $this->render_template('widget-products-category', [
            'category' => get_term_by('id', $settings['category'], 'product_cat'),
            'items' => $this->get_list_products_by([
                'category' => $settings['category'],
            ]),
        ]);
        echo ob_get_clean();
    }

}
