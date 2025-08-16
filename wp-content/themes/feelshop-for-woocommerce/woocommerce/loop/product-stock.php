<?php
/**
 * The template for displaying product loop stock content.
 *
 * @package feelshop-for-woocommerce
 */

if (empty($quantity) || $quantity < 0) {
    return;
}

?>

    <div class="available">
        <div class="available-content">
            <div class="available-icon">
                <svg class="icon-fire" xmlns="http://www.w3.org/2000/svg" width="17" height="23" viewBox="0 0 17 23" fill="none">
                    <g clip-path="url(#clip0_654_8159)">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M3.42922 10.2735C2.89221 5.3902 5.7012 1.95549 10.9668 0C7.74164 4.2501 13.7155 8.8546 14.0449 13.2689C14.817 11.9309 15.2553 10.144 15.3421 7.75722C19.2901 14.0501 16.0172 24.3344 7.32815 22.8565C6.53039 22.7212 5.76185 22.4653 5.06104 22.0843C1.89302 20.3645 0 16.6195 0 13.0426C0 10.7629 0.959792 8.72732 2.20203 7.11003C2.36805 8.69449 2.72133 9.87642 3.42922 10.2735Z" fill="#E20919"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.16073 16.7527C5.1943 14.1595 5.328 9.97278 8.03472 8.50391C8.05375 13.3175 12.6198 13.9296 11.7729 19.0684C12.5539 18.1514 12.9466 16.6839 13.017 15.5267C14.2548 18.4671 13.2844 20.8211 11.5202 22.0197C6.15675 25.6626 1.53797 18.2764 4.60904 14.2274C4.70112 15.13 5.76628 16.5265 6.16073 16.7527Z" fill="url(#paint0_linear_654_8159)"/>
                    </g>
                    <defs>
                        <linearGradient id="paint0_linear_654_8159" x1="7.23917" y1="12.884" x2="7.23917" y2="22.5193" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FB6404"/>
                            <stop offset="1" stop-color="#F2BE10"/>
                        </linearGradient>
                        <clipPath id="clip0_654_8159">
                            <rect width="17" height="23" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </div>
            <span class="available-desc">
                <?php echo sprintf(__('Available: %s', 'feelshop-for-woocommerce'), $quantity); ?>
            </span>
        </div>
    </div>