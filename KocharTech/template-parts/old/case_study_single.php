<?php 
/*
Template Name: Single Case Study Template
*/
get_header();
 ?>


<div class="container-fluid case_study_banner">
	<div class="col-md-6 case_study_banner_left">
		<?php the_field('case_study_banner_text'); ?>
	</div>
	<div class="col-md-6 text-center">
		<img src="<?php the_field('case_study_banner_image'); ?>" class="img-responsive">
	</div>
</div>


<div class="container-fluid case_study_about">
	<div class="col-sm-5 col-md-6">
		<h1><?php the_field('case_study_about_heading'); ?></h1>
		<p><?php the_field('case_study_about_text'); ?></p>

		<h1 class="case_study_about_sec"><?php the_field('case_study_key_takeways'); ?></h1>

		<div class="flexible">

		<?php while(has_sub_field('case_study_key_takeways_single')): ?>

		<div class="case_study_about_single">
			<div class="case_study_about_single_image">
				<img src="<?php the_sub_field('case_study_key_takeways_single_image'); ?>">
			</div>

			<div class="case_study_about_single_text">
				<h2><?php the_sub_field('case_study_key_takeways_single_heading'); ?></h2>
				<p><?php the_sub_field('case_study_key_takeways_single_text'); ?></p>
			</div>

		</div>

		<?php endwhile ?>

		<?php wp_reset_postdata(); ?> 
		
		</div>

	</div>
	<div class="col-sm-1 col-md-1"></div>
	<div class="col-sm-5 col-md-5 case_study_about_form">
		<h1>Get Complete Case Study</h1>
		<?php echo do_shortcode('[contact-form-7 id="1626" title="Case Study"]'); ?>
	</div>

</div>



<?php get_footer(); ?>