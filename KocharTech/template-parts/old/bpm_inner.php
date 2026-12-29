<?php /*
Template Name: BPM Inner Pages
*/ get_header();
 ?>

<style type="text/css">
  .product_features>h5
  {
    margin-bottom: 15px;
  }
  .product_features>.col-md-6>p
  {
    margin-bottom: 60px;
    font-size: 14px;
    color: rgba(87, 93, 119, .8);
    font-weight: 600;
  }
   .product_features>.col-md-6, .product_features>.col-md-12
  {
    padding: 0px;
  }
  .product_features_single
  {
        width: 30%;
    margin-right: 5%;
  }
  .product_cred h1
  {
    font-size: 34px;
    line-height: 40px;
  }
  .product_features .flexible
  {
    justify-content: left;
  }
</style>
<div class="container-fluid product_banner">

<div class="col-xs-12 col-sm-7 col-md-7 product_banner_right">
  	<img src="<?php the_field('banner_image'); ?>" class="img-responsive">
  </div>
  <div class="col-xs-12 col-sm-5 col-md-5 product_banner_left">
      <h1><?php the_field('banner_heading'); ?></h1>
      <p><?php the_field('banner_text'); ?></p> 
      <ul>
      	<?php the_field('banner_pointers'); ?>
      </ul>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"><button class="product_banner_left_btn">Get in Touch</button></a>
  </div>
</div>



<div class="container-fluid product_features">
  <h5><?php the_field('feature_heading') ?></h5>
  <div class="col-md-6"><p><?php the_field('feature_text') ?></p></div>

<div class="col-md-12">
<div class="flexible">
  <?php while(has_sub_field('feature_inner')): ?>

  <div class="product_features_single">
  <div class="product_features_single_img">
    <img src="<?php the_sub_field('feature_inner_image') ?>">
  </div>
    <h2><?php the_sub_field('feature_inner_heading') ?></h2>
    <p><?php the_sub_field('feature_inner_text') ?></p>
  </div>

 <?php endwhile ?>

 <?php wp_reset_postdata(); ?> 
</div>
</div>
</div>

<div class="container-fluid product_cred">

  <h1><?php the_field('bottom_heading'); ?></h1>
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"><button>Get in Touch</button></a>
  <div class="flexible">
  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/serving.png">
    </div>
    <p>Serving clients for <b><br>15+ Years</b></p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/handled.png">
    </div>
    <p>Handled <b>4 Billion+ </b><br>Transactions</p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/solutions.png" style="width:55%">
    </div>
    <p><b>2500+</b> Solution <br>Providers</p>
  </div>

  <div class="product_cred_single">
  <div class="product_cred_single_img">
    <img src="<?php echo get_template_directory_uri(); ?>/images/product/deployments.png" style="width:30%">
    </div>
    <p>Deployments in<br> <b>20 Countries</b></p>
  </div>
</div>
</div>



<?php get_footer(); ?>