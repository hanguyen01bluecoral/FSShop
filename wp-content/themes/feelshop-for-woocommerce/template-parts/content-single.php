<?php
/**
 * The template for displaying content single.
 *
 * @package feelshop-for-woocommerce
 */
?>

    <!-- #post-<?php the_ID(); ?> -->
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <h1><?php the_title(); ?></h1>

        <?php the_content(); ?>

    </article>
    <!-- end #post-<?php the_ID(); ?> -->
