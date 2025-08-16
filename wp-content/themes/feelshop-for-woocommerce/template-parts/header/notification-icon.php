<?php
/**
 * The template for displaying header top notification icon.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

    <!-- Header top notification icon -->
    <div class="document" aria-label="<?php echo esc_attr($title); ?>">
        <span class="icon-document" data-popup-element data-name="popup-contact" title="<?php echo esc_attr($title); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/document.svg" class="object-cover" alt="<?php echo esc_attr($title); ?>" />
        </span>
        <?php if ($count > 0) { ?>
            <div class="number-doc">
                <span><?php echo $count; ?></span>
            </div>
        <?php } ?>
    </div>
    <!-- end Header top notification icon -->
