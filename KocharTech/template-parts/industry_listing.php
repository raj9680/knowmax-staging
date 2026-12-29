<?php
/**
 * Template Name: Industry Listing Template
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
<main class="bfsi-main">

<div class="container-fluid industry_listing">

<div class="flexible">

	<div class="industry_left">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>telecom-media">
		<div class="ins1 ins_hover">
			<img src="<?php the_field('industry_images') ?>" class="img-responsive">
			<div class="industry_text">
			<h2>TELECOM & MEDIA</h2>
			<p>Domestic telecom has been one of the most competitive spaces with new entrants and disruptive strategies. See how we align our clients’ plans to deliver optimum performance each time.</p>
			</div>
		</div>
		</a>

	<a href="<?php echo esc_url( home_url( '/' ) ); ?>retail">
		<div class="ins1 ins_hover">
			<img src="<?php the_field('industry_images_2') ?>" class="img-responsive">
			<div class="industry_text">
			<h2>Retail</h2>
			<p>From bespoke customer experience, to immaculate store management; find out how we maximize customer delight for our clients across brands.</p>
			</div>
		</div>
		</a>
	</div>
	
		<div class="industry_center ins_hover">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>bfsi">
			<img src="<?php the_field('industry_images_3') ?>" class="img-responsive">
			<div class="industry_text">
			<h2>BFSI</h2>
			<p>With Digitization, the ability to stay ahead of the game is key in the BFSI industry. Find out how we help players across the spectrum – from successful startups to industry leaders.</p>
			</div>
		</a>
		</div>
	
	<div class="industry_right">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>e-commerce">
		<div class="ins1 ins_hover">
			<img src="<?php the_field('industry_images_4') ?>" class="img-responsive">
			<div class="industry_text">
			<h2>E-Commerce</h2>
			<p>With consumers spoilt for choice, the e-commerce industry is growing at a breakneck pace. Find out how we help our clients remain competitive in this fast paced environment.</p>
			</div>
		</div>
	</a>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>qsr">
		<div class="ins1 ins_hover">
			<img src="<?php the_field('industry_images_5') ?>" class="img-responsive">
			<div class="industry_text">
			<h2>QSR</h2>
			<p>Ambience, hygiene management and customer experience in the ever-growing QSR industry, can make or break a brand. Know how we leverage our solutions to make kitchens and outlets efficient.</p>
			</div>
		</div>
	</a>
	</div>

</div>
</div>









<div class="case-studies">
            <h2>Case Studies</h2>
            

<?php
$post_objects = get_field('case_studies');


if( $post_objects ): ?>
<div class="path">
   <?php foreach( $post_objects as $post): // variable must be called $post (IMPORTANT) ?>
       <?php setup_postdata($post);

        ?>








<div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">



                <div class="case_study_listing_single_image">
<!--                     <img src="<?php //the_field('case_study_banner_image') ?>" class="img-responsive"> -->
<?php the_post_thumbnail(); ?>
                </div>
<?php

 if(get_field("add_brochure" )) {

  $br= get_field('select_brochure');
}
?>

    <h4><?php the_title(); ?></h4>

  
  



    <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>

  



    <input type="hidden" class="cs_name" value="<?php echo get_the_title($br); ?>">
    <input type="hidden" class="cs_link_value" value="<?php echo get_field('upload_brochure', $br) ?>">
    <span style="display: none;"><?php the_field('case_study_about_text') ?></span>

    <div class="case-study-key-features">
    <div class="flexible">
          <?php
          if( have_rows('case_study_key_takeways_single') ):

          while ( have_rows('case_study_key_takeways_single') ) : the_row();
        ?>
        <div class="case-study-key-single">
          <img src="<?php the_sub_field('case_study_key_takeways_single_image');?>">
          <p><b><?php the_sub_field('case_study_key_takeways_single_heading'); ?></b></p>
          <p><?php the_sub_field('case_study_key_takeways_single_text'); ?></p>

        </div>
         <?php
          endwhile;
          endif;

          ?>
          </div>
    </div>


</div>
 <?php endforeach; ?>

<?php endif; wp_reset_postdata(); ?>



<div id="myModalcs" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
      </div>
      <div class="modal-body">
       <div class="col-sm-6 col-md-6 case-study-modal-left">
        <h1> </h1>
        <div class="case-study-modal-left-img">

        </div>

        <h2>About the Client</h2>
        <p></p>
       </div>
       <div class="col-sm-6 col-md-6 modal-overview">
         <h1>Get Complete Case Study</h1>
        <?php echo do_shortcode('[contact-form-7 id="1626" title="Case Study"]'); ?>

        <h5>Key Takeways:</h5>
        <div class="case-study-key">

        </div>

       </div>
      </div>

    </div>

</div>

               
           </div>
      
 
   </div>

  
<?php get_footer(); ?>
<script type="text/javascript">
  jQuery('.cs_link').click(function() {
    var cs = jQuery(this).children().siblings("h4").text();
    var cstext = jQuery(this).children().siblings("span").text();
    var csimage = jQuery(this).children().siblings(".case_study_listing_single_image").html();
    var csfeat = jQuery(this).children().siblings(".case-study-key-features").html();
    var csb_name = jQuery(this).children().siblings(".cs_name").val();
    var csb_link = jQuery(this).children().siblings(".cs_link_value").val();
    //alert(csb_link);
    jQuery("#myModalcs .case-study-modal-left h1").text(cs);
    jQuery("#myModalcs .modal-body .case-study-modal-left p").text(cstext);
    jQuery("#myModalcs .modal-body .case-study-modal-left-img").html(csimage);
    jQuery("#myModalcs .modal-body .case-study-key").html(csfeat);
    jQuery("#myModalcs #brochure_name").attr('value', csb_name);
    jQuery("#myModalcs #brochure_link").attr('value', csb_link);


  });
</script>
