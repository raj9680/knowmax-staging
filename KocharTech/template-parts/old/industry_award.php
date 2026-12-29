<?php
/**
 * Template Name: Industry Awards
 *
 * @package WordPress
 * @subpackage KocharTech
 * @since KocharTech 1.0
 */

get_header(); ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.css" rel="stylesheet">



<style type="text/css">
	.item img {filter: grayscale(100%);display: inline-block;opacity: .4;}
	.award_banner{ background-image: url('<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/banner.jpg');background-repeat: no-repeat;background-size: cover;	}
	.award_padding{padding:60px;}
	.award_banner h1{ color: #fff; border-left: 2px solid #3068B5; border-right: 2px solid #3068B5; font-size: 42px; padding: 12px 54px;  font-weight: 300;font-family: 'Oswald', sans-serif;}
	.s-f{font-size: 55px;}
	.astyle{font-size: 82px; text-shadow: 2px 0 0 #0172e8, -2px 0 0 #0172e8, 0 2px 0 #0172e8, 0 -2px 0 #0172e8, 1px 1px #0172e8, -1px -1px 0 #0172e8, 1px -1px 0 #0172e8, -1px 1px 0 #0172e8;}
	.about_award{background-color: #36539F; padding:0px;}
	.about_text{font-size: 20px; color: #fff; display: table;}
	.about_text p{display: table-cell;vertical-align: middle; padding: 20px 61px; font-weight: 400; word-spacing: 4px; padding-top: 16%;}
	.nopadd{padding:0px;}
	.nopadd{text-align: center;}
	.nopadd img{ display: inline-block; width: 100% }
	.award1{background-color: #E7ECFF;    padding: 50px 0px;}
	img{display: inline-block!important;}
	.award1 img{ width: 71%;}
	.award1 h2{font-weight: 600; color: #243875; font-size: 24px; text-transform: uppercase; line-height: 30px; word-spacing: 3px;font-family: 'Oswald', sans-serif;
}
	.award1 p{ font-size: 18px; font-weight: 500;}
	.award1 .col-sm-4{ border-right: 1px solid #dadada;text-align: center; }
	.award1 .col-sm-8{ padding: 10px 52px; }
	.bg11{background-color: #F3F6FF!important;}
	.bg12{background-color: #E7ECFF!important; }
	.bg11 img,.bg12 img{width: 86%!important;}
	.bg11 .col-sm-4, .bg12 .col-sm-4{text-align: left!important;padding:0px;}
	.bg11,.bg12{padding: 50px 0px!important;}
	.bg13{padding: 50px 0px!important;}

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
<div class="container-fluid award_banner">
	<div class="container award_padding">
		<div class="col-sm-7">
			<img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/recognintion.png" class="img-responsive">
		</div>
		<div class="col-sm-5">
			<h1><span class="s-f">Scoring</span><br><span class="astyle">A+</span><br>on the industry report card.</h1>
		</div>
	</div>
</div>
<div class="container-fluid" style="background-color: #F3F6FF;height: 10px;"></div>
<div class="container-fluid about_award">
	<div class="col-sm-5 nopadd">
		<img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image1.jpg" class="img-responsive">
	</div>
	<div class="col-sm-7 about_text">
	<p>Our innovative solutions have mustered industry recognition while winning the love of our clients. Recognition by top-rated organizations & media houses stamps our mettle as Technology, Business Efficiency, and BPM service providers in the industry.</p></div>

</div>




<div class="container-fluid award1">
<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/Award image 2019.jpg" class="img-responsive" style="width: 96%;"></div>
		<div class="col-sm-8">
			<h2 class="award_2019">Crowned with Non-voice outsourcing company of the year 2018 by ET NOW News </h2>
			<p>Another success story has added into KocharTech’s achievement book as “ET Now News” has felicitated it with Non-voice outsourcing company of the year 2018 for exemplary performance in BPM sector. We’re enabling leading brands with chat, email & social media support for engagement across digital platforms such as Mobile App, Website, Playstore.</p>
		</div>
</div>
</div>


<div class="container-fluid award1 bg11">
<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/KM-Award.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Times Ascent Felicitated KocharTech with Best Knowledge Management Software Award, 2018</h2>
			<p>KocharTech has been felicitated with Best Knowledge Management Software Award for its industry-agnostic knowledge management suite that redefines customer experience for businesses. The same is trusted by leading Fortune 500 Companies globally.</p>
		</div>
</div>
</div>

<div class="container-fluid award1">
<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/award1.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>CMO Asia Felicitated KocharTech with Outsourcing Financial Project of the Year Award 2017-18 </h2>
			<p>The CMO Asia is dedicated to high level knowledge exchange through Leadership & Networking amongst senior CMOs and brand decision makers across industry segments. KocharTech has been felicitated with Outsourcing Financial Project of the Year Award at their event in Singapore.</p>
		</div>
</div>
</div>

 
<div class="container-fluid award1 bg11">

<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image2.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Times Network Felicitated KocharTech with Outsourcing Organization of the Year Award 2017-18</h2>
			<p>KocharTech has been felicitated with Outsourcing Organization of the Year Award for its exceptional outsourcing services to organizations across industries by Times Network.</p>
		</div>
</div>
</div>
<div class="container-fluid award1 bg12">

<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image3.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Bagged Aegis Graham Bell Award, 2015 for The Most Innovative Mobile App for Enterprises </h2>
			<p>Intended to promote innovations in the Information & Communication Technology (ICT), Aegis Graham Bell Award provides recognition to outstanding contributions by the innovators. KocharTech was felicitated with Aegis Graham Bell Award, 2015 for the most innovative mobile app for enterprises.</p>
		</div>
</div>
</div>
<div class="container-fluid award1 bg11">

<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image4.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Felicitated with Aegis Graham Bell Award, 2014 for Innovation in M2M Communication</h2>
			<p>Established as a tribute to the father of the telephony, Alexander Graham Bell, the Aegis Graham Bell Award is intended to promote innovations in the Information & Communication Technology (ICT). KocharTech was given away this award for innovative solution in M2M communication.</p>
		</div>
</div>

</div>

<div class="container-fluid award1 bg13">

<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/cio review.png" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>CIO Review Ranked KocharTech Amongst 20 Most Promising Enterprise Mobility Companies, 2014 </h2>
			<p>As the navigator for enterprises across industries, CIOReview looked through several companies who can help build the perfect app for enterprise mobility. A distinguished panel comprising CEOs, CIOs, VCs, industry analysts and the editorial board of CIOReview selected the final 20 having KocharTech amongst others.</p>
		</div>
</div>
</div>


<div class="container-fluid award1 bg11">

<div class="container">
		<div class="col-sm-4"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/industry_awards/image5.jpg" class="img-responsive"></div>
		<div class="col-sm-8">
			<h2>Won Aegis Graham Bell Award, 2011 for Innovation in Mobile Enterprise Product </h2>
			<p>Intended to promote innovations in the Information & Communication Technology (ICT), Aegis Graham Bell Award provides recognition to outstanding contributions by the innovators. KocharTech was felicitated with Aegis Graham Bell Award, 2011 for innovation in mobile enterprise product.</p>
		</div>
</div>
</div>
<!-- <div class="container-fluid" style="background-color: #e7ecff;height: 20px;"></div> -->


<div class="container-fluid product_cred">

  <div class="flexible">
  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/serving.png">
    </div>
    <p>Serving clients for <b><br>15+ Years</b></p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/handled.png">
    </div>
    <p>Handled <b>4 Billion+ </b><br>Transactions</p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/solutions.png" style="width:55%">
    </div>
    <p><b>2500+</b> Solution <br>Providers</p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/deployments.png" style="width:30%">
    </div>
    <p>Deployments in<br> <b>20 Countries</b></p>
  </div>
</div>
</div>


        <div class="container logos" style="margin-bottom:20px;">

              <div id="owldemo" class="owl-carousel">
               <div class="item">
               <img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-airtel.jpg" class="img-responsive">
               </div>

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-idea.jpg" class="img-responsive">	
               </div>

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-vodafone.jpg" class="img-responsive"></div>

               

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-icici.jpg" class="img-responsive"></div>

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-indiamart.jpg" class="img-responsive"></div> 

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-singtel.jpg" class="img-responsive"></div>

               

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-samsung.jpg" class="img-responsive"></div>



               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-lyka.jpg" class="img-responsive"></div> 


               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-ethiclet.jpg" class="img-responsive"></div>

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-abans.jpg" class="img-responsive"></div>

               <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/img-wireless-logic.jpg" class="img-responsive"></div>

              

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Swiggy.jpg" class="img-responsive"></div>
              
              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Credit-mantri.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Oxigen.jpg" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Faircent.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Paysense.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Wynk.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Cars24.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/Resmed.png" class="img-responsive"></div>

              <div class="item"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/cred/YB.jpg" class="img-responsive"></div>

              



              </div>
            </div>
   
<!-- <script type="text/javascript">
jQuery( document ).ready(function() {
	   var ht1 = jQuery('.about_award').height();
	   console.log(ht1);
	   jQuery(".about_text").css("height", ht1);
})
</script> -->


<?php get_footer();

?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.js"></script>
<script>
    jQuery(document).ready(function() {
      jQuery("#owldemo").owlCarousel({
        items : 6,
        lazyLoad:true,
        loop:true,
        autoPlay: true,
        margin: 15,
        navSpeed: 5e3,
        autoplayTimeout: 5e3,
        ScrollPerPage:true,
        autoPlayTimeout:1000,
        itemsDesktop : [1199,3],
        itemsDesktopSmall : [979,3]
      });

    });
    </script>