<?php 
/*
Template Name: Checklist Landing page
*/
get_header();
?>


<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_telecom.css">
<style>
.footer_copyright hr
{
    display:none
}
.telecom_banner_right .col-md-12
{
    margin-bottom:0px;
    float:none;
    display:inline-block;
}
.telecom_banner_right .col-md-6
{
    width:100%;
    margin-bottom:15px
}
.telecom_banner_left
{
    transform:unset;
}
.telecom_banner_left p
{
    width:100%;
    font-size:18px!important;
    line-height:24px;
    font-weight: 300;
}
.telecom_banner_left ul{
padding-left: 17px;
font-size:16px!important;
line-height: 26px;
font-weight: 300;
text-align:left;
}
.telecom_banner
{
    padding-bottom:50px
}
.navbar-fixed {
    display: none!important;
}
.telecom_banner_left h1
{
    font-size:32px;
    line-height: 42px;
}
body {
    padding-top: 0px!important;
}
.telecom_banner_single
{
    width:48%;
    margin-right:3%;
    text-align:center;
    margin-bottom:20px;
    display:flex;
    align-items:center;
}
.telecom_banner_single:nth-child(2n)
{
    margin-right:0px
}
.telecom_banner_single img
{
    padding-right:15px;
}
.telecom_banner .flexible
{
    margin-top:30px;
    justify-content:left;
}
.telecom_banner_single h3
{
    font-size:16px;
    margin:0;
    text-align:left;
}
.telecom_banner_single p
{
    font-size:14px!important
}
@media screen and (max-width:991px){
.telecom_banner
    {
        display: block;
    }
    .telecom_banner_left
    {
        width: 100%;
        text-align: center;
    }
    .telecom_banner_right
    {
        width: 100%;
    }
    body {
    padding-top: 0px!important;
}
}
@media screen and (max-width:767px)
{
    body {
    padding-top: 0px!important;
}
}
@media screen and (max-width:500px){
.telecom_banner_single
{
    width:50%;
    margin-right:0;
margin-bottom:30px;
flex-direction:column;
}
.telecom_banner_single h3
{
    font-size:16px;
    margin-top:10px;
    text-align:center;
}
}
    </style>


<?php if(get_field('checklist_full_width')) {?>
<style>
    .telecom_banner_single
    {
        width:100%!important;
        margin-right:0!important;
    }
    </style>
<?php } ?>


<header>
  <div class="header_left">

  <a href="https://maxicus.com"><img src="<?php echo get_template_directory_uri(); ?>/images/checklist/Maxicus.png" width="190px"></a>
  </div>
  <div class="header_right">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/checklist/Kochartech.png"></a>
  </div>
</header>

<section class="telecom_banner" style="background-image:url(<?php the_field('checklist_background') ?>">
        <div class="telecom_banner_left">
            <h1><?php the_field('checklist_heading') ?></h1>
<?php if(get_field('checklist_para')){ ?><p><?php the_field('checklist_para') ?></p> <?php } ?>
            <div class="flexible">

            
<?php
          if( have_rows('checklist_single') ):

          while ( have_rows('checklist_single') ) : the_row();
?>


             <div class="telecom_banner_single">
             <img src="<?php the_sub_field('checklist_single_icon') ?>">
             <h3><?php the_sub_field('checklist_single_text') ?></h3>
             </div> 
             <?php
          endwhile;
          endif;

          ?>  
        </div>
               
        </div>
        
         <div class="telecom_banner_right">
         <h2><?php the_field('form_heading') ?></h2>
          <?php the_content(); ?>
         
         </div>
         
       
    
        
      
    </section>
   

<?php
get_footer();?> 
   <?php 

if(get_field("add_brochure" )) { 

 $br= get_field('select_brochure');
}

?>
<script>
var b_name1 ="<?php echo get_the_title($br); ?>";
var b_link1="<?php echo get_field('upload_brochure', $br); ?>";
console.log(b_name1);
console.log(b_link1);
jQuery('.telecom_banner_right #brochure_link').attr('value',b_link1);
jQuery('.telecom_banner_right #brochure_name').attr('value',b_name1);
</script>
 <script type="text/javascript">
jQuery(document).ready(function(e){
 jQuery('.ai_contact').click(function(){ 
 var email = jQuery(this).parents(".wpcf7").find(".business_email").val();
 
 var reg = /^([\w-\.]+@(?!gmail.com)(?!yahoo.com)(?!hotmail.com)(?!yahoo.co.in)(?!aol.com)(?!abc.com)(?!xyz.com)(?!pqr.com)(?!rediffmail.com)(?!live.com)(?!outlook.com)(?!me.com)(?!msn.com)(?!ymail.com)([\w-]+\.)+[\w-]{2,4})?$/;
  if (reg.test(email)){
 return 0;
 }
 else{
  //jQuery(".business_email" ).next().html( "Enter Business Email" );
  alert('Please Enter Business Email Address');
 jQuery('.business_email').focus();
 //jQuery('.business_email')
 return false;
 }
 });
});
</script>
 <script type="text/javascript">
var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = decodeURIComponent(window.location.search.substring(1)),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : sParameterName[1];
        }
    }
};
    var name11 = getUrlParameter('utm_name');
    var email11=getUrlParameter('utm_email');
    jQuery("#lead-name").val(name11);
    jQuery("#lead-email").val(email11);
    window.history.pushState({}, document.title, "/" + "checklist/");
</script> 