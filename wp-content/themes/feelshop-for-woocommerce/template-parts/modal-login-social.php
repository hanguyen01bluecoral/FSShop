<?php
/**
 * The template for displaying social area at login modal.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);

if (!class_exists('NextendSocialLogin')) {
    return;
}

$enabled_providers = \NextendSocialLogin::$enabledProviders;
if (empty($enabled_providers)) {
    return;
}
?>

    <p class="line-div">
        <?php _e('Or', 'feelshop-for-woocommerce'); ?>
        <div class="line-or"></div>
    </p>

    <ul>
    <?php if (!empty($enabled_providers['facebook'])) {
        $facebook_url = $enabled_providers['facebook']->getLoginUrl();
        $facebook_button = $enabled_providers['facebook']->settings->get('login_label'); ?>
        <li>
            <a href="<?php echo esc_attr($facebook_url); ?>" title="<?php echo esc_attr($facebook_button); ?>">
                <?php echo $facebook_button; ?>
            </a>
        </li>
    <?php } ?>
    <?php if (!empty($enabled_providers['google'])) {
        $google_url = $enabled_providers['google']->getLoginUrl();
        $google_button = $enabled_providers['google']->settings->get('login_label'); ?>
        <li>
            <a href="<?php echo esc_attr($google_url); ?>" title="<?php echo esc_attr($google_button); ?>">
                <?php echo $google_button; ?>
            </a>
        </li>
    <?php } ?>
    </ul>
