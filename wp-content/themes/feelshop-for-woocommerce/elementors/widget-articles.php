<?php
/**
 * Widget Hot sales.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Controls_Manager as Controls_Manager;
use \Elementor\Utils as Utils;

class WidgetArticles extends WidgetBase {

    public function get_name() {
        return 'feelshop-articles';
    }

    public function get_title() {
        return __('Articles', 'feelshop-for-woocommerce');
    }

    public function get_icon() {
        return 'eicon-archive';
    }

    public function get_keywords() {
		return [
            'feelshop',
            'post',
            'page',
            'content',
        ];
	}

    protected function get_list_posts(): array {
        $posts = [];
        $ps = get_posts([
            'post_type' => [
                'page',
                'post',
            ],
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
            'posts_per_page' => -1,
        ]);
        if (empty($ps)) {
            return $posts;
        }
        foreach ($ps as $p) {
            $posts[$p->ID] = $p->post_title;
        }
        return $posts;
    }

    protected function register_controls() {
        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('posts', [
            'label' => esc_html__('Articles', 'feelshop-for-woocommerce'),
            'type' => Controls_Manager::SELECT2,
            'multiple' => true,
            'options' => $this->get_list_posts(),
            'default' => '',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['posts'])) {
            return;
        }
        $items = get_posts([
            'include' => $settings['posts'],
            'post_type' => [
                'page',
                'post',
            ],
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
        ob_start();
        $this->render_template('widget-articles', [
            'items' => $items,
        ]);
        echo ob_get_clean();
    }

}
