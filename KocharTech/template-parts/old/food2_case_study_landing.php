<?php 
/*
Template Name: Food2 Case Study Landing Template
*/
get_header();
 ?>
<style type="text/css">
	.landing_page
	{
		background:#0B0F2A;
    	padding: 20px 87px;
    	text-align:center;
    	padding-bottom: 0px;
	}
	.case_study_about_single
	{
		width: 33%;
		margin-top: 20px;
		margin-bottom: 0px;
		text-align: left;
	}
	.landing_page_feature p
	{
	font-size: 15px;
    color: #434460d9;
    font-weight: 600;
}
span.wpcf7-not-valid-tip, .footer_copyright
{
	display: none;
}
	.landing_page h1
	{
		color: #2BC0E8;
		font-family: 'Oswald', sans-serif;
		text-transform: uppercase;
		font-weight: 200;
		text-align: center;
		line-height: 40px;
		padding-bottom: 20px;
		word-spacing: 4px;
		margin-top: 0px;
		font-size: 30px;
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
    	margin-top: 10px;
}
body
{
	padding-top: 0px;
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
h1
{
	font-family: 'Oswald', sans-serif;
	text-transform: uppercase;
}
.case_study_about_sec {
    margin-top: 20px;
}
.cs-landing
{
    padding-top: 25px;
    line-height: 25px;
}
	.landing_page_feature
	{
		padding: 20px 87px;
	}
	.wid
	{
		width: 300px;
	}
	.landing_header
	{
		padding: 10px 87px;
	}
	.landing_page_feature h2
	{
	font-size: 18px;
    line-height: 27px;
    text-align: left;
    color: #42445B;
    font-weight: 600;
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
.landing_page_form .col-md-6:nth-child(2n)
{
	padding-right: 0px;
}
.landing_page_form .col-md-6
{
	padding-left: 0px;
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
.navbar-fixed, .homepage_footer {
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
		.landing_page_form .col-md-6
		{
			padding-right: 0px!important;
		}
		.landing_page_feature_single
		{
			width: 100%;
			margin-right: 0px;
			margin-bottom: 50px;
		}
		.landing_page_feature h2
		{
			    margin-top: 20px;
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
}
@media screen and (max-width:430px)
	{
.case_study_about_single {
    width: 100%;
    margin-bottom: 30px;
    }
}
</style>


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
	<div class="col-sm-6 col-md-6">
		<h1>How Kochartech assisted a leading online food delivery app reduce AHT by 15%</h1>
		<img src="<?php echo get_template_directory_uri(); ?>/images/landing/img.png" class="img-responsive wid">
	</div>
	<div class="col-sm-1 col-md-1"></div>
	<div class="col-sm-5 col-md-4 landing_page_form">
	<h2>GET COMPLETE CASE STUDY</h2>
	<?php echo do_shortcode('[contact-form-7 id="1744" title="Case Study Landing"]'); ?>
	</div>
</div>

<div class="container-fluid landing_page_feature">
	
	

	<div class="col-sm-6 col-md-6">
		<h1 class="case_study_about_sec">Key Takeways:</h1>

		<div class="flexible">

		
		<div class="case_study_about_single">
			

				<img src="<?php echo get_template_directory_uri(); ?>/images/landing/1.png">
				<h2>15%</h2>
				<p>AHT Reduced</p>
			</div>


			<div class="case_study_about_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/landing/2.png">
				<h2>10%</h2>
				<p>C-Sat Increased</p>
			</div>



			<div class="case_study_about_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/landing/3.png">
				<h2>89% to 92%</h2>
				<p>CQ Score Enhanced in 3 Months</p>
			</div>
 
		
		</div>
	</div>
<div class="col-sm-6 col-md-6">
		<h1>About the Client</h1>
		<p class="cs-landing">Our client is an online food delivery service provider launched in 2014 operating in more than 65 cities & have 9000+ restaurants on its platform. They make seamless co-ordination between customers & restaurants while aiming to provide stellar services to urban foodies & working professionals. </p>

	</div>
</div>


<div class="container-fluid landing_copyright">
	<p>Copyright © 2019 KocharTech. All Rights Reserved.</p>
</div>
<?php get_footer(); ?>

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
    window.history.pushState({}, document.title, "/" + "food-case-study/");
</script>