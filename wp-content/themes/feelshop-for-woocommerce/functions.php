<?php
/**
 * Functions.
 *
 * @package feelshop-for-woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('theme_autoload')) {
    function theme_autoload(): void {		
        $theme_path = get_template_directory();
        if (file_exists("{$theme_path}/includes") ) {
            theme_required_files("{$theme_path}/includes/traits");
            theme_required_files("{$theme_path}/includes");
        }
    }
    spl_autoload_register('theme_autoload');
}

if (!function_exists('theme_required_files')) {
    function theme_required_files(?string $dir = ''): void {
        if (is_dir($dir)) {
            $files = scandir($dir);
            unset($files[0], $files[1]);
            foreach ($files as $file) {
                $full_path = trailingslashit($dir) . $file;
                if (is_dir($full_path)) {
                    theme_required_files($full_path);
                } else {
                    if (file_exists($full_path) && preg_match('/\.php$/', $file)) {
                        require_once $full_path;
                    }
                }
            }
        }
    }
}

$theme = new \FeelshopTheme\Includes\Theme();
$elementor = new \FeelshopTheme\Includes\Elementor();
