<?php
/**
 * Widget base.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Elementors;

use \Elementor\Utils as Utils;
use \Elementor\Widget_Base as Widget_Base;

class WidgetBase extends Widget_Base {

    public function get_name() {
        return 'feelshop-base';
      }
    

    public function get_categories() {
		return [
            'feelshop',
        ];
	}

    public function get_list_categories(array $taxonomies): array {
        $categories = [];
        $cats = get_terms([
            'taxonomy' => $taxonomies,
            'hide_empty' => false,
            'orderby' => 'name',
        ]);
        if (empty($cats)) {
            return [];
        }
        foreach ($cats as $cat) {
            $categories[$cat->term_id] = sprintf('%1$s (%2$s)', $cat->name, $cat->taxonomy);
        }
        return $categories;
    }

    public function get_list_products_by(array $args = []): array {
        global $theme;
        $products = [];
        $params = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
            'posts_per_page' => -1,
        ];
        if (!empty($args['order'])) {
            $params['order'] = $args['order'];
        }
        if (!empty($args['orderby'])) {
            $params['orderby'] = $args['orderby'];
        }
        if (!empty($args['posts_per_page'])) {
            $params['posts_per_page'] = $args['posts_per_page'];
        }
        if (!empty($args['category'])) {
            $params['tax_query'] = [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $args['category'],
                ]
            ];
        }
        if (!empty($args['ids'])) {
            $params['include'] = $args['ids'];
        }
        $posts = get_posts($params);
        if (empty($posts)) {
            return $products;
        }
        foreach ($posts as $post) {
            $product = wc_get_product($post->ID);
            if (!$product) {
                continue;
            }
            $products[] = $theme->product->get_formatted_product_data($product);
        }
        return $products;
    }

    public function get_custom_help_url() {
		return '';
	}

    protected function get_generated_id() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            // 32 bits for "time_low"
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),

            // 16 bits for "time_mid"
            mt_rand(0, 0xffff),

            // 16 bits for "time_hi_and_version",
            // four most significant bits holds version number 4
            mt_rand(0, 0x0fff) | 0x4000,

            // 16 bits, 8 bits for "clk_seq_hi_res",
            // 8 bits for "clk_seq_low",
            // two most significant bits holds zero and one for variant DCE1.1
            mt_rand(0, 0x3fff) | 0x8000,

            // 48 bits for "node"
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    protected function get_item_attributes(string $item_id, array $data): string {
        $this->add_render_attribute($item_id, $data);
        return $this->get_render_attribute_string($item_id);
    }

    protected function get_item_image_attributes(array $image, $type = ''): string {
        if (empty($image['url'])) {
            return '';
        }
        $item_id = $this->get_generated_id();
        $attributes = [
            'src' => $image['url'],
            'alt' => (!empty($image['alt'])) ? $image['alt'] : '',
            'class' => []
        ];
        if (!empty($image['id'])) {
            $attributes['class'][] = 'image-' . $image['id'];
        }
        if ($type === 'mobile') {
            $attributes['class'][] = 'image-mobile';
        }
        return $this->get_item_attributes($item_id, $attributes);
    }

    protected function get_item_link_attributes(array $link): string {
        $item_id = $this->get_generated_id();
        $attributes = [
            'href' => (!empty($link['url'])) ? $link['url'] : 'javascript:;',
        ];
        if (!empty($link['is_external']) && $link['is_external'] === 'on') {
            $attributes['target'] = '_blank';
        }
        if (!empty($link['nofollow']) && $link['nofollow'] === 'on') {
            $attributes['rel'] = 'nofollow';
        }
        if (!empty($link['custom_attributes'])) {
            $custom_attributes = explode(',', $link['custom_attributes']);
            if (!empty($custom_attributes)) {
                foreach ($custom_attributes as $cas) {
                    $cacas = trim($cas);
                    if (empty($cas)) {
                        continue;
                    }
                    $ca = explode('|', $cas);
                    if (!empty($ca[0])) {
                        $attributes[$ca[0]] = !empty($ca[1]) ? $ca[1] : '';
                    }
                }
            }
        }
        return $this->get_item_attributes($item_id, $attributes);
    }

    public function get_woocommerce_default_image(): string {
        if (empty(\WC()->plugin_url())) {
            return Utils::get_placeholder_image_src();
        }
        return \WC()->plugin_url() . '/assets/images/placeholder.png';
    }

    protected function render_template($file_name = '', array $params = []) {
        $file = apply_filters(
            'feelshop_theme_elementor_view_file',
            trailingslashit(get_template_directory()) . 'template-parts/elementor/' . $file_name . '.php',
            $file_name
        );
        
        if (file_exists($file)) {
            require($file);
        }
        return;
    }

}
