<?php /*
Template Name: Career Template
*/ get_header();
 ?>


<div class="container-fluid career_banner">
	<img src="<?php echo get_template_directory_uri(); ?>/images/career_banner.jpg" class="img-responsive">
	<div class="career_banner_head">
		<h2>Your first step towards<br>big dreams</h2>
		<p>Wherever you are in your career journey, we encourage dynamic<br>professionals to join us to work in an innovative environment </p>
		<button id="career_temp">Job Openings</button>
	</div>
</div>

<div class="container-fluid career_middle_sec">
	<div class="career_middle_sec_single">
		<img src="<?php echo get_template_directory_uri(); ?>/images/Team Pic.jpg" class="img-responsive career_middle_sec_img">
		<div class="career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div>
	</div>
	<div class="career_middle_sec_single">
		<img src="<?php echo get_template_directory_uri(); ?>/images/image-1.jpg" class="img-responsive career_middle_sec_img">
		<div class="career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div>
	</div>

	<div class="career_middle_sec_single">
		<img src="<?php echo get_template_directory_uri(); ?>/images/image-3.jpg" class="img-responsive career_middle_sec_img">
		<div class="career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div>
	</div>
</div>


<div class="career_temp">
<h1>See where you fit in</h1>
<?php echo do_shortcode('[contact-form-7 id="41" title="Apply Now"]'); ?>

</div><?php

	/*
<div class="container-fluid career_main">
	<h1>See where you fit in</h1>

		

	<div class="col-sm-4 col-md-3">
		<div class="career_main_job">
			<h5>JOB CATEGORY</h5>
			<label><input type="radio" name="job">Business Development (5)
			<span class="checkmark"></span></label>
			<label><input type="radio" name="job">Finance (1)
			<span class="checkmark"></span> </label>
			<label><input type="radio" name="job">IT (1)
			<span class="checkmark"></span> </label>
			<label><input type="radio" name="job">Marketing (1)
			<span class="checkmark"></span> </label>
			<label><input type="radio" name="job">Human Resources (1)
			<span class="checkmark"></span> </label>
			<label><input type="radio" name="job">Operations (1)
			<span class="checkmark"></span> </label>
			<label><input type="radio" name="job">Training (1)
			<span class="checkmark"></span> </label>
		</div>

		<div class="career_main_location">
			<h5>LOCATION</h5>
			<label><input type="radio" name="loc">Mumbai
			<span class="checkmark"></span></label>
			<label><input type="radio" name="loc">Vadodra
			<span class="checkmark"></span></label>
			<label><input type="radio" name="loc">Bangalore
			<span class="checkmark"></span></label>
			<label><input type="radio" name="loc">Gurgaon
			<span class="checkmark"></span></label>
			<label><input type="radio" name="loc">Kolkata
			<span class="checkmark"></span></label>
			<label><input type="radio" name="loc">Amritsar
			<span class="checkmark"></span></label>
		</div>
	</div>
	<div class="col-sm-8 col-md-9">
		<hr>
		<button class="accordion active">Sr. Manager/Deputy General Manager - BPM<br>
		<span>Experience 3 - 8 years</span></button>
<div class="panel">
 <div class="col-sm-4 col-md-3">
 	<h5>DEPARTMENT</h5>
 	<h3>Business Development</h3>
</div>
 <div class="col-sm-4 col-md-3">    
 	<h5>LOCATION</h5>
 	<h3>Mumbai</h3>
 </div>
 <div class="col-sm-4 col-md-3">
 	<h5>SALARY</h5>
 	<h3>As Per Standards</h3>
 </div>
 <div class="col-sm-12 col-md-12 career_desc">
 		<h2>JOB DESCRIPTION</h2>
 		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat..</p>
 		<button type="button" class="career_desc_apply">APPLY</button>
 		<button type="button" class="career_desc_refer">Refer a friend</button>
 </div>
</div>

<button class="accordion active">Sr. Manager/Deputy General Manager - BPM<br>
		<span>Experience 3 - 8 years</span></button>
<div class="panel">
 <div class="col-sm-4 col-md-3">
 	<h5>DEPARTMENT</h5>
 	<h3>Business Development</h3>
</div>
 <div class="col-sm-4 col-md-3">    
 	<h5>LOCATION</h5>
 	<h3>Mumbai</h3>
 </div>
 <div class="col-sm-4 col-md-3">
 	<h5>SALARY</h5>
 	<h3>As Per Standards</h3>
 </div>
 <div class="col-md-12 career_desc">
 		<h2>JOB DESCRIPTION</h2>
 		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat..</p>
 		<button type="button" class="career_desc_apply">APPLY</button>
 		<button type="button" class="career_desc_refer">Refer a friend</button>
 </div>
</div>


</div>
</div>*/
/*if(!is_page( array(1599)))
{*/
 if($_GET['method']=="liveAgent")
{
?>

<script type="text/javascript">var $zoho=$zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode:"051d6dcb847e25c049ccd9e56e90482bab5155dd8126c85b19e637d7e1780ddc", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript";s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zoho.com/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);d.write("<div id='zsiqwidget'></div>");

$zoho.salesiq.ready = function(embedinfo)
{
$zoho.salesiq.chat.logo("<?php echo esc_url (get_template_directory_uri());?>/img/ktechlogo.png");
$zoho.salesiq.customfield.add(
{
"name":"_default.name",
"hint":"Name", 
"required":"true"
});
$zoho.salesiq.customfield.add(
{
"name":"_default.email",
"hint":"E-Mail ID", 
"required":"true"
});
$zoho.salesiq.customfield.add(
{
"name":"_default.phone",
"hint":"Number", 
"required":"true"
});
$zoho.salesiq.customfield.add(
{
"name":"_default.question",
"hint":"Message (Type and hit Enter)" ,
"required":"true"
});
}
</script>
<?php
}

else
{
?>
<!--  <script type="text/javascript" id="kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6" class="dclg-impact-indicators-async-script-loader">var s = document.createElement('script');s.type = 'text/javascript';s.async = true; s.src = "<?php  //if(is_page(837)) { echo 'https://kochartech.com/chatbot_kochartech/integration-virtualassistance-kipl.js'; } else { echo 'https://kochartech.com/chatbot_kochartech/integration-va-kipl.js'; } ?>";
      var embedder =document.getElementById('kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6');embedder.parentNode.insertBefore(s, embedder);
</script> -->

 <script type="text/javascript" id="kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6" class="dclg-impact-indicators-async-script-loader">var s = document.createElement('script');s.type = 'text/javascript';s.async = true; s.src = "https://kochartech.com/chatbot_kochartech/integration-virtualassistance-kipl.js";
      var embedder =document.getElementById('kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6');embedder.parentNode.insertBefore(s, embedder);
</script>
<?php
}
//}
get_footer(); ?>