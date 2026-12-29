<?php

/**

 * The template for displaying all single posts and attachments

 *

 * @package WordPress

 * @subpackage KocharTech

 * @since KocharTech 1.0

 */



get_header(); ?>



<style type="text/css">
	.col-sm-12, .div.wpcf7, #myModalrefer .modal-content, #myModalrefer .modal-body {
    float: left;
}


.btn-refer
{
	    border-radius: 5px;
    margin-top: 11px;
    padding: 10px 17px;
    font-size: 16px;
    background: #007cc3;
    float: right;
    margin-top: -50px;
}
	.modal-open .modal
	{
		z-index: 999999;
	}
	#myModalrefer div.wpcf7 {
    padding: 0px;
    margin: 0px;
    border: 0px;
}
#myModalrefer .col-md-12 {
    padding: 10px 0px;
}
#myModalrefer .form-control {
    border: 0px;
    box-shadow: none;
    border-bottom: 1px solid #eee;
    margin-bottom: 0px;
}
#myModalrefer .modal-body {
    padding: 10px 0px;
    padding-top: 0px;
}
#myModalrefer .col-md-12:nth-child(5){
    padding: 0px 15px;
}
@media screen and (max-width: 767px)
{
	
	.btn-refer
{
    float: unset;
    margin-top: 10px;
}
	#myModalrefer .col-md-12
	{
		width: 100%;
		padding: 0px;
	}
	#myModalrefer .col-sm-6
	{
		padding: 6px 10px;
	}
}
@media screen and (max-width: 631px)
{
	/*.wpcf7-form .col-sm-6, .wpcf7-form .col-sm-12
	{
		float: unset;
	}*/

	}
</style>



<div id="primary" class="content-area marginTOP">

	<main id="main" class="site-main" role="main">



<?php if( get_post_type() == 'career' ) { ?>



				<script type="text/javascript">



					jQuery(document).ready(function(){

						

					  jQuery('#jobApplyFor').val("<?php the_field('job_profile'); ?>");
					  jQuery('#job_dept').val("<?php the_field('job_department'); ?>");
					  jQuery('#job_loc').val("<?php the_field('job_location'); ?>");

					  jQuery('#jobApplyFor').prop('readonly', true);



					  jQuery('.formRow').click(function(){

					        jQuery('.formRow').removeClass('active');

						jQuery(this).addClass('active');

					  })



					})

				</script>



			<div id="content-wrap" class="jobDetailsPage">



				<div class="container">

				

					<h3 class="postapply">Apply for the post of <b><?php the_field('job_profile'); ?></b>
						<?php echo do_shortcode('[Sassy_Social_Share]'); ?>

					<!-- 	<button type="button" class="btn btn-info btn-lg btn-refer" data-toggle="modal" data-target="#myModalrefer">Refer a Friend</button> -->

					</h3>		

					

				</div>	

				<div class="column_area grey">	



					<div class="container">					



						<?php if(get_field('job_profile')) { ?>

						



							<div class="jobDetails">													

								

								<div class="row">

									<div class="col-xs-6 col-sm-3 col-md-3"><strong>Job Profile:</strong></div>

									<div class="col-xs-6 col-sm-9 col-md-9"><?php the_field('job_profile'); ?></div>

								</div>



								<div class="row">

									<div class="col-xs-6 col-sm-3 col-md-3"><strong>Department:</strong></div>

									<div class="col-xs-6 col-sm-9 col-md-9"><?php the_field('job_department'); ?></div>

								</div>



								<div class="row">

									<div class="col-xs-6 col-sm-3 col-md-3"><strong>Location:</strong></div>

									<div class="col-xs-6 col-sm-9 col-md-9"><?php the_field('job_location'); ?></div>

								</div>



							<!-- 	<div class="row">

									<div class="col-xs-6 col-sm-3 col-md-3"><strong>Salary:</strong></div>

									<div class="col-xs-6 col-sm-9 col-md-9"><?php the_field('Salary'); ?></div>

								</div> -->



								<div class="row">

									<div class="col-md-3"><strong>Job Description:</strong></div>

									<div class="col-md-9"><?php the_field('job_description'); ?></div>

								</div>

								<div class="row">

									<div class="col-md-3"><strong>Desired Candidate Profile:</strong></div>

									<div class="col-md-9"><?php the_field('desired_candidate_profile'); ?></div>

								</div>

								<div class="row">

									<div class="col-md-3"><strong> Experience: </strong></div>

									<div class="col-md-9"><?php the_field('experience'); ?></div>

								</div>

								
								<?php /*
								<div class="row">

									<div class="col-md-3"><strong>Contact Info:</strong></div>

									<div class="col-md-9"><?php the_field('contact_info'); ?></div>

								</div>



								<div class="row">

									<div class="col-md-3"><strong>Email Info:</strong></div>

									<div class="col-md-9"><?php the_field('email_info'); ?></div>

								</div>
									*/?>


							</div>



						<?php } ?>



					</div>



				</div>				



				<div class="column_area">



					<div class="container applyform">



						<h3 class="postapply">Online Application Form</h3>



						<?php echo do_shortcode('[contact-form-7 id="41" title="Apply Now"]'); ?>



					</div>

					

				</div>



			</div>



<?php } 


elseif(get_post_type() == 'internergize')
{

	?>
	 <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/career_new.css">
	 
	 <script type="text/javascript">



jQuery(document).ready(function(){

	

  jQuery('#jobApplyFor').val("<?php the_field('job_profile'); ?>");


  jQuery('#jobApplyFor').prop('readonly', true);




})

</script>

	<section class="career_single_page">
	<div class="flexible">
		<div class="career_single_page_left">
			<h4>Job Profile:</h3>
			<h2><?php the_field('job_profile'); ?></h2>
			
			<div class="career_single_page_full">
				<!-- <div class="career_single_page_full_head"><h3>Job Description: </h3></div> -->
				<div class="career_single_page_full_text"><?php the_field('job_description'); ?></div>
			</div>
			<div class="career_single_page_full">
				<!-- <div class="career_single_page_full_head"><h3>Desired Candidate Profile: </h3></div> -->
				<div class="career_single_page_full_text"><?php the_field('desired_candidate_profile'); ?></div>
			</div>
			

		</div>
		<div class="career_single_page_form">
		<h2>Online Application Form</h2>
			<?php echo do_shortcode('[contact-form-7 id="3356" title="Internergize"]'); ?>
		</div>
	</div>
</section>
<?php 
}

else { 

		// Start the loop.

		
			// Include the single post content template.

			get_template_part( 'template-parts/content/content', 'single' );



		

		

		?>



	</main><!-- .site-main -->



<?php } ?>



</div><!-- .content-area -->

<div id="myModalrefer" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Refer a Friend</h4>
      </div>
      <div class="modal-body">
      <?php echo do_shortcode('[contact-form-7 id="1432" title="Refer a Friend Career"]') ?>
      </div>
    </div>

  </div>
</div>


<?php get_footer();?>
<!-- <script type="text/javascript" id="kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6" class="dclg-impact-indicators-async-script-loader">var s = document.createElement('script');s.type = 'text/javascript';s.async = true; s.src = 'https://nlp.kochartech.com/cb_kochartech/integration-virtualassistance-kipl.js'; var embedder =document.getElementById('kipl-chatbot-embedder-5b8cf3a4-b0f0-13e9-3737-d5a159268ae6');embedder.parentNode.insertBefore(s, embedder);
</script> -->

 <script type="text/javascript">
var current_job= window.location.href;
jQuery("#current-job").val(current_job);
</script> 
<script>
	   jQuery('.wpcf7-file').removeAttr('accept');

	</script>