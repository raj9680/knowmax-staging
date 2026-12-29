<?php
/**
 * Template Name: Abhay Foundation
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/gallery.css">
			
<style type="text/css">
.initi
{
	padding: 0px 87px;
	padding-bottom: 30px;
}
.transform, .navbar-fixed
{
	display: none;
}
.abhay_g a
{
	height: 254px;
    overflow: hidden;
    display: block;
}
.help
{
	background:#0CB6D4;
	padding-left: 87px;
	padding-right: 87px;
}
.modal-header {
    height: 63px;
    width: 100%;
    border-bottom: 0px;
    color: #000;
    padding-bottom: 0px;
    font-family: 'Oswald', sans-serif;
    text-transform: uppercase;
}
.modal-body {
    padding: 0px 15px;
}
.modal-body .col-md-6 {
    padding-left: 0px;
    margin-bottom: 20px;
}
.purpose, .message
{
	 margin-bottom:20px;
}
#myModal input[type='text'], #myModal input[type='email'], #myModal input[type='tel'] {

    border: 0px;
    border-bottom: 1px solid rgba(10,24,74,.4);
    box-shadow: none;
    border-radius: 0px;
}
#myModal textarea {
    resize: none;
    border: 1px solid rgba(10,24,74,.4);
    border-radius: 0px;
}
.abhay_modal .row .col-md-6:nth-of-type(2)
{
	padding-right: 0px;
}
.abhay_modal select{
    border: 0px;
    border-bottom: 1px solid #9da2b6;
    border-radius: 0px;
    box-shadow: none;
}
input[type=submit]
{
    box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
    background: #0cb6d4;
    color: #fff;
    font-size: 20px;
    border: 0px;
    text-transform: uppercase;
    padding: 10px 40px;
    -webkit-transition-duration: 0.8s;
    margin-top: 20px;
    border-radius: 0px;
    margin-bottom: 20px;
}
.abhay_modal .modal-title
{
	text-align: left;
	    text-transform: none;
    font-size: 24px;
}
.abhay_modal p
{
	    text-transform: none;
	    margin-bottom: 30px;
}
.wpcf7-captchar {
    border: 1px solid #ccc;
    border-radius: 3px;
    padding: 7px;
    width: 100%;
}
.success_stories_single .owl-item
{
margin-top: 20px;
margin-bottom: 20px;
}
.item_success
{
	background: #fff;
    box-shadow: 0px 0px 7px #e8e8e8;
    padding: 20px;
    text-align: center;
    float: left;
}
.item_success p
{
	color: #999999;
	padding-top: 20px;
	padding-bottom: 20px;
}
.item_text img
{
	float: left;
}
.item_text h3
{
    width: 200px;
    float: left;
    margin-top: 10px;
    margin-left: 11px;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 0px;
}
.i_text
{
height: 150px;
}
.item_text p
{
    text-align: left;
    width: 161px;
    margin-left: 11px;
    float: left;
    padding-top: 0px;
    padding-bottom: 0px;
}
.item_text
{
	text-align: left;
}
.success_stories
{
    padding: 40px 15px;
}
.success_stories h1
{
    text-align: center;
    font-size: 40px;
    margin-bottom: 40px;
}
.item_success img
{
	width: auto!important;
	display: inline-block!important;

}
.abhay-banner-text
{
	position: absolute;
    top: 52%;
    z-index: 1;
    color: #fff;
    left: 7%;
    text-align: left;
}
.abhay-banner-text h1
{
    font-size: 4vw;
}
.abhay-banner-text p
{
    font-size: 3vw;
}
.abhay-banner-text a
{
    background: #0CB6D4;
    color: #fff;
    padding: 15px 30px;
    float: left;
    margin-top: 10px;
    font-size: 18px;
}
.abhay-banner
{
	overflow: hidden;
}
.abhay-banner img
{
	width: 100%;
}
.gallery
{
	padding:0px;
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
/*.navbar-fixed, .homepage_footer, .footer_copyright
{
	display: none;
}*/

.email, .name
{
	margin:0px;
}

/*.m-20
{
	    margin-top: 20px;
}*/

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
		  background: #F4F4F4;
	}
	.desc p
	{
	text-align: center;
    font-size: 24px;
    padding: 0px 63px;
    line-height: 30px;
    font-weight: 500;
    color: #000;
    text-transform: uppercase;
	}
	.desc h2
	{
	text-align: center;
    margin-top: 15px;
	}
	.desc span
	{
	color: #1ab4d8;
	}
	.gallery h2
	{
		font-size: 40px;
		padding:0px 0px 20px 0px;
		font-weight: 400;
		margin-top: 60px;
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
	

	.initi h2
	{
		text-align: center;
		font-size: 40px;
		padding: 10px 0px;
		font-weight: 400;
	}
	.int-img
	{
		text-align: center;
	    width: 22.7%;
    margin-right: 3%;
    box-shadow: 1px 3px 5px #d8d8d8;
	}
		.int-img:last-child
		{
			margin-right: 0px
		}
	.bx-sh
	{
		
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
	    color: #ffffff;
    font-size: 20px;
    margin-bottom: 0px;
    text-align: left;
    font-weight: 400;
    background: #0CB6D4;
      padding: 12px;
    margin-top: -46px;
    width: 225px;
    display: block;
    transform: translateY(0px);
	}
	.initi p
	{
		font-size: 16px;
		text-align: left;
		margin-top: 20px;
		    padding: 0px 15px;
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
		
		color: #fff;
		padding-top: 60px;
		padding-bottom: 60px;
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
		font-size: 40px;
		padding: 0px;
		font-weight: 400;
		margin-top: 0px;
		margin-bottom: 10px
	}

	.help h3
	{
	    color: #fff;
    font-family: 'Oswald', sans-serif;
    margin-bottom: 20px;
    background: #0cb6d4;
    margin: 0;
    padding: 20px 0px;
    font-weight: 500;
        padding-bottom: 30px
	}
	.help>p
	{
		font-size: 16px;
		text-align: center;
		width: 70%;
		margin: auto;
		margin-bottom: 30px
	}
	
	
	.help-panel
	{
		text-align: center;
		width: 31%;
		margin-right: 3%;
		background-color: #fff;
		overflow: hidden;
		border-bottom-left-radius: 10px;
		border-bottom-right-radius: 10px;
		position: relative;
	}
		
	.help-back
	{
		background-color: #E5F7FB;
		padding: 20px 0px;
		border-top-left-radius: 10px;
		border-top-right-radius: 10px;
		    margin-top: -10px;
		  
	}
	.help-panel:last-child
	{
		margin-right: 0px;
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
		padding:150px 100px;
		text-align: center;
		color: #fff;
		background-repeat: no-repeat;
    background-size: cover;
    background-position: top;
	}
		.join h2
	{
		font-size: 40px;
		font-weight: 400;
		margin-top: 0px;
	}
	.join p
	{
		font-size: 20px;
	}
	.btn-join
	{
	box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
	background: #0cb6d4;
    color: #fff;
    font-size: 20px;
    border: 0px;
    text-transform: uppercase;
	padding:10px 40px;
    -webkit-transition-duration: 0.8s;
    margin-top: 20px;
    border-radius: 0px;
	}
	.btn-join:hover, .btn-join:active
	{
		color: #fff;
		background: #0cb6d4;
	}

.help-panel-inner
{
	color: #000;
	padding: 20px 15px;
		background-color: #fff;
}
.help-panel-inner a
{
	    font-size: 16px;
    padding: 8px 20px;
    text-transform: capitalize;
    font-weight: 600;
}
.help-panel-inner .flexible
{
	    position: absolute;
    width: 100%;
    bottom: 23px;
    left: 0;
}
.help-panel-inner>p
{
text-align: left;
margin-bottom: 205px;
}
.help-back-single
{
	width: 33%;
	margin-top: 20px;
	    border-right: 1px solid #D9D9D9;
    padding: 0px 15px;
}
.help-back-single:nth-last-of-type(1)
{
	border:0px;
}
.help-back-single p
{
	font-size: 14px;
	margin-top: 10px;
}
@media screen and (max-width: 1200px)
{.help
	{
		padding-left: 15px;
		padding-right: 15px;
	}
	.abhay_g a
	{
		height: 137px;
	}
	.initi {
padding-left: 15px;
padding-right: 15px;
}
.initi h3
{
	width: 100%;
}
}

@media screen and (max-width: 1078px)
{

}
	@media screen and (max-width: 991px)
{
.help-panel
{
	width: 48.5%;
	margin-bottom: 30px;
}
.help-panel:nth-child(2n)
{
margin-right: 0px;
}
	.int-img
	{
		width: 47%;
		margin-top: 30px;
	}
	.int-img:nth-child(even)
	{
		margin-right: 0px;
	}
	.abhay-banner-text
	{
		top: 45%;
	}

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
		


@media screen and (max-width: 767px)
{
	.help-panel
{
	width: 100%;
	margin-right: 0px
}
	.abhay_g a
	{
		height: 118px;
	}
	.abhay-banner-text 
	{
		top: 15%;
	}
	.abhay-banner-text h1 {
    font-size: 6vw;
}
.abhay-banner-text p {
    font-size: 4vw;
}
.abhay-banner-text a
{
	padding: 12px 25px;
	font-size: 12px;
}
	.nav-abhay .col-md-4
	{
		text-align: center;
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
@media screen and (max-width: 500px)
{
.int-img
{
	width: 100%;
	margin-right: 0px!important;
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
 <div class="abhay-banner-text">
    <h1>Abhay Foundation</h1>
    <p>A Kochar Group Initiative </p>
    <a href="<?php echo get_template_directory_uri(); ?>/images/abhay/Abhay Foundation.pdf">Know More</a>
   </div>
<div class="abhay-banner">
    <div> <img src="<?php echo get_template_directory_uri(); ?>/images/abhay/af-banner-1.png" class="img-responsive"></div>
    <div> <img src="<?php echo get_template_directory_uri(); ?>/images/abhay/af-banner-2.png" class="img-responsive"></div>
  </div>
  
</div>

<div class="container-fluid desc">
<div class="container">
	<p></p><p>Empowering the society with<br>
	<h2>Education <span>|</span> Employment <span>|</span> Entrepreneurship</h2></p>
<p></p> 
</div>
</div>

<div class="container-fluid initi">

	
			<h2>Initiatives We Support</h2>
		<div class="flexible">
				<div class="int-img">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-free-pathshala.png" class="img-responsive inl">
				<div class="back-white">
					<h3>Free Pathshala</h3>
					<p></p><p>Free Pathshala is a Gurugram-based NGO that educates the children of construction workers. Abhay Foundation takes care of the children at two locations in Gurgaon, makes frequent visits to counsel the children, and funds the compensation of a teacher who works full time for the NGO. </p>
<p></p>
				</div>
			</div>
	
	

				<div class="int-img">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-seva-tirth.png" class="img-responsive inl">
				<div class="back-white">
					<h3>Seva Tirth</h3>
					<p></p><p>Seva Tirth is an orphanage and skill development center based out of Vadodara. The organisation works for the vocational training of people with special needs. Abhay Foundation is ardently supporting the initiative. We not only support vocational rehab of the disabled but also spread awareness to evict the social stigma glued to them.</p>
<p></p>
				</div>
			</div>
	
	

		<div class="int-img">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-pingalwara.png" class="img-responsive inl">
				<div class="back-white">
					<h3>Pingalwara</h3>
					<p></p><p>Pingalwara is a charitable society in Amritsar for the homeless, sick, specially abled, and the orphaned. Abhay Foundation closely works with the society to help educating the children. In its visits to Pingalwara, the members of Abhay Foundation donate clothes, food, and other utilities to the children while spending a quality time with them.</p>
<p></p>
				</div>
	
		</div>

		<div class="int-img">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Ibadat.png" class="img-responsive inl">
				<div class="back-white">
					<h3>Ibadat Special School</h3>
					<p></p><p>An Amritsar based charitable institute, Ibadat Special School is a center for children and adults with mental and cognitive disabilities. The school is run by social workers and teachers trained to educate special children. Abhay Foundation regularly visits the school to counsel physically able students and lends a hand in organising sales for handicrafts prepared by the children themselves.</p>
<p></p>
				</div>
	
		</div>
	

			</div>

</div>








<div class="container-fluid help">

			<h2>Making Technology a New Paradigm of Help</h2>
			<p>Abhay Kochar Foundation is leveraging technology to bring a ray of hope in the lives of people with special needs and those who are less privileged. Our in-house projects are constantly re-innovated and upgraded to better suit the needs of those that they are designed for. </p>
	<div class="flexible">
		<div class="help-panel">
		<h3>Project Drishti</h3>
			<div class="help-back">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Drishti.png" class="img-responsive inl">
			</div>
			<div class="help-panel-inner">
			<p>With an intelligent headgear, Project Drishti is moving towards empowering the blind to ‘see’ with Artificial Intelligence based object detection. This technology is being built using voice assistance, and computer vision. </p>
				<div class="flexible">
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Voice.png" class="img-responsive inl">
						<p>Live Voice Assistance</p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Text-to-speech.png" class="img-responsive inl">
						<p>Automated Text to Speech</p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/AI.png" class="img-responsive inl">
						<p>AI Base object detection</p>
					</div>
				
				<a data-toggle="modal" data-target="#myModal" class="btn btn-join">Know More</a>
			</div>
				</div>
		</div>



<div class="help-panel">
		<h3>Project Awaz </h3>
			<div class="help-back">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Awaj.png" class="img-responsive inl">
			</div>
			<div class="help-panel-inner">
			<p>Project Awaaz is under development for providing aid to those with hearing impairments. This piece of technology is designed to help those with hearing disabilities to ‘listen’ with a sign-language interpreter. </p>
				<div class="flexible">
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/LVA.png" class="img-responsive inl">
						<p>Live Video Assistance </p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Speech-to-text.png" class="img-responsive inl">
						<p>Automated Speech to Text </p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Sign-L.png" class="img-responsive inl">
						<p>Sign Language Interpreter</p>
					</div>
				
				<a data-toggle="modal" data-target="#myModal" class="btn btn-join">Know More</a>
			</div>
				</div>
		</div>


		<div class="help-panel">
		<h3>Project EduVan</h3>
			<div class="help-back">
				<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Eduvan.png" class="img-responsive inl">
			</div>
			<div class="help-panel-inner">
			<p>Abhay Kochar Foundation is building a school on wheels. An upgraded version of an e-Rickshaw, EduVans are equipped with interactive tablets, smartphones and e-learning material for children to experience digital learning. </p>
				<div class="flexible">
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/E-Car.png" class="img-responsive inl">
						<p>Green, Electric Vehicle </p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Devices.png" class="img-responsive inl">
						<p>TV Screen, Tablets & Smartphones</p>
					</div>

				
					<div class="help-back-single">
						<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/Learning-software.png" class="img-responsive inl">
						<p>Interactive e-Learning Software </p>
					</div>
					<a data-toggle="modal" data-target="#myModal" class="btn btn-join">Know More</a>
				</div>
			</div>
		</div>
		

</div>

</div>
<div class="container-fluid gallery">
	<h2 class="text-center">Creating Moments of Joy</h2>
<div class="flexible">



	<div class="gallery">

			
  <div class="owl-carousel owl-theme abhay_g">

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-001.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-001.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-002.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-002.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-003.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-003.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-004.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-004.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-005.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-005.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-006.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-006.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-007.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-007.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/img-008.png" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-008.png" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (1).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (1).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (2).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (2).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (3).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (3).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (4).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (4).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (5).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (5).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (6).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (6).JPG" class="img-responsive inl">
	</a>


	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (7).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (7).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (8).jpg" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (8).jpg" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (9).jpg" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (9).jpg" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (10).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (10).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (11).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (11).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (12).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (12).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (13).jpg" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (13).jpg" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (14).JPG" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (14).JPG" class="img-responsive inl">
	</a>

	<a href="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (15).jpg" rel="hash_1">
		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/abhay_new (15).jpg" class="img-responsive inl">
	</a>

</div>
</div>
</div>


  </div>
<div class="container success_stories">
	<h1>Our Success Stories</h1>
	<div class="success_stories_single">
        <div class="owl-carousel owl-theme">
            <div class="item_success">
<!--             	<div class="item_img"><img src="<?php echo get_template_directory_uri(); ?>/images/abhay/commas.png"></div> -->
            	<p class="i_text">From a timid, shy girl, Riya has blossomed into the most beautiful and confident version of herself since she started working part-time at Color Lounge, a salon in Amritsar. 
            	</p>
            	<div class="item_text">
            		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-riya.png">
            		<h3>Riya</h3>
            		<p>Part-Time Worker</p>
            	</div>
            </div>

            <div class="item_success">
<!--             	<div class="item_img"><img src="<?php echo get_template_directory_uri(); ?>/images/abhay/commas.png"></div> -->
            	<p class="i_text">He fondly remembers the simple question that he now claims changed and defined the course of his career. 
<br>“Apna dhandha chahiye ya sirf naukri?” 
            	</p>
            	<div class="item_text">
            		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-noor-islam.png">
            		<h3>Noor Islam</h3>
            		<p>Enterpreneur</p>
            	</div>
            </div>

            <div class="item_success">
<!--             	<div class="item_img"><img src="<?php echo get_template_directory_uri(); ?>/images/abhay/commas.png"></div> -->
            	<p class="i_text">With no prior background in Computers, today he talks about JAVA, programming, and PHP like they’re common terms for a layman. He sat smiling when he was asked where he learned it all from. 
           		</p>
            	<div class="item_text">
            		<img src="<?php echo get_template_directory_uri(); ?>/images/abhay/img-rahul-kumar.png">
            		<h3>Rahul Kumar</h3>
            		<p>Computers</p>
            	</div>
            </div>


        </div>
    </div>
</div>
<div class="container-fluid join" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/abhay/img-join-cause.jpg')">
<h2>Help us in building a self-sufficient ecosystem</h2>
<p>If you feel fulfilled by helping the needy and think that you can help us along the way, you are invited to be a part of this noble journey with us. Let’s walk together to build a world of freedom.</p>
<a data-toggle="modal" data-target="#myModal" class="btn btn-join">Join Us</a>
</div>



<div id="myModal" class="modal fade abhay_modal" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title">We're glad you're interested!</h2>
        <p>Just fill out your details and we'll get back to you about your enquiry</p>
      </div>
      <div class="modal-body">
        <p><?php echo do_shortcode('[contact-form-7 id="77" title="Abhay Foundation"]')?></p>
      </div>
    </div>

  </div>
</div>


<?php get_footer(); ?>
 <script type="text/javascript">
    jQuery(document).ready(function(){
      jQuery('.abhay-banner').slick({
      			  infinite: true,

                slidesToShow: 1,

                slidesToScroll: 1,

                autoplay: true,

                autoplaySpeed: 4000,
                
      });
    });



    
      jQuery('.success_stories_single .owl-carousel').owlCarousel({

            loop: true,

            autoplay: true,

            autoplayTimeout: 5000,

            autoplayHoverPause: true,

            responsiveClass: true,
            margin:20,

            responsive: {

                0: {

                    items: 1,

                }, 

                768: {

                    items: 2,

                },

                992: {

                    items: 3

                }

            }

        });


  jQuery('.abhay_g').owlCarousel({

            
  			loop:true,
            autoplay: false,

            autoplayHoverPause: true,

            responsiveClass: true,
            margin:5,
			slideTransition: 'linear',

	    

        	
        	autoplaySpeed: 4000,
        	


            responsive: {

                0: {

                    items: 2,

                }, 

                768: {

                    items: 4,

                },

                992: {

                    items: 4

                }

            }

        });
  </script>
<script src="<?php echo get_template_directory_uri(); ?>/js/gallery.js"></script>
<script>
jQuery(gallery.construct('hash_1|hash_2|hash_3|hash_4|hash_5|hash_6|hash_7|hash_8|hash_9|hash_10|hash_11'));
</script>