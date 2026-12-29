<?php
/*
Template Name: Case Study List BPM

*/

get_header();?>
<style type="text/css">
   
 
/* CS */
@media screen and (max-width:991px)
{
#myModalcs .modal-dialog {
    width: auto;
}
.case_study_listing_single p
{
    height: auto;
}

}

@media screen and (max-width:767px)
{
#myModalcs .modal-body .modal-overview .col-md-6:nth-child(odd) {
    padding-right: 0px;
}
#myModalcs .modal-body {
    display: block;
}
}
</style>

<div class="container-fluid case_study_listing">


<?php

$pid = "1686";

				$args = array(
    'post__not_in' => array(1615,1670,1678,1659), 
    'post_type'      => 'page',
    'posts_per_page' => -1,
    'post_parent'    => $pid,
    'order'          => 'DESC'
    /*'orderby'        => 'menu_order'*/
 );


?>
		<div class="flexible">

		<?php	$parent = new WP_Query( $args );
$count=1;
if ( $parent->have_posts() ) : ?>
 <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>

<?php $cpid =  get_the_id();
?>

	<div class="case-study-single case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">
      <div class="case_study_listing_single_image">

<!-- 	      <img src="<?php //the_field('case_study_banner_image') ?>" class="img-responsive"> -->
<?php the_post_thumbnail(); ?>

     </div>
<?php

 if(get_field("add_brochure" )) {

  $br= get_field('select_brochure');
}
?>
<div class="case_text">
    <p><?php the_title(); ?></p>
    <a><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Download Now</a>
</div>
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



         	<?php
          endwhile; ?>

<?php endif; wp_reset_postdata(); ?>
</div>
      </div>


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


<?php get_footer(); ?>


<script type="text/javascript">
  jQuery('.close').click(function() {
    jQuery(".wpcf7-response-output").css("display", "none");
    jQuery(".wpcf7-not-valid-tip").css("display", "none");
})

  jQuery('.cs_link').click(function() {
  //  alert("hi");
    jQuery(".wpcf7-response-output").css("display", "none");
    jQuery(".wpcf7-not-valid-tip").css("display", "none");
})

</script>

<script type="text/javascript">
  jQuery('.cs_link').click(function() {
    var cs = jQuery(this).children().siblings(".case_text").find("p").text();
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
