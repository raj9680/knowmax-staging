<?php /*
Template Name: Product Pages
*/ get_header();
 ?>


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
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"><button class="product_banner_left_btn">Talk to us</button></a>
  </div>
</div>



<div class="container-fluid product_features">
  <h5><?php the_field('feature_heading') ?></h5>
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

<div class="container-fluid product_cred">

  <h1><?php the_field('bottom_heading'); ?></h1>
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"><button>Talk to Us</button></a>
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