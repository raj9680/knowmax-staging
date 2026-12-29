<?php
/*
Template Name: Case Study List 1

*/

get_header();?>
<style type="text/css">
    .g-recaptcha
  {
    transform: scale(.6);
    margin-left: -40px;
  }
/* CS */
#myModalcs #downbro {
    text-align: center;
    box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
    background-image: linear-gradient(150deg, #ffba00, #ff7200);
    font-size: 14px;
    color: #fff;
    text-transform: uppercase;
    font-family: 'Roboto', sans-serif;
    border: 0px;
    padding: 12px 24px;
    font-weight: 500;
    margin-top: 20px;
    border-radius: 0px;
}
#myModalcs .modal-content
{
padding: 0px;
}
#myModalcs .modal-header
{
  height: auto;
}
 .back-text-modal
  {
    background: #066BA1;
    color: #fff;
  }
  .back-text-modal h1
  {
       font-size: 16px;
    line-height: 23px;
    text-align: center;
    padding: 20px;
    margin: 0px;
  }
  #myModalcs .modal-dialog
  {
        width: 800px;
  }
   #myModalcs .case-study-modal-left h1
   {
    font-size: 20px;
    margin-top: 15px;
    margin-bottom: 20px;
    line-height: 30px;
   }
   .case-study-modal-left h2
   {
        font-size: 16px;
    font-weight: 600;
   }
   .modal-overview h1
   {
    color: #000;
    font-size: 24px;
    font-weight: 300;
    margin-bottom: 20px;
    font-family: 'Oswald', sans-serif;
    text-transform: uppercase;
   }
   #myModalcs .close
   {
       background: #e97f45;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    opacity: 1;
    color: #fff;
    font-weight: 400;
    font-size: 17px;
    margin-top: -15px;
    margin-right: 0px;
    position: absolute;
    right: 0px;
    z-index: 2;
    font-family: 'Titillium Web', sans-serif;
  }
    #myModalcs .modal-body .modal-overview .col-md-6:nth-child(odd)
    {
      padding-right: 10px;
    }
    .modal-overview p
    {
    font-size: 12px;
    font-weight: 600;
    color: #272727;
    margin-top: 10px;
    }

     #myModalcs .modal-body .modal-overview .col-md-6
     {
      padding: 0px;
      margin-bottom: 10px;
     }
     #myModalcs .modal-body
     {
      display: flex;
     }
    
   #myModalcs div.wpcf7-validation-errors, div.wpcf7-acceptance-missing
   {
    display: none!important;
   }

  #myModalcs textarea
  {
    height: 63px;
    width: 100%;
    border: 0px;
    border-bottom: 1px solid rgba(10, 24, 74, .4);
    background: none;
    resize: none;
    padding-top: 10px;
    padding-left: 15px;
    border-radius: 0px;
    box-shadow: none;
    font-size: 14px;
  }
 #myModalcs .modal-header
  {
    padding: 0px;
  }
 /* #myModalcs .modal-content, #myModalcs .modal-body
  {
    float: left;
  }*/

  #myModalcs .modal-overview 
  {
    padding: 20px!important;
    background-color: #F1F9FC!important;
  }
  .modal-overview h5
  {
    font-size: 16px;
    font-weight: 600;
    color: #000;
    margin-bottom: 20px;
  }
.case-study-modal-left
{
      background: #0B0F2A;
          color: #fff;
    padding: 20px!important;
}
.case-study-key-features
{
  display: none;
}
.case-study-modal-left-img
{
  text-align: center;
  height: 200px;
  overflow: hidden;
}
.case-study-modal-left-img img
{
  width: 80%;
}
.case-study-key-single
{
  width: 30%;
  margin-right: 4%;
  text-align: left;
}
.case-study-key-single:last-child
{
margin-right: 0px;
}
.case-study-modal-left
{
  font-size: 13px;
}
#myModalcs input[type=text], #myModalcs input[type=email], #myModalcs input[type=tel], #myModalcs select {
    width: 100%;
    background: none;
    border-radius: 0px;
    border: 0px;
    box-shadow: none;
    border-bottom: 1px solid rgba(10, 23, 72, 0.4);
    display: inline-block;
    padding: 10px 15px;
    margin: 5px 0px;
    margin-left: 0px;
    color: #000;
    font-size: 14px;
    font-weight: 400;
}
.case_study_listing_single
{
  cursor: pointer;
}
.case_study_listing_single_image img {
    max-width: 100%;
    height: auto;
}
.case_study_listing_single p
{
      font-size: 18px;
    line-height: 21px;
    color: #000;
    height: 63px;
    padding-top: 10px;
}
.case-study-key-single img
{
  width: 40px;
}
.case-study-key-single p
{
padding-bottom: 0px;
    margin-bottom: 5px;
    margin-top: 5px;
}
span.wpcf7-not-valid-tip
{
 /* display: none;
*/
font-size: 12px;
}
.wpcf7-response-output
{
  margin-top: 10px!important;
  margin-bottom: 0px!important;
} 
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
$count=1;
if ( $parent->have_posts() ) : ?>
 <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>
			
<?php $cpid =  get_the_id(); 
?>

	<div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">
      <div class="case_study_listing_single_image">
      
	      <img src="<?php the_field('case_study_banner_image') ?>" class="img-responsive">
	
     </div>
<?php 

 if(get_field("add_brochure" )) { 

  $br= get_field('select_brochure');
}
?>
    <p><?php the_title(); ?></p>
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
    var cs = jQuery(this).children().siblings("p").text();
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