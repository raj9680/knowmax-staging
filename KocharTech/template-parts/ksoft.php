<?php
/**
 * Template Name: Ksoft
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<style type="text/css">
h2
{
  text-transform: capitalize;
}
.company_awards_full
{
  padding-bottom: 30px;
}
.company_awards
{
  padding-top: 40px
}
.company_awards h2
{
  text-transform: capitalize;
  font-size: 30px
}
.company_awards_full
{
  padding-top: 20px;
}
.service-offering
{
  background: #F7F7F7;
  padding-top: 30px!important;
  padding-bottom: 30px!important;
}
/*  .ksoft_about_left
{
    width: 30%;
    text-align: center;
}
.ksoft_about_left img
{
display: inline-block!important;  
}*/
.ksoft_about_right
{
    width:70%;
    font-size: 20px;
    align-self: center;
    line-height: 30px;
    text-align: center;
}
.ksoft_about
{
  padding-top: 40px;
  padding-bottom: 40px;
}
.ksoft_blog
{
  padding: 0px 87px;
padding-top: 20px;
padding-bottom: 20px;

}
.ksoft_blog .ksoft_blog_single
{
width: 31%;
margin-right: 3%;
}
.ksoft_blog .ksoft_blog_single img
{
  width: 100%;
}
.ksoft_blog .ksoft_blog_single a img
{
  width: auto;
}
.ksoft_blog .ksoft_blog_single:last-child
{
margin-right: 0px;
}
.ksoft_blog h2
{
text-transform: capitalize;
}
.case-studies
{
  margin-bottom: 40px!important;
}
main .achievements
{
  background: unset;
}
@media screen and (max-width:1200px)
{
.ksoft_blog
{
padding-left: 15px!important;
padding-right: 15px!important;
}
}
@media screen and (max-width:767px)
{
.ksoft_about_left {
    width: 100%;
}
.ksoft_about_right
{
width: 100%;
padding-left: 0px;
}
.ksoft_blog .ksoft_blog_single
{
  width: 100%;
  margin-right: 0px;
  margin-bottom: 40px;
}
}

</style>
    <main class="bfsi-main">
      

    

       


        <div class="ksoft_about">
          <div class="flexible">
              <!-- <div class="ksoft_about_left">
                <img src="<?php echo get_template_directory_uri(); ?>/images/ksoft/About.png" class="img-responsive">
              </div> -->
              <div class="ksoft_about_right">
              KocharSoft brings one of the world’s largest repositories of knowledge-based Intelligent Self Care, Device Management & Proactive Knowledge-powered Solutions for Connected Consumers. We simplify technology for operators, enterprises, & consumers in the age of digital lifestyle with our managed service platforms and solutions.
              </div>
          </div>
        </div>
        
        <div class="service-offering">
            <h2>Our Offerings</h2>
            <p>A complete set of solutions to manage a plethora of connected devices with device life cycle management, self-care solutions, database of support knowledge for agents and range of smart home solutions with E-Surveillance.</p>
            <div class="path">


                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/ksoft/serv1.png">
                    <h4>Knowledge Management<br>Solutions</h4>
                    <p>An evolving platform of support knowledge for agents, to simplify customer management across channels</p>
                    <a href="https://knowmax.ai" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
                </div>

                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/home_new/WFH.jpg" style="    border-radius: 5px;">
                    <h4>Work From Home<br>Platform</h4>
                    <p>Remote working platform to manage team productivity and ensuring adherence of all operational protocols & SOPs.</p>
                    <a href="https://maxicus.com/for-employer/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
                </div>

                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/ksoft/serv3.png">
                    <h4>Device Management<br>Solutions</h4>
                    <p>Device Management is the tool for operators, manufacturers, and enterprises to manage connected device challenges efficiently and remotely</p>
                    <a href="https://devicemax.com/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
                </div>

                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/ksoft/serv4.png">
                    <h4>IoT & M2M<br>Solutions</h4>
                    <p>A unified platform to simplify adoption of connected device ecosystem with E-Surveillance & custom solutions for Enterprises with managed services advantage.</p>
                    <a href="https://igzy.com/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png">Learn More</a>
                </div>





            </div>
        </div>

        <div class="clients">
    <div class="owl-carousel owl-theme">
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png" alt="Samsung"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png" alt="Vodafone"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png" alt="Ooredoo"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png" alt="Swiggy"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png" alt="ICICI"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel.png" alt="Airtel"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Natural-Ice-cream.png" alt="Barbeque"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Monte carlo.png" alt="Monte Carlo"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Myntra.png" alt="Myntra"></div>



    </div>
</div>


        <div class="case-studies">
            <h2>Case Studies</h2>
            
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

                    <div class="path">


                       <?php  

                        $parent = new WP_Query( $args );
                        
                        if ( $parent->have_posts() ) : ?>
                        <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>

                            <?php $cpid =  get_the_id();



                            ?>



<div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">



                <div class="case_study_listing_single_image">

<?php the_post_thumbnail(); ?>
                </div>
<?php

 if(get_field("add_brochure" )) {

  $br= get_field('select_brochure');
}
?>

    <h4><?php the_title(); ?></h4>

    <a><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>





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



<?php  endwhile; endif; wp_reset_postdata(); ?>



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
         





  


<div class="company_awards" style="background: #F7F7F7">
<h2>Numbers That Make Us Proud</h2>
    <div class="company_awards_full">
        <div class="flexible">
            <div class="company_awards_single">
                <h4><span data-init="1" data-max="500" data-anim="1"></span>mn+</h4>
                <p>End Customers Served</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="1" data-max="10" data-anim="150"></span>+</h4>
                <p>Years of Experience</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="1" data-max="4" data-anim="1500"></span>bn+</h4>
                <p>Transactions Handled on our Platforms</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="1" data-max="20" data-anim="170"></span></h4>
                <p>Deployments in 20 countries</p>
            </div>
        </div>

</div>
</div>
<div class="ksoft_blog">
    <h2>Blog</h2>
    <div class="flexible">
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

            <div class="ksoft_blog_single">

                <img src="<?php echo $image1[0] ?>">
                <h4><?php the_title(); ?></h4>
                <a href="<?php the_permalink(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
            </div>

        <?php endwhile; ?>
        <?php wp_reset_query(); ?>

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