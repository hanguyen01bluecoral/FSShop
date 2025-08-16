<?php
/**
 * The template for displaying footer top search menu.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

    <div class="box-top-search">
        <h6 class="top-search-title">
            <?php echo wp_get_nav_menu_name($menu); ?>
        </h6>

        <?php wp_nav_menu([
            'container_class' => 'top-search-wrapper',
            'depth' => 1,
            'menu_id' => $menu,
            'menu_class' => 'top-search-container menu',
            'theme_location' => $menu,
        ]); ?>
    </div>
