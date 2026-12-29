<?php
/**
 * Template Name: Listing Template
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<main>
<?php
if(get_field('logos_big')) 
          {
          	$big="office_img";
          }
          else
          {
          	$big="";
          }
 ?>
  <div class="clients <?php echo $big ?>">
        <div class="owl-carousel owl-theme">
           <?php

          

// check if the repeater field has rows of data
        if( have_rows('logos') ):

    // loop through the rows of data
         while ( have_rows('logos') ) : the_row();

        // display a sub field value
        ?>
        <div>
         <img src="<?php the_sub_field('logos_single'); ?>">
        </div>
<?php
    endwhile;

else :

    // no rows found

endif;

?>
   </div>
</div>


<div class="container-fluid listing">

 <?php

// check if the repeater field has rows of data
        if( have_rows('solution_list') ):

    // loop through the rows of data
         while ( have_rows('solution_list') ) : the_row();

        // display a sub field value

        ?>
   	
  <div class="list_full">
  
	<div class="list_img">
		<img src="<?php the_sub_field('solution_image'); ?>" class="img-responsive">
	</div>
	<div class="list_text">
		<h2><?php the_sub_field('solution_text'); ?></h2>
		<p><?php the_sub_field('solution_description'); ?></p>
		<a href="<?php the_sub_field('solution_link'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
	</div>

	
</div>

	<?php
	
    endwhile;

else :

    // no rows found

endif;

?>

</div>
</main>



  
<?php get_footer(); ?>
<script>
 jQuery('.office_img .owl-carousel').owlCarousel({

            loop: true,

            autoplay: true,

            autoplayTimeout: 2000,

            autoplayHoverPause: true,

            responsiveClass: true,

            margin: 30,

            responsive: {

                0: {

                    items: 1,

                }, 

                768: {

                    items: 3,

                },

                992: {

                    items: 3

                }

            }

        });
         

    </script>
