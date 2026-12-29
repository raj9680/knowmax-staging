<?php 
/*
Template Name: Contact Template
*/
get_header();
 ?>


<div class="container-fluid contact_page">

	<h1>We would love to hear from you!</h1>
	<div class="col-md-12 contact_form">
		<h2>Fill out the form and we will be in touch as soon as possible</h2>
		<?php echo do_shortcode('[contact-form-7 id="46" title="Main Contact"]') ?>
	</div>
</div>


<div class="container-fluid contact_addresss">
	<div class="col-sm-5 col-md-5">
	<div class="contact_office1">
		<h1>Corporate Office</h1>
		<h2>Gurgaon</h2>
		<p>Kochar Infotech Limited<br>
76-B, Udyog Vihar, Phase-4, <br>
Gurgaon -122001</p>
		<b>Contact No. +91-9877098771</b>
	</div>
	<div class="contact_office1">
		<h1>Marketing Office</h1>
		<h2>Mumbai</h2>
		<p>WeWork, 247 Park,<br>
Lal Bahadur Shastri Rd,<br>
Gandhi Nagar 13th Floor,<br>
Hindustan C, Maharashtra 400079</p>
		<b>Contact No. +91-9877098771</b>
	</div>
	</div>
	<div class="col-sm-7 col-md-7 other_offices">
		<h1>Other Offices</h1>
		<button class="accordion active">Amritsar</button>
				<div class="panel">
				 <div class="col-sm-6 col-md-4">
				 Kochar Infotech Limited<br>
Nidhi-2, Lawrence Road,<br>
Amritsar – 143001<br>
				 </div>
				 <div class="col-sm-6 col-md-4">
				Kochar Infotech Limited<br>
311, Green Avenue,<br>
Amritsar – 143001<br>
				 </div>
				</div>


					<button class="accordion">Kolkata</button>
				<div class="panel">
				 <div class="col-md-6">
				Kochar Infotech Limited<br>
“Swastik Building”,<br>Kazi Nazrul Islam Avenue (VIP Road)<br>
Kolkata – 700157
				 </div>
				
				</div>


					<button class="accordion">Ludhiana</button>
				<div class="panel">
				 <div class="col-md-6">
				Kochar Infotech Limited<br>
Savitri-2 Complex, 2nd Floor,<br>Dholewal Chowk, Ludhiana,<br>Punjab – 141003
				 </div>
			
				</div>


					<button class="accordion">Vadodara</button>
				<div class="panel">
				 <div class="col-md-6">
				Kochar Infotech Limited<br>Kirti Plaza, Nr. Pramukh Prasad Cross Roads, Manjalpur,<br>Vadodara – 390011
				 </div>
				
				</div>



	</div>
</div>
<?php get_footer(); ?>