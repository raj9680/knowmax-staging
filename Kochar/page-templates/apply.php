<?php
/**
 * Template Name: Apply Now
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<style>
    .apply-now
    {
        width:70%;
        margin:auto;
        padding-top:40px
    }
    textarea
    {
        height:100px;
        resize:none;
    }
    @media screen and (max-width:767px)
    {
        .apply-now
        {
            width:100%
        }
    }
</style>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css">

<section class="apply-now">
<?php echo do_shortcode('[contact-form-7 id="244" title="Apply for Job"]') ?>
</section>

<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/main_new.js"></script>