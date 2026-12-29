<?php /*
Template Name: Career1 Template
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
	<div class="col-md-6">
		<img src="<?php echo get_template_directory_uri(); ?>/images/Team Pic.jpg" class="img-responsive career_middle_sec_img">
	</div>

		<div class="col-md-6 career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div>
	</div>
	<div class="col-md-12 career_padding">
	<div class="col-md-6 career_middle_sec_single">
		<img src="<?php echo get_template_directory_uri(); ?>/images/image-1.jpg" class="img-responsive career_middle_sec_img">
		<!-- <div class="career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div> -->
	</div>

	<div class="col-md-6 career_middle_sec_single">
		<img src="<?php echo get_template_directory_uri(); ?>/images/image-3.jpg" class="img-responsive career_middle_sec_img">
		<!-- <div class="career_middle_sec_text">
			<h2>Life at <br>KocharTech</h2>
			<p>We provide you an inspiring work culture that encourages innovation, development, and career progression at all levels. While we work hard in the cubicle, we ensure enjoying harder when away from it</p>
		</div> -->
	</div>
	</div>
</div>


<div class="career_temp">
<?php // echo do_shortcode('[contact-form-7 id="41" title="Apply Now"]'); ?>

</div>
<?php $args = array( 'post_type' => 'career', 'post_status' => 'publish', 'posts_per_page' => -1);

					$myposts = get_posts( $args );  
					// echo "<pre>";
					// print_r($myposts);exit;

					$locations = array();
					$departments = array();
					$i=1; ?>

					<?php foreach ( $myposts as $post ) { 
						if (!in_array(get_field('job_location'), $locations)){
	    					// array_push($locations,get_field('job_location'));
	    					$locations[get_field('job_location')] = get_field('job_location');

						  }
						if (!in_array(get_field('job_department'), $departments)){
	    					// array_push($locations,get_field('job_location'));
	    					$departments[get_field('job_department')] = get_field('job_department');

						  }
    							// $locations.push(the_field('job_location'));
						// get_field('job_location')
    			 				$i++;
			  				}
			  				// echo "<pre>";
			  				// print_r($locations);exit;
    			   ?>

	
<div class="container-fluid career_main">
	<h1>See where you fit in</h1>

		

	<div class="col-sm-4 col-md-3">


<!-- for mob -->
	<div class="jobs_filter">
<select size="1" id="location" class="form-control js-example-basic-single validate['required']" title=""  onChange="updateDepartment(this.value);" type="select" name="style">

<option value="">All Location</option>
	<?php
		foreach ($locations as $key => $location) {
			?>
			<option value="<?php echo $key; ?>"><?php echo $location; ?></option>
			<?php
		}
	  ?>
</select>
<select size="1" class="form-control js-example-basic-single validate['required']" title=""  type="select" onChange="updatepage(this.value);" name="style" id="department_list">
	<option value="">All Department</option>
	<?php
		foreach ($departments as $key => $department) {
			?>
			<option value="<?php echo $key; ?>"><?php echo $department; ?></option>
			<?php
		}
	  ?>
</select>
</div>

<!-- for mob -->


<!-- for desk -->

		<div class="career_main_job mob-hide-career">
			<h5>JOB CATEGORY</h5>
			<label><input  size="1" type="radio" name="departments" class="validate['required']"  value="" onChange="updateloc(this.value);">All Department<span class="checkmark"></span></label>
      <?php foreach ($departments as $key => $department) { ?>
      <label><input  size="1" type="radio" name="departments" class="validate['required']"  value="<?php echo $key; ?>" onChange="updateloc(this.value);"><?php echo $department; ?>
      <span class="checkmark"></span></label>  
       <?php } ?>
		</div>

		<div class="career_main_location mob-hide-career">
			<h5>LOCATION</h5>
			<label><input size="1" type="radio" name="locations"  class="validate['required']" value="" onChange="updatedept(this.value);">All Location<span class="checkmark"></span></label> 
       <?php foreach ($locations as $key => $location) { ?>
      <label><input size="1" type="radio" name="locations"  class="validate['required']" value="<?php echo $key; ?>" onChange="updatedept(this.value);"><?php echo $location; ?>
      <span class="checkmark"></span></label>      
      <?php } ?>
		</div>

		<!-- for Desk -->
	</div>
	<div class="col-sm-8 col-md-9">
	
<?php	$args = array( 'post_type' => 'career', 'post_status' => 'publish', 'posts_per_page' => -1);
		$myposts = get_posts( $args ); 

		$i = 1; ?>
	<?php foreach ( $myposts as $post ) : setup_postdata( $post ); 

if($i == 1){

	$cls = "active";
	
}
else{

	$cls = "inactive";
}
?>
<div class="updateable" data-location = "<?php the_field('job_location'); ?>" data-department = "<?php the_field('job_department'); ?>">
	
		<button class="accordion <?php echo $cls; ?>"><?php the_field('job_profile'); ?><br>
		<span>Experience <?php the_field('experience'); ?></span></button>
<div class="panel">
 <div class="col-sm-4 col-md-3">
 	<h5>DEPARTMENT</h5>
 	<h3><?php the_field('job_department'); ?></h3>
</div>
 <div class="col-sm-4 col-md-3">    
 	<h5>LOCATION</h5>
 	<h3><?php the_field('job_location'); ?></h3>
 </div>
 <!-- <div class="col-sm-4 col-md-3">
 	<h5>SALARY</h5>
 	<h3><?php the_field('Salary'); ?></h3>
 </div> -->
 <div class="col-sm-12 col-md-12 career_desc">
 		<h2>JOB DESCRIPTION</h2>
 		<div class="col-md-12"><?php the_field('job_description'); ?></div>
 		<div class="col-md-12">
 		<a href="<?php echo home_url(); ?>/career/<?php echo($post->post_name) ?>"><button type="button" class="career_desc_apply">APPLY</button></a>
<!--  		<button type="button" class="career_desc_refer">Refer a friend</button> -->
 		</div>
 </div>
</div>
</div>
<?php $i++;
 endforeach; 
	wp_reset_postdata(); ?>

	<div id="no_result" class="no-result" style="display:none">No Result found for the selected options</div>





</div>
</div>
<script type="text/javascript">
	function updatedept(area){
		//var department = jQuery('#department_list').val();
		 var department =  jQuery("input[name=departments]:checked").val();
		// alert(department);
		filter_rows(area, department);
	}
	function updateloc(department){
				var area =  jQuery("input[name=locations]:checked").val();
		//		alert(area);
		//var area = jQuery('#location').val();
		filter_rows(area, department);
	}

	function updateDepartment(area){
		var department = jQuery('#department_list').val();
		// var department =  jQuery("input[name=departments]:checked").val();
		// alert(department);
		filter_rows(area, department);
	}
	function updatepage(department){
				//var area =  jQuery("input[name=locations]:checked").val();
		//		alert(area);
		var area = jQuery('#location').val();
		filter_rows(area, department);
	}

	function filter_rows(area, department){

		if(area != ""){

			if(department != ''){
				jQuery(".updateable").map(function(){
					if(jQuery.trim(jQuery(this).attr('data-department')) == jQuery.trim(department) && jQuery.trim(jQuery(this).attr('data-location')).indexOf(jQuery.trim(area)) >= 0)
						jQuery(this).show();
					else
						jQuery(this).hide();
				});
			}else{
				jQuery(".updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-location')).indexOf(jQuery.trim(area)) >= 0)
							jQuery(this).show();
						else
							jQuery(this).hide();
				});
			}
		}else{
			if(department != ''){
				jQuery(".updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-department')) == jQuery.trim(department))
							jQuery(this).show();
						else
							jQuery(this).hide();
					});
			}else{
				jQuery(".updateable").show();

			}
		}	
		check_for_no_records();
	}
	function check_for_no_records(){
		var flag = 0;

		


		jQuery(".updateable").map(function(){
			if(jQuery(this).is(':visible'))
				flag = 1;
		});
		if(flag == 1){
			jQuery("#no_result").hide();
			// $("#jobsList").show();
		}
		else{
			jQuery("#no_result").show();
			// $("#jobsList").hide();
		}
	}
</script>
<script>

jQuery(document).ajaxStart(function(){
                      jQuery("#wait").css("display", "block");
        });
        jQuery(document).ajaxComplete(function(){
                       jQuery("#wait").css("display", "none");
        });
</script>
<style type="text/css">
	#no_result{ /*background: #22b5fb none repeat scroll 0 0;border-color: #22b5fb;color: #fff;*/}
</style>




<script type="text/javascript">
var flkty = new Flickity( '.main-gallery', {
  cellAlign: 'left',
  wrapAround: true,
  prevNextButtons: false,
  autoPlay: 5000,
  draggable: false
});


</script>
<?php get_footer(); ?>