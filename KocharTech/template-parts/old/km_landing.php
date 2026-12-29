<?php 
/*
Template Name: KM Landing Template
*/
get_header();
 ?>
  	<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/2.6.6/jquery.fullPage.css'>
<style type="text/css">
	.landing_page
	{
		background:#0B0F2A;
    	padding: 40px 87px;
    	text-align:center;
    	padding-top: 100px;
	}
	.landing_page_km
	{
		width:30%;
		margin-right: 3%;
		text-align: center;
	}
	.fp-tableCell
	{
		position: relative;
	}
	/*.landing_page_km:last-child
	{
		margin-right: 0%;
	}*/
	.landing_page_km_img
	{
		height: 200px;
		text-align: center;
	}
	.landing_page_km_img img
	{
		width: 56%;
		bottom: 0px;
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
		font-size: 28px;
		margin-top: 30px;
		margin-bottom: 40px;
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
    	margin-top: 0px;
}
.landing_page_km h2
	{
	color: #fff;
    font-weight: 400;
    text-transform: uppercase;
    font-family: 'Oswald', sans-serif;
    text-align: center;
    margin-bottom: 20px;
    padding: 0px 20px;
    font-size: 20px;
    line-height: 30px;
}
body
{
	padding-top: 0px;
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
    background: #fff;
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

	.landing_page_feature_single
	{
		width: 32%;
		margin-right: 6%;
	}
	.landing_page_feature_single:last-child
	{
		margin-right: 0px;
	}
	.landing_page_feature_single h3
	{
	    font-family: 'Oswald', sans-serif;
    text-transform: uppercase;
    font-size: 36px;
    font-weight: 300;
    word-spacing: 4px;
    margin-bottom: 20px;
	}
	.landing_page_feature_single ul
	{
	   padding-left: 21px;
    font-size: 16px;
    line-height: 28px;
    list-style-type: square;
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
.navbar-fixed, .homepage_footer, .footer_copyright,span.wpcf7-not-valid-tip {
    display: none;
}
.landing_copyright
{
	padding: 10px 15px;
	background: #eee;
	position: absolute;
	width: 100%;
	bottom: 0px;
}
.landing_copyright p
{
text-align: center;
color: #000;
font-size: 16px;
}
	@media screen and (max-width:1200px)
	{
		.landing_page, .landing_page_feature, .landing_header
		{
		padding-left: 15px;
    	padding-right: 15px;
    }
    .landing_page_km_img
    {
    	height: 150px;
    }
    .landing_page_km h2
    {
    	line-height: 30px;
    }
	}

		@media screen and (max-width:991px)
	{
		.landing_copyright
		{
			position: static;
		}
		.landing_page_km_img
		{
		height: 100px;
    }
	}
	@media screen and (max-width:767px)
	{
		.landing_page_km_img img
		{
			width: 58px!important;
		}
		.landing_page_km:nth-child(2) .landing_page_km_img img, .landing_page_km:nth-child(3) .landing_page_km_img img
		{
			width: 80px!important;
		}
		.landing_page_feature_single
		{
			width: 100%;
			margin-right: 0px;
			margin-bottom: 50px;
		}
		.landing_page_feature h2
		{
			padding: 0px 20px;
			    margin-top: 0px;
    margin-bottom: 40px;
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
.landing_page_km h2
{
	line-height: 24px;
    font-size: 16px;
    text-align: center;
    padding:0px 0px;
}
.landing_page_km_img
{
	height: 83px;
}
.landing_page_km
{
	width: 32%;
	margin-right: 1%;
}
.landing_page .col-md-8
{
padding: 0px;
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
	<div class="col-sm-7 col-md-8">
	<h1>Digital Engagement for Enterprises</h1>
		<div class="flexible">
			<div class="landing_page_km">
				<div class="landing_page_km_img">
					<img src="<?php echo get_template_directory_uri(); ?>/images/landing/PG.png">
				</div>
				<h2>Picture<br>Guides</h2>
			</div>
			<div class="landing_page_km">
				<div class="landing_page_km_img">
					<img src="<?php echo get_template_directory_uri(); ?>/images/landing/DT.png" style="width: 80%">
				</div>
				<h2>Decision<br>Trees</h2>
			</div>
			<div class="landing_page_km">
				<div class="landing_page_km_img">
					<img src="<?php echo get_template_directory_uri(); ?>/images/landing/CM.png" style="width: 65%">
				</div>
				<h2>Content<br>Management</h2>
			</div>
		</div>
	</div>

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
      $nav.css('background', 'rgba(0, 47, 77, .0)');
    }
  } 
});
}
</script>