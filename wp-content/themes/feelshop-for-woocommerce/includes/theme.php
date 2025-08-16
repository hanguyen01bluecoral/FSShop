<?php
/**
 * Theme object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

class Theme {

    const THEME_MENU_HEADER = 'header-menu';
    const THEME_MENU_FOOTER_SEARCH = 'footer-search-menu';
    const THEME_MENU_FOOTER_1 = 'footer-1-menu';
    const THEME_MENU_FOOTER_2 = 'footer-2-menu';
    const THEME_MENU_FOOTER_3 = 'footer-3-menu';
    const THEME_MENU_FOOTER_4 = 'footer-4-menu';

    /** @var string $domain */
    public $domain;
    /** @var string $template_dir */
    public $template_dir;
    /** @var string $template_uri */
    public $template_uri;
    /** @var \FeelshopTheme\Includes\Cart $cart */
    public $cart;
    /** @var \FeelshopTheme\Includes\Options $options */
    public $options;
    /** @var \FeelshopTheme\Includes\Product $product */
    public $product;
    /** @var \FeelshopTheme\Includes\User $user */
    public $user;

    /**
    * Class Construct
    */
    public function __construct() {
        $this->domain = 'feelshop-for-woocommerce';
        $this->template_dir = get_template_directory();
        $this->template_uri = get_template_directory_uri();
        $this->options = new Options($this);
        $this->hooks();
    }

    function hooks(): void {
        $this->user = new User($this);
        $this->product = new Product($this);
        $this->cart = new Cart($this);
        // init theme
        add_action('after_setup_theme', [$this, 'after_setup_theme']);
        add_action('init', [$this, 'init']);
        // admin bar menu
        add_action('admin_bar_menu', [$this, 'admin_bar_menu'], 50, 1);
        // enqueue admin assets
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        // enqueue assets
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        // walker menu
        add_filter('nav_menu_css_class', [$this, 'get_walker_footer_nav_menu_css_class'], 10, 4);
        add_filter('nav_menu_link_attributes', [$this, 'get_walker_footer_nav_menu_link_attributes'], 10, 4);
        add_filter('walker_nav_menu_start_el', [$this, 'get_walker_header_menu_start_el'], 10, 4);
        // header placements
        add_action('feelshop_header', [$this, 'register_placement_header_top'], 10);
        add_action('feelshop_header', [$this, 'register_placement_header_menu'], 20);
        add_action('feelshop_header_top', [$this, 'register_placement_header_notification'], 10);
        add_action('feelshop_after_header_top', [$this, 'register_placement_header_notification_items'], 10);
        add_action('feelshop_header_top', [$this, 'register_placement_header_account'], 15);
        add_action('feelshop_header_top', [$this, 'register_placement_header_cart'], 20);
        add_action('feelshop_header_top', [$this, 'register_placement_header_language'], 25);
        add_action('feelshop_after_header_top', [$this, 'register_placement_header_language_switcher'], 25);
        // footer placements
        add_action('feelshop_footer', [$this, 'register_placement_footer_top_search'], 10);
        add_action('feelshop_footer', [$this, 'register_placement_footer_menus'], 15);
        add_action('feelshop_footer', [$this, 'register_placement_footer_copyright'], 20);
        add_action('feelshop_footer', [$this, 'register_placement_footer_info'], 25);
        return;
    }

    function enqueue_admin_assets(): void {
        wp_enqueue_style($this->domain . '-admin');
        return;
    }

    function enqueue_assets(): void {
        wp_enqueue_style($this->domain);
        wp_enqueue_script($this->domain);
        return;
    }

    function after_setup_theme(): void {
        // Theme support
        add_theme_support('automatic-feed-links');
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('menus');
        // Woocommerce
        add_theme_support('woocommerce');	
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
        // Rank Math
        add_theme_support('rank-math-breadcrumbs');	
        // Post types support
        add_post_type_support('page', 'excerpt');
        // Textdomain
        load_theme_textdomain('feelshop-for-woocommerce', $this->template_dir . DIRECTORY_SEPARATOR  . 'languages');
    }

    function init(): void {
        global $theme, $theme_options;
        $theme = $this;
        if (empty($theme_options)) {
            $theme_options = $this->options->get_options();
        }
        // register theme assets
        $this->register_assets();
        // register wp menus
        $this->register_menus();
        return;
    }

    function admin_bar_menu(\WP_Admin_Bar $menu): void {
        $theme = wp_get_theme();
        $theme_name = $theme->get('Name');
        $menu->add_menu([
            'id' => $this->domain,
            'parent' => 'root-default',
            'title' => 'Feelshop',
            'href' => admin_url('themes.php'),
            'meta' => [
                'title' => $theme_name,
            ],
        ]);
        $menu->add_node([
            'id' => $this->domain . '-child',
            'parent' => $this->domain,
            'href' => admin_url('themes.php'),
            'title' => $theme_name,
        ]);
        return;
    }

    function can_display_item(string $name): bool {
        return (int) $this->options->get_option_by_name($name) === 1;
    }

    function get_header_notifications(): array {
        global $theme_options;
        $notifications = !empty($theme_options['notifications']) ? $theme_options['notifications'] : [];
        return apply_filters('feelshop_get_header_notifications', $notifications);
    }

    function get_languages(): array {
        $languages = [];
        $current_locale = get_locale();
        // translatepress
        if (function_exists('trp_custom_language_switcher')) {
            $ls = trp_custom_language_switcher();
            if (!empty($ls)) {
                foreach ($ls as $code => $l) {
                    $languages[] = [
                        'code' => $code,
                        'flag' => $l['flag_link'],
                        'name' => $l['language_name'],
                        'name_short' => $l['short_language_name'],
                        'url' => $l['current_page_url'] ?? 'javascript:;',
                        'active' => ($code === $current_locale),
                    ];
                }
            }
        }
        // wpml
        if (function_exists('icl_get_languages')) {
            $ls = icl_get_languages('skip_missing=0&orderby=code');
            if (empty($ls)) {
                foreach ($ls as $l) {
                    $languages[] = [
                        'code' => $l['language_code'],
                        'flag' => $l['country_flag_url'],
                        'name' => $l['native_name'],
                        'name_short' => $l['native_name'],
                        'url' => $l['url'] ?? 'javascript:;',
                        'active' => ((int) $l['active'] === 1),
                    ];
                }
            }
        }
        return apply_filters('feelshop_get_languages', $languages);
    }

    function get_walker_footer_nav_menu_css_class(array $classes, \WP_Post $menu_item, object $menu, int $depth): array {
        switch ($menu->theme_location) {
            case self::THEME_MENU_FOOTER_SEARCH:
                $classes[] = 'top-search-item';
                break;
        }
        return $classes;
    }

    function get_walker_footer_nav_menu_link_attributes(array $attributes, \WP_Post $menu_item, object $menu, int $depth): array {
        switch ($menu->theme_location) {
            case self::THEME_MENU_FOOTER_1:
            case self::THEME_MENU_FOOTER_2:
            case self::THEME_MENU_FOOTER_3:
            case self::THEME_MENU_FOOTER_4:
                $attributes['class'] = 'popular-link link';
                break;
            case self::THEME_MENU_FOOTER_SEARCH:
                $attributes['class'] = 'top-search-link';
                break;
        }
        return $attributes;
    }

    function get_walker_header_menu_start_el(string $output, \WP_Post $menu_item, int $depth, object $menu): string {
        if ($menu->theme_location !== self::THEME_MENU_HEADER) {
            return $output;
        }
        $menu_item_classes = !empty($menu_item->classes) ? (array) $menu_item->classes : [''];
        $has_children = in_array('menu-item-has-children', $menu_item_classes);
        ob_start(); ?>

            <div class="menu-item-wrapper">
                <?php echo $output; ?>
                <?php if ($has_children) { ?>
                    <span class="menu-item-arrow"></span>
                <?php } ?>
            </div>
            <?php if ($has_children) { ?>
                <div class="menu-overlay"></div>
            <?php } ?>
            
        <?php return ob_get_clean();
    }

    function register_assets(): void {
        // styles
        wp_register_style($this->domain, $this->template_uri . '/style.css', [], '', 'all');
        wp_register_style($this->domain . '-admin', $this->template_uri . '/assets/css/admin.css', [], '', 'all');
        // scripts
        wp_register_script($this->domain, $this->template_uri . '/assets/js/scripts.js', ['jquery'], '', true);
        return;
    }

    function register_menus(): void {
        register_nav_menus([
            self::THEME_MENU_HEADER => __('Header menu', 'feelshop-for-woocommerce'),
            self::THEME_MENU_FOOTER_SEARCH => __('Footer Top search menu', 'feelshop-for-woocommerce'),
            self::THEME_MENU_FOOTER_1 => __('Footer menu 1', 'feelshop-for-woocommerce'),
            self::THEME_MENU_FOOTER_2 => __('Footer menu 2', 'feelshop-for-woocommerce'),
            self::THEME_MENU_FOOTER_3 => __('Footer menu 3', 'feelshop-for-woocommerce'),
            self::THEME_MENU_FOOTER_4 => __('Footer menu 4', 'feelshop-for-woocommerce'),
        ]);
        return;
    }

    function register_placement_header_menu(): void {
        get_template_part('template-parts/header/content', 'menu');
        return;
    }

    function register_placement_header_top(): void {
        get_template_part('template-parts/header/content', 'top');
        return;
    }

    function register_placement_header_notification(): void {
        global $theme_options;
        if (!$this->can_display_item('notification_enabled')) {
            return;
        }
        get_template_part('template-parts/header/notification', 'icon', [
            'title' => $theme_options['notification_label'],
            'count' => count($this->get_header_notifications()),
        ]);
        return;
    }

    function register_placement_header_notification_items(): void {
        global $theme_options;
        if (!$this->can_display_item('notification_enabled')) {
            return;
        }
        get_template_part('template-parts/header/notification', 'items', [
            'title' => $theme_options['notification_label'],
            'notifications' => $this->get_header_notifications(),
        ]);
        return;
    }

    function register_placement_header_account(): void {
        get_template_part('template-parts/header/account', 'icon', []);
        return;
    }

    function register_placement_header_cart(): void {
        get_template_part('template-parts/header/cart', 'icon', []);
        return;
    }

    function register_placement_header_language(): void {
        $languages = $this->get_languages();
        if (empty($languages)) {
            return;
        }
        get_template_part('template-parts/header/language', 'icon', [
            'languages' => $languages,
        ]);
        return;
    }

    function register_placement_header_language_switcher(): void {
        $languages = $this->get_languages();
        if (empty($languages)) {
            return;
        }
        get_template_part('template-parts/header/language', 'switcher', [
            'languages' => $languages,
        ]);
        return;
    }

    function register_placement_footer_top_search(): void {
        if (!has_nav_menu(self::THEME_MENU_FOOTER_SEARCH)) {
            return;
        }
        get_template_part('template-parts/footer/menu', 'top-search', [
            'menu' => self::THEME_MENU_FOOTER_SEARCH,
        ]);
        return;
    }

    function register_placement_footer_menus(): void {
        $placements = [
            self::THEME_MENU_FOOTER_1,
            self::THEME_MENU_FOOTER_2,
            self::THEME_MENU_FOOTER_3,
            self::THEME_MENU_FOOTER_4,
        ];
        $menus = [];
        foreach ($placements as $placement) {
            if (!has_nav_menu($placement)) {
                continue;
            }
            $menus[] = $placement;
        }
        if (empty($menus)) {
            return;
        }
        ob_start(); ?>

            <div class="footer-popular">
            <?php foreach ($menus as $menu) {
                get_template_part('template-parts/footer/menu', 'popular', [
                    'menu' => $menu,
                ]);
            } ?>
            </div>

        <?php $footer_menus = ob_get_clean();
        echo apply_filters('feelshop_footer_menus', $footer_menus, $menus);
        return;
    }

    function register_placement_footer_copyright(): void {
        global $theme_options;
        if (!$this->can_display_item('copyright_enabled')) {
            return;
        }
        $policy_id = $theme_options['policy_id'];
        $args = array_merge([
            'copyright_label' => __('Copyright © 2023', 'feelshop-for-woocommerce'),
            'policy_label' => __('Terms and Policies', 'feelshop-for-woocommerce'),
        ],[
            'copyright_label' => $theme_options['copyright_label'],
            'policy_id' => $policy_id,
            'policy_url' => get_permalink($policy_id),
            'policy_label' => $theme_options['policy_label'],
        ]);
        get_template_part('template-parts/footer/copyright', '', $args);
        return;
    }

    function register_placement_footer_info(): void {
        global $theme_options;
        if (!$this->can_display_item('footer_info_enabled')) {
            return;
        }
        get_template_part('template-parts/footer/info', '', [
            'content' => $theme_options['footer_info_content'],
        ]);
        return;
    }

}
