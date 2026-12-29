<?php 
/*
Template Name: Diwali 2020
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
.telecom_banner_right
{
}
.telecom_banner_right .col-md-6
{
    width:100%;
    margin-bottom:15px
}

.telecom_banner_left p
{
    width:100%;
    font-size:18px!important;
    line-height:24px;
    font-weight: 300;
}
.telecom_banner_left img
{
    max-width:100%;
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
.navbar-fixed, .accelerate_cta {
    display: none!important;
}
.telecom_banner_left h1
{
    font-size:60px;
    line-height: 42px;
    /* color:#1ab4d8; */
    width:100%;
    margin-bottom:10px
}
body {
    padding-top: 0px!important;
}
.telecom_banner_left
{
    text-align:center;
    transform:translate(0);
    align-self:center;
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
    .telecom_banner_left h1
    {
        font-size:40px
    }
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





<header>
  <div class="header_left" >
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/checklist/Kochartech.png" style="width: 150px;"></a>
  </div>

</header>

<section class="telecom_banner" style="background-image:url(<?php echo get_template_directory_uri(); ?>/images/diwali/Banner1.jpg)">
        <div class="telecom_banner_left">
            <h1>Happy Diwali</h1>
            <img src="<?php echo get_template_directory_uri(); ?>/images/diwali/diwali.png" alt="Diwali">
      
               
        </div>
        
         <div class="telecom_banner_right">
         <h2>Submit Address</h2>
          <?php the_content(); ?>
         
         </div>
         
       
    
        
      
    </section>
   

<?php
get_footer();?> 
  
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
    window.history.pushState({}, document.title, "/" + "happy-diwali/");
</script> 