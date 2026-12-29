<?php
/**
 * Template Name: Abhay Foundation
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
			
<style type="text/css">
body
{
	padding-top: 93px!important;
}
.nav-abhay
{
	position: fixed;
	width: 100%;
	top: 0px;
	background: #fff;
	z-index: 999;
    padding: 10px;
}
.navbar-fixed, .homepage_footer, .footer_copyright
{
	display: none;
}

.email, .name
{
	margin:0px;
}

.m-20
{
	    margin-top: 20px;
}

/*.modal-body .container, .modal-body .col-md-12
{
	padding:0px;
}
*/

.cap p
{
margin: 0px;
}

.mainHeader
{
	top: 0px;
}
.back-white{
	background-color: #fff;
	}
		.padding0
	{
		padding: 0px;
	}
	.innerPageHeader
	{
		display: none;
	}
	
	.desc
	{
		  padding:20px 0px;
	}
	.desc p
	{
	text-align: center;
    font-size: 16px;
    padding: 0px 63px;
    line-height: 26px;
	}
	.gallery h2
	{
		font-size: 28px;
		padding:0px 0px 20px 0px;
		font-weight: 400;
	}
	.initi h2, .gallery h2, .help h2, .join h2
	{
		font-family: 'Oswald', sans-serif;
		    text-transform: uppercase;
	}
	.container
	{
		max-width: 1170px;
	}
	.inl
	{
		display: inline-block;
	}
	.gallery img
	{
		border-radius: 5px;
		width: 100%;
	}
	.gallery .col-md-4 
	{
    padding: 5px 5px;
	}
	
	.initi
	{
		padding:40px 0px;
		margin-top: 50px;
		background-repeat: no-repeat;
		background-size: cover;
	}
	.initi h2
	{
		text-align: center;
		font-size: 28px;
		padding: 32px 0px;
		font-weight: 400;
	}
	.int-img
	{
		text-align: center;
		padding: 0px 15px;
		margin: 20px 0px;
	}
	.bx-sh
	{
		box-shadow: 1px 3px 5px #d8d8d8;
		padding:0px;
	}
	.int-img img
	{
		width: 100%;
		border-radius: 5px;
		
	}
	.initi-padding
	{
	}
	.initi h3
	{
		color:#017CC2;
		font-size: 20px;
		margin-bottom: 0px;
		text-align: left;
		font-weight: 400;
	}
	.initi p
	{
		font-size: 16px;
		text-align: justify;
		margin-top: 10px;
	}
	.fr
	{
		float: right;
	}
	.fr1 h3
	{
		text-align: right;
	}
	.fr2
	{
		    padding: 0px 0px 27px 31px;
	}
	.fr1
	{
		padding: 0px 31px 8px 0px;
	}

	.help
	{
		padding:40px 0px;
		
		color: #fff;
	}
	.help-padding
	{
		padding:0px 120px;
	}
	.col-sm-12 {
   float: left;
}
	.help h2
	{
		text-align: center;
		font-size: 28px;
		padding: 15px 0px;
		font-weight: 400;
	}

	.help h3
	{
		color:#000;
		font-size: 21px;
		margin-bottom: 0px;
		font-weight: 400;
	}
	.help p
	{
		font-size: 16px;
		text-align: justify;
		margin-top: 10px;
	}
	.help-back
	{
		background-color: #D8E6E7;
		    padding: 20px 0px;
	}
	.help-panel
	{
		    margin-top: 30px;
		text-align: center;
	}
	.help-white
	{
		background-color: #fff;
		color: #000;
		font-size: 14px;
    	padding: 18px 0px;
	}
	.help-white .col-md-4
	{
		border-right: 1px solid #d0d0d0;
	}
	.help-white .col-md-4:last-child
	{
		border-right: 0px;
	}
	.join
	{
		padding:20px 100px;
	}
		.join h2
	{
		font-size: 28px;
		font-weight: 400;
	}
	.join p
	{
		font-size: 16px;
	}
	.btn-join
	{
	box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
    background: -webkit-linear-gradient(150deg, #ffba00, #ff7200);
    color: #fff;
    font-size: 16px;
    border: 0px;
    text-transform: uppercase;
	padding:10px 35px;
    -webkit-transition-duration: 0.8s;
    margin-top: 20px;
	}
	.btn-join:hover, .btn-join:active
	{
		color: #fff;
		background: -webkit-linear-gradient(150deg, #ffba00, #ff7200);
	}
	.back-white {
    
     min-height: 306px;
}
@media screen and (max-width: 1078px)
{
	.back-white {
   min-height: 313px;
}
}
	@media screen and (max-width: 991px)
{
	.m-20
	{
		    margin-top: 0px;
	}
	#myModal textarea
	{
		margin-top: 20px;
	}
	.modal-body .col-md-6
{
padding-right: 0px;
}
	.back-white {
    min-height: 324px;
}
	.int-img
	{
		    padding: 0px 8px;
	}
	.initi p
	{
		font-size: 14px;

	}
	.fr
	{
		float: none;
	}
	.fr2, .fr1
	{
		    padding: 0px 0px 27px 0px;
	}
	.help-padding
	{
		padding:0px 20px;
	}

}
		
	@media screen and (max-width: 857px)
{
	.back-white {
    min-height: 332px;
}

}

@media screen and (max-width: 767px)
{
	.nav-abhay .col-md-4
	{
		text-align: center;
	}
	.back-white {
    min-height: auto;
}
	.mainHeader
	{

		position: fixed;
		padding-bottom: 0px;
	}
	.initi-padding
	{
		    padding: 0px 20px;
	}
	.desc p
	{
		padding: 0px 20px;
	}
	.help-padding
	{
		padding:0px 20px;

	}
	.join
	{
		padding:20px 30px;
	}
}
</style>

  <div class="container-fluid nav-abhay">
  	<div class="container">
    <div class="col-md-4">
        <img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Abhay-Logo.png" class="img-responsive" style="width: 120px;">
        </div>
      </div>
  </div>

<div class="container-fluid padding0 text-center">
    <img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Revised banner.jpg" style="width: 100%">
</div>


<div class="container desc">
	<p></p><p>Abhay Foundation – a Kochar Group initiative is our corporate social responsibility (CSR) arm through which we carry out social initiatives. We work with the prime responsibility of uplifting lives and empowering freedom of living. We are dedicated to help those who can’t afford education, give them employment when they are ready, and fund them for entrepreneurship.</p>
<p></p> 
</div>



<div class="container gallery">
	<h2 class="text-center">Creating Moments of Joy</h2>

	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment1.jpg" class="img-responsive inl">
	</div>


	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment2.jpg" class="img-responsive inl">
	</div>


	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment3.jpg" class="img-responsive inl">
	</div>


	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment4.jpg" class="img-responsive inl">
	</div>


	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment5.jpg" class="img-responsive inl">
	</div>


	<div class="col-xs-6 col-sm-6 col-md-4 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Moment6.jpg" class="img-responsive inl">
	</div>


</div>






<div class="container-fluid initi" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/abhay/Initiative-background.jpg);">

	<div class="container initi-padding">
		<div class="col-xs-12 col-sm-12 col-md-12">
			<h2>Initiatives We Support</h2>
		</div>
				<div class="col-xs-12 col-sm-4 col-md-4 int-img">
			<div class="col-xs-12 col-sm-12 col-md-12 bx-sh">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Initiative1.jpg" class="img-responsive inl">
				<div class="col-xs-12 col-sm-12 col-md-12 back-white">
					<h3>Free Pathshala</h3>
					<p></p><p>Free Pathshala is a Gurugram-based NGO that educates the children of construction workers. Abhay Foundation takes care of the children at two locations in Gurgaon, makes frequent visits to counsel the children, and funds the compensation of a teacher who works full time for the NGO. </p>
<p></p>
				</div>
			</div>
		</div>
	

				<div class="col-xs-12 col-sm-4 col-md-4 int-img">
			<div class="col-xs-12 col-sm-12 col-md-12 bx-sh">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Initiative2.jpg" class="img-responsive inl">
				<div class="col-xs-12 col-sm-12 col-md-12 back-white">
					<h3>Seva Tirth</h3>
					<p></p><p>Seva Tirth is an orphanage and skill development center based out of Vadodara. The organisation works for the vocational training of people with special needs. Abhay Foundation is ardently supporting the initiative. We not only support vocational rehab of the disabled but also spread awareness to evict the social stigma glued to them.</p>
<p></p>
				</div>
			</div>
		</div>
	

				<div class="col-xs-12 col-sm-4 col-md-4 int-img">
			<div class="col-xs-12 col-sm-12 col-md-12 bx-sh">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Initiative3.jpg" class="img-responsive inl">
				<div class="col-xs-12 col-sm-12 col-md-12 back-white">
					<h3>Pingalwara</h3>
					<p></p><p>Pingalwara is a charitable society in Amritsar for the homeless, sick, specially abled, and the orphaned. Abhay Foundation closely works with the society to help educating the children. In its visits to Pingalwara, the members of Abhay Foundation donate clothes, food, and other utilities to the children while spending a quality time with them.</p>
<p></p>
				</div>
			</div>
		</div>
	

			</div>

</div>




<div class="container-fluid help" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/abhay/Product background.jpg');">

	<div class="container help-padding">
		<div class="col-md-12">
			<h2>Making Technology a New Paradigm of Help</h2>
			<p></p><p>Abhay Foundation will leverage technology to bring a ray of hope in the lives of people with special needs. We are taking it further with Project Drishti &amp; Project Awaaz. Project Drishti is moving towards empowering the blind to ‘see’ with Artificial Intelligence based object detection. At the same time, Project Awaaz will empower the deaf to ‘listen’ with sign-language interpreter. Both projects are steadily marching towards the edge of accomplishment.</p>
<p></p>
		</div>
			
		<div class="col-xs-12 col-sm-6 col-md-6 help-panel">
			<div class="col-xs-12 col-sm-12 col-md-12 help-back">
			<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Project-Awaaz.png" class="img-responsive inl">
			<h3>Project Drishti</h3>
			</div>
			<div class="col-xs-12 col-sm-12 col-md-12 help-white">
			
			<div class="col-xs-4 col-sm-4 col-md-4">Live Voice Assistance</div>

		
			<div class="col-xs-4 col-sm-4 col-md-4">Automated Text to Speech</div>

		
			<div class="col-xs-4 col-sm-4 col-md-4">AI Base object detection</div>

				</div>
		</div>

			
		<div class="col-xs-12 col-sm-6 col-md-6 help-panel">
			<div class="col-xs-12 col-sm-12 col-md-12 help-back">
			<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/project-Drishti.png" class="img-responsive inl">
			<h3>Project Awaaz</h3>
			</div>
			<div class="col-xs-12 col-sm-12 col-md-12 help-white">
			
			<div class="col-xs-4 col-sm-4 col-md-4">Automated Speech to Text</div>

		
			<div class="col-xs-4 col-sm-4 col-md-4">Live<br>Video</div>

		
			<div class="col-xs-4 col-sm-4 col-md-4">Sign Language Interpreter</div>

				</div>
		</div>

			</div>

</div>



<div class="container join text-center">
<h2>Join Us in the Cause</h2>
<p>If you feel fulfilled by helping the needy and think that you can help us along the way, you are invited to be a part of this noble journey with us. Let’s walk together to build a world of freedom.</p>
<a data-toggle="modal" data-target="#myModal" class="btn btn-join">Join Us</a>
</div>



<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title">Join Us</h2>
      </div>
      <div class="modal-body">
        <p><?php echo do_shortcode('[contact-form-7 id="77" title="Abhay Foundation"]')?></p>
      </div>
    </div>

  </div>
</div>


<?php get_footer(); ?>
