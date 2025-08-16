<?php
/**
 * The template for displaying the header.
 *
 * @package feelshop-for-woocommerce
 */
?><!DOCTYPE html>
<!--[if IE 7 ]>    <html <?php language_attributes();?> class="ie ie7 ltie8 ltie9"> <![endif]-->
<!--[if IE 8 ]>    <html <?php language_attributes();?> class="ie ie8 ltie9"> <![endif]-->
<!--[if IE 9 ]>    <html <?php language_attributes();?> class="ie ie9"> <![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--> <html <?php language_attributes();?>> <!--<![endif]-->
<head>
    <meta charset="<?php bloginfo('charset');?>" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">

<?php wp_head();?>
</head>
<body <?php body_class();?>>

<?php wp_body_open(); ?>

<?php do_action('feelshop_before_site'); ?>

    <!-- #page -->
    <div id="page" class="site">

        <?php do_action('feelshop_before_header'); ?>

        <!-- header#masthead -->
        <header id="masthead" class="site-header" role="banner">
            <?php do_action('feelshop_header'); ?>
        </header>
        <!-- end header#masthead -->
        
        <?php do_action('feelshop_after_header'); ?>

        <!-- main content -->
        <main id="main" class="site-main" role="main">
