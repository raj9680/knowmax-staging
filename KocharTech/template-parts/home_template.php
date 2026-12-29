<?php
/**
 * Template Name: Home Template
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

    <main class="home">
        <div class="banner">
            <div class="salute">
                <img src="<?php echo get_template_directory_uri(); ?>/images/blue-background.png" class="blue-bg" alt="accelerating value">
                <div class="acc-value">
                    <h2><img src="<?php echo get_template_directory_uri(); ?>/images/diamond-arrow.png" style="vertical-align: middle;"><span class="spacing">&nbsp;&nbsp;</span>Accelerating Value</h2>
                    <p>Discover how we leverage innovation and technology to deliver accelerated value across industries for last 15 years.</p>
                </div>
            </div>
            <div class="slider">


            <?php 
            $args = array(
            'orderby' => 'post__in',
    'post__in' => array(2304,867,2314,2310)
    
);

$posts = get_posts($args);



foreach ($posts as $p) {
  
    ?>
<div class="iot-solutions" style="background-image: url('<?php the_field('post_homepage_banner', $p->ID); ?>')">
                      <h2><?php echo $p->post_title; ?> </h2>
                      <div class="buttons">
                        <a href="<?php the_permalink($p); ?>" class="learn-more">Learn More</a>
                      </div>
</div>

<?php
}
            ?>


            
            </div>
        </div>
        <div class="clients">
        <div class="owl-carousel owl-theme">
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png" alt="Vodafone"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel.png" alt="Airtel"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Natural-Ice-cream.png" alt="Barbeque"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png" alt="ICICI"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Monte carlo.png" alt="Monte Carlo"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Myntra.png" alt="Myntra"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png" alt="Ooredoo"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png" alt="Samsung"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png" alt="Swiggy"></div>
        </div>
        </div>

        <div class="what-we-offer">
            <h2>What We Offer</h2>
            <div class="values">
                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Digital.png" alt="Digital Engagement">
                    <h3>Digital Solutions</h3>
                    <p>A skilled digital framework collaborated with people and technology to find and optimize business opportunities, across customers’ touch points.</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>digital-engagement/"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
                </div>
                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/KM.png" alt="KM">
                    <h3>Knowledge Management</h3>
                    <p>With access to a cloud-based, smart Knowledge Base, enhance findability and turn information into usable knowledge.</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>knowledge-management-software/"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
                </div>

                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/BPM.png" alt="BPM Solutions">
                    <h3>BPM Solutions</h3>
                    <p>Uplift customer engagement potential through innovation and support, involving digitally crafted solutions business processes and back-end operations.</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>call-center-services/"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
                </div>
                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/Iot.png" alt="IoT Solutions">
                    <h3>IoT Solutions</h3>
                    <p>IoT backed by Artificial Intelligence and Machine Learning capabilities, providing actionable analytics and creating new pathways for business optimization.</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>phygital-engagement-solutions/"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
                </div>

            </div>
        </div>


        <div class="leverage">
            <div class="flexible">
                <div class="leverage_left">
                    <h1>Leveraging Technology by People Power</h1>
                    <p>Using disruptive Technology along with People Power, we empower ambitious businesses to explore opportunities and revenue streams to stay a step ahead of competition.</p>
                </div>
                <div class="leverage_right">
                 <img src="<?php echo get_template_directory_uri(); ?>/images/people-plus-technology.gif" class="img-responsive">
                </div>
            </div>
        </div>

        <div class="expertise">
            <div class="contents">
                <h2>Expertise Everyday</h2>
                <p>Know how we deliver industry specific accelerated values powered by expertise, everyday.</p>

                     <?php

$pid = 1686;

                $args = array(
    'post_type'      => 'page',
    'posts_per_page' => 3,
    'post_parent'    => $pid,
    'order'          => 'post__in',
    'post__in' => array(2420,1678,1659)
    /*'orderby'        => 'menu_order'*/
 );


?>
<div class="values">

           
<?php   
$cs=1;

$parent = new WP_Query( $args );
$count=1;
if ( $parent->have_posts() ) : ?>
 <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>

<?php $cpid =  get_the_id();



    ?>

<div class="<?php if($cs==1) { echo 'boost'; } else { echo 'player'; } ?>">
<div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">
      <div class="case_study_listing_single_image">

        <!--   <img src="<?php //the_field('case_study_banner_image') ?>" class="img-responsive">
       -->    <?php the_post_thumbnail(); ?>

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
</div>



            <?php $cs++;
          endwhile; ?>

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
        </div>

        <div class="blog">
            <h2>Blog</h2>
            <div class="values">
                <?php 
$my_query = new WP_Query(array (
'post__not_in' => array(2304,2310,2314,2317,867), 
'post_type' => 'post',
'posts_per_page' => '3'
));
?>
<?php while ($my_query->have_posts()) : $my_query->the_post(); 
    $image1=  wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
?>

               <div>

                    <img src="<?php echo $image1[0] ?>">
                    <h4><?php the_title(); ?></h4>
                    <a href="<?php the_permalink(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
                </div>
               
<?php endwhile; ?>
<?php wp_reset_query(); ?>

            </div>
        </div>

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>blog" class="view-all">VIEW ALL&nbsp;&nbsp;&nbsp;&gt;</i></a>

        <div class="opportunities">
            <img src="<?php echo get_template_directory_uri(); ?>/images/bring-personality-text-bg.png" alt="Career Opportunities">
            <div class="careers">
                <h2>Bring Your Personality to Work</h2>
                <p>We empower individuals to transform into Solution Providers across BPM, IoT &amp; Digital Transformation.</p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>career">Current Career Opportunities</a>
                <a href="https://www.kochartech.com/wp-content/themes/kochartech/images/Ambarsar.pdf" target="_blank" class="c_ta">Why KocharTech</a>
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