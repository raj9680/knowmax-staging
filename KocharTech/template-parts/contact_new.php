<?php

/**

 * Template Name: Contact New

 *

 * @package WordPress

 * @subpackage Twenty_Fourteen

 * @since Twenty Fourteen 1.0

 */



get_header(); ?>

<style type="text/css">

.contact_form select
{
  height: 45px
}
.contact_addresss {
    padding: 0px 187px;
    padding-bottom: 40px;
}
.contact_addresss a
{
  padding-top: 6px;
    display: inline-block;
    font-size: 15px;
    font-weight: 700;
    text-decoration:  none;
  }
	main.contact-main .email-find h3{color:#fff;}
	span.wpcf7-list-item-label {color:#fff;}
	.contact_form textarea {background: #fff; border: 1px solid #fff;
    border-radius: 5px;}
	.contact_form input[type=text], .contact_form input[type=email], .contact_form input[type=tel], .contact_form select {
    width: 100%;
    background: #fff;
    border-radius: 5px;
    border: 0px;
    box-shadow: none;
    border: 1px solid #fff;
    display: inline-block;
    padding: 10px 15px;
    margin-left: 0px;
    color: #000;
    font-size: 16px;
    font-weight: 600;
		margin-top:10px;
}
	.contact_form .col-md-4, .contact_form .col-md-8 {
    margin-bottom: 5px;
    margin-top: 15px;
}
	
		.contact_form input[type=submit] {
    border-radius: 50px;
    box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
		background-color: rgb(239 119 48);}
	
.contact_addresss img
{
    width: 25px;
    transform: translateY(-3px);
}
.contact_form
{
        padding: 0px 187px!important;
}
.panel {
  margin-bottom: 0px;
  background-color: unset;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
  box-shadow: none;
  border-bottom: 1px solid rgba(10, 24, 74, .38)!important;
  border-radius: 0px;
}
    .accordion {
  color: #0a184a;
  cursor: pointer;
  padding: 35px 0px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 18px;
  transition: 0.4s;
  background: unset;
}
.accordion span
{
  color: #0b133a;
  font-size: 14px;
  font-weight: 500;

}
.contact_addresss h2
{
  margin-bottom: 15px;
}
.contact_office1 p, .contact_office1 b
{
  padding-left: 33px
}
main.contact-main .email-find .email
{
    background-color: #18B5D8;
    padding: 20px 30px;
}

.accordion:after {
  content: '\002B';
  color: #9ed5eb;
  font-weight: bold;
  float: right;
  margin-left: 5px;

}

.accordion.active:after {
  content: "\2212";
}
 .other_offices .accordion
  {
        padding: 22px 0px;
        font-family: 'Oswald', sans-serif;
        text-transform: uppercase;
        font-weight: 500;
        color: #000;
  }
  .other_offices .col-md-4
  {
    padding-bottom: 22px;
    font-size: 14px;
    line-height: 22px;
      padding-left: 0px;
  }
   .other_offices .col-md-6
  {
    padding-bottom: 22px;
    font-size: 14px;
    line-height: 22px;
    padding-left: 0px;
  }
   .other_offices .col-md-12
  {
    padding-bottom: 22px;
    font-size: 14px;
    line-height: 22px;
    padding-left: 0px;
  }
     .other_offices p
     {
      display: inline-block;
     }
        .other_offices img
        {
         vertical-align: top;
          transform: translateY(4px);
        }
	
	/* 	Added CSS */
	.head-banner > img {display:none;}
	.header-mob h1{text-align:center;}
	.head-extra-pd {background: #154961CC; padding: 100px 0px 260px;}
	.contact-main{position: relative; bottom: 175px; z-index: 1;}
	main.contact-main .email-find { padding-top:0px !important; padding-bottom: 70px !important; display: flex;}
	.contact_addresss h2 {margin-top: 55px;}
	.accelerate_cta_inner{height:300px;}
	.accelerate_cta {height:300px; position:relative; bottom:70px;}
   
  @media screen and (max-width:1200px) {
    .contact_addresss, .contact_form
    {
        padding-left: 15px!important;
        padding-right: 15px!important;
    }
  }
	  @media (max-width: 767px) {
    .contact_form span.wpcf7-list-item {width: 100% !important;}
	}
</style>
    <main class="contact-main">

        <div class="email-find contact_form">

            <div class="col-sm-12 col-md-12 email">

                <h3>Send an email</h3>

                <?php echo do_shortcode('[contact-form-7 id="46" title="Main Contact"]')?>

            </div>



           <!--  <div class="col-sm-12 col-md-4 find">

                <h3>Find Us</h3>
                <a data-toggle="modal" data-target="#myModalcontact" style="display: none;">Contact</a>
                <h4>Coroprate Office<br>Gurgaon</h4>

                <p>

                    Kochar Infotech Limited<br>

                    76-B, Udyog Vihar, Phase-4,<br>

                    Gurgaon - 122001<br>

                    Contact No: +91-9877098771

                </p>



                <h4>Follow Us</h4>

                <div>

                    <a href="http://www.facebook.com/KocharTech" target="_blank"><i class="fab fa-facebook-square"></i></a>

                    <a href="http://www.twitter.com/KocharTech" target="_blank"><i class="fab fa-twitter-square"></i></a>

                    <a href="https://www.linkedin.com/company/230742/" target="_blank"><i class="fab fa-linkedin"></i></a>

                </div>

            </div> -->

        </div>

        <div class="container-fluid contact_addresss">
    <div class="col-sm-5 col-md-5">
		<div class="contact_office1">
         <h2><img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png"> Amritsar</h2>
       <p>Kochar Business Park<br>
			GT Road, Amritsar<br>
			Punjab -143115</p>
        <b>Contact No. +91-9877098771</b>
        <p><a href="https://www.google.com/maps/place/Kochar+Business+Park/@31.5899435,74.9586617,17z/data=!4m6!3m5!1s0x39197d4418b1f49b:0x4c0fa35042c1962b!8m2!3d31.5899435!4d74.9608504!16s%2Fg%2F11t58nyp_l?entry=tts&shorturl=1" target="_blank">[ View Map ]</a></p>
    </div>
<!--     <div class="contact_office1">
         <h2><img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png"> Gurgaon</h2>
       <p>Kochar Infotech Limited<br>
76-B, Udyog Vihar, Phase-4, <br>
Gurgaon -122001</p>
        <b>Contact No. +91-9877098771</b>
        <p><a href="https://goo.gl/maps/nhnKgKGZK7yBapF18" target="_blank">[ View Map ]</a></p>
    </div> -->
		<div class="contact_office1">
         <h2><img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png"> Chandigarh</h2>
       <p>Kochar Innnovations Pvt Ltd.<br>
MySoho <br>
Plot No 10, Sector 26 , Chandigarh, 160019 </p>
        <b>Contact No. +91-9877098771</b>
		        <p><a href="https://maps.app.goo.gl/ehpUGRkqLj97Vno68" target="_blank">[ View Map ]</a></p>
			
<!--         <p><a href="https://maps.app.goo.gl/a8eQVg2jKQjHTL5W9" target="_blank">[ View Map ]</a></p> -->
    </div>
    <!-- <div class="contact_office1">
        <h2><img src="<?php //echo esc_url (get_template_directory_uri());?>/images/map.png"> Mumbai</h2>
        <p>WeWork, 247 Park,<br>
Lal Bahadur Shastri Rd,<br>
Gandhi Nagar 13th Floor,<br>
Hindustan C, Maharashtra 400079</p>
        <b>Contact No. +91-9877098771</b>
        <p><a href="https://goo.gl/maps/XkFPeGfpTWVBmd9D6" target="_blank">[ View Map ]</a></p>
    </div> -->
    </div>
    <div class="col-sm-7 col-md-7 other_offices">
        <h2 style="margin-bottom: 10px">Other Offices</h2>
      

          <button class="accordion">Gurgaon</button>
                <div class="panel">
                 <div class="col-md-12">
               <img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png"> 
  <p>Kochar Infotech Limited<br>
86/87, Udyog Vihar, Phase-4, <br>
Gurgaon -122001</p>
 <br><a href="https://goo.gl/maps/7dZV7whRhpCZ2BeR8" target="_blank">[ View Map ]</a></p>
                 </div>
                
                </div>



                    <button class="accordion">Kolkata</button>
                <div class="panel">
                 <div class="col-md-12">
               <img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png"> <p>Kochar Infotech Limited<br>
“Swastik Building”,<br>Kazi Nazrul Islam Avenue (VIP Road)<br>
Kolkata – 700157
 <br><a href="https://goo.gl/maps/nZNB6sYZZvi54fbk7" target="_blank">[ View Map ]</a></p>
                 </div>
                
                </div>


                    <button class="accordion">Bengaluru</button>
                <div class="panel">
                 <div class="col-md-12">
             <img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png">  <p>Kochar Infotech Limited<br>
SBI Panathur, Bangalore WMRW+97P,<br>Kodbisanhalli, Panathur, Bengaluru,<br>Karnataka 560103
 <br><a href="https://goo.gl/maps/NnoZeFLQgNd4cxiD6" target="_blank">[ View Map ]</a></p>
                 </div>
            
                </div>


                    <button class="accordion">Vadodara</button>
                <div class="panel">
                 <div class="col-md-12">
             <img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png">  <p>Kochar Infotech Limited<br>Kirti Plaza, Nr. Pramukh Prasad Cross Roads, Manjalpur,<br>Vadodara – 390011
             <br><a href="https://goo.gl/maps/9mLPgY6HTDQRuBaGA" target="_blank">[ View Map ]</a></p>
                 </div>
                
                </div>

                  <button class="accordion active">Amritsar</button>
                <div class="panel">
                 <div class="col-sm-6 col-md-6">
               <img src="<?php echo esc_url (get_template_directory_uri());?>/images/map.png">   <p>Kochar Infotech Limited<br>
Nidhi-2, Lawrence Road,<br>
Amritsar – 143001<br><a href="https://goo.gl/maps/C2yZZN9LrskJ7yyW6" target="_blank">[ View Map ]</a></p>
                 </div>
<!--                  <div class="col-sm-6 col-md-6">
               <img src="<?php //echo esc_url (get_template_directory_uri());?>/images/map.png"></a> <p>Kochar Infotech Limited<br>
311, Green Avenue,<br>
Amritsar – 143001<br><a href="https://goo.gl/maps/KWjYeyzUuPnL2Ein8" target="_blank">[ View Map ]</a></p>
                 </div> -->
                </div>



    </div>
</div>



       



        <style>

            main .transform {

                margin-top: 0;

            }

        </style>





    </main>

<div id="myModalcontact" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title">Get in touch</h2>
      </div>
      <div class="modal-body">
        <p>
           <span class="cs-img"><img src="<?php echo esc_url (get_template_directory_uri());?>/images/contact/envelope.png"></span> <span class="cs-text"><a href="mailto:info@kochartech.com">info@kochartech.com</a></span>
        </p>
         <p>
            <span class="cs-img"> <img src="<?php echo esc_url (get_template_directory_uri());?>/images/contact/smartphone.png" style="width:27px"></span> <span class="cs-text">+91-98770-98771</span>
        </p>
      </div>
    </div>

  </div>
</div>

<?php get_footer(); ?>

<script>
 var acc = document.getElementsByClassName("accordion");
  var i;
  
  // Open the first accordion
  //var firstAccordion = acc[0];
  //var firstPanel = firstAccordion.nextElementSibling;
  //firstAccordion.classList.add("active");
 // firstPanel.style.maxHeight = firstPanel.scrollHeight + "px";

  // Add onclick listener to every accordion element
  for (i = 0; i < acc.length; i++) {
    acc[i].onclick = function() {
      // For toggling purposes detect if the clicked section is already "active"
      var isActive = this.classList.contains("active");

      // Close all accordions
      var allAccordions = document.getElementsByClassName("accordion");
      for (j = 0; j < allAccordions.length; j++) {
        // Remove active class from section header
        allAccordions[j].classList.remove("active");

        // Remove the max-height class from the panel to close it
        var panel = allAccordions[j].nextElementSibling;
        var maxHeightValue = getStyle(panel, "maxHeight");
      
      if (maxHeightValue !== "0px") {
          panel.style.maxHeight = null;
        }
      }

      // Toggle the clicked section using a ternary operator
      isActive ? this.classList.remove("active") : this.classList.add("active");

      // Toggle the panel element
      var panel = this.nextElementSibling;
      var maxHeightValue = getStyle(panel, "maxHeight");
      
      if (maxHeightValue !== "0px") {
        panel.style.maxHeight = null;
      } else {
        panel.style.maxHeight = panel.scrollHeight + "px";
      }
    };
  }
  function getStyle(el, styleProp) {
  var value, defaultView = (el.ownerDocument || document).defaultView;
  // W3C standard way:
  if (defaultView && defaultView.getComputedStyle) {
    // sanitize property name to css notation
    // (hypen separated words eg. font-Size)
    styleProp = styleProp.replace(/([A-Z])/g, "-$1").toLowerCase();
    return defaultView.getComputedStyle(el, null).getPropertyValue(styleProp);
  } else if (el.currentStyle) { // IE
    // sanitize property name to camelCase
    styleProp = styleProp.replace(/\-(\w)/g, function(str, letter) {
      return letter.toUpperCase();
    });
    value = el.currentStyle[styleProp];
    // convert other units to pixels on IE
    if (/^\d+(em|pt|%|ex)?$/i.test(value)) { 
      return (function(value) {
        var oldLeft = el.style.left, oldRsLeft = el.runtimeStyle.left;
        el.runtimeStyle.left = el.currentStyle.left;
        el.style.left = value || 0;
        value = el.style.pixelLeft + "px";
        el.style.left = oldLeft;
        el.runtimeStyle.left = oldRsLeft;
        return value;
      })(value);
    }
    return value;
  }
}

</script>