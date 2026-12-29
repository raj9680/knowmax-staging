<?php 
/*
Template Name: PG Landing Template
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
	.landing_page
	{
		background:#0B0F2A;
    	padding: 40px 87px;
    	text-align:center;
    	padding-top: 100px;
	}
	.landing_page h1
	{
		color: #2BC0E8;
		font-family: 'Oswald', sans-serif;
		text-transform: uppercase;
		font-weight: 400;
		text-align: center;
		line-height: 47px;
		padding-bottom: 20px;
		word-spacing: 4px;
		font-size: 28px
	}
	.landing_page h2
	{
		color: #000;
		font-weight: 300;
		text-transform: uppercase;
		font-family: 'Oswald', sans-serif;
		text-align: left;
    	margin-bottom: 20px;
    	padding: 0px 20px;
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
	    padding: 20px 25px;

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
video {
    width: 100%;
}
.play_btn {
    display: none;
    background: -webkit-linear-gradient(330deg, #2584ef, #1ab4d7 98%);
    color: #fff;
    border: 0px;
    font-size: 16px;
    padding: 10px 25px;
    position: absolute;
    text-align: center;
    left: 41%;
    bottom: 15px;
}
	@media screen and (max-width:1200px)
	{
		.landing_page, .landing_page_feature, .landing_header
		{
		padding-left: 15px;
    	padding-right: 15px;
    }
	}
	@media screen and (max-width:767px)
	{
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
.landing_header .col-md-5
{
display: none;
}
body
{
	padding-top: 73px;
}
}
</style>




<div id="fullpage">
<section class="vertical-scrolling">


<div class="container-fluid landing_header">
                <div class="col-sm-4 col-md-4">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png">
                </div>
                <div class="col-sm-8 col-md-5 pull-right">
                    
                        <ul>
                        <a href="mailto:sales@kochartech.com"><li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/envelope.png" style="width: 20px"> sales@kochartech.com</li></a>
                            <li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/smartphone.png" style="width: 12px"> + 91-98770-98771</li>
                            
                        </ul>
                 </div>
                
</div>


<div class="container-fluid landing_page">
	<div class="col-sm-7 col-md-7">
		<h1>Simplify Resolutions using pictorial solution</h1>
		<video id="myVideo" autoplay="" playsinline="" muted="" webkit-playsinline="" poster="<?php echo get_stylesheet_directory_uri(); ?>/images/landing/poster.jpg" durationHint="45">
                     <source src="<?php echo get_stylesheet_directory_uri(); ?>/images/landing/pg-new.mp4" type="video/mp4">
        </video>
	<button type="button" onclick="playVid()" class="play_btn">Play Again</button>


	</div>
	<div class="col-sm-1 col-md-1"></div>
	<div class="col-sm-5 col-md-4 landing_page_form">
	<h2>Book a Demo</h2>
	<?php echo do_shortcode('[contact-form-7 id="1540" title="Landing Page"]'); ?>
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
    window.history.pushState({}, document.title, "/" + "picture-guides-landing/");
</script>
<script> 
var vid = document.getElementById("myVideo"); 

function playVid() { 
  vid.play(); 
} 
</script>

<script type='text/javascript'>
    document.getElementById('myVideo').addEventListener('ended',myHandler,false);

    function myHandler(e){
        jQuery(".play_btn").show();
    }

    jQuery(".play_btn").click(function(){
         jQuery(".play_btn").hide();
});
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
    $header_top.css('background', 'rgba(0, 47, 77, .3)');
    $nav.css('background', 'rgba(0, 47, 77, .25)');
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
          'opacity': 1,
          'transform': 'translateY(0)'
        }
      );
    }
  },

  onSlideLeave: function( anchorLink, index, slideIndex, direction) {
    if(anchorLink == 'fifthSection' && slideIndex == 1) {
     jQuery.fn.fullpage.setAllowScrolling(true, 'up');
      $header_top.css('background', 'rgba(0, 47, 77, .3)');
      $nav.css('background', 'rgba(0, 47, 77, .25)');
    }
  } 
});
}
</script>