<?php
/**
 * The template for displaying footer copyright.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

    <div class="line-bottom"></div>
    <div class="copyright">
        <p class="copyright-text">
            <?php echo esc_html($copyright_label); ?>
        </p>
    <?php if (!empty($policy_url)) { ?>
        <a href="<?php echo esc_attr($policy_url); ?>" class="copyright-text" title="<?php echo esc_attr($policy_label); ?>">
            <?php echo esc_html($policy_label); ?>
        </a>
    <?php } ?>
    </div>
