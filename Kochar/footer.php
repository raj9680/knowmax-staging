<?php

/**

 * The template for displaying the footer

 *

 * Contains footer content and the closing of the #main and #page div elements.

 *

 * @package WordPress

 * @subpackage Twenty_Fourteen

 * @since Twenty Fourteen 1.0

 */

?>





<section class="footer_bottom">

    <div class="flexible-center">
       
   

        <div class="footer_bottom_menu companies">
        <h3>Our companies</h3>
            <ul>
                <li> <a href="https://knowmax.ai" target="_blank">Knowmax</a></li>
                <li> <a href="https://maxicus.com" target="_blank">Maxicus</a></li>
                <li><a href="https://devicemax.com"target="_blank">Devicemax</a></li>
                <li> <a href="https://igzy.com" target="_blank">Igzy</a></li>
                <li> <a href="https://kochiva.com" target="_blank">Kochiva</a></li>
                <li> <a href="https://owncraft.in" target="_blank">Owncraft</a></li>
                <li> <a href="https://kochartex.com" target="_blank">Kochartex</a></li>
            </ul>
        </div>

        <div class="footer_bottom_menu">
        <h3>Quick links</h3>
            <ul>
                <li> <a href="<?php echo esc_url( home_url( '/' ) ); ?>abhay-foundation/">Foundation</a></li>
                <li> <a href="<?php echo esc_url( home_url( '/' ) ); ?>our-business/">Our Company</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>career/">Careers</a></li>
                <li> <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact-us">Contact Us</a></li>
				<li> <a href="https://kocharfoundation.org/" target="_blank">CSR Initiatives</a></li>
            </ul>
        </div>
       
        <div class="footer_bottom_menu social">
          <h3>Follow us on</h3>
            <ul>
                <li> <a href="https://www.facebook.com/KocharTech" target="blank"><img src="<?php bloginfo('template_url') ?>/images/facebook.png"></a></li>
                <li> <a href="https://twitter.com/kochartech" target="blank"><img src="<?php bloginfo('template_url') ?>/images/twitter.png"></a></li>
                <li> <a href="https://www.linkedin.com/company-beta/230742" target="blank"><img src="<?php bloginfo('template_url') ?>/images/linkedin.png"></a></li>
            </ul>
        </div>
    </div>
</section>

	



	<?php wp_footer(); ?>



<script type="text/javascript">
jQuery(document).ready(function(e) {
    jQuery('.ai_contact').click(function() {
        //var email = jQuery('.business_email').val();
        var email = jQuery(this).parents(".wpcf7").find(".business_email").val();

        var reg =
            /^([\w-\.]+@(?![\w-\.]+.edu)(?![\w-\.]+.aol)(?!gmail.com)(?!hotmail.co.uk)(?!yandex.ru)(?!yahoo.com)(?!hotmail.com)(?!yahoo.co.in)(?!aol.com)(?!abc.com)(?!xyz.com)(?!pqr.com)(?!rediffmail.com)(?!live.com)(?!outlook.com)(?!me.com)(?!msn.com)(?!icloud.com)(?!mail.com)(?!ymail.com)(?!zingtree.com)(?!shelf.io)(?!document360.com)(?!yonyx.com)(?!kmslh.com)(?!egain.com)(?!getguru.com)(?!.edu)([\w-]+\.)+[\w-]{2,4})?$/;
        if (reg.test(email)) {
            return 0;
        } else {
            //jQuery(".business_email" ).next().html( "Enter Business Email" );
            alert('Please Enter Business Email Address');
            jQuery('.business_email').focus();
            //jQuery('.business_email')
            return false;
        }
    });
});


</script>






	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	
	<script src='https://www.google.com/recaptcha/api.js'></script>




	<script type="text/javascript">

	    jQuery(document).ready(function () {



	    	jQuery('.wpcf7-list-item label').click(function(){			

				jQuery('.wpcf7-list-item label').removeClass('active');

				jQuery(this).addClass('active');

			});



	    	// jQuery("a[rel^='fancybox']").fancybox({

			// 	helpers: {

			// 	    overlay: {

			// 	      locked: true

			// 	    }

			// 	},

			// 	'arrows' : false,

			// 	maxWidth: 600,

			// 	maxHeight: 400

			// });







	        // jQuery('#horizontalTab').easyResponsiveTabs({

	        //     type: 'default', //Types: default, vertical, accordion           

	        //     width: 'auto', //auto or any width like 600px

	        //     fit: true,   // 100% fit in a container

	        //     closed: 'accordion', // Start closed if in accordion view

	        //     activate: function(event) { // Callback function if tab is switched

	        //         var $tab = jQuery(this);

	        //         var $info = jQuery('#tabInfo');

	        //         var $name = jQuery('span', $info);



	        //         $name.text($tab.text());



	        //         $info.show();

	        //     }

	        // });



	        var animations = {

				SideAnimation: function () {

			            jQuery(".slidebtn").mouseover(function () {

			                jQuery(this).stop().animate({ width: '205px' });

			            });

			            jQuery(".slidebtn").mouseleave(function () {

			                jQuery(this).stop().animate({ width: '45px' });

			            });

			            jQuery(".slidebtn.livechat").mouseover(function () {

			                jQuery(this).stop().animate({ width: '100px' });

			            });

			            jQuery(".slidebtn.db").mouseover(function () {

			                jQuery(this).stop().animate({ width: '134px' });

			            });

			        }

			};



			animations.SideAnimation();



	    });

	

	</script>
    </body>

</html>
