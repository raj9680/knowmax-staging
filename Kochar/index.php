<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme and one
 * of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query,
 * e.g., it puts together the home page when no home.php file exists.
 *
 * @link http://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
<style>
.innerPageHeader {
    height: 0;
    margin-top: 85px;
}

@media only screen and (max-width:767px){
.innerPageHeader {
    height: 0;
    margin-top: 0px;
}
}
</style>
<div id="main-content">

<div class="container">

			<?php wp_reset_query(); if (have_posts()) : while (have_posts()) : the_post(); ?>
			
				<?php the_content(); ?>
			
				<div class="clearfix"></div>

			<?php endwhile; else: ?>

			<p><?php _e('Sorry, no posts matched your criteria', 'wpzoom');?>.</p>
			
			<?php endif; ?>

				<div class="kt_jobslist">
				<?php if(is_page(850)) { ?>

				<?php $args = array( 'post_type' => 'job', 'post_status' => 'publish', 'posts_per_page' => -1);

					$myposts = get_posts( $args );  
					// echo "<pre>";
					// print_r($myposts);exit;

					$locations = array();
					$departments = array();
					$i=1; ?>

					<?php foreach ( $myposts as $post ) { 
						if (!in_array(get_field('location'), $locations)){
	    					// array_push($locations,get_field('location'));
	    					$locations[get_field('location')] = get_field('location');

						  }
						if (!in_array(get_field('department'), $departments)){
	    					// array_push($locations,get_field('location'));
	    					$departments[get_field('department')] = get_field('department');

						  }
    							// $locations.push(the_field('location'));
						// get_field('location')
    			 				$i++;
			  				}
			  				// echo "<pre>";
			  				// print_r($locations);exit;
    			   ?>
<div class="job_wrap">
<div class="left_section inline_block">
    <h2 class="color_orange">Current Opening</h2>
</div>
<div class="right_section inline_block">
<div class="jobs_filter">
<select size="1" id="location" class="js-example-basic-single validate['required']" title=""  onChange="updateDepartment(this.value);" type="select" name="style">

<option value="">All Location</option>
	<?php
		foreach ($locations as $key => $location) {
			?>
			<option value="<?php echo $key; ?>"><?php echo $location; ?></option>
			<?php
		}
	  ?>
</select>
<select size="1" class="js-example-basic-single validate['required']" title=""  type="select" onChange="updatepage(this.value);" name="style" id="department_list">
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
</div>
</div>





					<?php } ?>
			
				<table id="jobsList">
					<?php

					$args = array( 'post_type' => 'job', 'post_status' => 'publish', 'posts_per_page' => -1);

					$myposts = get_posts( $args ); ?>
					<thead>
					<tr>
						<th class="textLeft">Job Profile</th>
						<th class="textCenter">Department</th>
						<th class="textCenter">Location</th>
						<th class="textLeft" width="150">View &amp; Apply</th>
					</tr>
					</thead>
					<tbody>
					<?php foreach ( $myposts as $post ) : setup_postdata( $post ); ?>
						<tr class="updateable" data-location = "<?php the_field('location'); ?>" data-department = "<?php the_field('department'); ?>">
							<td><?php the_field('position_name'); ?></td>
							<td class="textCenter"><?php the_field('department'); ?></td>
							<td class="textCenter"><?php the_field('location'); ?></td>
							<td class="textCenter"><a rel="nofollow" class="button orange small" href="<?php echo home_url(); ?>/job/<?php echo($post->post_name) ?>">Apply Now</a></td>
						</tr>
					<?php endforeach; 
					wp_reset_postdata(); ?>
					</tbody>
				</table> 
				<div id="no_result" class="no-result" style="display:none">No Result found for the selected options</div>

				</div>


	</div>	
</div><!-- .entry-content -->
<script type="text/javascript">
	function updateDepartment(area){
		var department = $('#department_list').val();
		filter_rows(area, department);
	}
	function updatepage(department){
		var area = $('#location').val();
		filter_rows(area, department);
	}
	function filter_rows(area, department){
		if(area != ""){
			if(department != ''){
				$("tr.updateable").map(function(){
					if($.trim($(this).attr('data-department')) == $.trim(department) && $.trim($(this).attr('data-location')).indexOf($.trim(area)) >= 0)
						$(this).show();
					else
						$(this).hide();
				});
			}else{
				$("tr.updateable").map(function(){
						if($.trim($(this).attr('data-location')).indexOf($.trim(area)) >= 0)
							$(this).show();
						else
							$(this).hide();
				});
			}
		}else{
			if(department != ''){
				$("tr.updateable").map(function(){
						if($.trim($(this).attr('data-department')) == $.trim(department))
							$(this).show();
						else
							$(this).hide();
					});
			}else{
				$("tr.updateable").show();
			}
		}	
		check_for_no_records();
	}
	function check_for_no_records(){
		var flag = 0;
		$("tr.updateable").map(function(){
			if($(this).is(':visible'))
				flag = 1;
		});
		if(flag == 1){
			$("#no_result").hide();
			// $("#jobsList").show();
		}
		else{
			$("#no_result").show();
			// $("#jobsList").hide();
		}
	}
</script>
<script>
$(document).ajaxStart(function(){
                      $("#wait").css("display", "block");
        });
        $(document).ajaxComplete(function(){
                       $("#wait").css("display", "none");
        });
</script>
<style type="text/css">
	#no_result{/* background: #22b5fb none repeat scroll 0 0;border-color: #22b5fb;color: #fff;*/}
</style>

<?php
get_footer();
?>