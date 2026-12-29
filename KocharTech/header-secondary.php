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
 * @version 2
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	
<!--     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->
	<link rel="profile" href="https://gmpg.org/xfn/11" />
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.theme.default.min.css" rel="stylesheet">
    <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css">

    </head>
	<style>
    .topbar-header {
        background-color: #fff;
        position: fixed;
        width: 90%;
        top: 20px;
        z-index: 99;
        box-shadow: 0px 4px 10px 0px #0000001A;
		    margin: 0 5%;
    border-radius: 5px;

    }
    
    .sticky {
        position: fixed;
        top: 0px;
        width: 100%;
		margin:0;
		border-radius:0px;
    }
    
    .contact-org {
        background: #EF7730;
        border-radius: 50px;
        padding: 7px 30px !important;
        color: #fff;
        font-weight: 600;
        margin-left: 20px;
    }
		.contact-org:hover{
			color:#fff;
		}
    
    .head-tex {
        font-size: 16px;
        font-weight: 600;
        margin-left: 20px;
    }
		 .d-head-tex {
        font-size: 16px;
			 font-weight: 600;}
		.navbar-nav .nav-link.active, .navbar-nav .nav-link.show {
    color: #000000a6 !important;
}

		@media only screen and (max-width:767px){
			.topbar-header {width:100%; margin:0;}
			.contact-org {width: 50%;margin-left: 0px; padding: 7px 10px !important;}
			.navbar-nav .dropdown-menu {border:none;}
			.navbar-toggler { border: none !important;}
			.navbar-brand img{width:65%;}
			.head-tex {margin-left:0;}
			.mob-nav{padding-left:0 !important;}
		}
</style>
<header class="topbar-header" id="myHeader">
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
            <a href="https://www.kochartech.com/" class="navbar-brand d-flex align-items-center">
                <img src="https://www.kochartech.com/wp-content/uploads/2020/07/logo-ktech-1.svg" width="200px" height="49px" >
            </a>
            <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
            <div class="collapse navbar-collapse px-4" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0 mob-nav">
                    <a href="https://www.kochartech.com/#solutions" class="nav-item nav-link head-tex active">Solutions</a>
					<a href="https://www.kochartech.com/about-us/" class="nav-item nav-link head-tex">About Us</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link head-tex dropdown-toggle" data-bs-toggle="dropdown">Resources</a>
                        <div class="dropdown-menu fade-up m-0">
                            <a href="https://www.kochartech.com/blog/" class="dropdown-item dhead-tex">Blogs</a>
                            <a href="https://www.kochartech.com/case-study/" class="dropdown-item d-head-tex">Case Studies</a>
                        </div>
                    </div>
                    
                    <a href="https://www.kochartech.com/careers/" class="nav-item nav-link head-tex">Careers</a>
					  <a href="https://kocharfoundation.org/" class="nav-item nav-link head-tex">CSR</a>
                    <a href="https://www.kochartech.com/contact/" class="nav-item nav-link contact-org">Contact Us</a>
                </div>

            </div>
        </nav>
    </div>
	<?php //wp_head(); ?>
</header>
	
	

	<script>
        window.onscroll = function() {
            myFunction()
        };

        var header = document.getElementById("myHeader");
        var sticky = header.offsetTop;

        function myFunction() {
            if (window.pageYOffset > sticky) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        }
    </script>
