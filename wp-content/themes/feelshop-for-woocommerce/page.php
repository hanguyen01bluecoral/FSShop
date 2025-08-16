<?php
/**
 * The template for displaying all pages.
 *
 * @package feelshop-for-woocommerce
 */

get_header(); ?>

	<!-- #primary -->
	<div id="primary" class="content-area">

		<?php while (have_posts()) {
			the_post();

			do_action('feelshop_page_before');

			get_template_part('template-parts/content', 'page');

			do_action('feelshop_page_after');
		} ?>

	</div>
	<!-- end #primary -->

<?php get_footer();
