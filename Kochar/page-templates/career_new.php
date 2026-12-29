<?php
/**
 * Template Name: Career New
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>


<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_new.css">
<section class="career_banner"
    style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/career/career-banner.jpg);">
    <h1>Life at Kochar </h1>
</section>


<section class="career_about">
    <h2>Purpose. People. Potential</h2>
    <p>We invest in people, focus on skill. At Kochar, people from diverse backgrounds united by passion. We promote
        ideas and endorse dedication. If you have the hunger to exceed, we can match it with an opportunity.</p>
    <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-1.jpg">
    <p>At Kochar, we provide equal opportunities to grow regardless of the background. We focus on enhancing your skills
        and potential. Here we encourage entrepreneurship and give you the freedom to act. You can choose a career of
        your interest and we will offer you growth. </p>
</section>


<section class="carrers_offer">
    <h2>Careers We Offer</h2>
    <div class="flexible-center">
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/it.png">
            <h3>Information Technology</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/marketing.png">
            <h3>Marketing</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/customer-service.png">
            <h3>Customer Service</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/hr.png">
            <h3>Human Resources</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/webdesigning.png">
            <h3>Web designing</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/content.png">
            <h3>Content Writing</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/sales.png">
            <h3>Sales</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/textile.png">
            <h3>Textile designing</h3>
        </div>
        <div class="carrers_offer_single">
            <img src="<?php echo get_template_directory_uri(); ?>/images/career/finance.png">
            <h3>Finance</h3>
        </div>
    </div>
    <p class="apply_now"><a href="<?php echo esc_url( home_url( '/' ) ); ?>apply-now">Apply Now</a></p>
    <p><strong>Disclaimer:</strong> No one is ever required to pay for employment at Kochar. Be aware of fraudulent
        messages asking job seekers to set up payment to cover various costs associated with establishing employment at
        Kochar. </p>
</section>


<section class="career_cta"
    style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/career/img-2.jpg);">
    <div class="career_cta_inner">
        <h2>We’re all solution providers at Kochar</h2>
        <p>There are more than 5000 employees working with Kochar today in six locations within India. We provide a
            wealthy choice of opportunities that suits your talent. By using the leading-edge technologies and
            strategies here we are reinventing the way every job is done. </p>
    </div>
</section>

<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/main_new.js"></script>