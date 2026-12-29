<?php
/**
 * Template Name: BPM
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/comparison/bpm_slide.css">
    <main class="bpm-main">
        

        <!-- <div class="about-bpm-solutions">
            <p>From Chatbots to Process Automation and everything in between, KocharTech helps businesses deliver value and realize their true potential.</p>
        </div> -->
    <div class="clients" id="exper">
        <div class="owl-carousel owl-theme">
            <!-- <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png" alt="Vodafone"></div> -->
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel Payment bank.png" alt="Airtel"></div>
            <!-- <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Barbeque.png" alt="Barbeque"></div> -->
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png" alt="ICICI"></div>
            <!-- <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Monte carlo.png" alt="Monte Carlo"></div> -->
            <!-- <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Myntra.png" alt="Myntra"></div> -->
            <!-- <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png" alt="Ooredoo"></div> -->
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png" alt="Samsung"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png" alt="Swiggy"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Meesho.png" alt="Mesho"></div>
        </div>
        </div>
        <div class="expertise">
            
            <div class="expertises">
            <h2>Our Expertise</h2>
                <div>
                    <div class="contents">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/ic-omni-channel.png" alt="omni channel">
                        <h4>Omni Channel Customer<br>Experience Enhancement</h4>
                        <p>Managing customer experience across multiple channels seamlessly, by adopting unified case management to reduce customer effort and maximise experience.</p>
                    </div>
                </div>
                <div>
                    <div class="contents">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/ic-revenue-enhancement.png" alt="revenue-enhancement">
                        <h4>Revenue<br>Enhancement</h4>
                        <p>Helping businesses maximise sales by boosting existing revenue stream as well as identifying new revenue streams.</p>
                    </div>
                </div>
                <div>
                    <div class="contents">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/ic-life-cycle.png" alt="Life cycle">
                        <h4>Buyer and Seller Lifecycle Managament</h4>
                        <p>Enabling businesses to focus on their core by managing and evolving their entire customer and supplier lifecycle.</p>
                    </div>
                </div>
              
                <div>   
                    <div class="contents">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/ic-mobile-app-support.png" alt="Mobile app support">
                        <h4>Mobile App<br>Support</h4>
                        <p>Empowering businesses to optimise their digital strategy by enhancing their brand image through online reputation management as well as increasing customer acquisition.</p>
                    </div>
                </div>


            </div>
             <p class="text-center cta2"> <a href="<?php echo esc_url( home_url( '/' ) ); ?>/contact">Talk to Us</a></p>
        </div>

        <div class="prediction">
        <h2>Delivering Predictive Results – Every time</h2>
           <!--  <p>Over the years, we have mastered the art of keeping customers happy. With our frameworks in place, we address problems holistically and systematically.</p>
            <h3>Digital Transformation in BPM</h3> -->
            <!-- <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/revised_infographics.jpg" alt="Predictive analysis"> -->
            
            <div class="bpm-slider">
                <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/dt_in_bpm_page-0001.jpg" alt="predictions">       
                <div class="resize" style="">
                    <div style="height: 100%; padding: 40px;">
                        <h4 style="font-size: 20px; font-weight:  600">Our Continuous Improvement Framework</h4>
                        <p style="font-size: 18px;">KocharTech continuously exceeds its competition in transforming process and business,  by infusing  the drive for systemic excellence in performance into its operational culture. Through our well defined and executed transformation framework, interventions are continuous and predefined.</p>
                        <p style="font-size: 18px;">We optimize processes with definitive objectives to Stabilize, Improve, Excel and finally Becoming leaders in business, leading to long term partnerships.</p>
                        <p style="font-size: 18px;">With a combination of basics such as Quality Management framework deployment and KPI alignment, to Lean and Six Sigma Projects and finally Digital Transformation, our team experienced in Lean Six Sigma, Project Management and Digitisation engage with businesses and stakeholders to ensure “Accelerated Value” is added relentlessly, leading to process efficiencies, cost reduction and enhancement in customer experience.</p>
                    </div>
                </div>
                <span class="handle"></span>
            </div>
            <div class="bpm-mobile-process">
                <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/revised_infographics_9th_july.jpg">
            </div>

        
        </div>

     
    </main>

<div id="myModalbpm" class="modal fade" role="dialog">

  <div class="modal-dialog">



    <!-- Modal content-->

    <div class="modal-content" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/bpm/bg.jpg')">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      <div class="modal-body">
        <img src="<?php echo get_template_directory_uri(); ?>/images/bpm/gizmo_support_logo.png" class="img-responsive">
        <p>Know more about our BPM Solutions on GizmoSupport, our Business Outsourcing and Technology Services vertical</p>
        <a href="https://gizmosupport.com" target="_blank">Know More</a>
      </div>

    </div>
  </div>

</div>

<?php get_footer(); ?>

<script src="<?php echo get_template_directory_uri(); ?>/comparison/bpm_slide.js"></script>
<script type="text/javascript">
    setTimeout(function() {
    jQuery('#myModalbpm').modal();
}, 4000);
</script>