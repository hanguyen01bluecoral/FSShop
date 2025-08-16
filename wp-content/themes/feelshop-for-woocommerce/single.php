<?php
/**
 * The template for displaying all single posts.
 *
 * @package feelshop-for-woocommerce
 */

get_header(); ?>

	<!-- #primary -->
	<div id="primary" class="content-area">

		<?php while (have_posts()) {
			the_post();

			do_action('feelshop_single_before');

			get_template_part('template-parts/content', 'single');

			do_action('feelshop_single_after');
		} ?>

	</div>
	<!-- end #primary -->

<?php get_footer();
