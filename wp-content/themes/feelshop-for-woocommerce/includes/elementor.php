<?php
/**
 * Elementor object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

class Elementor {

    /**
    * Class Construct
    */
    public function __construct() {
        $this->hooks();
    }

    function hooks(): void {
        // register feelshop category
        add_action('elementor/elements/categories_registered', [$this, 'register_category']);
        // register widgets
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        return;
    }

    function register_category(\Elementor\Elements_Manager $manager): void {
        $manager->add_category('feelshop', [
            'title' => esc_html__('Feelshop Widgets', 'feelshop-for-woocommerce'),
            'icon' => 'fa fa-shop',
        ]);
        return;
    }

    function register_widgets(\Elementor\Widgets_Manager $manager): void {
        theme_required_files(get_template_directory() . '/elementors');
        $manager->register(new \FeelshopTheme\Elementors\WidgetHeaderImageSlider());
        $manager->register(new \FeelshopTheme\Elementors\WidgetHeaderContentRepeater());
        $manager->register(new \FeelshopTheme\Elementors\WidgetProductCategory());
        $manager->register(new \FeelshopTheme\Elementors\WidgetContentList());
        $manager->register(new \FeelshopTheme\Elementors\WidgetCategories());
        $manager->register(new \FeelshopTheme\Elementors\WidgetHotSales());
        $manager->register(new \FeelshopTheme\Elementors\WidgetArticles());
        return;
    }

}
