<?php
/**
 * Template Name: Digital Solutions
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

    <main class="digital-main">
        

        <div class="clients"  id="exper">
        <div class="owl-carousel owl-theme">
             <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png" alt="Vodafone"></div> 
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel Payment bank.png" alt="Airtel"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png" alt="ICICI"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png" alt="Ooredoo"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png" alt="Samsung"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png" alt="Swiggy"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Cars24.png" alt="Cars24"></div>
            <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Credit-Mantri.png" alt="Credit-Mantri"></div>
        </div>
        </div>
        <div class="what-we-do">
            <div class="contents">
                <div>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/img-whatwe-do.png" alt="solutions">
                </div>
                <div>
                    <h2>What We Do?</h2>
                    <h3>Create solutions in the digital, physical and phygital space</h3>
                    <p>Aligned to business strategies, we create and operationalize solutions. While considering operational challenges and maintaining customer centric approach, we leverage domain expertise, technology and proven methodologies, to design and implement repeatable processes that boost revenue, reduce cost and help increase market share.</p>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>/contact"><img src="<?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="learn more"> Talk to our experts to explore solutions that work for your business</a>
                </div>
                <div></div>
            </div>
        </div>

        <div class="how-we-do-it">
            <h2>How We Do It?</h2>
            <p style="padding-right: 5%">KocharTech transforms operations and processes for businesses using disruptive technologies and solutions, to ensure that they stay a step ahead of the competition. With each business process we transform, we aim to deliver exceptional results every time.</p>
			
			<p>Using our capabilities in People Power and Technology, we assess the operational environment and use knowledge driven insights to explore opportunities; to help organizations improve efficiency, productivity and build alternate revenue channels, while maintaining optimum levels of customer satisfaction.</p>
			<p class="text-center" style="width: 100%"><button id="how_we_do_show">See how it Works</button></p>
            <img id="how_we_do_img" src="<?php echo get_template_directory_uri(); ?>/images/digital/how we do it.jpg" alt="process">
        	<img id="how_we_do_img_mob" src="<?php echo get_template_directory_uri(); ?>/images/People + technology for Mobile.jpg" alt="process">
        </div>

        <div class="digital-engagement">
            <h2>Digitally Crafted Solutions for Omni Channel CX</h2>
            
            <div class="enablers">
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-inbound.png" alt="inbound">
                    <figcaption>Contact Center</figcaption>
                </figure>
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-website.png" alt="website">
                    <figcaption>Website</figcaption>
                </figure>
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-chat.png" alt="chat">
                    <figcaption>ChatBot</figcaption>
                </figure>
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-app.png" alt="app">
                    <figcaption>App</figcaption>
                </figure>
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-twitter.png" alt="social media">
                    <figcaption>Social Media</figcaption>
                </figure>
                
                <figure>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/digital/ic-retail.png" alt="retail">
                    <figcaption>Retail</figcaption>
                </figure>
            </div>
        </div>

      
    </main>

    <script>
		var how_btn = document.getElementById('how_we_do_show');
		var how_img = document.getElementById('how_we_do_img');
		how_img.style.display = 'none';
		how_btn.style.cursor = 'pointer';
		how_btn.style.outline = 'none';
		
		var flag = 0;
		how_btn.addEventListener('click', function() {
			if (how_img.style.display === 'none') {
				how_img.style.display = 'block';
				how_btn.style.animationName="btn1";
			}
			else {
				how_img.style.display = 'none';
                how_btn.style.animationName="btn";
			}
		});
	</script>

<?php get_footer(); ?>