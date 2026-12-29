<?php

/**

 * Template Name: Contact

 *

 * @package WordPress

 * @subpackage Twenty_Fourteen

 * @since Twenty Fourteen 1.0

 */



get_header(); ?>

    <main class="contact-main">

   



        <div class="email-find contact_form">

            <div class="col-sm-12 col-md-8 email">

                <h3>Send an email</h3>

                <?php echo do_shortcode('[contact-form-7 id="46" title="Main Contact"]')?>

            </div>



            <div class="col-sm-12 col-md-4 find">

                <h3>Find Us</h3>
                <a data-toggle="modal" data-target="#myModalcontact" style="display: none;">Contact</a>
                <h4>Coroprate Office<br>Gurgaon</h4>

                <p>

                    Kochar Infotech Limited<br>

                    76-B, Udyog Vihar, Phase-4,<br>

                    Gurgaon - 122001<br>

                    Contact No: +91-9877098771 (10AM - 6PM)

                </p>



                <h4>Follow Us</h4>

                <div>

                    <a href="http://www.facebook.com/KocharTech" target="_blank"><i class="fab fa-facebook-square"></i></a>

                    <a href="http://www.twitter.com/KocharTech" target="_blank"><i class="fab fa-twitter-square"></i></a>

                    <a href="https://www.linkedin.com/company/230742/" target="_blank"><i class="fab fa-linkedin"></i></a>

                </div>

            </div>

        </div>



        <div class="map">

            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3506.4915660611323!2d77.08033031455645!3d28.49485469705069!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d185223dbffff%3A0xdc045a7d38eb5440!2sKochar+Infotech+Ltd.!5e0!3m2!1sen!2sin!4v1562916837580!5m2!1sen!2sin" frameborder="0" allowfullscreen width="100%"></iframe>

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