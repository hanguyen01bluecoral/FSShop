<?php
/**
 * The template for displaying footer popular menu.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

    <div class="popular-items">
        <h6 class="popular-title">
            <?php echo wp_get_nav_menu_name($menu); ?>
        </h6>
        
        <?php wp_nav_menu([
            'container_class' => 'popular-content-wrapper',
            'depth' => 1,
            'menu_id' => $menu,
            'menu_class' => 'popular-content menu',
            'theme_location' => $menu,
        ]); ?>
    </div>