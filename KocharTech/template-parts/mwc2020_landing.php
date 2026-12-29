<?php
/**
 * Template Name: MWC2020 Landing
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
	.header_left, .features, .footer .flexible
	{
		padding-left: 87px;
		padding-right: 87px;
		max-width: 1600px;
		margin: auto;
	}
	.header_left
	{
		padding-left: 87px;
	}
	.header_right
	{
		padding-right: 87px;
	}
	
	.banner .flexible
	{
		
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
	 background: -moz-linear-gradient( 38deg, rgb(47,59,117) 10%, rgb(49,75,120) 50%, rgb(32,16,77) 90%);
  background: -webkit-linear-gradient( 38deg, rgb(47,59,117) 10%, rgb(49,75,120) 50%, rgb(32,16,77) 90%);
  background: -ms-linear-gradient( 38deg, rgb(47,59,117) 10%, rgb(49,75,120) 50%, rgb(32,16,77) 90%);
  position: relative;
  justify-content: space-around;
  max-width: 1920px;
    margin: auto;
    display: flex;
    padding-top: 50px;
    height: 500px;
	}
	.banner_text
	{
    position: relative;
    height: auto;
    width: 600px;
	}
	.banner_text h1
	{
	    color: #ffffff;
    margin-bottom: 0px;
    padding-left: 70px;
    font-size: 44px;
    font-weight: 200;
    line-height: 55px;
    margin-top: 0px;
    padding-top: 30px;
	}
	.banner_form
	{
		width: 360px;
		
		
/*		   transform: translateY(20px);*/
		   	background-color: #fff;
		border-top: 10px solid #E803C0; 
	}
	.banner_form .wpcf7
	{
    padding: 20px;
    box-shadow: 0px 6px 8px #33333359;
    float: left;
    padding-top: 0px;
	}
	.wpcf7-validation-errors
	{
		display: none!important;
	}
	.banner_form h2
	{
		text-transform: capitalize;
		font-size: 28px;
		margin-top: 20px;
		    padding: 0px 20px;
		    margin-bottom: 10px;
	}
	.banner_form .col-md-12
	{
		padding: 0px;
		margin-bottom: 20px;
	}
	.banner_form .col-md-12.submit-row
	{
		margin-bottom: 0px;
	}
	.banner_form .col-md-6
	{
		padding-left: 0px;
		padding-right: 15px;
		
	}
	.banner_form .col-md-6:nth-child(even)
	{
		padding-right: 0px;
	}
	.banner_full
	{
		
padding: 6px;
    position: absolute;
    width: 550px;
    bottom: 0;
    padding-top: 20px;
	}

	  .banner_inner
	  {
    position: relative;
     padding-left: 52px;
    padding-right: 11px;
    padding-top: 4px;
    padding-bottom: 19px;
	  }
	.banner_full img
	{
		position: absolute;
		bottom: 0;
	}
	.banner_text h2
	{
		color: #FF3F94;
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
		font-size: 36px;
		margin-bottom: 40px;
		font-weight:  700;
		color: #2F4773;
	}
	.features_single
	{
	width: 17.6%;
    box-shadow: 0px 8px 11px #0000001f;
    margin-right: 3%;
    padding: 10px 20px;
	}
	.footer
	{
	    padding-top: 40px;
    padding-bottom: 40px;
    color: #ccc;
    background-size: cover;
    background-size: cover;
	}
	.footer_right a
	{
		    padding-left: 8px;
    color: #fff;
	}
	
	.features_single p
	{
		padding-top: 10px;
		color: #796F91;
		 font-size: 19px;
    font-weight: 500;
    line-height: 22px;
	}
	.features_single:last-child
	{
		margin-right: 0px
	}

	.banner_form input[type=text],.banner_form input[type=email], .banner_form input[type=tel] 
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
    padding: 0px 6px;
	}
	.banner_form .wpcf7-submit
	{
	background: #DA043A;
	background: -webkit-linear-gradient(#DA043A, #CE1273);
    color: #fff;
    border-radius: 0px;
    padding: 8px 42px;
    font-weight: 600;
    border-radius: 5px;

	}
	.back_privacy
	{
		display: none;
	}
	@media screen and (max-width:1200px)
	{
	
	header, .features, .footer .flexible
	{
		padding-left: 20px;
		padding-right: 20px;
	}
		.header_right
	{
		padding-right: 20px;
	}
	
	.header_left
	{
		padding-left: 20px;
	}
	.banner_text {
    padding-right: 3%;
}
	}
	@media screen and (max-width:991px)
	{
		.banner
		{
			height: auto;
		}
		.banner_inner
		{
			padding-left: 20px;
    padding-right: 11px;
    padding-top: 4px;
    padding-bottom: 19px;
		}
		.banner_text
		{
			width: 50%;
			padding-left: 2%;
		}
		.banner_text h1
		{
			padding-left: 0px;
		}
.banner_full img
{
	display: none;
}
		.banner_full
		{
			    padding: 6px;
   
    width: auto;
  

    background: #282591c7;
    border-radius: 5px;
		}
		.features_single
		{
			    width: 30.6%;
			    margin-bottom: 40px;
		}
		.features_single:nth-child(3n)
		{
			    margin-right: 0px;
		}
		.banner_form
		{
			width: 40%;
		}
		.banner_text h1
		{
			font-size: 36px;
		}
		.banner_full
{
	position: unset;
}
	}
	@media screen and (max-width:767px)
	{
		.banner_form .wpcf7-submit
		{
			margin-top: 20px;
		}
		.banner_form select
		{
			background-color: #fff;
		}
		.banner_text h2
		{
			margin-top: 10px;
		}
		.header_left
		{
			padding-left: 0px;
			padding-right: 0px;
		}
		.header_right {
    padding-right: 0px;
}
		.banner
		{
			display: block;
			background-size: auto!important;
			    background-color: #6450ef;
		}

		.banner_form .col-md-6
		{
			padding-right: 0px!important;
			margin-bottom: 15px;
		}
			.banner_form .col-md-12
			{
				margin-bottom: 0px
			}
			.banner_form .col-md-12:nth-of-type(5), .banner_form .col-md-12:nth-of-type(6)
			{
				margin-bottom: 15px;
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
		.banner_form .wpcf7
		{
			float: none;
		}
		.banner
		{
			height: auto;
			padding-top: 30px;
			display: block;
		}
		.banner_text h1
		{
			padding-bottom: 20px;
		}
		header img {
 	   width: 124px;
		}
		.banner_text
		{
			width: 100%;
			padding-right: 20px;
			padding-left: 20px;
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
			width: 46%;
			margin-bottom: 30px;
			margin-right: 8%;
		}
		.features_single:last-child
		{
			margin-bottom: 0px;
		
		}
		 .features_single:nth-child(2n)
		{
				margin-right: 0%;
		}
		.features_single:nth-child(3n)
		{
			    margin-right: 8%;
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
		<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/MWC-Logo.png">
	</div>
</header>

<section class="banner" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/mwc2020/Banner.jpg');    background-repeat: no-repeat;
    background-size: cover;">

		<div class="banner_text">
			<h1>STRENGTHENING <b>CX</b><br>WITH <b>DIGITALIZATION</b></h1>
			<div class="banner_full" >
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/MWC_Banner-Shape.png" class="img-responsive">
			<div class="banner_inner">
				<h2>Hola Innovators!!</h2>
				<p>We are returning with all new avatar of digitalization to the world’s largest exhibition of mobile industry in Barcelona. Our digital solution experts are eager to showcase you our innovative and comprehensive product portfolios at Hall No. 6, Booth 6M50 of the GSMA Mobile World Congress (MWC) 2020.</p>
			</div>
			</div>
		</div>
		<div class="banner_form">
			<h2>Meet us @MWC 2020</h2>
			<?php echo do_shortcode('[contact-form-7 id="2813" title="Landing Com"]'); ?>
		</div>

</section>

<section class="features">
	<h2>DIGITAL ENGAGEMENT SOLUTIONS</h2>
	<div class="flexible">
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/Self-care.png">
			<p>Self Care<br>Solutions</p>
		</div>

		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/KM.png">
			<p>Knowledge<br>Management</p>
		</div>

		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/Contact-Center.png">
			<p>Contact Center<br>Software</p>
		</div>

		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/VA.png">
			<p>Virtual<br>Assistants</p>
		</div>
		
		
		<div class="features_single">
			<img src="<?php echo get_template_directory_uri(); ?>/images/mwc2020/IoT.png">
			<p>Internet<br>of Things</p>
		</div>
		
	</div>
</section>

<div class="footer" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/mwc2020/Footer_BG.jpg)">
	<div class="flexible">
	<div class="footer_left">
	Copyright &copy; 2019 KocharTech. All Rights Reserved.
	</div>
	<!-- <div class="footer_right">
		<img src="<?php echo get_template_directory_uri(); ?>/images/km_africacom/Email.png"><a href="mailto:sales@kochartech.com">sales@kochartech.com</a>
	</div> -->
	</div>
</div>

<?php get_footer(); ?>