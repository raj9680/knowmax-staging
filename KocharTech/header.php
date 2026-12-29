<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Kochar_Tech
 * @since 1.0.0
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
<!-- 	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->
	<?php if(!is_page(3664)): ?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<?php endif; ?>
	<?php wp_head(); ?>
	<link href="https://fonts.googleapis.com/css?family=Titillium+Web:100,200,300,400,500,600,700,900" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Oswald:100,200,300,400,500,600,700" rel="stylesheet">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
<!--   <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
	
<?php if(!is_page(2)) { ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css">
<?php } ?>
<?php if (!isset($_COOKIE["decline"]))
{
?>
<!--   <script src="https://cdn.pagesense.io/js/kochartech490/8fc4ed56fa2a48ff9ced9e74229454f2.js"></script> -->

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5GFHKM6W');</script>
<!-- End Google Tag Manager -->

<?php } ?>

</head>

<body <?php body_class(); ?>>

<?php if (!isset($_COOKIE["decline"]))
{
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5GFHKM6W"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<style>	
	body {padding-top:55px !important;}
	header img {  margin-left: 110px;}
	header {padding: 5px 0 5px !important;}
	header ul#nav {margin-top: -5px !important;     margin-right: 135px!important;}
	.org-bttn{
				background: #EF7730 !important;
				border-radius: 50px;
				padding: 7px 30px !important;
				color: #fff !important;
				font-weight: 600;
				margin-left: 0px;
			}
	 @media screen and (max-width:768px) {
		 header img {  margin-left: 15px;}
	}
	</style>


<?php } ?>
<div class="container-fluid navbar-fixed">
         <?php  if(get_field("cta_check" )) { ?>
        <style type="text/css">
			.transform .transform-values a {
				transform: translateY(-11px);
				width: 153px;
				padding: 16px 11px;
				margin-left: -60px;
			}
			
            @media screen and (max-width:1200px) {
               .transform .transform-values a {
            width: 130px;
            padding: 13px 9px;
            margin-top: 155px; 
            }
            }
			
		
        </style>
        <?php 
      }
        ?>

<header>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <?php if(is_page('2800')) { ?>
        <img src="<?php echo get_template_directory_uri(); ?>/images/kocharsoft.png" alt="ksoft">
      <?php } else{ ?>
        <img src="https://www.kochartech.com/wp-content/uploads/2020/07/logo-ktech-1.svg" width="200px" height="49px" alt="kochartech">
      <?php } ?>
      </a>
<!--         <i class="fas fa-bars" id="menu"></i> -->
        <button type="button" id="menu" class="navbar-toggle" >
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>                        
       </button>
        <ul id="nav">

            <li class="first_page"><a href="<?php if(IS_FRONT_PAGE()) { ?>#sotution<?php } else { echo esc_url( home_url( '/' ) ); ?>#sotution <?php } ?>">Solutions</a></li>
            <li class="first_page"><a href="<?php if(IS_FRONT_PAGE()) { ?>#aboutus<?php } else { echo esc_url( home_url( '/' ) ); ?>#aboutus <?php } ?>">About us</a></li>
          <li id="contact"><a>Resources</a>
                <ul class="sub-nav">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>blog/" style="border-top: solid 1px #eee;">Blog</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>case-study/">Case Studies</a></li>
                </ul>
            </li>
			 <li><a href="https://www.kochartech.com/careers">Careers</a></li>
			 <li><a href="https://kocharfoundation.org/">CSR</a></li>
			
			
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>contact/" class="org-bttn">Contact Us</a></li>
        </ul>
    </header>
</div>

<?php if (has_post_thumbnail()) {
    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail_name');
	}
if( get_field('show_banner') ) { 
if(get_the_content()=="")
{
  $cc="head-extra-pd";
}
else
{
  $cc="";
}

  ?>


<div class="head-banner <?php echo $cc ?>" style="background-image: url('<?php echo $thumb[0] ?>')	">
		<img src="<?php echo get_template_directory_uri(); ?>/images/blue-background.png">
    <div class="header-mob">
  		<h1><?php the_title(); ?></h1>
  		<p><?php the_content(); ?></p>
       <?php if(get_field("add_brochure" )) {

       ?>
       <button  class="brochure_all" data-toggle="modal" data-target="#myModalbrochure">Download Brochure</button>

       <?php } ?> 

    </div>
</div>

<?php } ?>