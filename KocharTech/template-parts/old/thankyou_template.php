<?php 
/*
Template Name: Thankyou Template
*/
get_header();
 ?>


<div class="container-fluid thank_you">

	<?php the_post_thumbnail(); ?>
	
	<?php the_content(); ?>

</div>

<?php get_footer(); ?>