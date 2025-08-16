<?php
/**
 * The template for displaying header top language icon.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);

if (empty($languages)) {
    return;
}
?>

    <!-- Header top language icon -->
    <div class="language" aria-label="<?php _e('Language', 'feelshop-for-woocommerce'); ?>">
        <span class="icon-language">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/language.svg" class="object-cover" alt="<?php _e('Language', 'feelshop-for-woocommerce'); ?>" />
            <svg class="arr-language" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M12 10L8 6L4 10" stroke="#3449B7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </div>
    <!-- end Header top language icon -->
