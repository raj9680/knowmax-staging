<?php



/*** Template Name: Career Chat Bot



 * @package WordPress



 *@subpackage Twenty_Fourteen



 * @since KocharTech 1.0



 */



get_header('cb');?>
<div id="wptime-plugin-preloader"></div>
<style type="text/css">
body
{
	font-family: 'Titillium Web', sans-serif;
	margin: 0;
	padding: 0;
	margin-top: 0px;
}
	img
	{
		display: inline-block!important;
	}
	.top_banner
	{
		background-image: url(<?php echo esc_url (get_template_directory_uri());?>/img/career/Banner-Text-Background.jpg);
		background-repeat: no-repeat;
		background-size: cover;
		padding:0px;
	}
	.nopadding
	{
		padding: 0px;
	}
	.banner_text
	{
		text-align: center;
		padding-top: 10%;
	}
	.banner_text h1
	{
		color: #FEE934;
		font-size: 40px;
		text-transform: uppercase;
	}
	.banner_text p
	{
		color: #fff;
		font-size: 24px;
	}
	.banner_img
	{
		text-align: center;
	}
	.career_about_text
	{
	background-color: #F5F5F5;
    padding: 30px 0px;
    text-align: center;
    font-size: 16px;
    font-weight: 300;
    line-height: 26px;
	}
	.career_about_text
	{
		margin-bottom: 0px;
	}
	.life_kochar
	{
		text-align: center;
		padding: 20px 82px;
	}
	.life_kochar h2
	{
		color: #017BC4;
		 font-weight: 400;
    	font-size: 25px;
	}
	.life_kochar p
	{
	font-size: 16px;
    padding: 12px 0px;
    font-weight: 300;
    padding-bottom: 0px;
	}
	.life_kochar .col-md-6, .life_kochar .col-md-12
	{
		padding:15px 0px;
		text-align: center;
	}
	.life_kochar img
	{
		padding: 10px;
		border-radius: 15px!important;
	}

	.career_search
	{
		text-align: center;
	}
	select
	{
	font-size: 18px!important;
    width: 50%!important;
    height: 47px!important;
    border-radius: 0px!important;
    float: left!important;
    color: #3e3e3e!important;
	}
	.bootstrap-select .dropdown-toggle
	{
		font-size: 20px;
    padding-left: 28px;
	}
	.dropdown-toggle.btn-default:hover,.dropdown-toggle.btn-default:focus
	{
	color: #333!important;
    background-color: unset!important;
	}
	.btn-go
	{
	font-size: 22px;
    color: #Fff;
    background: #1777B1;
    padding: 5.5px 46px;
	}
	.career_search h2
	{
	color: #017BC4;
    font-weight: 400;
    font-size: 25px;
	}
	.career_search p
	{
	color:#8e8e8e;
	font-size: 16px;
	padding:10px 0px 20px 0px;
	}
	.btn-transparent
	{
		border: 1px solid #a5a5a5;
    	color: #636363;
		font-size: 14px;
    	padding: 10px 36px;
    	margin:30px 0px;
	}
	.career_test h2
	{
	color: #fff;
    font-weight: 400;
    font-size: 25px;
    text-align: center;
    margin-bottom: 40px;
	}
	.gallery-cell {
  width: 100%;
}

.testimonial {
  text-align: center;
  padding: 0 20px;
}
.testimonial h3, .testimonial p
{
color: #fff;
}
.testimonial img
{
	    width: 75px;
    border-radius: 50%;
}

.testimonial-avatar {
  width: 100px;
  border-radius: 50%;
}

.testimonial-quote {
  display: block;
  font-size: 15px;
  font-weight: 300;
  padding: 10px 0;
  line-height: 28px;
  text-align: justify;
}

.testimonial-author {
  display: block;
  font-weight: 800;
  color: #7AA641;
}
.testimonial h3
{
  font-weight: 700;
  color: #FFE935;
  margin-top: 5px;
    text-align: left;
    margin-bottom: 5px;
}
.testimonial h3 span
{
    text-align: left;
    padding:0px 10px;

}

.flickity-page-dots .dot
{

  background: unset;
  border:1px solid #fff;
  width: 10px;
  height: 10px;
  opacity: 1;
  margin:0px 4px;
}
.flickity-page-dots
{
 bottom: -36px;
}
.flickity-page-dots .dot.is-selected {
  background: #fff;
}
.flickity-viewport
{
    height: 225px!important;
    border: 1px solid #fff;

}
.career_test
{
	background-image: url(<?php echo esc_url (get_template_directory_uri());?>/img/career/testimonial-Background.jpg);
	background-repeat: no-repeat;
	background-size: cover;
	padding: 19px 0px;
	padding-bottom: 63px;
}
.kt_jobslist{

    width: 100%;
}

#jobsList {
    margin: 15px 0;
    width: 100%;
    border-radius: 5px;
    margin-top: 5px;
}
#jobsList th {
    background: #eee;
    color: #0098da;
    font-size: 18px;
    font-weight: 300;
    padding: 7px 10px;
}
#jobsList td {
    padding: 5px 0px;
    text-align: left;
}
.orange {
    color: #00a3ea;
    padding: 7px 10px;
    border-radius: 20px;
    background-color: transparent!important;
    border: 1px solid #00a3ea;
    text-decoration: none;
    display: block;
    background: url(<?php echo esc_url (get_template_directory_uri());?>/images/new-window.png);
	background-repeat: no-repeat;
	background-position: 95%;
	font-size: 13px;
}


.text-center
{
	text-align: center!important;
}
/*.jobl{display: none;}*/
@media screen and (max-width: 1200px)
{
.flickity-viewport {
    height: 249px!important;
}
}
@media screen and (max-width: 991px)
{
	.flickity-viewport {
    height: 272px!important;
}
.banner_text
{
	padding-top: 0%;
}
}
@media screen and (max-width: 767px)
{
.flickity-viewport 
{
    height: 384px!important;
}
	
	.life_kochar
	{
		    padding: 20px 10px;
	}
	.life_kochar .col-md-6
	{
		    padding: 10px 0px;
	}
	.orange
	{
		display: block;
	}
	.jobl {
    width: 100%;
}
}
@media screen and (max-width: 500px)
{
.flickity-viewport 
{
    height:  517px!important;
}
}
@media screen and (max-width: 350px)
{
.flickity-viewport 
{
    height:  384px!important;
}
}
</style>

<div class="container career_search">
	<!-- <h2>See Where You Fit in</h2>
	<p>Confused where to start? Search jobs by location or team</p> -->
	<div class="col-md-12">

    <div class="form-group">

			<?php wp_reset_query(); if (have_posts()) : while (have_posts()) : the_post(); ?>
			
				<?php //the_content(); ?>
			
				<div class="clearfix"></div>

			<?php endwhile; else: ?>

			<p><?php// _e('Sorry, no posts matched your criteria', 'wpzoom');?>.</p>
			
			<?php endif; ?>

				<div class="kt_jobslist">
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
    			   	<?php/* start kks
<div class="job_wrap">
<!-- <div class="left_section inline_block">
    <h2 class="color_orange">Current Opening</h2>
</div> -->
<div class="right_section inline_block">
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
</div>
</div> 	End kks */?>





					
			<div class="jobl">
				<table id="jobsList">
					<?php

					$args = array( 'post_type' => 'career', 'post_status' => 'publish', 'posts_per_page' => -1);

					$myposts = get_posts( $args ); ?>
					<thead>
					<!--<tr>
						<th class="textLeft">Job Profile</th>
					 	<th class="textCenter">Department</th>
						<th class="textCenter">Location</th> 
						<th class="textLeft" width="150">View &amp; Apply</th>
					</tr>-->
					</thead>
					<tbody>
					<?php
						$dept=strtolower($_GET['dept']);
					/*	if($dept=="sales")
						{
							if($dept=="")
							{
							$dept="business development";
						}
						}*/
						$loc= strtolower($_GET['loc']);
					?>

					<?php foreach ( $myposts as $post ) : setup_postdata( $post ); ?>
						<?php
						
						 if(strtolower(get_field('job_department')) == $dept && strtolower(get_field('job_location')) == $loc) {

							$hide =1;

						  

						  }  endforeach; 
					wp_reset_postdata(); ?>

<?php if($hide == 1){ ?>
<h5  style="color:#838495; text-align:left; margin-bottom:0px; margin-top:0px; font-size:16px;    font-weight: 400;">Currently below job openings in <?php echo $loc; ?>:</h5>

<?php } else{ ?>

<h5 style="color:#838495; text-align:left; margin-bottom:10px; margin-top:0px; font-size:16px; font-weight: 400">Currently no job openings for selected profile so submit your resume here!<!-- <?php// echo $loc; ?> : --></h5>

<a rel="nofollow" class="button orange small" style="font-size:16px;" href="<?php echo home_url(); ?>/apply-job/?dept=<?php echo $dept ?>&loc=<?php echo $loc ?>" target="_top">Upload<?php //echo $dept; ?></a>


<?php } ?>
					<?php foreach ( $myposts as $post ) : setup_postdata( $post ); ?>
						<?php
						
						 if(strtolower(get_field('job_department')) == $dept && strtolower(get_field('job_location')) == $loc) { ?>
						<tr class="updateable" data-location = "<?php the_field('job_location'); ?>" data-department = "<?php the_field('job_department'); ?>">
							<!-- <td><?php the_field('job_profile'); ?></td> -->
							<!-- <td class="textCenter"><?php the_field('job_department'); ?></td>
							<td class="textCenter"><?php the_field('job_location'); ?></td> -->
							<td><a rel="nofollow" class="button orange small" style="font-size:16px;"  href="<?php echo home_url(); ?>/career/<?php echo($post->post_name) ?>" target="_top"><?php the_field('job_profile'); ?></a></td>
						</tr>

					<?php } else{ }  endforeach; 
					wp_reset_postdata(); ?>
					</tbody>
				</table> 
				</div>
				<div id="no_result" class="no-result" style="display:none">No Result found for the selected options</div>

				</div>
	</div>

	<!-- <a href="#" class="btn btn-transparent">ALL JOBS</a> -->
</div>
</div>
<!-- my code-->


<script type="text/javascript">


	function updateDepartment(area){
		var department = jQuery('#department_list').val();
		filter_rows(area, department);
	}
	function updatepage(department){
		var area = jQuery('#location').val();
		filter_rows(area, department);
	}
	function filter_rows(area, department){

		if(area != ""){

			if(department != ''){
				jQuery("tr.updateable").map(function(){
					if(jQuery.trim(jQuery(this).attr('data-department')) == jQuery.trim(department) && jQuery.trim(jQuery(this).attr('data-location')).indexOf(jQuery.trim(area)) >= 0)
						jQuery(this).show();
					else
						jQuery(this).hide();
				});
			}else{
				jQuery("tr.updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-location')).indexOf(jQuery.trim(area)) >= 0)
							jQuery(this).show();
						else
							jQuery(this).hide();
				});
			}
		}else{
			if(department != ''){
				jQuery("tr.updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-department')) == jQuery.trim(department))
							jQuery(this).show();
						else
							jQuery(this).hide();
					});
			}else{
				jQuery("tr.updateable").show();

			}
		}	
		check_for_no_records();
	}
	function check_for_no_records(){
		var flag = 0;

		


		jQuery("tr.updateable").map(function(){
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





<?php get_footer('cb'); ?>