<?php
/**
 * Widget Hot sales.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetHotSales extends WidgetBase {

    public function get_name() {
        return 'feelshop-hotsales';
    }

    public function get_title() {
        return __('Hotsales Products', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-cart-solid';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'categories',
            'woocommerce',
            'product',
            'sales',
        ];
	}

    protected function get_items_by_category($category_id): array {
        if (empty($category_id)) {
            return [];
        }
        return $this->get_list_products_by([
            'category' => $category_id,
        ]);
    }

    protected function get_items_by_ids(array $ids): array {
        if (empty($ids)) {
            return [];
        }
        return $this->get_list_products_by([
            'ids' => $ids,
        ]);
    }

    protected function register_controls() {
        $products = [];
        $prds = $this->get_list_products_by();
        if (count($prds) > 0) {
            foreach ($prds as $prd) {
                $products[$prd['id']] = $prd['name'];
            }
        }

        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('title', [
            'label' => esc_html__('Title', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::TEXT,
            'placeholder' => 'Title',
            'default' => __('Hot Sales', 'feelshop-for-woocommerce'),
        ]);

        $this->add_control('end_date', [
            'label' => esc_html__('End date', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::DATE_TIME,
            'default' => '',
        ]);

        $this->add_control('data_type', [
            'label' => esc_html__('Get item from', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'category' => __('Items from category', 'feelshop-for-woocommerce'),
                'products' => __('Products', 'feelshop-for-woocommerce'),
            ],
            'default' => '',
        ]);

        $this->add_control('category', [
            'label' => esc_html__('Category', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT,
            'condition' => [
                'data_type' => 'category',
            ],
            'options' => $this->get_list_categories([
                'product_cat',
            ]),
            'default' => '',
        ]);

        $this->add_control('products', [
            'label' => esc_html__('Products', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT2,
            'condition' => [
                'data_type' => 'products',
            ],
            'multiple' => true,
            'options' => $products,
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['data_type'])) {
            return;
        }
        $items = [];
        $data_type = $settings['data_type'];
        if ($data_type === 'category') {
            $items = $this->get_items_by_category($settings['category'] ?? '');
        } else if ($data_type === 'products') {
            $items = $this->get_items_by_ids($settings['products'] ?? []);
        }
        ob_start();
        $end_date = !empty($settings['end_date']) ? $settings['end_date'] : '';
        $end_time = !empty($end_date) ? strtotime($end_date) : 0;
        if ($end_time <= time()) {
            return;
        }
        $this->render_template('widget-hot-sales', [
            'title' => $settings['title'],
            'end_date' => $end_date,
            'end_time' => $end_time,
            'items' => $items,
        ]);
        echo ob_get_clean();
    }

}
