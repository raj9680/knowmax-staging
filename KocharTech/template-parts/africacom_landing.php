<?php
/**
 * Template Name: AfricaCom Landing
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<style type="text/css">
.navbar-fixed, .accelerate_cta, footer, .footer_copyright 
{
	display: none;
}
	header, .banner .flexible, .features, .footer .flexible
	{
		padding-left: 87px;
		padding-right: 87px;
		max-width: 1600px;
		margin: auto;
	}
	.header_left
	{
		float: left;
	}
	.header_right
	{
		float: right;
	}
	header img
	{
		margin-left: 0px;
		width: auto;
	}
	header
	{
	position: fixed;
    width: 100%;
    top: 0px;
	}
	.banner
	{
	padding-top: 40px;
	background-repeat: no-repeat;
	background-size: cover;
	height: 350px;
	}
	.banner_text
	{
		width: 60%;
		padding-right: 13%;
	}
	.banner_text h1
	{
		color: #ffffff;
		margin-bottom: 20px;
	}
	.banner_form
	{
		width: 360px;
		padding: 20px;
		box-shadow: 0px 3px 8px #33333359;
	}
	.banner_form h2
	{
		text-transform: capitalize;
		font-size: 28px;
		margin-top: 0px;
	}
	.banner_form .col-md-12
	{
		padding: 0px;
	}
	.banner_form .col-md-6
	{
		padding-left: 0px;
		padding-right: 15px;
		margin-bottom: 20px;
	}
	.banner_form .col-md-6:nth-child(even)
	{
		padding-right: 0px;
	}
	.banner_full
	{
		background: #37363C;
		padding: 15px;
	}
	.banner_text h2
	{
		color: #FCBF26;
		text-transform: capitalize;
		margin-top: 0px;
		margin-bottom: 10px;
	}
	.banner_text span
	{
		color: #FCBF26;
		font-weight: 600;
	}
	.banner_text p
	{
		color: #ffffff;
		margin-bottom: 0px;
	}
	.features
	{
		margin-top: 100px;
		text-align: center;
		margin-bottom: 70px;
	}
	.features h2
	{
		margin-top: 0px;
		font-size: 26px;
		margin-bottom: 40px;
		font-weight:  700;
	}
	.features_single
	{
		width: 20%;
	}
	.footer
	{
		padding-top: 20px;
		padding-bottom: 20px;
		color: #fff;
	}
	.footer_right a
	{
		    padding-left: 8px;
    color: #fff;
	}
	.footer .flexible
	{
		justify-content:space-between;
	}
	.features_single p
	{
		padding-top: 10px;
		color: #000;
		font-weight: 600;
	}
	.banner_form
	{
		background-color: #fff;
		border-top: 10px solid #EB7907; 
	}
	.banner_form input[type=text],.banner_form input[type=email]
	{
		border: 0px;
    border-radius: 0px;
    box-shadow: none;
    border-bottom: 1px solid #bbb;
	}
	.banner_form textarea
	{
		border: 0px;
    border-radius: 0px;
    box-shadow: none;
    border-bottom: 1px solid #bbb;
    resize: none;
	}
	.banner_form select
	{
	width: 100%;
    height: 38px;
    border: 0px;
    border-bottom: 1px solid #bbb;
	}
	.banner_form .wpcf7-submit
	{
	background: #eb7907;
    color: #fff;
    border-radius: 0px;
    padding: 8px 35px;
    font-weight: 600;
	}
	@media screen and (max-width:1200px)
	{
	header, .banner .flexible, .features, .footer .flexible
	{
		padding-left: 20px;
		padding-right: 20px;
	}
	.banner_text {
    padding-right: 3%;
}
	}
	@media screen and (max-width:991px)
	{
		.banner_form
		{
			width: 40%;
		}
		.banner_text h1
		{
			font-size: 28px;
		}
	}
	@media screen and (max-width:767px)
	{
		.banner_form .col-md-6
		{
			padding-right: 0px!important;
		}
		.footer_left, .footer_right
		{
			width: 100%;
			text-align: center;
		}
		.banner_form
		{
			margin-top: 20px;
		}
		.banner
		{
			height: auto;
		}
		header img {
    width: 124px;
}
		.banner_text
		{
			width: 100%;
			padding-right: 0px;
		}
		.features_single p
		{
			font-size: 15px;
		}
		.banner_form
		{
			width: 100%;
		}
		.features_single
		{
			width: 50%;
			margin-bottom: 30px;
		}
		.features_single:last-child
		{
			margin-bottom: 0px;
		}
	}
	@media screen and (max-width:500px)
	{
		
	}
</style>
<header>
	<div class="header_left">
		<img src="<?php echo get_template_directory_uri(); ?>/images/logo.png">
	</div>
	<div class="header_right">
		<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Africa_logo.png">
	</div>
</header>

<section class="banner" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/km_africacom/Banner_img.jpg)">
	<div class="flexible">
		<div class="banner_text">
			<h1>Customer Engagement Transforms Customer Experience</h1>
			<div class="banner_full">
				<h2>Hallo Innovators!!</h2>
				<p>We are going to be the part of AfricaCom 2019 with all new avatar of digitalization. Our digital solution experts are eager to showcase you our innovative and comprehensive product portfolio at <span>B103</span></p>
			</div>
		</div>
		<div class="banner_form">
			<h2>Get Your Free Pass</h2>
			<?php echo do_shortcode('[contact-form-7 id="2813" title="Landing Com"]'); ?>
		</div>
	</div>
</section>

<section class="features">
	<h2>Our Solution Portfolio that helps achieve business goals:</h2>
	<div class="flexible">
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/KM.png">
			<p>Knowledge<br>Management</p>
		</div>
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/CX.png">
			<p>Customer Experience<br>Management (CEM)</p>
		</div>
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Omni.png">
			<p>Omni-Channel<br>Distribution</p>
		</div>
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Device-Manage.png">
			<p>Device<br>Management</p>
		</div>
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Self-service.png">
			<p>Self Service &<br>Self Healing</p>
		</div>
	</div>
</section>

<div class="footer" style="background: url(<?php echo get_template_directory_uri(); ?>/images/km_africacom/Footer_img.jpg)">
	<div class="flexible">
	<div class="footer_left">
	Copyright &copy; 2019 KocharTech. All Rights Reserved.
	</div>
	<div class="footer_right">
		<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Email.png"><a href="mailto:sales@kochartech.com">sales@kochartech.com</a>
	</div>
	</div>
</div>

<?php get_footer(); ?>