<?php 

/*
Template Name: Telecom Ebook
*/


get_header();?>


  <style>
  h1,h2
  {font-family: 'Oswald', sans-serif;
  text-transform: uppercase;

}

  .landing_copyright
{
    padding: 10px 15px;
    background: #eee;
}
.landing_copyright p
{
text-align: center;
color: #000;
font-size: 16px;
}
.wpcf7-response-output
{
border:0px!important;
}

        body {
            margin-top: 60px!important;
            padding: 0;
        }

        * {
            box-sizing: border-box;
        }
        .landing_header
    {
        padding: 8px 87px;
        width: 100%;
        position: fixed;
        top: 0px;
        background:#fff;
        z-index: 9;
        border-bottom: 1px solid #eee;
    }
        .landing_header li
{
        list-style-type: none;
    float: left;
    padding: 15px 20px;
    padding-bottom: 0px;
    float: right;
    color: #000;
        color: #09667b;
    font-size: 15px;
}

div.wpcf7-validation-errors, div.wpcf7-acceptance-missing
{
	border: 0px;
}
.back_privacy
{
    display: none!important;
}
	.top-header,.footer,.margin-footer{display: none;}
        /* Centrally align the page */
        .grid {
            width: 90%;
            max-width: 1170px;
            margin: 0 auto;
        }
        .grid1 {
    width: 90%;
    max-width: 1170px;
    margin: 0 auto;
}

        /* Padding of 60px at top and bottom */
        .pad60 {
            padding: 60px 0;
        }

        /* Padding of 40px at top and bottom */
        .pad40 {
            padding: 30px 0;
        }
        .utm_fields
        {
        	display: none;
        }

        /* Padding of 20px at top and bottom */
        .pad20 {
            padding: 20px 0;
        }

        /* Vertically aligning content */
        .vertical {
            position: absolute !important;
            top: 50%;
            transform: translateY(-50%);
        }

        /* Declare theme colors for page */
        :root {
            --p-color: rgb(67, 127, 237); /* Primary color */
            --s-color: rgb(126, 140, 169); /* Secondary color */
            --t-color: rgb(238, 241, 250);
        }

        /* Text size set at 16px */
        .text {
            font-size: 16px;
        }
        .form-c
        {
            float: right;
        }
        .form-c .wpcf7-textarea
        {
            height: 60px;
        }
         .form-c h1
       
        {
            background: #F1F9FC;
            margin:0px;
            color: #000;
            text-align: center;
            font-size: 28px;
            font-weight: 400;
            padding: 22px 10px;
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;

        }
        .form-c .col-md-12
        {
            padding: 2px 0px;
        }
       ::placeholder
{
  color: #08677B;
  font-weight: 400;
}
        .form-c .col-md-6:nth-child(even)
        {
            padding-left: 0px;
        }
        #downbro
        {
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
    border-radius: 0px;
    margin-top: 10px;
    margin-bottom: 10px;
}
.navbar-fixed, .homepage_footer, .footer_copyright {
    display: none;
}
  
        .form-control
        {
               border: 0px;
    border-bottom: 1px solid #B0BCCC;
    background: unset;
    box-shadow: none;
    margin-bottom: 15px;
    border-radius: 0px;
    font-size: 16px;
    font-weight: 600;
    color: #000!important;
        }
        textarea
        {
            resize: none;
        }
        @media (max-width: 992px) {
            .text {
                font-size: 15.5px;
            }
        }

        @media (max-width: 767.9px) {
           
           .form-c
           {
            float: none;
           }
           .banner .fluidic
           {
            padding-top: 20px;
           }
            .landing_header .col-md-4
            {
                    text-align: center;
            }
            .landing_header .col-md-8
            {
                display: none;
            }
            .text {
                font-size: 15px;
            }
            .km_header img {
   			 width: 160px;
			}
			.km_header .col-md-10 {
   			 display: none;
				}
			.km_header .list-inline, .km_header .col-md-2 {
			    text-align: center;
			}
			.form-c .col-md-6:nth-child(even), .form-c .col-md-6:nth-child(odd) {
   			 padding: 2px 15px;
			}
			.form-c .col-md-12 {
  		  padding: 0px 0px;
			}
        }

        /* styling for links */
        .link {
            text-decoration: none;
            color: inherit !important;
            transition: all 1s;
        }

        .link:hover {
            text-decoration: none;
        }

        /* Responsive image */
        .fluidic {
            max-width: 100%;
        }

        /* Flexbox for multiple images */
        .flexible {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            text-align: center;
        }



        /*==============================
                DESKTOP STYLING
        ==============================*/

        .banner {   /********* "banner " ****/
            background: url("<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Banner.jpg") no-repeat center;
            background-size: cover;
            padding-bottom: 5px;
        }

        .banner form {
                padding-bottom: 5px;
            height: auto;
            width: 100%;
            background: #F1F9FC;
            float: left;
            border-radius: 0px 0px 5px 5px;
        }
                /****** "banner" ends ******/


        .about p {          /********** "about" *******/
            text-align: center;
            line-height: 27px;
            color:#000;
            font-size: 18px;
        }
                        /****** "about" ends *******/

        .cx-suite h2 {      /******** "complete cx-suite" ******/
            text-align: center;
            color: #000;
            font-weight: 700;
        }

        .cx-suite figure {
            margin: 40px 42px 20px 42px;
        }

        .cx-suite figcaption {
            color: #000;
            margin-top: 20px;
            font-size: 18px;
        }
                            /******** "complete cx-suite" ends ****/

        .omni-channel {     /** "omni-channel" *********/
            background:#0B0F2A;
            color: #fff !important;
            position: relative;
            height: 380px;
        }

        .omni-channel .col-sm-6:first-child {
            top: 54%;
            position: absolute;
            transform: translateY(-50%);
        }

        .omni-channel h2 {
            font-weight: 700;
        }

        .omni-channel .col-sm-6:nth-child(2) {
            float: right;
            margin-top: 100px;
            padding-left: 50px
        }

        .omni-channel p {
            line-height: 26px;
        }
                        /****** "omni-channel" ends *****/

        .numbers h2 {       /****** "growing with numbers" ******/
            font-weight: 700;
            color: #000;
            margin-bottom: 60px;
            margin-top: 0;
            text-align: center;
        }   

        .numbers figure {
            width: 200px;
            margin: 0 20px;
            margin-top: 18px;
        }           

        .numbers .circle {
            width: 140px;
            height: 140px;
            border: solid 2px var(--t-color); 
            border-radius: 50%;
            margin: 0 auto;
            position: relative;
        }

        .numbers .circle label {
            font-size: 29px;
            font-weight: 700;
        }

        .numbers figcaption {
            margin-top: 20px;
            color: #000;
        }
                    /******** "growing with numbers" ends ***/

 @media (max-width: 1200px) {
    .landing_header
    {
            padding: 8px 15px;
    }
 }

        /*===========================
                TABLET STYLING
        ============================*/

        @media (max-width: 992px) {
            .omni-channel {     /** "omni-channel" *********/
                position: static;
                height: auto;
                padding: 50px 0;
            }

            .omni-channel .col-sm-6:first-child {
                position: static;
                transform: none;
            }

            .omni-channel .col-sm-6:nth-child(2) {
                float: right;
                margin-top: -17px;
                padding-left: 50px
            }

        .omni-channel p {
            line-height: 26px;
        }
                        /****** "omni-channel" ends *****/

            .numbers figure {   /***** "numbers" ***/
                margin-top: 34px;
            }

            .numbers h2 {       
                margin-bottom: 10px;
            }

            .numbers figcaption {
                margin-top: 13px;
            }
            .form-c h1
            {
            	    padding: 15px 10px;
            	    font-size: 21px;
            }
                        /****** "numbers" end ******/
        }


        /*===========================
                MOBILE STYLING
        ===========================*/

        @media (max-width: 767.9px) {
            body {
                overflow-x: hidden;
            }

            .banner {       /********* "banner" */
                height: auto;
            }

            .banner>.grid>.col-md-6>img {
                display: inline-block;
            }

            .banner form {
                float: none;
                width: 100%;
            }
                                /****** "banner" ends *****/

            .omni-channel img {     /***** "omni-channel" ******/
                display: block;
                margin: 0 auto;
            }

            .omni-channel .col-sm-6:nth-child(2) {
                float: none;
                padding-left: 0;
                margin-top: 17px;
            }
        }
        
        .clients-bar
        {
            text-align: center;
            background: #F8FBFF;
        }
        .clients-bar .img-responsive
        {

        display: inline-block;
        padding-top: 25px;
        }
    </style>
<div class="container-fluid landing_header">
                <div class="col-sm-4 col-md-4">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png">
                </div>
                <div class="col-sm-8 col-md-8 pull-right">
                    
                        <ul>
                        <a href="mailto:sales@kochartech.com"><li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/envelope.png" style="width: 20px"> sales@kochartech.com</li></a>
                            <li><img src="<?php echo get_template_directory_uri(); ?>/images/cx_score/smartphone.png" style="width: 12px"> + 91-98770-98771</li>
                            
                        </ul>
                 </div>
                
</div>


<div class="container-fluid">
        <div class="row pad60 banner" role="banner">    <!--"banner" -->
            <section class="grid">
                
                
                <div class="col-sm-6 col-md-5 form-c">
                    <h1>Get the Complete eBook</h1>
                    <?php echo do_shortcode('[contact-form-7 id="2058" title="EBook"]') ?>
                </div>
                    
                <div class="col-sm-6 col-md-6 text-center">
                    <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/EBook.png" alt="Telecom" class="fluidic">
                </div>
                <div class="col-md-1"></div>
            </section>
        </div>              <!-- "banner" ends -->

        <div class="row pad40 clients-bar"> <!-- "clients-bar" -->
        <section class="grid1">
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/AIrtel.png" class="img-responsive">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/Ooredoo.png" class="img-responsive">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/Etisalat.png" class="img-responsive">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/MTN.png" class="img-responsive">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/tm.png" class="img-responsive">
            </div>
            <div class="col-xs-6 col-sm-4 col-md-2">
                <img src="<?php echo esc_url (get_template_directory_uri());?>/images/clients/Voda.png" class="img-responsive">
            </div>
            
            </section>
        </div>                              <!-- "clients-bar" ends -->

        <div class="row pad40 about">       <!-- "about" -->
            <article class="grid">
                <p class="text">Enhance customer experience with intuitive engagement solutions encompassing integration across digital & assisted channels</p>
            </article>
        </div>                  <!-- "about" ends -->

        <div class="row pad40 cx-suite">        <!-- "complete cx-suite"  -->
            <section class="grid">
                <h2>Complete CX Suite</h2>
                <div class="flexible">
                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Picture-Guide.png" alt="Picture guide" class="fluidic">
                        <figcaption class="text">Picture Guides</figcaption>
                    </figure>

                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Search-Capability.png" alt="Easy Search Capability" class="fluidic">
                        <figcaption class="text">Easy Search Capability</figcaption>
                    </figure>

                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Decision-tree.png" alt="Decision-tree" class="fluidic">
                        <figcaption class="text">Decision Trees</figcaption>
                    </figure>

                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Augment-reality.png" alt="Augment-reality" class="fluidic">
                        <figcaption class="text">Augmented Reality</figcaption>
                    </figure>

                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Knowledge-Articles.png" alt="Knowledge-Articles" class="fluidic">
                        <figcaption class="text">Knowledge Articles</figcaption>
                    </figure>

                    <figure>
                        <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Bot.png" alt="BOT Enablement" class="fluidic">
                        <figcaption class="text">BOT Enablement</figcaption>
                    </figure>
                </div>
            </section>
        </div>                      <!-- "complete cx-suite" ends -->

        <div class="row omni-channel"> <!-- "omni-channel" -->
            <section class="grid">
                <div class="col-sm-6">
                    <img src="<?php echo esc_url (get_template_directory_uri());?>/images/mob_ebook/Omni.png" alt="Omni" class="fluidic">
                </div>

                <div class="col-sm-6 omni-desc">
                    <h2>Omni-channel Experience</h2>
                    <p class="text">Simplify your customers’ digital journey by leveraging visual simulators across assisted &amp; self service channels.</p>
                </div>
            </section>
        </div>          <!-- "omni-channel" ends -->


        <div class="row pad60 numbers">     <!--  "growing with numbers" -->
            <section class="grid">
                <h2>Growing with Numbers!</h2>
                <div class="flexible">
                    <figure>
                        <div class="circle" style="color: #0B0F2A; border-top: solid 2px #0B0F2A; border-right: solid 2px #0B0F2A; border-bottom: solid 2px #0B0F2A; transform: rotate(45deg);">
                            <label style="transform: rotate(-45deg); margin-top: 42px">15+</label>
                        </div>
                        <figcaption class="text">Years of Client Service</figcaption>
                    </figure>

                    <figure>
                        <div class="circle" style="color: #0B0F2A; border-top: solid 2px #0B0F2A; border-right: solid 2px #0B0F2A; border-bottom: solid 2px #0B0F2A; transform: rotate(45deg)">
                            <label style="transform: rotate(-45deg); margin-top: 42px; margin-left: -8px">20</label>
                        </div>
                        <figcaption class="text">Countries</figcaption>
                    </figure>

                    <figure>
                        <div class="circle" style="color: #0B0F2A; border-top: solid 2px #0B0F2A; border-right: solid 2px #0B0F2A; border-bottom: solid 2px #0B0F2A; transform: rotate(45deg)">
                            <label style="transform: rotate(-45deg); margin-top: 42px;">2500+</label>
                        </div>
                        <figcaption class="text">Solution Providers</figcaption>
                    </figure>

                    <figure>
                        <div class="circle" style="color: #0B0F2A; border-top: solid 2px #0B0F2A; border-right: solid 2px #0B0F2A; border-bottom: solid 2px #0B0F2A; transform: rotate(45deg)">
                            <label style="line-height: 29px; transform: rotate(-45deg); margin-top: 32px; margin-left: -13px">4<br>Billion+</label>
                        </div>
                        <figcaption class="text">Transactions Handled</figcaption>
                    </figure>
                </div>
            </section>
        </div>          <!-- "growing with numbers" end -->
    </div>


<div class="container-fluid landing_copyright">
    <p>Copyright © 2019 KocharTech. All Rights Reserved.</p>
</div>








  
    <?php get_footer();?>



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
    var company11=getUrlParameter('utm_company');
    jQuery("#lead-name").val(name11);
    jQuery("#lead-email").val(email11);
    jQuery("#lead-company").val(company11);
    window.history.pushState({}, document.title, "/" + "telecom-ebook/");
</script>
<script type="text/javascript">
    <?php 

 if(get_field("add" )) { 

  $br= get_field('select');

}
?>
    var b_name= "<?php echo get_the_title($br); ?>";
    var b_link= "<?php echo get_field('upload', $br) ?>";
    jQuery(".form-c #brochure_name").attr('value', b_name);
    jQuery(".form-c  #brochure_link").attr('value', b_link);

</script>