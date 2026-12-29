<?php
/**
 * Template Name: Industry Awards
 *
 * @package WordPress
 * @subpackage KocharTech
 * @since KocharTech 1.0
 */

get_header(); ?>
<style type="text/css">
	.item img {filter: grayscale(100%);display: inline-block;opacity: .4;}
	.award_banner{ background-image: url('<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/banner.jpg');background-repeat: no-repeat;background-size: cover;	}
	.award_padding{padding:60px;}
	.award_banner h1{ color: #fff; border-left: 2px solid #3068B5; border-right: 2px solid #3068B5; font-size: 42px; padding: 12px 54px;  font-weight: 300;font-family: 'Oswald', sans-serif;}
	.s-f{font-size: 55px;}
	.astyle{font-size: 82px; text-shadow: 2px 0 0 #0172e8, -2px 0 0 #0172e8, 0 2px 0 #0172e8, 0 -2px 0 #0172e8, 1px 1px #0172e8, -1px -1px 0 #0172e8, 1px -1px 0 #0172e8, -1px 1px 0 #0172e8;}
	.about_award{background: #f7f7f7}
	.about_text{font-size: 20px; color: #000;  font-weight: 400;word-spacing: 4px;padding-top: 50px; padding-bottom: 50px; width: 75%;  text-align: center; margin: auto; }
	
	.nopadd{padding:0px;}
	.nopadd{text-align: center;}
	.nopadd img{ display: inline-block; width: 100% }
		.award1
	{    box-shadow: 0px 0px 9px #d6d6d6;
    margin-top: 70px;
    margin-bottom: 70px;
    padding: 40px 30px;
    width: 87%;
    display: flex;
}
	.award1 h2{font-weight: 600; color: #000; font-size: 24px; text-transform: uppercase; line-height: 30px; word-spacing: 3px;font-family: 'Oswald', sans-serif; margin-top: 15px; margin-bottom: 15px;
}
.award1 p{ font-size: 18px;}
	.award1 img
	{
		display: inline-block!important;
	}
	.award1 .col-sm-4{text-align: center; }
	.award1 .col-sm-8{ padding: 0px 52px; align-self: center;}
	.bg11{background-color: #F3F6FF!important;}
	.bg12{background-color: #E7ECFF!important; }
	.bg11 img,.bg12 img{width: 86%!important;}
	.bg11 .col-sm-4, .bg12 .col-sm-4{text-align: left!important;padding:0px;}
	.bg11,.bg12{padding: 50px 0px!important;}
	.bg13{padding: 50px 0px!important;}
	
	
	 .transform{ margin-top: 0px;}
	 .bg11 .col-sm-8, .bg12 .col-sm-8{ padding: 0px 52px;}
	.bg13 .col-sm-4, .bg13 .col-sm-4{text-align: center;!important;padding:0px;}
	.bg13 img{width: 71%;padding-top: 90px;}
	.bg11 .col-sm-8, .bg12 .col-sm-8{ padding: 0px 52px;}
	.bg13 .col-sm-8{ border-left: 1px solid #dadada;}
	.bg13 .col-sm-4{ border-right: 0px;}
	.cred{background-color: #36539F; color: #fff; text-align: center;    padding: 40px 0px;}
	.cred img{width: 80px;}
	.cred h3{font-size: 30px;font-family: 'Oswald', sans-serif;
}
	.cred p{font-size: 18px;}
	.logos{padding:30px 0px;}
	.cred .col-xs-6{padding:20px 5px;}
	.award_2019{margin-top: 0px}
	@media screen and (max-width: 1200px)
	{
		.about_text p{padding-top: 10%;	}
	}

	@media screen and (max-width: 991px)
	{
		.award_padding{padding: 60px  0px}
		.about_text{font-size: 18px;}
		.about_text p{padding: 20px 20px; padding-top: 8%}
		.award_banner h1{font-size: 30px;    padding: 12px 30px;}
		.s-f{font-size: 40px;}
		.astyle{font-size: 60px;}
		.award1 img{width: 85%;}
		.award1 h2{margin-top: 0px;    font-size: 18px;}
		.bg11 .col-sm-8, .bg12 .col-sm-8,.bg13 .col-sm-8,.award1 .col-sm-8{padding: 0px 26px;}
		.award1 p{font-size: 16px}


	}
	@media screen and (max-width: 767px)
	{
		.award_2019{margin-top: 20px}
		.award1 .col-sm-4{border: 0px;}
		.about_text{height: auto!important;}
		.about_text p{padding: 30px 15px;}
		.bg11 .col-sm-4, .bg12 .col-sm-4{text-align: center!important;}
		.cred h3{font-size: 24px;}
		.cred p{font-size: 16px;}
		.award1 h2{margin-top: 20px;}
		.award1 img{padding-top: 0px;}
	}

</style>

<div class="container-fluid about_award">
	
	<p class="about_text">Our innovative solutions have mustered industry recognition while winning the love of our clients. Recognition by top-rated organizations & media houses stamps our mettle as Technology, Business Efficiency, and BPM service providers in the industry.</p>

</div>




<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/Award image 2019.jpg" class="img-responsive" style="width: 96%;"></div>
		<div class="col-sm-8">
			<h2 class="award_2019">Crowned with Non-voice outsourcing company of the year 2018 by ET NOW News </h2>
			<p>Another success story has added into KocharTech’s achievement book as “ET Now News” has felicitated it with Non-voice outsourcing company of the year 2018 for exemplary performance in BPM sector. We’re enabling leading brands with chat, email & social media support for engagement across digital platforms such as Mobile App, Website, Playstore.</p>
		</div>

</div>


<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/KM-Award.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Times Ascent Felicitated KocharTech with Best Knowledge Management Software Award, 2018</h2>
			<p>KocharTech has been felicitated with Best Knowledge Management Software Award for its industry-agnostic knowledge management suite that redefines customer experience for businesses. The same is trusted by leading Fortune 500 Companies globally.</p>
		</div>
</div>

<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/award1.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>CMO Asia Felicitated KocharTech with Outsourcing Financial Project of the Year Award 2017-18 </h2>
			<p>The CMO Asia is dedicated to high level knowledge exchange through Leadership & Networking amongst senior CMOs and brand decision makers across industry segments. KocharTech has been felicitated with Outsourcing Financial Project of the Year Award at their event in Singapore.</p>
		</div>
</div>

 
<div class="container-fluid award1">

		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image2.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Times Network Felicitated KocharTech with Outsourcing Organization of the Year Award 2017-18</h2>
			<p>KocharTech has been felicitated with Outsourcing Organization of the Year Award for its exceptional outsourcing services to organizations across industries by Times Network.</p>
		</div>
</div>
<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image3.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Bagged Aegis Graham Bell Award, 2015 for The Most Innovative Mobile App for Enterprises </h2>
			<p>Intended to promote innovations in the Information & Communication Technology (ICT), Aegis Graham Bell Award provides recognition to outstanding contributions by the innovators. KocharTech was felicitated with Aegis Graham Bell Award, 2015 for the most innovative mobile app for enterprises.</p>
		</div>
</div>
<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image4.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Felicitated with Aegis Graham Bell Award, 2014 for Innovation in M2M Communication</h2>
			<p>Established as a tribute to the father of the telephony, Alexander Graham Bell, the Aegis Graham Bell Award is intended to promote innovations in the Information & Communication Technology (ICT). KocharTech was given away this award for innovative solution in M2M communication.</p>
		</div>

</div>

<div class="container-fluid award1">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/img-007.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>CIO Review Ranked KocharTech Amongst 20 Most Promising Enterprise Mobility Companies, 2014 </h2>
			<p>As the navigator for enterprises across industries, CIOReview looked through several companies who can help build the perfect app for enterprise mobility. A distinguished panel comprising CEOs, CIOs, VCs, industry analysts and the editorial board of CIOReview selected the final 20 having KocharTech amongst others.</p>
		</div>
</div>


<div class="container-fluid award1 ">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image5.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Won Aegis Graham Bell Award, 2011 for Innovation in Mobile Enterprise Product </h2>
			<p>Intended to promote innovations in the Information & Communication Technology (ICT), Aegis Graham Bell Award provides recognition to outstanding contributions by the innovators. KocharTech was felicitated with Aegis Graham Bell Award, 2011 for innovation in mobile enterprise product.</p>
		</div>
</div>
</div>


<div class="container-fluid award_cred" style="background-image:url('<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/bg-count.png')">

  <div class="flexible">
  <div class="award_cred_single">
  	<h3>15+</h3>
    <p>Years of Serving Clients</p>
  </div>

  <div class="award_cred_single">
  	<h3>4 Billion+</h3>
    <p>Transactions</p>
  </div>

  <div class="award_cred_single">
  	<h3>3500+</h3>
    <p>Solution Providers</p>
  </div>

  <div class="award_cred_single">
  	<h3>20</h3>
    <p>Countries Deployment</p>
  </div>
</div>
</div>


     
  


<?php get_footer();

?>