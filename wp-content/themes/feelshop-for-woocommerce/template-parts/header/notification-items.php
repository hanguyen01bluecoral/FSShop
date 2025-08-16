<?php
/**
 * The template for displaying header top notification items.
 *
 * @package feelshop-for-woocommerce
 */

extract($args);
?>

    <!-- Header block notification items -->
    <div class="block-popup off">
        <div class="ovelay-popup">
            <div class="popup">
                <div class="popup-header">
                    <h1 class="popup-header__title">
                        <?php echo $title; ?>
                    </h1>
                    <span class="popup-header__close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_2418_17585)">
                                <path d="M18 6L6 18" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6 6L18 18" stroke="#2D2D2D" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2418_17585">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                </div>

            <?php if (count($notifications) > 0) { ?>
                <div class="popup-content">
                <?php foreach ($notifications as $notification) { ?>
                    <a href="<?php echo esc_url($notification['url']); ?>" class="popup-content--items" title="<?php echo esc_attr($notification['title']); ?>">
                    <?php if (!empty($notification['image'])) { ?>
                        <img src="<?php echo esc_attr($notification['image']); ?>" class="object-cover image-document" alt="<?php echo esc_attr($notification['title']); ?>">
                    <?php } ?>
                        <div class="popup-content--items__content">
                            <h6 class="item-popup-title"><?php echo $notification['title']; ?></h6>
                            <p class="item-popup-desc"><?php echo $notification['desc']; ?></p>
                            <p class="item-popup-time">2 months ago</p>
                        </div>
                    </a>
                <?php } ?>
                </div>
            <?php } ?>
            </div>
        </div>
    </div>
    <!-- end Header block notification items -->
