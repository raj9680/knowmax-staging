<?php

/*
Template Name: Become a Partner
*/
get_header(); ?>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


<div class="container-fluid become_partner">
<div class="flexible">
	<div class="become_partner_banner_left">
		<h2>Build a Better Way Forward</h2>
		<p>Align your competencies, client references, and industry relationships with our cutting-edge products, proven track record, and trusted solutions to achieve market differentiation. Unlock a combined potential to advance towards stronger bottom lines.
		<br><br>
		Gaining an edge in the market requires innovation, experience, and expertise. Let’s scale newer heights together by mingling our capabilities, solutions, and investments.

		</p>
<!-- 		<a data-toggle="modal" data-target="#become_partner">Become a Partner</a> -->
		<a href="https://www.kochartech.com/contact">Become a Partner</a>
	</div>
	<div class="become_partner_banner_right">
		<h2>The Solutions with Proven Track Record </h2>
		<div class="flexible">
			<div class="become_partner_banner_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-knowledge-management.png">
				<h3>SaaS<br>Solutions</h3>
			</div>
			<div class="become_partner_banner_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-bpm-solutions.png">
				<h3>BPM<br>Solutions</h3>
			</div>
			<div class="become_partner_banner_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-iot-solutions.png">
				<h3>IoT<br>Solutions</h3>
			</div>
			<div class="become_partner_banner_single">
				<img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-digital-engagement.png">
				<h3>Digital<br>Transformation</h3>
			</div>
		</div>
	</div>
</div>
</div> 


 
<div class="container-fluid award_cred" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/industry_awards/bg-count.png')">

  <div class="flexible">
  <div class="award_cred_single">
  	<h3><!-- <span data-init="0" data-max="15" data-anim="300">+</span> -->15+</h3>
    <p>Years of Serving Clients</p>
  </div>

  <div class="award_cred_single">
  	<h3><!-- <span data-init="0" data-max="" data-anim="300"> </span>-->4 Billion+</h3>
    <p>Transactions</p>
  </div>

  <div class="award_cred_single">
  	<h3><!-- <span data-init="0" data-max="" data-anim="300"></span> -->20</h3>
    <p>Countries Deployment</p>
  </div>

  <div class="award_cred_single">
  	<h3><!-- <span data-init="0" data-max="1059" data-anim="300"></span> -->3500+</h3>
    <p>Solution Providers</p>
  </div>
</div>
</div>



<!-- <div class="container-fluid partner_industries">
<h2>Empowering Businesses across Industries</h2>
<div id="tabs">
  <ul>
    <li><a href="#tabs-1">BFSI</a></li>
    <li><a href="#tabs-2">Telecom</a></li>
    <li><a href="#tabs-3">E-Commerce</a></li>
    <li><a href="#tabs-4">Retail</a></li>
    <li><a href="#tabs-5">QSR</a></li>
  </ul>
  <div id="tabs-1">
	<img src="<?php echo get_template_directory_uri(); ?>/images/partner/bfsi.png" >
  </div>
  <div id="tabs-2">
	<img src="<?php echo get_template_directory_uri(); ?>/images/partner/img-telecom.png" >
  </div>
  <div id="tabs-3">
	<img src="<?php echo get_template_directory_uri(); ?>/images/partner/img-ecommerce.png" >
  </div>
  <div id="tabs-4">
	<img src="<?php echo get_template_directory_uri(); ?>/images/partner/img-retail.png" >
  </div>
  <div id="tabs-5">
	<img src="<?php echo get_template_directory_uri(); ?>/images/partner/img-qsr.png" >
  </div>

</div>


</div> -->


<div class="knowmax_experience">
<h1>Nurturing Customer Experience</h1>

    <div class="flexible">
        <div class="knowmax_experience_single">
            <div class="knowmax_experience_single_image">
                <img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-sales.png">
            </div>
            <h2>Sales & Marketing Support</h2>
            <p>Explore a global reach and industry relationships for business expansion.</p>
        </div>
        <div class="knowmax_experience_single">
        <div class="knowmax_experience_single_image">
            <img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-training.png">
        </div>
            <h2>Training Support</h2>
            <p>Get your business aligned to our specialized training & expertise and stay updated.</p>
        </div>
        <div class="knowmax_experience_single">
        <div class="knowmax_experience_single_image">
            <img src="<?php echo get_template_directory_uri(); ?>/images/partner/ic-technical-support.png">
        </div>
            <h2>Technical Support</h2>
            <p>Count on our seasoned support personnel for advice on best practices and technical glitches.</p>
        </div>
    </div>
</div>








<div class="modal fade" id="become_partner" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
        <h2 class="modal-title" id="exampleModalLabel">Become a Partner</h2>
      </div>
      <div class="modal-body client-subscription">

      <?php echo do_shortcode( '[contact-form-7 id="1760" title="Become a Partner"]' ); ?>
       
       

      </div>
     
    </div>
  </div>
</div>

<?php get_footer();

?>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
  jQuery( function() {
    jQuery( "#tabs" ).tabs().addClass( "ui-tabs-vertical ui-helper-clearfix" );
    jQuery( "#tabs li" ).removeClass( "ui-corner-top" ).addClass( "ui-corner-left" );
  } );
  </script>