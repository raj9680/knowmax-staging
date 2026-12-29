<?php /*
Template Name: Gallery Template
*/ get_header();
 ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/gallery.css">

<div class="container-fluid gallery_header">
	<h1>Media Gallery</h1>
	<div class="col-sm-3 col-md-3">

<?php	if ( !wp_is_mobile() ) { ?>


		<div class="categories">
			<h2>Category</h2>
			<label><input type="radio" name="Category" value="Employee Engagement" checked="">Employee Engagement
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="Category" value="Mobile World Congress">Mobile World Congress
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="Category" value="Abhay Foundation">Abhay Foundation
			<span class="checkmark"></span>
			</label>
			<hr>
		</div>

		<div class="location">
			<h2>Location</h2>
			<label><input type="radio" name="Location" value="Amritsar Corporate" selected>Amritsar Corporate
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="Location" value="Amritsar">Amritsar
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="Location" value="Gurgaon">Gurgaon
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="Location" value="Kolkata">Kolkata
			<span class="checkmark"></span>
			</label>
			<hr> 
			<label><input type="radio" name="Location" value="Ludhiana">Ludhiana
			<span class="checkmark"></span>
			</label>
			<hr>
		</div>

		<div class="years">
			<h2>Years</h2>
			<!-- <label><input type="radio" name="years" value="2015">2015
			<span class="checkmark"></span>
			</label>
			<hr> -->
			<label><input type="radio" name="years" value="2016">2016
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="years" value="2017">2017
			<span class="checkmark"></span>
			</label>
			<hr>
			<!-- <label><input type="radio" name="years" value="2018">2018
			<span class="checkmark"></span>
			</label>
			<hr> -->
			<label><input type="radio" name="years" value="2019" selected>2019
			<span class="checkmark"></span>
			</label>
			<hr>
		</div>

		<div class="locationcsr">
			<h2>Location</h2>
			<label><input type="radio" name="locationcsr" value="Amritsarcsr" selected>Amritsar
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="locationcsr" value="Gurgaoncsr">Gurgaon
			<span class="checkmark"></span>
			</label>
			<hr>
			<label><input type="radio" name="locationcsr" value="Vadodaracsr">Vadodara
			<span class="checkmark"></span>
			</label>
			<hr>
			
		</div>

		<?php } else { ?>

		<div class="categories">
			<h2>Category</h2>
			<select class="form-control">
				<option name="Category" value="Employee Engagement" checked="">Employee Engagement</option>
				<option name="Category" value="Mobile World Congress">Mobile World Congress</option>
				<option name="Category" value="Abhay Foundation">Abhay Foundation</option>
			</select>
		</div>

		<div class="location">
			<h2>Location</h2>
			<select class="form-control">
				<option name="Location" value="Amritsar Corporate" checked="">Amritsar Corporate</option>
				<option name="Location" value="Amritsar">Amritsar</option>
				<option name="Location" value="Gurgaon">Gurgaon</option>
				<option name="Location" value="Kolkata">Kolkata</option>
				<option name="Location" value="Ludhiana">Ludhiana</option>
			</select>
		</div>

		<div class="years">
			<h2>Years</h2>
			<select class="form-control">
				<option type="radio" name="years" value="2016">2016</option>
				<option type="radio" name="years" value="2017">2017</option>
				<option type="radio" name="years" value="2019" checked="">2019</option>
			</select>
		</div>

		<div class="locationcsr">
			<h2>Location</h2>
			<select class="form-control">
				<option type="radio" name="locationcsr" value="Amritsarcsr" checked="">Amritsar</option>
				<option type="radio" name="locationcsr" value="Gurgaoncsr">Gurgaon</option>
				<option type="radio" name="locationcsr" value="Vadodaracsr">Vadodara</option>
			</select>
		</div>


		<?php } ?>

	</div>
	<div class="col-sm-9 col-md-9">
		<?php

// check if the repeater field has rows of data
if( have_rows('galleries') ):
$count=1;
 	// loop through the rows of data
    while ( have_rows('galleries') ) : the_row();




	 $images = get_sub_field('single_gallery');
$size = 'full'; // (thumbnail, medium, large, full or custom size)

if( $images ): ?>



	<div class="gallery">
		



    <div class="hide<?php echo $count; ?>">
    <div class="flexible">
        <?php
        	
         foreach( $images as $image ): ?>

        		
			
			<a href="<?php echo $image['sizes']['large']; ?>" rel="hash_<?php echo $count; ?>">
				<img src="<?php echo $image['sizes']['thumbnail'] ?>">
			</a>
			
            
        <?php endforeach; ?>
    </div>
    </div>

</div>

<?php endif; 
$count++;

    endwhile;

else :

    // no rows found

endif;

?>
	</div>
</div>






<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/gallery.js"></script>
<script>
jQuery(gallery.construct('hash_1|hash_2|hash_3|hash_4|hash_5|hash_6|hash_7|hash_8|hash_9|hash_10|hash_11'));
</script>
<script type="text/javascript">
    jQuery(document).ready(function(){
	
	<?php	if ( !wp_is_mobile() ) { ?>
        jQuery("input[type='radio']").change(function(){

        	var ee = jQuery("input[name='Category']:checked").val();
         var loc = jQuery("input[name='Location']:checked").val();
         var years = jQuery("input[name='years']:checked").val();
         var locationcsr = jQuery("input[name='locationcsr']:checked").val();



       <?php } else {?>
        	jQuery('select').on('change', function() {
        		var ee = jQuery("option[name='Category']:selected").val();
         var loc = jQuery("option[name='Location']:selected").val();
         var years = jQuery("option[name='years']:selected").val();
         var locationcsr = jQuery("option[name='locationcsr']:selected").val();
        <?php } ?>
 
           
        

            if(ee == "Employee Engagement" && loc == "Amritsar Corporate"){
                jQuery('.hide2, .hide3, .hide4, .hide5, .hide6, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide1').fadeIn();
                
            }

            else if(ee == "Employee Engagement" && loc == "Amritsar"){
                jQuery('.hide1, .hide3, .hide4, .hide5, .hide6, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide2').fadeIn();
               
            }

            else if(ee == "Employee Engagement" && loc == "Gurgaon"){
                jQuery('.hide1, .hide2, .hide4, .hide5, .hide6, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide3').fadeIn();
                
            }
            else if(ee == "Employee Engagement" && loc == "Kolkata"){
                jQuery('.hide1, .hide2, .hide3, .hide5, .hide6, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide4').fadeIn();
                
            }

            else if(ee == "Employee Engagement" && loc == "Ludhiana"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide6, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide5').fadeIn();
                
            }

            else if(ee == "Mobile World Congress" && years == "2016"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide7, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide6').fadeIn();
               
            }

            else if(ee == "Mobile World Congress" && years == "2017"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide6, .hide8, .hide9, .hide10, .hide11').hide();
                jQuery('.hide7').fadeIn();
               
            }
             else if(ee == "Mobile World Congress" && years == "2019"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide6, .hide7, .hide9, .hide10, .hide11').hide();
                jQuery('.hide8').fadeIn();
            }

            else if(ee == "Abhay Foundation" && locationcsr == "Amritsarcsr"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide6, .hide7,.hide8, .hide10, .hide11').hide();
                jQuery('.hide9').fadeIn();
            }

            else if(ee == "Abhay Foundation" && locationcsr == "Gurgaoncsr"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide6, .hide7, .hide8, .hide9, .hide11').hide();
                jQuery('.hide10').fadeIn();
            }

            else if(ee == "Abhay Foundation" && locationcsr == "Vadodaracsr"){
                jQuery('.hide1, .hide2, .hide3, .hide4, .hide5, .hide6, .hide7, .hide8, .hide9, .hide10').hide();
                jQuery('.hide11').fadeIn();
            }

            if(ee == "Employee Engagement")
            {
            	 jQuery('.location').fadeIn();
            	 jQuery('.years, .locationcsr').hide();
            }
            else if(ee == "Mobile World Congress")
            {
            	 jQuery('.location, .locationcsr').hide();
            	 jQuery('.years').fadeIn();
            }
            else if(ee == "Abhay Foundation")
            {
            	 jQuery('.location, .years').hide();
            	 jQuery('.locationcsr').fadeIn();
            }



        });
        
    });
</script>