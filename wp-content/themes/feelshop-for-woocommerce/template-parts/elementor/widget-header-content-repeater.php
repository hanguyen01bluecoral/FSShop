<?php
/**
 * The template for displaying elementor widget.
 *
 * @package feelshop-for-woocommerce
 */

extract($params);
if (empty($items)) {
    return;
}
?>

    <!-- Header Content Repeater -->
    <div class="slide-shipping">
        <div class="shipping-repeater">
            <div class="shipping-repeater-block">
                <?php foreach ($items as $i => $item) {
                    $item_image = $item['image'];
                    $item_title = (!empty($item['title'])) ? $item['title'] : '';
                    $item_description = (!empty($item['description'])) ? $item['description'] : ''; ?>
                    <div class="slide-repeater">
                        <div class="slide-repeater-item">
                            <img class="repeater-img" width="30" height="30" 
                                <?php echo $this->get_item_image_attributes($item_image); ?> />
                                
                            <div class="repeater-content">
                                <h6 class="title"><?php echo $item_title; ?></h6>

                                <?php if (!empty($item_description)) { ?>
                                    <p class="desc">
                                        <?php echo $item_description; ?>
                                    </p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- end Header Content Repeater -->
