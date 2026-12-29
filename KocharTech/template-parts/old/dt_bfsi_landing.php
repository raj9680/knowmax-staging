<?php 
/*
Template Name: DT BFSI Template
*/
get_header();
 ?>
 	<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/2.6.6/jquery.fullPage.css'>

<style type="text/css">
/*	#fullpage
	{
		    height: 100%;
    position: relative;
    touch-action: none;
    transform: translate3d(0px, -743px, 0px);
    transition: all 0ms ease 0s;
	}*/
  #fp-nav span
  {
    background:unset!important;
  }
	.landing_page
	{
		background:#0B0F2A;
    	padding: 40px 87px;
    	text-align:center;
    	padding-top: 85px;
	}
  .km-landing
  {
    background:#fff;
        padding: 25px 0px;
  }
  .landing-logos
  {
    width: 15%;
    text-align: center;
  }
  .landing_page ul
  {
    padding-left: 17px;
      }
      .landing_page .col-md-7
      {
        padding: 0px;
      }
  .landing_offering_single
  {
    color: #fff;
    float: left;
    list-style-type: disc;
    text-align: left;
    line-height: 23px;
    width: 100%;

  }
  .landing_img
  {
    text-align: left;
    padding-top: 20px;
  }
	.landing_page h1
	{
		color: #2BC0E8;
		font-family: 'Oswald', sans-serif;
		text-transform: uppercase;
		font-weight: 400;
		text-align: center;
		line-height: 42px;
		padding-bottom: 25px;
		word-spacing: 4px;
		font-size: 32px;
	}


html
{
	height: 100%;
}
body
{
	padding-top: 100px;
	height: 100%;
	background-color: #0B0F2A;
}
.landing_header li
{
	    list-style-type: none;
    float: left;
    padding: 15px 20px;
    padding-bottom: 0px;
    float: right;
    color: #000;
}
.landing_header img
{
	padding-top: 5px;
}
	.landing_page_feature
	{
		padding: 40px 87px;
	}
	.landing_header
	{
		padding: 10px 87px;
		width: 100%;
		position: fixed;
		top: 0px;
		background:#fff;
		z-index: 9;
	}
	.landing_page_feature h2
	{
	font-size: 18px;
    line-height: 27px;
    text-align: center;
    padding: 0px 80px;
    color: #42445B;
    font-weight: 600;
    padding-bottom: 40px;
	}

	
.landing_page_form
{
	background: #F1F9FC;
	    padding: 20px 10px;

}
.landing_page_form .col-md-6
{
  padding-left: 0px;
}
.landing_page_form .col-md-6:nth-child(2n)
{
  padding-right: 0px;
}
.landing_page_form input[type="text"], .landing_page_form input[type="email"]
{
	    border: 0px;
    border-bottom: 1px solid #B0BCCC;
    background: unset;
    box-shadow: none;
    margin-bottom: 15px;
    border-radius: 0px;
    font-size: 16px;
    font-weight: 600;
    color: #000!important;
}
.landing_page_form textarea
{
	   border: 0px;
    border-bottom: 1px solid #B0BCCC;
    background: unset;
    box-shadow: none;
    margin-bottom: 15px;
    border-radius: 0px;
    resize: none;
      font-size: 16px;
    font-weight: 600;
    color: #000;
}
#downbro {
    text-align: center;
    box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
    background-image: linear-gradient(150deg, #ffba00, #ff7200);
    font-size: 14px;
    color: #fff;
    text-transform: uppercase;
    font-family: 'Roboto', sans-serif;
    border: 0px;
    padding: 12px 24px;
    font-weight: 500;
    margin-top: 20px;
    border-radius: 0px;
}
.navbar-fixed, .homepage_footer, .footer_copyright {
    display: none;
}
.landing_copyright
{
	padding: 10px 15px;
	background: #eee;
}
.landing_copyright p
{
text-align: center;
color: #000;
font-size: 16px;
}

.landing_page_dt_single
{
  width: 23%;
  margin-right: 2%;
}

.landing_page_dt_single h3
{
color: #fff;
text-transform: uppercase;
font-size: 18px;
font-family: 'Oswald', sans-serif;
}
span.wpcf7-not-valid-tip
{
  display: none;
}
	@media screen and (max-width:1200px)
	{
		.landing_page, .landing_page_feature, .landing_header
		{
		padding-left: 15px;
    	padding-right: 15px;
    }
	}
  @media screen and (max-width:991px)
  {
    .landing_page_dt_single {
    width: 48%;
    margin-bottom: 30px;
}
.landing_page_dt_single:nth-child(even) {
margin-right: 0px;
}
.landing_page_dt_single img
{
width: 100px;
}
.landing_page_dt_single h3
{
  margin-top: 5px;
}
    body
    {
      padding-top: 74px;
    }
    .landing-logos {
    width: 20%;
    margin-bottom: 15px;
}
.landing_page h1
{
      line-height: 34px;
      font-size: 24px;
      margin-top: 0px;
}
.landing_page .landing_img img
{
  width: 33%;
}
.landing_page
{
  padding-top: 20px;
}
  }
	@media screen and (max-width:767px)
	{
.landing_img
{
  text-align: center;
}
.landing_page .landing_img img
{
width: 50%;
}

 .landing-logos {
    width: 50%;
    margin-right: 0px;
    margin-bottom: 15px;
    text-align: center;
}
		.landing_page
		{
			padding-top: 40px;
		}
		.landing_page_form {
    background: #F1F9FC;
    padding: 20px 5px;
       margin-top: 20px;
}
.landing_header .col-md-4
{
	text-align: center;
}
.landing_header .col-md-6
{
display: none;
}
body
{
	padding-top: 73px;
}
}
@media screen and (max-width:500px)
  {
.landing_page .landing_img img
{
width: 100%;
}
}
</style>




<div id="fullpage">
<section class="vertical-scrolling">


<div class="container-fluid landing_header">
                <div class="col-sm-4 col-md-4">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png">
                </div>
                <div class="col-sm-8 col-md-6 pull-right">
                    
                        <ul>
                        <a href="mailto:sales@kochartech.com"><li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/envelope.png" style="width: 20px"> sales@kochartech.com</li></a>
                            <li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/smartphone.png" style="width: 12px"> + 91-98770-98771</li>
                            
                        </ul>
                 </div>
                
</div>


<div class="container-fluid landing_page">
<div class="col-sm-7 col-md-8">
	 	 <h1>Enhancing Experience with Digital Engagement</h1>
    
  <div class="flexible">
    <div class="landing_page_dt_single">
    <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/SS.png">
    <h3>Self Service</h3>
    </div>
      <div class="landing_page_dt_single">
    <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/I-NPS.png">
    <h3>Increased NPS</h3>
    </div>
      <div class="landing_page_dt_single">
    <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/DA.png">
    <h3>Digital Adoption</h3>
    </div>
      <div class="landing_page_dt_single">
    <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/AE.png">
    <h3>App Engagement</h3>
    </div>
  </div>
  
</div>



<!-- 	<div class="col-sm-1 col-md-1"></div> -->


	<div class="col-sm-5 col-md-4 landing_page_form">
	<h2>Schedule a Meeting</h2>
	<?php echo do_shortcode('[contact-form-7 id="1540" title="Landing Page"]'); ?>
	</div>
</div>


<div class="container-fluid km-landing">
<div class="container">
<div class="flexible">
    <div class="landing-logos">
      <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/ICICI.png">
    </div>
    <div class="landing-logos">
      <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/APB.png">
    </div>
    <div class="landing-logos">
      <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/HE.png">
    </div>
    <div class="landing-logos">
      <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/CM.png">
    </div>
    <div class="landing-logos">
      <img src="<?php echo get_template_directory_uri(); ?>/images/dt_bfsi/FC.png">
    </div>
</div>
</div>
</div>
<div class="container-fluid landing_copyright">
	<p>Copyright © 2019 KocharTech. All Rights Reserved.</p>
</div>
</section>

</div>
<?php get_footer(); ?>
<script src='https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/2.6.6/jquery.fullPage.min.js'></script>

  <script type="text/javascript">
var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = decodeURIComponent(window.location.search.substring(1)),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1];
        }
    }
};
    var name11 = getUrlParameter('utm_name');
    var email11=getUrlParameter('utm_email');
    var company11=getUrlParameter('utm_company');
    jQuery("#lead-name").val(name11);
    jQuery("#lead-email").val(email11);
    jQuery("#lead-company").val(company11);
    window.history.pushState({}, document.title, "/" + "digital-transformation-in-bfsi/");
</script>


<script type="text/javascript">
	
 if (screen && screen.width > 991) {
// variables
var $header_top = jQuery('.header-top');
var $nav = jQuery('nav');



// toggle menu 
$header_top.find('a').on('click', function() {
  jQuery(this).parent().toggleClass('open-menu');
});



// fullpage customization
jQuery('#fullpage').fullpage({
/*  sectionsColor: ['#B8AE9C', '#348899', '#F2AE72', '#5C832F', '#B8B89F'],*/
  sectionSelector: '.vertical-scrolling',
  slideSelector: '.horizontal-scrolling',
  navigation: true,
  slidesNavigation: true,
  controlArrows: false,
  anchors: ['firstSection', 'secondSection', 'thirdSection', 'fourthSection', 'fifthSection', 'sixSection', 'sevenSection', 'seventhSection'],
  menu: '#menu',

  afterLoad: function(anchorLink, index) {
    $header_top.css('background', 'rgba(0, 47, 77, 0)');
    $nav.css('background', 'rgba(0, 47, 77, 0)');
    if (index == 5) {
        jQuery('#fp-nav').hide();
      }
  },

  onLeave: function(index, nextIndex, direction) {
    if(index == 5) {
      jQuery('#fp-nav').show();
    }
  },

  afterSlideLoad: function( anchorLink, index, slideAnchor, slideIndex) {
    if(anchorLink == 'fifthSection' && slideIndex == 1) {
      jQuery.fn.fullpage.setAllowScrolling(false, 'up');
      $header_top.css('background', 'transparent');
      $nav.css('background', 'transparent');
      jQuery(this).css('background', '#374140');
      jQuery(this).find('h2').css('color', 'white');
      jQuery(this).find('h3').css('color', 'white');
     jQuery(this).find('p').css(
        {
          'color': '#DC3522',
          'opacity': 0,
          'transform': 'translateY(0)'
        }
      );
    }
  },

  onSlideLeave: function( anchorLink, index, slideIndex, direction) {
    if(anchorLink == 'fifthSection' && slideIndex == 1) {
     jQuery.fn.fullpage.setAllowScrolling(true, 'up');
      $header_top.css('background', 'rgba(0, 47, 77, 0)');
      $nav.css('background', 'rgba(0, 47, 77, 0)');
    }
  } 
});
}
</script>