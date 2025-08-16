<?php
/**
 * The template for displaying the footer.
 *
 * @package feelshop-for-woocommerce
 */
?>
        
        </main>
        <!-- end main content -->

        <?php do_action('feelshop_before_footer'); ?>

        <!-- footer#colophon -->
        <footer id="colophon" class="site-footer footer" role="contentinfo">
            <div class="footer-container container">
                <?php do_action('feelshop_footer'); ?>                
            </div>
        </footer>
        <!-- end footer#colophon -->
        
        <?php do_action('feelshop_after_footer'); ?>

    </div>
    <!-- end #page -->

<?php do_action('feelshop_after_site'); ?>

<?php wp_footer(); ?>
</body>
</html>
