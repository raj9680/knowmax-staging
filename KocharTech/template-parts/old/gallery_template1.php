<?php /*
Template Name: Galleryold Template
*/ get_header();
 ?>





	
<?php $args = array( 'post_type' => 'media_gallery', 'post_status' => 'publish', 'posts_per_page' => -1);



/*$images = get_field('custom_gallery');
$size = 'full'; // (thumbnail, medium, large, full or custom size)

if( $images ): ?>
    <ul>
        <?php foreach( $images as $image ): ?>
            <li>
            	<?php echo wp_get_attachment_image( $image['ID'], $size ); ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; */


					$myposts = get_posts( $args );  
					// echo "<pre>";
					// print_r($myposts);exit;

					$cat = array();
					$sub = array();
					$i=1; ?>

					<?php foreach ( $myposts as $post ) { 



						if (!in_array(get_field('gallery_category'), $cat)){
	    					// array_push($locations,get_field('job_location'));
	    					$cat[get_field('gallery_category')] = get_field('gallery_category');
	    					// print_r($cat);
						  }
						if (!in_array(get_field('gallery_subcategories'), $sub)){
	    					// array_push($locations,get_field('job_location'));
	    					$sub[get_field('gallery_subcategories')] = get_field('gallery_subcategories');

						  }
    							// $locations.push(the_field('job_location'));
						// get_field('job_location')
    			 				$i++;
			  				}
			  				// echo "<pre>";
			  				// print_r($sub);
    			   ?>

	
<div class="container-fluid career_main">
	

	<div class="col-sm-4 col-md-3">





<!-- for desk -->

		<div class="career_main_job mob-hide-career">
			<!-- <h5>JOB CATEGORY</h5> -->
			
      <?php foreach ($cat as $key => $cats) { ?>
      <label><input  size="1" type="radio" name="cat" class="validate['required']"  value="<?php echo $key; ?>" onChange="updatecat(this.value);"><?php echo $cats; ?>
      <span class="checkmark"></span></label>  
       <?php } ?>
		</div>

		<div class="career_main_location mob-hide-career">
		
			<br><br><br>
       <?php foreach ($sub as $key => $subs) { ?>
      <label><input size="1" type="radio" name="sub"  class="validate['required']" value="<?php echo $key; ?>" onChange="updatesub(this.value);"><?php echo $subs; ?>
      <span class="checkmark"></span></label>      
      <?php } ?>
		</div>

		<!-- for Desk -->
	</div>
	<div class="col-sm-8 col-md-9">
	
<?php	$args = array( 'post_type' => 'media_gallery', 'post_status' => 'publish', 'posts_per_page' => -1);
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
<div class="updateable" data-cat = "<?php the_field('gallery_category'); ?>" data-sub = "<?php the_field('gallery_subcategories'); ?>">
	
<?php $images = get_field('custom_gallery');
$size = 'full'; // (thumbnail, medium, large, full or custom size)

if( $images ): ?>
    <ul>
        <?php foreach( $images as $image ): ?>
            <li>
            	<?php echo wp_get_attachment_image( $image['ID'], $size ); ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

</div>
<?php $i++;
 endforeach; 
	wp_reset_postdata(); ?>

	<div id="no_result" class="no-result" style="display:none">No Result found for the selected options</div>





</div>
</div>
<script type="text/javascript">
	function updatecat(sub){
		//var department = jQuery('#department_list').val();
		 var cat =  jQuery("input[name=cat]:checked").val();
		// alert(cat);
		filter_rows(sub, cat);
	}
	function updatesub(cat){
		var sub =  jQuery("input[name=sub]:checked").val();
	//	alert(sub);
		//var area = jQuery('#location').val();
		filter_rows(sub, cat);
	}

	

	function filter_rows(sub, cat){

		if(sub != ""){

			if(cat != ''){
				jQuery(".updateable").map(function(){
					if(jQuery.trim(jQuery(this).attr('data-cat')) == jQuery.trim(cat) /*&& jQuery.trim(jQuery(this).attr('data-sub')).indexOf(jQuery.trim(sub)) >= 0*/)
						{
						alert("1"+jQuery.trim(jQuery(this).attr('data-cat')));
						alert("2"+jQuery.trim(cat));
						jQuery(this).show();
						
					}
					
					else
					{
						alert(indexOf(jQuery.trim(sub)));
						jQuery(this).hide();
						alert("not working");
					}
					
				});
			}


			else{
				jQuery(".updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-sub')).indexOf(jQuery.trim(sub)) >= 0)
						{
							jQuery(this).show();
							alert("working1");
						}
						else
						{
							jQuery(this).hide();
						alert("not working1");
					}
				});
			}
		}else{
			if(cat != ''){
				jQuery(".updateable").map(function(){
						if(jQuery.trim(jQuery(this).attr('data-sub')) == jQuery.trim(sub))
						{
							jQuery(this).show();
							alert("working2");
						}
						else
						{
							jQuery(this).hide();	
							alert("not working2");
					}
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




<?php get_footer(); ?>