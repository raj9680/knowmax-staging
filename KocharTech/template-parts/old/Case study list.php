<?php
/*
Template Name: Case Study List

*/

get_header();?>
<div class="container-fluid case_study_list">
	<h1>Case Studies</h1>
</div>
<div class="container-fluid case_study_listing">

		
<?php

$pid = get_the_ID();

				$args = array(
    'post_type'      => 'page',
    'posts_per_page' => -1,
    'post_parent'    => $pid,
    'order'          => 'DESC'
    /*'orderby'        => 'menu_order'*/
 );


?>
		<div class="flexible">

		<?php	$parent = new WP_Query( $args );

if ( $parent->have_posts() ) : ?>
 <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>
			
<?php $cpid =  get_the_id(); ?>


	<div class="case_study_listing_single">
		<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
      <div class="case_study_listing_single_image">
      
	      <img src="<?php the_field('case_study_banner_image', $cpid); ?>" class="img-responsive">
	
     </div>

<h2><?php the_title(); ?></h2>

<button class="btn btn-blue btn-md"> Read Case Study </button> </a>
</div>
		

        
         	<?php endwhile; ?>

<?php endif; wp_reset_postdata(); ?>
</div>	
      </div>
		

<div class="container-fluid contact_page">

	<h1>Get a Free Need Analysis</h1>
	<div class="col-md-12 contact_form">
		<?php echo do_shortcode('[contact-form-7 id="46" title="Main Contact"]') ?>
	</div>
</div>



<?php get_footer(); ?>


