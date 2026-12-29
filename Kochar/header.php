<?php

/**

 * The Header for our theme

 *

 * Displays all of the <head> section and everything up till <div id="main">

 *

 * @package WordPress

 * @subpackage Twenty_Fourteen

 * @since Twenty Fourteen 1.0

 */

?>
<!DOCTYPE html>

<!--[if IE 7]>

<html class="ie ie7" <?php language_attributes(); ?>>

<![endif]-->

<!--[if IE 8]>

<html class="ie ie8" <?php language_attributes(); ?>>

<![endif]-->

<!--[if !(IE 7) & !(IE 8)]><!-->

<html <?php language_attributes(); ?>>

<!--<![endif]-->

<head>

    <link rel="shortcut icon" href="<?php echo esc_url (get_template_directory_uri());?>/img/Fav - K.png" />

    <meta charset="<?php bloginfo( 'charset' ); ?>">

    <meta name="viewport" content="width=device-width">

    <meta name="google-site-verification" content="hlf4oaDWPM4s015KzBh-yWzR-An00LfFNDlNIslMI9o" />
	<meta name="facebook-domain-verification" content="fw21klh8fo61h4lc0vuts2rrcgoq4n" />

    <title><?php wp_title( '|', true, 'right' ); ?></title>

    <link rel="profile" href="http://gmpg.org/xfn/11">

    <!-- link rel="pingback" href="<?php //bloginfo( 'pingback_url' ); ?>"-->

    <!--[if lt IE 9]>

	<script src="<?php echo get_template_directory_uri(); ?>/js/html5.js"></script>

	<![endif]-->
	
	
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '768318817016708');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=768318817016708&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

    <!-- <script>



  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){



  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),



  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)



  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');



 



  ga('create', 'UA-97509826-1', 'auto');



  ga('send', 'pageview');



 



</script>
 -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-18695877-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-18695877-1');
    </script>

    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?php bloginfo('template_url') ?>/css/bootstrap.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <script src="<?php bloginfo('template_url') ?>/js/bootstrap.js"></script>

    <link rel="stylesheet" href="<?php bloginfo('template_url') ?>/css/style_new.css">

</head>



<body <?php body_class(); ?>>

    <?php 
$directoryURI = $_SERVER['REQUEST_URI'];
$path = parse_url($directoryURI, PHP_URL_PATH);
$components = explode('/', $path);
$first_part = $components[1];
?>

    <header>
        <nav class="navbar main-navbar" <?php echo $first_part ?>>
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php bloginfo('template_url') ?>/img/logo1.png" class="img-responsive" alt="Kochar Logo">
                </a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav navbar-right">
                    <li class="<?php if ($first_part=="") {echo "active"; } else  {echo "";}?>"><a
                            href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><a
                            href="<?php if ( wp_is_mobile() ) { echo esc_url( home_url( '/' ) ); ?>our-business/ <?php } else{ echo "#"; } ?>">Our
                            Companies</a>
                        <ul class="dropdown-menu">
                            <li><a href="https://maxicus.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/maxicus.png"></a>
                                <span>Maximizing Customer Experience</span></li>
                            <li><a href="https://knowmax.ai" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/knowmax.png"></a>
                                <span>Single Source of Truth</span>
                            </li>
                            <li><a href="https://igzy.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/igzy.png"></a>
                                <span>Intelligent Security Solutions</span></li>
                            <li><a href="https://devicemax.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/devicemax-menu.png"></a>
                                <span>MDM solutions for enterprises</span></li>
                                <li><a href="https://devicemax.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/Leapmax-Logo.png" style="width:126px"></a>
                                <span>Remote Employee Monitoring</span></li>

                            <li><a href="https://kochiva.com" target="_blank">
			<!---<img src="<?php bloginfo('template_url') ?>/images/header/kochiva.png">-->
<img src="https://kochiva.com/wp-content/themes/Kochiva/kasset/assets/kochiva-logo.svg" style="width:126px">

</a>
                                <span>Gets You Ahead</span></li>
                                <li><a href="https://kochartex.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/kochartex.png"></a>
                                <span>Woolen Fabric & Garments</span></li>
                            <li><a href="https://owncraft.in" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/owncraft.png"></a>
                                <span>One-stop Shop For all Woolen Needs</span></li>

                                <li><a href="https://trinjann.com" target="_blank"><img
                                        src="<?php bloginfo('template_url') ?>/images/header/trinjann_logo.png" style="width:100px"></a>
                                <span>A Phulkari Collective</span></li>
                            
                        </ul>
                    </li>
                    <li class="<?php if ($first_part=="abhay-foundation") {echo "active"; } else  {echo "";}?>"><a
                            href="https://kocharfoundation.org/" target="_blank">Foundation</a></li>

                    <li class="<?php if ($first_part=="contact-us") {echo "active"; } else  {echo "";}?>"><a
                            href="<?php echo esc_url( home_url( '/' ) ); ?>contact-us/">Contact Us</a></li>
                </ul>
                <!-- <ul class="menu_right">
            <li><a href="https://www.kochartech.com/abhay-foundation/" target="_blank"><img src="images/abhay-logo.png"></li></a>
        </ul> -->
            </div>


        </nav>
    </header>
