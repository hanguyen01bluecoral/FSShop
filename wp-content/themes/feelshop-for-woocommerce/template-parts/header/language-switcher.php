<?php
/**
 * The template for displaying header top language switcher.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);

if (empty($languages)) {
    return;
}
?>

    <div class="block-language">
		<div class="ovelay-language"></div>
		<div class="box-language">
        <?php foreach ($languages as $language) { ?>
			<a href="<?php echo esc_attr($language['url']); ?>" title="<?php echo esc_attr($language['name']); ?>"
                class="language-item <?php echo $language['active'] ? 'active' : ''; ?>">
				<?php echo $language['name']; ?>
			</a>		
        <?php } ?>
		</div>
	</div>
    