<?php
/**
 * Template Name: Industries
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
    <main class="bfsi-main">
      

    
        <div class="clients">
            <div class="owl-carousel owl-theme">
               <?php

// check if the repeater field has rows of data
        if( have_rows('clients') ):

    // loop through the rows of data
         while ( have_rows('clients') ) : the_row();

        // display a sub field value
        ?>
        <div>
         <img src="<?php the_sub_field('clients_image'); ?>">
        </div>
<?php
    endwhile;

else :

    // no rows found

endif;

?>
                
            </div>
        </div>

        <div class="achievements">
            <div class="achieved">
            <?php

// check if the repeater field has rows of data
        if( have_rows('stats') ):

    // loop through the rows of data
         while ( have_rows('stats') ) : the_row();

        // display a sub field value
        ?>
                 <figure>
                    <figcaption>
                        <h4><?php if(get_sub_field('rupee_sign')) { ?> &#8377; <?php } ?> <span data-init="<?php the_sub_field('data_start'); ?>" data-max="<?php the_sub_field('data_max'); ?>" data-anim="<?php the_sub_field('data_time'); ?>"></span><?php the_sub_field('data_prefix'); ?></h4>
                        <p><?php the_sub_field('data_text'); ?></p>
                    </figcaption>
                </figure>
<?php
    endwhile;

else :

    // no rows found

endif;

?>
                
              
            </div>
        </div>
        
        <div class="service-offering">
            <h2>Service Offering</h2>
            <div class="path">

                <?php

// check if the repeater field has rows of data
                $cnt = count(get_field('service'));
 
                if($cnt == 3) { $ct1="cs-width";} else{$ct1="";}

        if( have_rows('service') ):

    // loop through the rows of data
         while ( have_rows('service') ) : the_row();

        // display a sub field value
        ?>
                <div class="<?php echo $ct1 ?>" >

                    <img src="<?php the_sub_field('service_image'); ?>">
                    <h4><?php the_sub_field('service_heading'); ?></h4>
                    <p><?php the_sub_field('service_text'); ?></p>
                    <a href="<?php the_sub_field('service_link'); the_sub_field('service_id_link') ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
                </div>

        <?php
        $ct++;
    endwhile;

else :

    // no rows found

endif;

?>



            </div>
        </div>

        <div class="case-studies">
            <h2><?php the_field('csb_title'); ?></h2>
            

<?php
$post_objects = get_field('case_study');


if( $post_objects ): ?>
<div class="path">
   <?php foreach( $post_objects as $post): // variable must be called $post (IMPORTANT) ?>
       <?php setup_postdata($post);

        ?>


<?php if( get_post_type() == 'post' ) { ?>


<div class="case_study_listing_single cs_link c_auto">

<?php } else { ?>

<div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">


<?php } ?>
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

<?php if( get_post_type() == 'post' ) { ?>
  
   <a href="<?php echo get_permalink(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
<?php } else{

  ?>
    <a><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>

    <?php } ?>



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

               <!--  <img src="<?php the_field('case_study_banner_image'); ?>">
                <h4><?php the_title(); ?></h4>
                <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a> -->
           </div>
      
 
   </div>
            
         
       

        
    </main>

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

<script type="text/javascript">
var a = 0;
jQuery(window).scroll(function() {

  var oTop = jQuery('.achievements').offset().top - window.innerHeight;
  if (a == 0 && jQuery(window).scrollTop() > oTop) {

const spans = document.querySelectorAll('.achievements span');
const spanArr = Array.from(spans);

function rollUp(object,number,max,delay)
{
  number = parseInt(number, 10) + 1;
  if(number > max){return}
  else
  {
    object.innerHTML = number;
      setTimeout(() => {rollUp(object,number,max,delay)}, delay);
  }
}
spanArr.forEach( (span) => {
/*  rollUp(span, span.dataset.init, span.dataset.max,50)*/
  rollUp(span, span.dataset.init, span.dataset.max, span.dataset.anim)
});
a=1;
}
})
</script>