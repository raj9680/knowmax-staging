<?php /*
Template Name: BPM Template
*/ get_header();
 ?>

<div class="container-fluid bpm_banner" style="    background-image: url(<?php echo get_template_directory_uri(); ?>/images/gri.png);background-repeat: no-repeat; background-size: cover;
    background-position: right;">
 

<div class="col-sm-7 col-md-7 bpm_banner_right">
    <img src="<?php echo get_template_directory_uri(); ?>/images/Graphic2.png" class="img-responsive" style="width: 65%">
  </div>
  <div class="col-sm-5 col-md-5 bpm_banner_left">
      <h1>Empowering CX through innovation and support</h1>
      <p>Uplift customer engagement potential involving digitally crafted solutions in business processes & back-end operations.</p> 
     <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"> <button class="bpm_banner_left_schedule">Schedule</button></a>
     <button  class="bpm_banner_left_pdf" data-toggle="modal" data-target="#myModalbrochure" style="display: none;">Download Brochure</button>
<!--  <button  class="bpm_banner_left_pdf">Download PDF</button> -->
  </div>
  

</div>

<div class="container-fluid all_logos">
 <div class="bpm_banner_logos">
          <div class="bpm_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel Payment bank.png">
          </div>
          <div class="bpm_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png">
          </div>
          <div class="bpm_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png">
          </div>
          <div class="bpm_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png">
          </div>
  </div>
</div>

<div class="container-fluid bpm_inner">
  
  <div class="col-sm-7 col-md-7 bpm_inner_right">
    <img src="<?php echo get_template_directory_uri(); ?>/images/omni.png" class="img-responsive" >
  </div>
  <div class="col-sm-5 col-md-5 bpm_inner_left">
      <h1>Omni-Channel Customer Experience</h1>
      <p> In an age where customers expect their queries to be addressed across various touchpoints, enable yourself with omnichannel support to amplify your customer’s experience. </p> 
      <ul>
        <li>Online Reputation Management (ORM)</li>
        <li>Call Support</li>
        <li>Chat & Email Support</li>
      </ul>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>omni-channel-customer-experience/"><button type="button">LEARN MORE</button></a>
  </div>
</div>


<div class="container-fluid bpm_inner">
  
  <div class="col-sm-7 col-md-7 bpm_inner_right">
    <img src="<?php echo get_template_directory_uri(); ?>/images/outbound.png" class="img-responsive" style="width: 80%">
  </div>
  <div class="col-sm-5 col-md-5 bpm_inner_left">
      <h1>Outbound Revenue Enhancement</h1>
      <p>Whether it is the launch of a new product or the need for a market survey, generate leads and enhance revenue for your growth with focused campaigns and proven lead generation models. </p> 
      <ul>
        <li>NPS Measurement</li>
        <li>Telesales</li>
        <li>Lead Generation</li>
      </ul>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>outbound-revenue-enhancement/"><button type="button">LEARN MORE</button></a>
  </div>
</div>


<div class="container-fluid bpm_inner">
  
  <div class="col-sm-7 col-md-7 bpm_inner_right">
    <img src="<?php echo get_template_directory_uri(); ?>/images/Graphic.png" class="img-responsive" style="width: 80%">
  </div>

  <div class="col-sm-5 col-md-5 bpm_inner_left">
      <h1>Integrated Technology Support</h1>
      <p>In the ecosystem of connected devices, make sure your customers are always connected, from mo bile handsets to IoT devices, with the help of our expert tech support. </p> 
      <ul>
        <li>On-Boarding & Training Support</li>
        <li>Troubleshooting</li>
        <li>Tech Support</li>
      </ul>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>integrated-technology-support/"><button type="button">LEARN MORE</button></a>
  </div>
</div>


<div class="container-fluid bpm_inner bpm_inner_last">
  
  <div class="col-sm-7 col-md-7 bpm_inner_right">
    <img src="<?php echo get_template_directory_uri(); ?>/images/app.png" class="img-responsive" style="width: 80%">
  </div>

  <div class="col-sm-5 col-md-5 bpm_inner_left">
      <h1>Mobile-App<br>Support</h1>
      <p>When a crucial aspect of your business is user engagement via apps, maximize your potential with our app support that helps you enhance customer experience and increase revenue.</p> 
      <ul>
        <li>Increase App Engagement</li>
        <li>PlayStore Rating Management</li>
        <li>Increase App Penetration</li>
      </ul>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>mobile-app-support/"><button type="button">LEARN MORE</button></a>
  </div>
</div>


<?php get_footer(); ?>
