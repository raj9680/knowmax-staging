<?php
/**
 * Template Name: ChatBot Job Apply
 *
 * @package WordPress
 * @subpackage KocharTech
 * @since KocharTech 1.0
 */

get_header(); ?>
<style type="text/css">
	.jobDetailsPage
	{
		margin-bottom: 20px;
	}
	#jobApplyFor
	{
	     border-bottom: 1px solid rgba(10, 23, 72, 0.4);
     color: unset; 
    background: unset;
	}
</style>

	<script type="text/javascript">



					jQuery(document).ready(function(){

						

					  //jQuery('#jobApplyFor').val("<?php //echo $_GET['dept']; ?>");

					  jQuery('#job_dept').val("<?php echo $_GET['dept']; ?>");
					  jQuery('#job_loc').val("<?php echo $_GET['loc']; ?>");

					  //jQuery('#jobApplyFor').prop('readonly', true);



					  jQuery('.formRow').click(function(){

					        jQuery('.formRow').removeClass('active');

						jQuery(this).addClass('active');

					  })



					})

				</script>

			<div id="primary" class="content-area marginTOP">

	<main id="main" class="site-main" role="main">
	<div id="content-wrap" class="jobDetailsPage">
	<div class="container">
		<!-- <div class="row"> -->

		

		<div class="column_area">



					<div class="container applyform">



						<h3 class="postapply">Online Application Form</h3>



						<?php echo do_shortcode('[contact-form-7 id="41" title="Apply Now"]'); ?>



					</div>

					

				</div>
<!-- 
		</div> -->
		</div>
</div>
</main>
	</div>	

<?php get_footer(); ?>

<script>
	   jQuery('.wpcf7-file').removeAttr('accept');

	</script>