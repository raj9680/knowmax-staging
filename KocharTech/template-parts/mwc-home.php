<?php
/**
 * Template Name: MWC 2025
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */



get_header(); ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_home_new.css">


<style>
	.leverage_single:nth-child(2){
		width: 100px;
    margin-right: 7%;
	}
	.leverage_single:last-child {
   width: 84px;
    margin-right: 0px;
	}
	.leverage_single:nth-child(1){
		margin-right: 5%;
	}
	.leverage_single{
		display: flex;
    align-items: center;
    flex-direction: column;
	}
	.inner_feature_list_single{
		width: 60px; 
		height: 60px;
		padding: 4px;
	}
	.inner_leverage{
		width: 80px; 
		height: 80px;
	   box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1); 
		background-color: white; 
		
	}
	.inner_leverage, .inner_feature_list_single{
	display:flex; 
		justify-content: center;
		align-items: center;	
			border-radius: 10px;
	}

	.slick-slider .element{
  height:100px;
  width:100px;
  background-color:#000;
  color:#fff;
  border-radius:5px;
  display:inline-block;
  margin:0px 10px;
  display:-webkit-box;
  display:-ms-flexbox;
  display:flex;
  -webkit-box-pack:center;
      -ms-flex-pack:center;
          justify-content:center;
  -webkit-box-align:center;
      -ms-flex-align:center;
          align-items:center;
  font-size:20px;
}
.slick-slider .slick-disabled {
  opacity : 0; 
  pointer-events:none;
}
	.slick-next:before, .slick-prev:before{
		color:#1ab4d8;
		font-size:28px;
	}
	.slick-prev {
		left:-38px;
	}
	 .blog .values div>img{
		height:196px;
	}
	.future .for-desk{
		height: 380px;
	}
	.leverage .flexible .leverage_left img{
		height: 606px;
		
	}
	header img{
		width: 200px;
    height: 49px;
	}
/* 	.feature_back_full{
	width: 126px;
    height: 47px;	
	} */
	
	/* Bik Code Start */
	body {
		padding-top: 58px;
	}
	.mwc-2025 .iot-solutions {
		display: flex !important;
		justify-content: center;
		align-items: center;
	}
	.mwc-2025 .container {
		padding-left: 87px;
		padding-right: 87px;
		margin: 0;
		width: 100%;
	}
	.mwc-2025 .iot-solutions  h2, .mwc-2025 .iot-solutions .buttons {
		padding: 0 !important;
		margin: 0 !important;
		text-align: start;
	}
	.mwc-2025 .iot-solutions  h2 {
		text-align: start !important;
		font-weight: 800 !important;
		font-size: 38px !important;
		letter-spacing: 1px;
	}
	.mwc-2025 .iot-solutions h4 {
		color: #3CC8E9;
		font-weight: 700;
		font-size: 24px;
	}
	.mwc-2025 .iot-solutions  div {
		justify-content: flex-start !important;
	}
	.mwc-2025 > div .buttons a:last-child {
		border: 1px solid #1AB4D8 !important;
		background: #1AB4D8 !important;
		margin-left: 0 !important;
		margin-top: 24px !important;
	}
	.mwc-2025 > div .buttons a:focus {
		outline: none;
	}
	.mwc-2025 .loc-details {
		display: flex;
		gap: 2rem;
		margin-top: 3rem;
		padding: 0;
	}
	.mwc-2025 .loc-details li {
		display: flex;
		align-items: center;
		gap: 12px;
		font-size: 2rem;
		color: #fff;
		font-weight: 600;
		background: #00222999;
		padding: 10px 24px;
		border-radius: 6px;
		width: fit-content;
	}
	.brand-logo {
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 2rem;
		padding-top: 2rem;
	}
	.brand-logo img {
		height: 70px;
		width: 200px;
	}
	.mwc-pop .modal-body {
		padding: 3rem;
	}
	.mwc-pop .modal-body h3 {
		margin: 0;
		font-weight: 600;
		color: #000;
		margin-bottom: 20px;
	}
	.mwc-pop .input-group {
		display: flex;
		margin-bottom: 16px;
	}
	.mwc-pop .modal-body input {
		width: 100%;
		border: 1px solid #DCDCDC;
		border-radius: 5px !important;
		padding: 18px 12px;
	}
	.mwc-pop .gen-btn input, .mwc-pop .gen-btn a {
		background: #1AB4D8;
		color: #fff;
		padding: 2rem 2.8rem;
		border-radius: 0 !important;
		border: 1px solid #1AB4D8;
		font-weight: 700;
		font-size: 1.7rem;
		line-height: 0;
	}
	.close {
		position: absolute;
		top: 5px;
		z-index: 9999;
		left: auto;
		right: 10px;
		opacity: .5;
		font-weight: 100;
		font-size: 2.3rem;
	}
	.mwc-thank .modal-body {
		text-align:  center;
	}
	.mwc-thank .modal-body h3 {
		margin-bottom: 10px;
		margin-top: 5px;
		color: #000;
		font-weight: 600;
	}
	.mwc-thank .modal-body p {
		color: #A3ACB5;
		font-size: 1.8rem;
	}
	.mwc-pop .modal-dialog  {
		padding-top: 5rem;
	}
	
	.gen-btn br, form p {
		display: none;
	}
	@media (min-width: 768px) {
		.mwc-pop .modal-dialog {
			width: 350px;
		}
	}
	@media (max-width: 991px) {
		main.home .banner .slider > div h2 {
			margin: 0 !important;
		}
	}
	@media (max-width: 768px) {
		.mwc-2025 .container {
			padding-left: 15px;
			padding-right: 15px;
			margin-top: 10rem;
		}
		.mwc-2025 .loc-details {
			flex-direction: column;
		}
		.mwc-2025 .iot-solutions {
			height: 400px !important;
		}
		body {
			padding-top: 35px;
		}
	}
	/* Bik Code End */

	@media screen and (max-width: 480px) {
		.slick-next{
		right:-9px;
		}
		.slick-prev{
			left:-16px;
		}
		.slick-slide div{
			width:auto !important;
		}
		header img, .leverage .flexible .leverage_left img, .blog .values div>img{
			height:auto;
		}
		
		/* Bik Res CSS */
		main.home .banner .slider > div h2 {
			font-size: 24px !important;
		}
		.mwc-2025 .iot-solutions {
			height: 450px !important;
		}
		.brand-logo {
			gap: 0;
			flex-direction: row;
			justify-content: space-around;
/* 			width: fit-content; */
			margin: auto;
		}
		.brand-logo img {
			height: 70px;
			width: 106px;
		}
		body {
			padding-top: 18px;
		}
		.mwc-2025 .container {
			 margin-top: 8rem;
			width: 100% !important;
		}
	}
</style>

<main class="home">
	<div class="banner">
		<!--         <div class="salute">
<img src="<?php //echo get_template_directory_uri(); ?>/images/blue-background.png" width="663px" height="344px" class="blue-bg"  alt="accelerating value">
<div class="acc-value">
<h2><img src="<?php //echo get_template_directory_uri(); ?>/images/diamond-arrow.png" width="87px" height="14px"  style="vertical-align: middle;"><span class="spacing">&nbsp;&nbsp;</span>Accelerating Value</h2>
<p>Discover how we leverage innovation and technology to deliver accelerated value across industries for last 15 years.</p>
</div>
</div> --><?php $na=$_GET['data'];$em = $_GET['data_email']; ?>
		<div class="slider mwc-2025">
			<div class="iot-solutions" style="background-image: url('https://www.kochartech.com/wp-content/uploads/2020/07/ktech_mwc_banner.webp"  width="1366px" height="508px">
				<div class="container">
					<h4>
						Meet us at
					</h4>
					<h2>Mobile World Congress 2025 <br><span style="color: #F8D189;">Hall 5, Stand 5K13</span> </h2>
					<ul class="loc-details">
						<li>
							<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M2.66663 15.9987C2.66663 10.9707 2.66663 8.45603 4.22929 6.8947C5.79196 5.33336 8.30529 5.33203 13.3333 5.33203H18.6666C23.6946 5.33203 26.2093 5.33203 27.7706 6.8947C29.332 8.45736 29.3333 10.9707 29.3333 15.9987V18.6654C29.3333 23.6934 29.3333 26.208 27.7706 27.7694C26.208 29.3307 23.6946 29.332 18.6666 29.332H13.3333C8.30529 29.332 5.79063 29.332 4.22929 27.7694C2.66796 26.2067 2.66663 23.6934 2.66663 18.6654V15.9987Z" stroke="#1AB4D8" stroke-width="2.5"/>
								<path d="M9.33325 5.33203V3.33203M22.6666 5.33203V3.33203M3.33325 11.9987H28.6666" stroke="#1AB4D8" stroke-width="2.5" stroke-linecap="round"/>
								<path d="M22.0775 22.6647C22.0775 22.5085 22.1395 22.3586 22.25 22.2481C22.3605 22.1376 22.5104 22.0755 22.6667 22.0755C22.8229 22.0755 22.9728 22.1376 23.0833 22.2481C23.1938 22.3586 23.2559 22.5085 23.2559 22.6647C23.2559 22.821 23.1938 22.9708 23.0833 23.0813C22.9728 23.1918 22.8229 23.2539 22.6667 23.2539C22.5104 23.2539 22.3605 23.1918 22.25 23.0813C22.1395 22.9708 22.0775 22.821 22.0775 22.6647ZM22.0775 17.3314C22.0775 17.1751 22.1395 17.0253 22.25 16.9148C22.3605 16.8043 22.5104 16.7422 22.6667 16.7422C22.8229 16.7422 22.9728 16.8043 23.0833 16.9148C23.1938 17.0253 23.2559 17.1751 23.2559 17.3314C23.2559 17.4876 23.1938 17.6375 23.0833 17.748C22.9728 17.8585 22.8229 17.9206 22.6667 17.9206C22.5104 17.9206 22.3605 17.8585 22.25 17.748C22.1395 17.6375 22.0775 17.4876 22.0775 17.3314ZM15.4108 22.6647C15.4108 22.5084 15.4729 22.3586 15.5834 22.2481C15.6939 22.1376 15.8437 22.0755 16 22.0755C16.1563 22.0755 16.3061 22.1376 16.4166 22.2481C16.5271 22.3586 16.5892 22.5084 16.5892 22.6647C16.5892 22.821 16.5271 22.9708 16.4166 23.0813C16.3061 23.1918 16.1563 23.2539 16 23.2539C15.8437 23.2539 15.6939 23.1918 15.5834 23.0813C15.4729 22.9708 15.4108 22.821 15.4108 22.6647ZM15.4108 17.3314C15.4108 17.1751 15.4729 17.0252 15.5834 16.9148C15.6939 16.8043 15.8437 16.7422 16 16.7422C16.1563 16.7422 16.3061 16.8043 16.4166 16.9148C16.5271 17.0252 16.5892 17.1751 16.5892 17.3314C16.5892 17.4876 16.5271 17.6375 16.4166 17.748C16.3061 17.8585 16.1563 17.9206 16 17.9206C15.8437 17.9206 15.6939 17.8585 15.5834 17.748C15.4729 17.6375 15.4108 17.4876 15.4108 17.3314ZM8.74413 22.6647C8.74413 22.5084 8.80621 22.3586 8.9167 22.2481C9.0272 22.1376 9.17707 22.0755 9.33333 22.0755C9.48959 22.0755 9.63946 22.1376 9.74996 22.2481C9.86046 22.3586 9.92254 22.5084 9.92254 22.6647C9.92254 22.821 9.86046 22.9708 9.74996 23.0813C9.63946 23.1918 9.4896 23.2539 9.33333 23.2539C9.17707 23.2539 9.0272 23.1918 8.9167 23.0813C8.80621 22.9708 8.74413 22.821 8.74413 22.6647ZM8.74413 17.3314C8.74413 17.1751 8.80621 17.0252 8.9167 16.9148C9.0272 16.8043 9.17707 16.7422 9.33333 16.7422C9.4896 16.7422 9.63947 16.8043 9.74996 16.9148C9.86046 17.0252 9.92254 17.1751 9.92254 17.3314C9.92254 17.4876 9.86046 17.6375 9.74996 17.748C9.63947 17.8585 9.4896 17.9206 9.33333 17.9206C9.17707 17.9206 9.0272 17.8585 8.9167 17.748C8.80621 17.6375 8.74413 17.4876 8.74413 17.3314Z" fill="#1AB4D8" stroke="#1AB4D8" stroke-width="2.5"/>
							</svg>
							<span>3-6 March, 2025</span></li>
						<li><svg width="32" height="32" viewBox="0 0 34 41" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M16.5377 3.76673C13.1263 3.76673 9.85466 5.1219 7.44244 7.53412C5.03022 9.94634 3.67505 13.218 3.67505 16.6294C3.67505 21.8884 6.94952 26.9618 10.5437 30.8923C12.3815 32.8945 14.3868 34.7363 16.5377 36.3975C16.8587 36.1513 17.2354 35.8512 17.6678 35.4971C19.3947 34.079 21.02 32.5415 22.5317 30.896C26.1259 26.9618 29.4004 21.8902 29.4004 16.6294C29.4004 13.218 28.0452 9.94634 25.633 7.53412C23.2208 5.1219 19.9491 3.76673 16.5377 3.76673ZM16.5377 40.9105L15.4959 40.1938L15.4903 40.1902L15.4793 40.181L15.4426 40.1553L15.3048 40.0579L14.8086 39.6959C12.2946 37.8065 9.95916 35.6906 7.83153 33.3748C4.07563 29.2624 0 23.3107 0 16.6276C6.53577e-08 12.2415 1.74236 8.03506 4.84379 4.93363C7.94522 1.83221 12.1517 0.0898437 16.5377 0.0898438C20.9238 0.0898438 25.1302 1.83221 28.2317 4.93363C31.3331 8.03506 33.0755 12.2415 33.0755 16.6276C33.0755 23.3107 28.9998 29.2642 25.2439 33.3711C23.1169 35.6869 20.782 37.8027 18.2687 39.6922C18.0593 39.8486 17.848 40.0023 17.6347 40.1534L17.5961 40.1791L17.5851 40.1883L17.5814 40.1902L16.5377 40.9105ZM16.5377 12.9544C15.563 12.9544 14.6283 13.3416 13.9391 14.0308C13.2499 14.72 12.8627 15.6547 12.8627 16.6294C12.8627 17.6041 13.2499 18.5389 13.9391 19.2281C14.6283 19.9173 15.563 20.3045 16.5377 20.3045C17.5124 20.3045 18.4472 19.9173 19.1364 19.2281C19.8256 18.5389 20.2128 17.6041 20.2128 16.6294C20.2128 15.6547 19.8256 14.72 19.1364 14.0308C18.4472 13.3416 17.5124 12.9544 16.5377 12.9544ZM9.18763 16.6294C9.18763 14.68 9.96201 12.8105 11.3404 11.4321C12.7188 10.0537 14.5884 9.27931 16.5377 9.27931C18.4871 9.27931 20.3566 10.0537 21.735 11.4321C23.1135 12.8105 23.8878 14.68 23.8878 16.6294C23.8878 18.5788 23.1135 20.4483 21.735 21.8267C20.3566 23.2051 18.4871 23.9795 16.5377 23.9795C14.5884 23.9795 12.7188 23.2051 11.3404 21.8267C9.96201 20.4483 9.18763 18.5788 9.18763 16.6294Z" fill="#1AB4D8"/>
							</svg>
							<span>Barcelona, Spain</span></li>
					</ul>
					<div class="buttons">
						<a href="#" class="learn-more" data-toggle="modal" data-target="#mwcModal">Claim your spot</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="brand-logo">
		<img src="https://www.kochartech.com/wp-content/uploads/2020/07/phygitalmax.svg" alt="phygitalmax">
		<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Devicemax-logo.svg" alt="phygitalmax">
		<img src="https://www.kochartech.com/wp-content/uploads/2020/07/knowmax-logo.svg" alt="phygitalmax">
		
	</div>


	<div class="modal fade mwc-pop" id="mwcModal" tabindex="-1" role="dialog" aria-labelledby="mwcModal" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      <div class="modal-body">
        <h3>Register Now</h3>
		  <?php //echo do_shortcode('[contact-form-7 id="3787" title="MWC 2025"]'); ?>
<!-- 		  <form>
			  <div class="input-group">
				  <input type="text" class="form-control" placeholder="Full Name*">
			  </div>
			  <div class="input-group">
				  <input type="text" class="form-control" placeholder="Business Email*">
			  </div>
			  <div class="gen-btn">
				  <input type="submit" class="form-control" value="Submit">
			  </div>
		  </form> -->
      </div>
    </div>
  </div>
</div>
	
	<div class="modal fade mwc-pop mwc-thank" id="mwcThankyou" tabindex="-1" role="dialog" aria-labelledby="mwcThankyou" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      <div class="modal-body">
		  
<svg width="80" height="80" viewBox="0 0 130 131" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M65.0003 130.063C29.3999 130.063 0.437012 101.1 0.437012 65.4997C0.437012 29.9 29.3999 0.937134 65.0003 0.937134C100.6 0.937134 129.563 29.8998 129.563 65.4997C129.563 101.1 100.6 130.063 65.0003 130.063ZM65.0003 3.59889C30.8674 3.59889 3.09877 31.3676 3.09877 65.4997C3.09877 99.6323 30.8674 127.401 65.0003 127.401C99.1324 127.401 126.901 99.6323 126.901 65.4997C126.901 31.3678 99.1324 3.59889 65.0003 3.59889Z" fill="#1AB4D8"/>
<path d="M91.5938 35.9614L53.4906 74.0646L38.4053 58.9792L27.9182 69.4663L53.4906 95.0385L102.081 46.4482L91.5938 35.9614Z" fill="#1AB4D8"/>
</svg>

        <h3>Thank you!</h3>
		  <p>
			  Your Spot has been confirmed
		  </p>
      </div>
    </div>
  </div>
</div>




     


        <div class="leverage" id="digital" style="margin-top: 20px;">
            <div class="flexible">
                <div class="leverage_left">
                    <img src="https://www.kochartech.com/wp-content/uploads/2020/07/DT-image.webp" width="625px" height="606"  class="img-responsive">

                </div>
                <div class="leverage_right">
                    <h1>Be an Industry Benchmark</h1>
                    <p>Begin your <b>Digital Transformation Journey</b> with KocharTech. Focus on your core, while we help you ideate, prototype and execute plans to accelerate value for your business. </p>

                    <div class="flexible">
                        <div class="leverage_single">
<!--                            <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/BPM.png" alt="BPM" > -->
							<div class="inner_leverage">
							<svg class="icon icon-Business-Process-Management" width="50px" height="50px"><use xlink:href="#icon-Business-Process-Management"></use></svg>
							</div>
                            <h3>Business Process<br>Management</h3>
                        </div>
                        <div class="leverage_single">
<!--                             <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/IoT.png" alt="IoT"> -->
							<div class="inner_leverage">
                      
							      <svg class="icon icon-internet-of-things-1" width="50px" height="50px"><use xlink:href="#icon-internet-of-things-1"></use></svg>
            </div>
                            <h3>Internet of<br>Things</h3>
                        </div>
                        <div class="leverage_single">
<!--                             <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Software-solution.png" alt="KM" > -->
							<div class="inner_leverage">
                         
								  <svg class="icon icon-Software-Solutions" width="50px" height="50px"><use xlink:href="#icon-Software-Solutions"></use></svg>
							</div>
                            <h3>Software<br>Solutions</h3>
                        </div>

                    </div>
                    <div class="leverage_cta"><a data-toggle="modal" data-target="#myModalget">Get Started</a></div>
                </div>
            </div>
        </div>



        <div class="future">
            <h2>Future Envisioned: Human Intelligence & Technology</h2>
            <p>While customers are moving from legacy voice support to newer digital channels of engagement, industries are transforming at hyper speed. With Technology designed to learn from Human Intelligence, KocharTech has been building digital solutions for over a decade, to empower businesses to stay a step ahead of competition. 
            </p>
             <img src="https://www.kochartech.com/wp-content/uploads/2020/07/PT.webp" width="1024px" height="380" class="img-responsive for-desk">
			         <img src="https://www.kochartech.com/wp-content/uploads/2020/07/PT.webp" width="1024px" height="380" class="img-responsive for-mob">
<!--              <img src="<?php echo get_template_directory_uri(); ?>/images/home_new/People+Tech for Mobile.png" class="img-responsive for-mob"> -->
         <!--    <a href="#">Know More</a> -->
        </div>



<div class="feature_list" id="bpm">

            <h2>Business Process Management</h2>
            <h5>Maximizing Customer Experience</h5>
            <p>Leveraging Artificial Intelligence and Machine Learning with People Power to transform customer experiences and back-end operations for enterprises. </p>
            <div class="flexible">
                <div class="feature_list_single" style="cursor:auto">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Omni-Channel-CX.png" width="60px" height="60px"> -->
					<div class="inner_feature_list_single">
					<svg class="icon icon-channels-Omni" width="60px" height="60px"><use xlink:href="#icon-channels-Omni"  ></use></svg>
					</div>
					
                    <h3>Omni Channel CX</h3>
                    <p>Enhance brand reputation, and provide support at touchpoints of your end-customer’s preference. </p>
                    
                </div>

                <div class="feature_list_single" style="cursor:auto">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Revenue-Enhancement.png" width="60px" height="60px"> -->
					
					<svg class="icon icon-Revenue-Enhancement" width="60px" height="60px"><use xlink:href="#icon-Revenue-Enhancement"></use></svg>
                    <h3>Revenue Enhancement</h3>
                    <p>Create and enhance revenue streams through a host of services dedicated to growing your business.</p>
                   
                </div>

                <div class="feature_list_single" style="cursor:auto">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Content-&-Cataloging.png" width="60px" height="60px"> -->
					
					 <svg class="icon icon-Content--Cataloging" width="60px" height="60px"><use xlink:href="#icon-Content--Cataloging"></use></svg>
                    <h3>Content & Cataloging </h3>
                    <p>The most tedious tasks handled seamlessly by leveraging Machine Learning and AI.</p>
                </div>

                <div class="feature_list_single" style="cursor:auto">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/E-Surveillance.png" width="60px" height="60px"> -->
					  <svg class="icon icon-E-Surveillance" width="60px" height="60px"><use xlink:href="#icon-E-Surveillance"></use></svg>
                    <h3>E-Surveillance</h3>
                    <p>Monitor and improve efficiency of workspaces, while ensuring safety and security. </p>
                </div>
        </div>

</div>

<div class="feature_list_full">
        <a href="https://maxicus.com" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/maxicus_logo.webp" width="136px" height="42px"></a>
        <hr>
        <a href="https://maxicus.com" target="_blank"><span>maxicus.com</span></a>
        <a href="https://maxicus.com" target="_blank" class="cta_mob">Explore</a>
</div>


<div class="feature_back" id="sass">
<div class="feature_list">

            <h2>S<span style="text-transform: lowercase;">aa</span>S Solutions</h2>
            <h5>Simplifying a connected ecosystem with technology</h5>
            <p>Bridging the distance between customers and enterprises with digitally advanced solutions for every business need. </p>
            <div class="flexible">
                <div class="feature_list_single" data-href="https://knowmax.ai" data-target="_blank">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/KM.png" width="60px" height="60px"> -->
					
					  <svg class="icon icon-knowledge-1" width="60px" height="60px"><use xlink:href="#icon-knowledge-1"></use></svg>
                    <h3>Knowledge Management<br>Platform</h3>
                    <p>Boost digital adoption amongst employees and customers with a Digital Engagement Platform.</p>
                    
                </div>

                <div class="feature_list_single" data-href="https://leapmax.ai" data-target="_blank">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/wfh.png"  width="60px" height="60px"> -->
					<svg class="icon icon-working-at-home-1"  width="60px" height="60px"><use xlink:href="#icon-working-at-home-1"></use></svg>
                    <h3>Work From Home<br>Platform</h3>
                    <p>Work from home platform for contact centers. Simplifying agent experience and driving compliance. </p>
                </div>

                 <div class="feature_list_single" data-href="https://devicemax.com" data-target="_blank">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Device-Management.png"  width="60px" height="60px"> -->
					 
					   <svg class="icon icon-Device-managment"   width="60px" height="60px"><use xlink:href="#icon-Device-managment"></use></svg>
                    <h3>Device Management<br>Platform</h3>
                    <p>A platform with remote diagnostics to manage connected customer concerns for MNOs, OEMs and more.  </p>
                    
                </div>

                <div class="feature_list_single" data-href="https://igzy.com" data-target="_blank">
<!--                     <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/IoT.png"  width="60px" height="60px"> -->
					 <svg class="icon icon-IOT"  width="60px" height="60px"><use xlink:href="#icon-IOT"></use></svg>
                    <h3>IoT & M2M<br>Platform</h3>
                    <p>Safety, security and proactivity ensured with a ready-to-use smart platform for all your hardware. </p>
                </div>

               

              
        </div>

</div>

<div class="feature_list_full feature_back_full">
        <a href="https://kocharsoft.com" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/Kocharsoft.webp" width="122px" height="20px"></a>
        <hr>
        <a href="https://kocharsoft.com" target="_blank"><span>kocharsoft.com</span></a>
        <a href="https://kocharsoft.com" target="_blank" class="cta_mob">Explore</a>
</div>
</div>


    <div class="feature_list" id="iot">

                <h2>IoT Solutions</h2>
                <h5>Solutions for the digitally connected customer</h5>
                <p>VSaaS platform and Internet of Things Hardware deployed for your home and business, for you to stay connected even when you’re away.</p>
                <div class="flexible">
                    <div class="feature_list_single" data-href="https://igzy.com" data-target="_blank">
<!--                         <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Cloud-based-Sensors.png"  width="60px" height="60px"> -->
						 <svg class="icon icon-Cloud-based-Sensors" width="60px" height="60px"><use xlink:href="#icon-Cloud-based-Sensors"></use></svg>			
                        <h3>Cloud-based Sensors<br>& Cameras</h3>
                        <p>Monitor your workplace or home with smart IP cameras and sensors over a secure network.  </p>
                        
                    </div>

                    <div class="feature_list_single" data-href="https://igzy.com" data-target="_blank">
<!--                         <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/On-Demand-Video.png"  width="60px" height="60px"> -->
						<svg class="icon icon-On-Demand-Video-Retrieval" width="60px" height="60px"><use xlink:href="#icon-On-Demand-Video-Retrieval"></use></svg>
                        <h3>On Demand Video<br>Retrieval </h3>
                        <p>With recorded footage stored on cloud, review and recover feed to settle claims or disputes. </p>
                       
                    </div>

                    <div class="feature_list_single" data-href="https://igzy.com" data-target="_blank">
<!--                         <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Event-based-Monitoring.png"  width="60px" height="60px"> -->
						<svg class="icon icon-Event-Monitoring-Services" width="60px" height="60px"><use xlink:href="#icon-Event-Monitoring-Services"></use></svg>
                        <h3>Event based Monitoring<br>Services</h3>
                        <p>Whether there are multiple properties or just your home, ensure an eagle-eye view of it all. </p>
                    </div>

                    <div class="feature_list_single" data-href="https://igzy.com" data-target="_blank">
<!--                         <img src="<//?php echo get_template_directory_uri(); ?>/images/home_new/Actionable-Analytics.png"  width="60px" height="60px"> -->
						<svg class="icon icon-Actionable-Analytics" width="60px" height="60px"><use xlink:href="#icon-Actionable-Analytics"></use></svg>
                        <h3>Actionable<br>Analytics</h3>
                        <p>Stay a step ahead and gain an edge over competition by turning mute data into actionable insights.  </p>
                    </div>
            </div>

    </div>


    <div class="feature_list_full">
        <a href="https://igzy.com" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/Igzy.webp" width="63px" height="40px"></a>
       <hr>
        <a href="https://igzy.com" target="_blank"><span>igzy.com</span></a>
       <a href="https://igzy.com" target="_blank" class="cta_mob">Explore</a>
</div>

  
     <div class="feature_back" id="upskilling" >
        <div class="feature_list">
        
                    <h2>Upskilling Solutions</h2>
                    <h5>Expert-led courses for the Dream Career</h5>
                <p>Upskilling people for a great career through industry-relevant courses along with placement assistance</p>
                    <div class="flexible">
                        <div class="feature_list_single" data-href="https://kochiva.com" data-target="_blank">
<!--                             <img src="https://www.kochartech.com/wp-content/uploads/2020/07/professional.png"  width="60px" height="60px"> -->
							 <svg class="icon icon-Foreign-Language" width="60px" height="60px"><use xlink:href="#icon-Foreign-Language"></use></svg>
                            <h3>Foreign Language<br>Courses</h3>
                            <p>Become multilingual and enhance your profile for global job market.</p>
                            
                        </div>
    
                        <div class="feature_list_single" data-href="https://kochiva.com" data-target="_blank">
<!--                             <img src="https://www.kochartech.com/wp-content/uploads/2020/07/recruitment3.png"  width="60px" height="60px"> -->
							<svg class="icon icon-online-seminar" width="60px" height="60px"><use xlink:href="#icon-online-seminar"></use></svg>
                            <h3>IT <br/>Courses</h3>
                            <p>Practice Oriented courses led by industry mentors to help you upgrade your IT Skills.</p>
                           
                        </div>
    
                        <div class="feature_list_single" data-href="https://kochiva.com" data-target="_blank">
<!--                             <img src="https://www.kochartech.com/wp-content/uploads/2020/07/file.png"  width="60px" height="60px"> -->
							
							  <svg class="icon icon-Skill-Development" width="60px" height="60px" ><use xlink:href="#icon-Skill-Development"></use></svg>
                            <h3>Skill <br/>Development</h3>
                            <p>Enhance your communication skills and develop your personality to outshine wherever you go. </p>
                        </div>
    
                        <div class="feature_list_single" data-href="https://kochiva.com" data-target="_blank">
<!--                             <img src="https://www.kochartech.com/wp-content/uploads/2020/07/male.png"  width="60px" height="60px"> -->
							  <svg class="icon icon-Corporate-Trainings" width="60px" height="60px"><use xlink:href="#icon-Corporate-Trainings"></use></svg>
                            <h3>Corporate <br/>Trainings</h3>
                            <p>Upskill your organization in the skills required to make them more productive, efficient and result-driven. </p>
                        </div>
                </div>
        </div>
        
        <div class="feature_list_full feature_back_full">
                <a href="https://kochiva.com" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/lkoogo.webp" width="126px" height="47px"></a>
                <hr>
                <a href="https://kochiva.com" target="_blank"><span>kochiva.com</span></a>
                <a href="https://kochiva.com" target="_blank" class="cta_mob">Explore</a>
        </div>
        </div> 

  




<div class="clients">
 <!--   <h2>Trusted by some of the world’s leading brands</h2> -->
    <!-- <div class="owl-carousel owl-theme">
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Samsung.png" alt="Samsung"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png" alt="Vodafone"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png" alt="Ooredoo"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Swiggy.png" alt="Swiggy"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Icici.png" alt="ICICI"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel.png" alt="Airtel"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Monte carlo.png" alt="Monte Carlo"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Myntra.png" alt="Myntra"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Cars24.png" alt="Cars24"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Celcom.png" alt="Celcom"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Cred-logo.png" alt="Cred-logo"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Etisalat.png" alt="Etisalat"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/Khan-Bank.png" alt="Khan-Bank"></div>
        <div><img src="<?php echo get_template_directory_uri(); ?>/images/clients/MTN.png" alt="MTN"></div>

    </div>
</div> -->
	
<!-- 	<div class="slick-slider">
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Samsung.webp"></div>
  <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Voda.webp"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Ooredoo.webp" alt="Ooredoo"></div>
  <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Swiggy.webp"></div>
  <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Icici.webp"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/AIrtel.webp" alt="Airtel"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Monte-carlo.webp"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Myntra.webp"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Cars24.webp" alt="Cars24"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Celcom.webp" alt="Celcom"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Cred-logo.webp" alt="Cred-logo"></div>
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Etisalat.webp" alt="Etisalat"></div>
<div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Khan-Bank.webp" alt="Khan-Bank"></div>	
 <div><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/MTN.webp"></div>		
</div> -->
	
</div>




<div class="expertise">
            <div class="contents">
                <h2>Expertise Everyday</h2>
                <p>Know how we deliver industry specific accelerated values powered by expertise, everyday.</p>

                <?php

                $pid = 1686;

                $args = array(
                    'post_type'      => 'page',
                    'posts_per_page' => 3,
                    'post_parent'    => $pid,
                    'order'          => 'post__in',
                    'post__in' => array(2420,1678,1659),
                    'orderby'   => 'rand'
                    /*'orderby'        => 'menu_order'*/
                    );


                    ?>
                    <div class="values">


                        <?php   
                        $cs=1;

                        $parent = new WP_Query( $args );
                        $count=1;
                        if ( $parent->have_posts() ) : ?>
                        <?php while ( $parent->have_posts() ) : $parent->the_post(); ?>

                            <?php $cpid =  get_the_id();



                            ?>

                            <div class="<?php if($cs==1) { echo 'boost'; } else { echo 'player'; } ?>">
                                <div class="case_study_listing_single cs_link"  data-toggle="modal" data-target="#myModalcs">
                                  <div class="case_study_listing_single_image">
									  

        <!--   <img src="<?php //the_field('case_study_banner_image') ?>" class="img-responsive">
    -->    <?php the_post_thumbnail(); ?>

</div>
<?php

if(get_field("add_brochure" )) {

  $br= get_field('select_brochure');
}
?>

<h4><?php the_title(); ?></h4>
<!--  <a>
	<img src="<//?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More 
									</a> -->
<a href="#">
	<img src="https://www.kochartech.com/wp-content/uploads/2020/07/learn-more.webp" width="36px" height="14px" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More
									</a>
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
</div>



<?php $cs++;
endwhile; ?>

<?php endif; wp_reset_postdata(); ?>

<div id="myModalcs" class="modal fade" role="dialog" >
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
</div>
</div>







<div class="accelerate_cta">
 <div id="particle">
<div class="accelerate_cta_inner flexible">
    <div class="accelerate_cta_left">
        <h2>Accelerate your business’ growth with us</h2>
    </div>
    <div class="accelerate_cta_right">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact/">Get in Touch</a>
    </div>
</div>
</div>
</div>


<div class="company_awards">
    <h2>Awards & Accolades</h2>
    <p>Year after year we are recognized by the industry for all that we do and more. </p>
    <div class="company_awards_full">
        <div class="flexible">
            <div class="company_awards_single">
                <h4><span data-init="1" data-max="15" data-anim="150"></span>+</h4>
                <p>Years in the<br>Business</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="270" data-max="420" data-anim="1"></span>0+</h4>
                <p>Solution<br>Providers</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="1" data-max="4" data-anim="1500"></span>bn+</h4>
                <p>Transactions<br>Handled</p>
            </div>

            <div class="company_awards_single">
                <h4><span data-init="1" data-max="25" data-anim="100"></span>+</h4>
                <p>Solutions deployed in<br>25+ countries</p>
            </div>
        </div>

     <div class="flexible">
        <div class="company_awards_single_new">
            <div class="company_awards_single_new_inner">Non-voice<br>Outsourcing<br>Company of the<br>Year</div>
            <h5>- ET Now News</h5>
        </div>
        <div class="company_awards_single_new">
            <div class="company_awards_single_new_inner">Best Knowledge<br>Management<br>Software Award</div>
            <h5>- Times Ascent</h5>
        </div>
        <div class="company_awards_single_new">
            <div class="company_awards_single_new_inner">Outsourcing<br>Organization of<br>the Year</div>
            <h5>- Times Network</h5>
        </div>
        <div class="company_awards_single_new">
            <div class="company_awards_single_new_inner">20 Most<br>Promising Enterprise<br>Mobility Companies</div>
            <h5>- CIO Review</h5>
        </div>
    </div>
</div>
</div>
<a href="/industry-recognition" class="view-all" style="margin-bottom:0px;">KNOW MORE&nbsp;&nbsp;&nbsp;<span style="    transform: translateY(-2px); display: inline-block;">&gt;</span></a>


<div class="blog">
    <h2>Blog</h2>
    <div class="values">
        <?php 
        $my_query = new WP_Query(array (
            'post__not_in' => array(2304,2310,2314,2317,867), 
            'post_type' => 'post',
            'posts_per_page' => '3'
            ));
            ?>
            <?php while ($my_query->have_posts()) : $my_query->the_post(); 
            $image1=  wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            ?>

            <div>

                <img src="<?php echo $image1[0] ?>" width="317px" height="166px">
                <h4><?php the_title(); ?></h4>
<!--                 <a href="<//?php the_permalink(); ?>"><img src="<//?php echo get_template_directory_uri(); ?>/images/learn-more.png" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a> -->
				
				 <a href="<?php the_permalink(); ?>"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/learn-more.webp"  width="36px" height="14px" alt="Learn more">&nbsp;&nbsp;&nbsp;&nbsp;Learn More</a>
            </div>

        <?php endwhile; ?>
        <?php wp_reset_query(); ?>

    </div>
</div>

<a href="<?php echo esc_url( home_url( '/' ) ); ?>blog" class="view-all">VIEW ALL&nbsp;&nbsp;&nbsp;<span style="    transform: translateY(-2px); display: inline-block;">&gt;</span></i></a>

<div class="opportunities" width="1383px" height="388px" style="background-image:url('https://www.kochartech.com/wp-content/uploads/2020/07/Bring.jpg');">
    <img src="<?php echo get_template_directory_uri(); ?>/images/bring-personality-text-bg.png" width="754px" height="367px"  alt="Career Opportunities">
    <div class="careers">
        <h2>Bring Your Personality to Work</h2>
        <p>We empower individuals to transform into Solution Providers across BPM, IoT &amp; Digital Transformation.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>careers">Current Career Opportunities</a>
<!-- 		<a href="https://www.kochartech.com/wp-content/themes/kochartech/images/Ambarsar.pdf" target="_blank" class="c_ta">Why KocharTech</a> -->
        <a href="https://www.kochartech.com/why-kochartech/" class="c_ta">Why KocharTech</a>
    </div>
</div>





</main>

<?php get_footer(); ?>
<script>
document.addEventListener( 'wpcf7mailsent', function( event ) {
    location = '/thankyou/';
}, false );
</script>
<script type="text/javascript">
     particlesJS("particle", options);
</script>
<script type="text/javascript">
  jQuery('.cs_link').click(function() {
	 
    var cs = jQuery(this).children().siblings("h4").text();
	  console.log(cs)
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
<script type="text/javascript">
    jQuery(document).ready(function() {
  jQuery("[data-href]").click(function() {
/*    window.location.href = jQuery(this).attr("data-href");*/
    window.open( jQuery(this).attr("data-href"),jQuery(this).attr('data-target'));

    return false;
  });
});

    jQuery(document).ready(function(){jQuery("#nav li.first_page a").click(function(){jQuery("#nav li a").removeClass("active");jQuery(this).addClass("active");var a=jQuery(this).attr("href");jQuery("html, body").animate({scrollTop:jQuery(a).offset().top-60},1000)});});


 jQuery("ul#nav li.first_page a").click(function(){
    jQuery("ul#nav").removeClass("hidemenu");
});
</script>

<!--<script>
  $(".slick-slider").slick({
   slidesToShow: 6,
   infinite:false,
   slidesToScroll: 1,
   autoplay: true,
   autoplaySpeed: 2000,
	  nav:true,
	       responsive: [
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 3,
        }
      },
      {
        breakpoint: 767,
        settings: {
          slidesToShow: 2,
        }
      }
    ]
	 
	  
   
  });

</script>-->
<script type="text/javascript">
var na="<?php echo $na ;?>",em="<?php echo $em ;?>";document.getElementById("lead-email").setAttribute("value",em),document.getElementById("lead-name").setAttribute("value",na);</script>
<svg aria-hidden="true" style="position: absolute; width: 0; height: 0; overflow: hidden;" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
<defs>
<symbol id="icon-Actionable-Analytics" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.318 2.136c-6.173 0-11.177 5.004-11.177 11.177s5.004 11.177 11.177 11.177c6.173 0 11.177-5.004 11.177-11.177-0.007-6.17-5.007-11.17-11.177-11.177zM13.318 3.2c3.288 0.003 6.368 1.605 8.258 4.295l-1.331 1.331c-0.324-0.196-0.695-0.301-1.073-0.303-1.176 0-2.129 0.953-2.129 2.129 0.002 0.379 0.106 0.75 0.302 1.075l-3.485 3.485c-0.66-0.402-1.489-0.402-2.149 0l-2.421-2.421c0.196-0.324 0.3-0.696 0.302-1.075 0.001-1.173-0.949-2.126-2.122-2.127-0.97-0.001-1.818 0.655-2.060 1.595h-1.975c1.008-4.653 5.121-7.976 9.882-7.983zM20.237 10.652c0 0.588-0.477 1.064-1.064 1.064s-1.064-0.477-1.064-1.064c0-0.588 0.477-1.064 1.064-1.064s1.064 0.477 1.064 1.064zM13.85 17.038c0 0.588-0.477 1.064-1.064 1.064s-1.064-0.477-1.064-1.064c0-0.588 0.477-1.064 1.064-1.064s1.064 0.477 1.064 1.064zM8.528 11.716c0 0.588-0.477 1.064-1.064 1.064s-1.064-0.477-1.064-1.064c0-0.588 0.477-1.064 1.064-1.064s1.064 0.477 1.064 1.064zM18.231 22.155c-1.503 0.835-3.194 1.272-4.913 1.27-5.581 0.004-10.108-4.517-10.112-10.098-0-0.36 0.019-0.72 0.057-1.078h2.148c0.242 0.937 1.086 1.593 2.053 1.597 0.379-0.002 0.75-0.106 1.075-0.302l2.421 2.421c-0.196 0.324-0.3 0.696-0.302 1.075 0 1.176 0.953 2.129 2.129 2.129s2.129-0.953 2.129-2.129c-0.002-0.379-0.106-0.75-0.302-1.075l3.485-3.485c0.324 0.196 0.696 0.3 1.075 0.302 1.176 0 2.129-0.953 2.129-2.129-0.002-0.379-0.106-0.75-0.302-1.075l1.16-1.16c2.709 4.878 0.95 11.029-3.928 13.737z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.623 5.329c0.968-0.004 1.811-0.66 2.053-1.597h3.269v-1.064h-3.269c-0.242-0.937-1.086-1.593-2.053-1.597-1.176 0-2.129 0.953-2.129 2.129 0.002 0.379 0.106 0.75 0.302 1.075l-0.935 0.935c-4.474-5.829-12.827-6.928-18.656-2.453s-6.928 12.827-2.453 18.656c4.223 5.502 11.965 6.837 17.787 3.067l6.643 6.643c1.090 1.090 2.856 1.090 3.946 0s1.090-2.856 0-3.946l-6.643-6.643c2.851-4.392 2.851-10.050 0-14.442l1.064-1.064c0.324 0.196 0.695 0.3 1.074 0.302zM26.623 2.136c0.588 0 1.064 0.477 1.064 1.064s-0.477 1.064-1.064 1.064c-0.588 0-1.064-0.477-1.064-1.064s0.477-1.064 1.064-1.064zM30.376 27.93c0.682 0.666 0.694 1.759 0.028 2.441s-1.759 0.694-2.441 0.028c-0.009-0.009-0.019-0.018-0.028-0.028l-4.284-4.284 2.441-2.441 4.284 4.284zM25.339 22.893l-2.441 2.441-1.473-1.473c0.075-0.057 0.145-0.121 0.219-0.18s0.16-0.13 0.239-0.196c0.117-0.098 0.232-0.197 0.344-0.299 0.058-0.053 0.113-0.106 0.17-0.16 0.218-0.204 0.43-0.416 0.634-0.634 0.053-0.057 0.106-0.112 0.16-0.17 0.102-0.113 0.201-0.228 0.299-0.344 0.067-0.079 0.132-0.158 0.196-0.239 0.059-0.073 0.122-0.144 0.179-0.219l1.473 1.473zM23.275 20.421c-0.168 0.234-0.341 0.464-0.523 0.684-0.053 0.064-0.11 0.127-0.165 0.19-0.163 0.189-0.331 0.373-0.505 0.551-0.076 0.078-0.152 0.155-0.23 0.23-0.177 0.174-0.361 0.342-0.551 0.505-0.063 0.053-0.126 0.111-0.19 0.165-0.221 0.183-0.45 0.356-0.684 0.523-5.51 3.936-13.167 2.661-17.103-2.849s-2.661-13.167 2.849-17.103c5.51-3.936 13.167-2.661 17.103 2.849 3.046 4.263 3.046 9.991 0 14.254z"></path>
</symbol>
<symbol id="icon-Business-Process-Management" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M31.968 26.696v-3.894l-1.492-0.381c-0.010-0.025-0.021-0.050-0.031-0.075l0.785-1.323-2.754-2.754-1.323 0.785c-0.025-0.011-0.051-0.021-0.075-0.031l-0.381-1.491h-3.894l-0.381 1.492c-0.025 0.010-0.050 0.021-0.075 0.031l-1.323-0.785-2.754 2.754 0.785 1.323c-0.011 0.025-0.021 0.051-0.031 0.075l-1.491 0.381v3.894l1.492 0.381c0.010 0.025 0.021 0.050 0.031 0.075l-0.785 1.323 2.754 2.754 1.323-0.785c0.025 0.011 0.051 0.021 0.075 0.031l0.381 1.491h3.894l0.381-1.492c0.025-0.010 0.050-0.021 0.075-0.031l1.323 0.785 2.754-2.754-0.785-1.323c0.011-0.025 0.021-0.051 0.031-0.075l1.491-0.381zM29.935 28.314l-1.621 1.621-1.102-0.654-0.248 0.119c-0.16 0.076-0.323 0.144-0.491 0.204l-0.26 0.092-0.316 1.241h-2.293l-0.316-1.241-0.26-0.092c-0.168-0.059-0.332-0.127-0.491-0.204l-0.248-0.119-1.102 0.654-1.621-1.621 0.654-1.102-0.119-0.248c-0.076-0.16-0.144-0.323-0.204-0.491l-0.092-0.26-1.242-0.316v-2.293l1.241-0.316 0.092-0.26c0.059-0.168 0.127-0.332 0.204-0.491l0.119-0.248-0.654-1.102 1.621-1.621 1.102 0.654 0.248-0.119c0.16-0.076 0.323-0.144 0.491-0.204l0.26-0.092 0.316-1.242h2.293l0.316 1.241 0.26 0.092c0.168 0.059 0.332 0.127 0.491 0.204l0.248 0.119 1.102-0.654 1.621 1.621-0.654 1.102 0.119 0.248c0.076 0.16 0.144 0.323 0.204 0.491l0.092 0.26 1.242 0.316v2.293l-1.241 0.316-0.092 0.26c-0.059 0.168-0.127 0.332-0.204 0.491l-0.119 0.248 0.654 1.102z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.749 20.624c-2.274 0-4.125 1.85-4.125 4.125s1.85 4.125 4.125 4.125c2.274 0 4.125-1.85 4.125-4.125s-1.85-4.125-4.125-4.125zM24.749 27.843c-1.706 0-3.094-1.387-3.094-3.094s1.387-3.094 3.094-3.094c1.706 0 3.094 1.387 3.094 3.094s-1.387 3.094-3.094 3.094z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.749 22.687c-1.137 0-2.062 0.925-2.062 2.062s0.925 2.062 2.062 2.062c1.137 0 2.062-0.925 2.062-2.062s-0.925-2.062-2.062-2.062zM24.749 25.78c-0.569 0-1.031-0.462-1.031-1.031s0.462-1.031 1.031-1.031c0.569 0 1.031 0.462 1.031 1.031s-0.462 1.031-1.031 1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.058 8.73c0.173 0.506 0.473 0.953 0.864 1.303v0.437l-2.452 0.919c-1.001 0.375-1.673 1.345-1.673 2.414v2.696h12.375v-2.696c0-1.069-0.672-2.039-1.673-2.414l-2.452-0.919v-0.437c0.39-0.35 0.691-0.797 0.864-1.303 0.972-0.167 1.715-1.010 1.715-2.027v-2.062c0-2.558-2.082-4.64-4.64-4.64s-4.64 2.082-4.64 4.64v2.062c0 1.018 0.743 1.861 1.714 2.027zM17.015 10.685l-1.031 1.719-1.031-1.719v-0.038c0.323 0.115 0.669 0.181 1.031 0.181s0.708-0.066 1.031-0.181v0.038zM14.216 11.461l1.040 1.732-1.033 0.516-0.667-2.001 0.66-0.248zM21.14 13.804v1.664h-10.312v-1.664c0-0.642 0.403-1.223 1.004-1.448l0.758-0.284 1.031 3.093 2.364-1.182 2.364 1.182 1.031-3.093 0.759 0.285c0.6 0.225 1.003 0.806 1.003 1.448zM18.412 11.709l-0.667 2.001-1.033-0.516 1.040-1.732 0.66 0.248zM15.984 9.797c-1.137 0-2.062-0.925-2.062-2.062v-2.097c0.755-0.080 1.467-0.355 2.062-0.823 0.595 0.469 1.308 0.743 2.062 0.823v2.097c0 1.137-0.925 2.062-2.062 2.062zM19.078 7.591v-1.775c0.307 0.179 0.516 0.508 0.516 0.888s-0.209 0.708-0.516 0.887zM15.984 1.031c1.99 0 3.609 1.619 3.609 3.609v0.287c-0.305-0.177-0.654-0.287-1.031-0.287h-0.089c-0.803 0-1.558-0.312-2.125-0.88l-0.365-0.365-0.365 0.365c-0.568 0.568-1.322 0.88-2.125 0.88h-0.089c-0.377 0-0.727 0.109-1.031 0.287v-0.287c0-1.99 1.62-3.609 3.609-3.609zM12.89 5.815v1.775c-0.307-0.179-0.516-0.508-0.516-0.888s0.209-0.708 0.516-0.887z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M0 31.968h10.312v-13.406h-10.312v13.406zM1.031 19.593h8.25v11.343h-8.25v-11.343z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.062 20.624h6.187v1.031h-6.187v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.062 22.687h1.031v1.031h-1.031v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M4.125 22.687h4.125v1.031h-4.125v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.062 24.749h6.187v1.031h-6.187v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.062 26.812h6.187v1.031h-6.187v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M7.218 28.874h1.031v1.031h-1.031v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.062 28.874h4.125v1.031h-4.125v-1.031z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.77 23.051l-0.729-0.729-2.427 2.427 2.427 2.427 0.729-0.729-1.182-1.182h3.911v-1.031h-3.911l1.182-1.182z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M5.672 8.25c0-0.284 0.231-0.516 0.516-0.516h2.365l-1.182 1.182 0.729 0.729 2.427-2.427-2.427-2.427-0.729 0.729 1.182 1.182h-2.365c-0.853 0-1.547 0.694-1.547 1.547v9.281h1.031v-9.281z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.749 8.25v6.489l-1.182-1.182-0.729 0.729 2.427 2.427 2.427-2.427-0.729-0.729-1.182 1.182v-6.489c0-0.853-0.694-1.547-1.547-1.547h-2.578v1.031h2.578c0.285 0 0.516 0.232 0.516 0.516z"></path>
</symbol>
<symbol id="icon-channels-Omni" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M11.913 22.089l0.905-0.402c0.447 0.25 0.919 0.446 1.411 0.585l0.355 0.923c0.074 0.193 0.26 0.32 0.467 0.32h1.899c0.207 0 0.392-0.127 0.467-0.32l0.355-0.923c0.492-0.139 0.965-0.335 1.411-0.585l0.904 0.402c0.189 0.084 0.41 0.043 0.556-0.103l1.343-1.343c0.146-0.146 0.187-0.367 0.103-0.556l-0.402-0.905c0.25-0.446 0.446-0.919 0.585-1.411l0.923-0.355c0.193-0.074 0.32-0.26 0.32-0.467v-1.899c0-0.207-0.127-0.392-0.32-0.467l-0.923-0.355c-0.139-0.492-0.335-0.965-0.585-1.411l0.402-0.904c0.084-0.189 0.043-0.41-0.103-0.556l-1.343-1.343c-0.146-0.146-0.367-0.187-0.556-0.103l-0.905 0.402c-0.446-0.25-0.919-0.446-1.411-0.585l-0.355-0.923c-0.074-0.193-0.26-0.32-0.467-0.32h-1.899c-0.207 0-0.392 0.127-0.467 0.32l-0.355 0.923c-0.492 0.139-0.964 0.335-1.411 0.585l-0.905-0.402c-0.189-0.084-0.41-0.043-0.556 0.103l-1.343 1.343c-0.146 0.146-0.187 0.367-0.103 0.556l0.402 0.905c-0.25 0.446-0.446 0.919-0.585 1.411l-0.923 0.355c-0.193 0.074-0.32 0.26-0.32 0.467v1.899c0 0.207 0.127 0.392 0.32 0.467l0.923 0.355c0.139 0.492 0.335 0.965 0.585 1.411l-0.402 0.904c-0.084 0.189-0.043 0.41 0.103 0.556l1.343 1.343c0.146 0.146 0.367 0.187 0.556 0.103zM11.299 18.889c-0.307-0.498-0.531-1.039-0.666-1.607-0.038-0.16-0.153-0.292-0.307-0.351l-0.842-0.324v-1.212l0.842-0.324c0.154-0.059 0.269-0.191 0.307-0.351 0.135-0.568 0.359-1.108 0.666-1.607 0.086-0.14 0.098-0.314 0.031-0.465l-0.367-0.825 0.857-0.857 0.826 0.367c0.151 0.067 0.325 0.055 0.465-0.031 0.499-0.307 1.039-0.531 1.607-0.666 0.16-0.038 0.292-0.153 0.351-0.307l0.324-0.842h1.212l0.324 0.842c0.059 0.154 0.19 0.269 0.351 0.307 0.568 0.135 1.108 0.359 1.607 0.666 0.14 0.086 0.314 0.098 0.465 0.031l0.826-0.367 0.857 0.857-0.366 0.825c-0.067 0.151-0.055 0.325 0.031 0.465 0.307 0.498 0.531 1.039 0.666 1.607 0.038 0.16 0.153 0.292 0.307 0.351l0.842 0.324v1.212l-0.842 0.324c-0.154 0.059-0.269 0.191-0.307 0.351-0.135 0.568-0.359 1.108-0.666 1.607-0.086 0.14-0.098 0.314-0.031 0.465l0.367 0.826-0.857 0.857-0.825-0.366c-0.151-0.067-0.325-0.055-0.465 0.031-0.498 0.307-1.039 0.531-1.607 0.666-0.16 0.038-0.292 0.153-0.351 0.307l-0.324 0.842h-1.212l-0.324-0.842c-0.059-0.154-0.19-0.269-0.351-0.307-0.568-0.135-1.108-0.359-1.607-0.666-0.14-0.086-0.314-0.098-0.465-0.031l-0.826 0.367-0.857-0.857 0.367-0.825c0.067-0.151 0.055-0.325-0.031-0.465zM16 19.812c2.102 0 3.812-1.71 3.812-3.812s-1.71-3.812-3.812-3.812c-2.102 0-3.812 1.71-3.812 3.812s1.71 3.812 3.812 3.812zM16 13.188c1.55 0 2.812 1.261 2.812 2.812s-1.261 2.812-2.812 2.812c-1.55 0-2.812-1.261-2.812-2.812s1.261-2.812 2.812-2.812zM25.453 19.273l-0.064-0.276c-0.062-0.269-0.331-0.437-0.6-0.374s-0.437 0.331-0.374 0.6l0.407 1.757c0.038 0.162 0.153 0.295 0.309 0.354 0.058 0.022 0.118 0.033 0.178 0.033 0.102 0 0.203-0.031 0.288-0.091l1.629-1.149c0.226-0.159 0.28-0.471 0.12-0.697s-0.471-0.28-0.697-0.12l-0.202 0.142c1.234-3.746 0.363-7.927-2.323-10.87l2.638-2.638c0.491 0.35 1.090 0.556 1.737 0.556 1.654 0 3-1.346 3-3s-1.346-3-3-3c-1.654 0-3 1.346-3 3 0 0.647 0.207 1.246 0.556 1.737l-2.984 2.984c-0.195 0.195-0.195 0.512 0 0.707 2.72 2.72 3.618 6.764 2.381 10.345zM28.5 1.5c1.103 0 2 0.897 2 2s-0.897 2-2 2c-1.103 0-2-0.897-2-2s0.897-2 2-2zM6.547 12.726l0.064 0.276c0.053 0.231 0.259 0.387 0.487 0.387 0.037 0 0.075-0.004 0.113-0.013 0.269-0.062 0.437-0.331 0.374-0.6l-0.407-1.757c-0.038-0.162-0.153-0.295-0.309-0.354s-0.33-0.037-0.466 0.059l-1.629 1.149c-0.226 0.159-0.28 0.471-0.12 0.697s0.471 0.28 0.697 0.12l0.201-0.142c-1.237 3.747-0.368 7.921 2.324 10.869l-2.639 2.638c-0.491-0.35-1.090-0.556-1.737-0.556-1.654 0-3 1.346-3 3s1.346 3 3 3c1.654 0 3-1.346 3-3 0-0.647-0.207-1.246-0.556-1.737l2.984-2.984c0.195-0.195 0.195-0.512 0-0.707-2.727-2.727-3.621-6.763-2.381-10.346zM3.5 30.5c-1.103 0-2-0.897-2-2s0.897-2 2-2c1.103 0 2 0.897 2 2s-0.897 2-2 2zM3.5 6.5c0.647 0 1.246-0.207 1.737-0.556l2.984 2.984c0.098 0.098 0.226 0.146 0.354 0.146s0.256-0.049 0.354-0.146c2.721-2.721 6.764-3.618 10.345-2.381l-0.276 0.064c-0.269 0.062-0.437 0.331-0.374 0.6 0.053 0.231 0.259 0.387 0.487 0.387 0.037 0 0.075-0.004 0.113-0.013l1.757-0.407c0.162-0.038 0.295-0.153 0.354-0.309s0.037-0.33-0.058-0.466l-1.148-1.629c-0.159-0.226-0.471-0.28-0.697-0.12s-0.28 0.471-0.12 0.697l0.142 0.202c-3.746-1.234-7.927-0.363-10.87 2.323l-2.639-2.638c0.35-0.491 0.556-1.090 0.556-1.737 0-1.654-1.346-3-3-3s-3 1.346-3 3c0 1.654 1.346 3 3 3zM3.5 1.5c1.103 0 2 0.897 2 2s-0.897 2-2 2c-1.103 0-2-0.897-2-2s0.897-2 2-2zM28.5 25.5c-0.647 0-1.246 0.206-1.737 0.556l-2.984-2.984c-0.195-0.195-0.512-0.195-0.707 0-2.712 2.711-6.766 3.615-10.345 2.381l0.275-0.064c0.269-0.062 0.437-0.331 0.374-0.6s-0.331-0.437-0.6-0.374l-1.757 0.407c-0.162 0.038-0.295 0.153-0.354 0.309s-0.037 0.33 0.059 0.466l1.149 1.629c0.097 0.138 0.252 0.212 0.409 0.212 0.1 0 0.2-0.030 0.288-0.091 0.226-0.159 0.28-0.471 0.12-0.697l-0.141-0.2c1.709 0.565 3.529 0.702 5.328 0.392 2.081-0.358 3.986-1.294 5.541-2.716l2.638 2.638c-0.35 0.491-0.556 1.090-0.556 1.737-0 1.654 1.346 3 3 3s3-1.346 3-3c0-1.654-1.346-3-3-3zM28.5 30.5c-1.103 0-2-0.897-2-2s0.897-2 2-2c1.103 0 2 0.897 2 2s-0.897 2-2 2z"></path>
</symbol>
<symbol id="icon-Cloud-based-Sensors" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M20.737 21.635c-0.533 0-0.967 0.434-0.967 0.967s0.434 0.967 0.967 0.967c0.533 0 0.967-0.434 0.967-0.967s-0.434-0.967-0.967-0.967zM20.737 22.881c-0.154 0-0.279-0.125-0.279-0.279s0.125-0.279 0.279-0.279 0.279 0.125 0.279 0.279c0 0.154-0.125 0.279-0.279 0.279z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M29.42 17.274h-1.699c-0.953 0-1.728 0.775-1.728 1.728v1.564h-3.623l-0.428-1.177 0.688-1.999 0.634-0.228c0.007-0.002 0.013-0.005 0.020-0.008 1.344-0.58 2.1-2 2.146-3.755l0.747-0.272c0.837-0.305 1.275-1.21 0.997-2.060-0.040-0.123-0.083-0.246-0.127-0.366-1.624-4.462-4.625-6.915-7.467-6.104-0.008 0.002-0.016 0.005-0.023 0.008l-14.053 5.122-2.179 0.717c-0.003 0.001-0.007 0.002-0.010 0.004-0.62 0.226-1.022 0.652-1.163 1.234-0.272 1.122 0.422 2.861 2.061 5.168 0.316 0.444 0.638 0.868 0.941 1.252 0.518 1.224 1.291 2.261 2.208 2.948 0.739 0.554 1.511 0.838 2.246 0.838 0.32 0 1.153-0.219 1.238-0.249l5.071-1.828 1.836 1.104 0.938 2.577c0.329 0.905 1.187 1.468 2.098 1.468 0.253 0 0.51-0.043 0.761-0.135 0.169-0.062 0.327-0.142 0.471-0.238h3.975v1.564c0 0.953 0.775 1.728 1.728 1.728h1.699c0.19 0 0.344-0.154 0.344-0.344v-9.918c-0-0.19-0.154-0.344-0.344-0.344zM19.779 5.255c2.471-0.695 5.13 1.586 6.621 5.681 0.041 0.113 0.081 0.229 0.119 0.345 0.162 0.496-0.092 1.023-0.578 1.2l-13.418 4.884c-0.803 0.292-1.691-0.094-2.023-0.879-0.218-0.517-0.97-2.254-1.471-2.897-1.26-1.619-2.639-2.622-4.022-2.951l14.771-5.384zM10.299 18.215c-0.077 0.594-0.307 1.002-0.63 1.12-0.652 0.237-1.82-0.713-2.454-2.456s-0.35-3.222 0.301-3.459c0.066-0.024 0.138-0.036 0.213-0.036 0.087 0 0.178 0.016 0.274 0.046 0.162 0.183 0.324 0.377 0.483 0.582 0.299 0.384 0.827 1.434 1.38 2.743 0.11 0.261 0.264 0.491 0.449 0.685 0.019 0.273 0.014 0.534-0.017 0.776zM4.645 13.591c-0.188 0.803-0.201 1.697-0.049 2.608-1.107-1.604-2.024-3.335-1.777-4.355 0.053-0.217 0.158-0.39 0.322-0.526 0.832-0.217 1.7-0.111 2.565 0.296-0.5 0.47-0.866 1.143-1.061 1.977zM11.871 19.008c-0.247 1.058-0.804 1.793-1.568 2.071s-1.663 0.072-2.532-0.579c-0.912-0.684-1.671-1.765-2.137-3.046-0.831-2.284-0.495-4.566 0.711-5.484 0.336 0.216 0.67 0.478 0.999 0.783-0.021 0.007-0.043 0.012-0.064 0.020-1.135 0.413-1.448 2.319-0.712 4.34 0.641 1.762 1.838 2.945 2.886 2.945 0.154 0 0.304-0.025 0.45-0.078 0.581-0.212 0.963-0.807 1.076-1.677 0.015-0.119 0.025-0.241 0.030-0.366 0.299 0.139 0.627 0.213 0.963 0.213 0.007 0 0.015-0 0.022-0-0.019 0.296-0.060 0.583-0.124 0.858zM12.009 20.488c0.234-0.377 0.414-0.821 0.531-1.324 0.084-0.36 0.132-0.739 0.148-1.129 0.023-0.008 0.047-0.015 0.070-0.024l11.965-4.355c-0.019 0.254-0.055 0.5-0.11 0.735-0.239 1.028-0.804 1.783-1.594 2.128l-11.010 3.968zM21.312 24.179c-0.8 0.291-1.686-0.123-1.977-0.922l-0.98-2.691c-0.027-0.074-0.078-0.137-0.146-0.177l-1.46-0.878 5.051-1.82-0.547 1.591c-0.026 0.074-0.025 0.155 0.002 0.229l0.98 2.691c0.291 0.799-0.123 1.686-0.922 1.977zM25.993 23.9h-3.312c0.345-0.561 0.441-1.268 0.199-1.933l-0.259-0.713h3.372v2.646zM29.077 27.192h-1.355c-0.574 0-1.041-0.467-1.041-1.041v-7.148c0-0.574 0.467-1.041 1.041-1.041h1.355v9.23z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M9.426 16.074c-0.266-0.731-0.825-1.152-1.3-0.979s-0.633 0.855-0.367 1.586c0.112 0.308 0.286 0.579 0.49 0.762 0.187 0.168 0.393 0.256 0.591 0.256 0.075 0 0.149-0.013 0.22-0.039 0.475-0.173 0.633-0.855 0.367-1.586 0 0 0 0 0 0zM8.822 17.008c-0.081-0.026-0.286-0.202-0.417-0.562s-0.087-0.627-0.042-0.699c0.081 0.026 0.286 0.202 0.417 0.562s0.087 0.627 0.042 0.699z"></path>
</symbol>
<symbol id="icon-Content--Cataloging" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M7.494 29.459c0.122 0.4 0.369 0.751 0.705 1s0.743 0.384 1.161 0.386c0.19 0 0.378-0.027 0.56-0.080l12.678-3.818 2.282-0.298c0.254-0.033 0.498-0.115 0.72-0.243s0.416-0.297 0.572-0.5c0.156-0.203 0.271-0.434 0.337-0.681s0.084-0.505 0.050-0.758l-1.203-9.184 3.789-5.811 0.934-1.411 0.448-0.701c0.314-0.481 0.425-1.068 0.307-1.63s-0.454-1.055-0.936-1.37c-0.481-0.314-1.068-0.425-1.63-0.307s-1.055 0.455-1.37 0.936l-0.461 0.707-1.955 2.989-0.771-5.872c-0.033-0.253-0.116-0.498-0.244-0.719s-0.298-0.416-0.5-0.571c-0.203-0.156-0.434-0.27-0.681-0.336s-0.504-0.083-0.758-0.050l-13.466 1.77c-0.49 0.063-0.937 0.311-1.25 0.693s-0.469 0.869-0.436 1.362l-3.872 1.165c-0.494 0.149-0.908 0.487-1.153 0.942s-0.298 0.987-0.15 1.481l6.291 20.912zM26.979 6.621l1.011 0.659 1.008 0.659-0.397 0.608-2.019-1.318 0.397-0.608zM27.702 5.51c0.175-0.268 0.45-0.456 0.763-0.521s0.64-0.004 0.909 0.171c0.268 0.175 0.456 0.45 0.521 0.763s0.004 0.64-0.171 0.909l-0.198 0.304-2.006-1.322 0.182-0.304zM26.058 8.032l1.011 0.659 1.008 0.659-6.16 9.434-1.011-0.659-1.008-0.659 6.16-9.434zM18.698 20.931l0.192-0.614c0.322 0.083 0.607 0.27 0.813 0.531l-0.486 0.422c-0.052 0.048-0.119 0.077-0.19 0.082s-0.141-0.012-0.201-0.051-0.104-0.096-0.127-0.163c-0.023-0.067-0.023-0.14-0.001-0.207zM20.426 20.218c-0.322-0.398-0.761-0.684-1.254-0.819l0.32-1.046 1.757 1.149-0.822 0.717zM7.533 4.234c0.079-0.103 0.178-0.189 0.29-0.254s0.237-0.107 0.366-0.124l13.466-1.766c0.044-0.003 0.088-0.003 0.131 0 0.236 0.005 0.463 0.094 0.639 0.251s0.29 0.372 0.321 0.606l0.934 6.973-2.451 3.747-4.819 0.64c-0.127 0.008-0.246 0.066-0.331 0.162s-0.127 0.221-0.119 0.348c0.008 0.127 0.066 0.246 0.162 0.331s0.221 0.127 0.348 0.119h0.064l4.003-0.547-1.706 2.614c-0.001 0.011-0.001 0.021 0 0.032-0.012 0.020-0.022 0.042-0.029 0.064l-0.298 0.96-6.822 0.918c-0.063 0.004-0.125 0.021-0.181 0.049s-0.107 0.067-0.149 0.114c-0.042 0.048-0.073 0.103-0.094 0.163s-0.028 0.123-0.024 0.186c0.004 0.063 0.021 0.125 0.049 0.181s0.067 0.107 0.114 0.149c0.047 0.042 0.103 0.073 0.163 0.094s0.123 0.029 0.186 0.024h0.061l6.358-0.832-0.378 1.222c-0.082 0.265-0.076 0.551 0.018 0.812s0.271 0.485 0.503 0.638c0.208 0.137 0.452 0.21 0.701 0.211 0.309-0.002 0.607-0.116 0.838-0.32l2.522-2.182 0.026-0.029c0.020-0.018 0.037-0.038 0.051-0.061l2.086-3.2 1.066 8.064c0.017 0.128 0.009 0.259-0.025 0.384s-0.091 0.243-0.171 0.345c-0.077 0.102-0.173 0.187-0.282 0.251s-0.231 0.106-0.358 0.123l-13.478 1.77c-0.128 0.017-0.259 0.008-0.384-0.026s-0.242-0.092-0.345-0.171c-0.102-0.079-0.188-0.177-0.253-0.29s-0.106-0.236-0.123-0.365l-2.845-21.651c-0.034-0.259 0.036-0.522 0.195-0.73zM2.784 7.040l3.712-1.117 2.733 20.816c0.062 0.466 0.29 0.895 0.643 1.206s0.806 0.484 1.277 0.487c0.086 0 0.171-0.006 0.256-0.019l5.274-0.691-7.040 2.118c-0.249 0.075-0.518 0.048-0.747-0.075s-0.4-0.332-0.476-0.581l-6.294-20.912c-0.037-0.124-0.050-0.255-0.037-0.384s0.051-0.255 0.113-0.369c0.062-0.114 0.145-0.216 0.246-0.298s0.216-0.144 0.341-0.181zM12.461 6.528c-0.016-0.126 0.018-0.253 0.095-0.354s0.191-0.167 0.318-0.183l7.68-1.011c0.063-0.008 0.127-0.004 0.188 0.013s0.119 0.045 0.169 0.084c0.050 0.039 0.093 0.087 0.124 0.142s0.052 0.116 0.060 0.179c0.008 0.063 0.004 0.127-0.013 0.188s-0.045 0.119-0.084 0.169c-0.039 0.050-0.087 0.093-0.142 0.124s-0.116 0.052-0.179 0.060l-7.68 1.008h-0.061c-0.117-0-0.229-0.043-0.317-0.12s-0.144-0.183-0.16-0.299zM10.138 11.219c-0.008-0.063-0.003-0.127 0.014-0.188s0.046-0.119 0.085-0.169c0.039-0.050 0.088-0.092 0.144-0.123s0.117-0.051 0.18-0.058l10.56-1.402c0.127-0.017 0.256 0.018 0.358 0.096s0.168 0.194 0.185 0.321c0.017 0.127-0.018 0.256-0.096 0.358s-0.194 0.168-0.321 0.185l-10.63 1.395c-0.116-0-0.228-0.043-0.316-0.119s-0.145-0.182-0.161-0.297zM13.725 15.136c0.009 0.063 0.005 0.127-0.011 0.188s-0.044 0.119-0.082 0.17c-0.038 0.051-0.086 0.093-0.141 0.125s-0.116 0.053-0.179 0.061l-2.070 0.272h-0.061c-0.127 0.008-0.253-0.034-0.349-0.118s-0.155-0.203-0.163-0.33 0.034-0.253 0.118-0.349c0.084-0.096 0.203-0.155 0.33-0.163l2.070-0.272c0.063-0.008 0.126-0.004 0.187 0.013s0.118 0.045 0.168 0.084 0.092 0.087 0.123 0.142c0.031 0.055 0.052 0.115 0.059 0.178zM11.84 24.16c-0.016-0.126 0.018-0.253 0.095-0.354s0.192-0.167 0.318-0.183l3.683-0.483c0.063-0.008 0.127-0.004 0.189 0.012s0.119 0.045 0.17 0.083c0.050 0.039 0.093 0.087 0.125 0.142s0.053 0.116 0.061 0.179c0.008 0.063 0.004 0.127-0.012 0.189s-0.045 0.119-0.083 0.17-0.087 0.093-0.142 0.125c-0.055 0.032-0.116 0.053-0.179 0.061l-3.69 0.474h-0.061c-0.115-0-0.227-0.042-0.314-0.118s-0.144-0.18-0.16-0.295z"></path>
</symbol>
<symbol id="icon-Coprate-Training" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M20.277 32c-0.023 0-0.045-0.002-0.068-0.005l-0.288-0.038h-8.198c-0.138 0-0.27-0.055-0.367-0.154s-0.151-0.232-0.149-0.37l0.043-2.858c0-2.437 2.215-3.569 3.556-3.862 0.511-0.178 1.899-0.202 2.44 0.002 1.341 0.296 3.547 1.429 3.547 3.868v2.901c0 0.149-0.064 0.291-0.176 0.388-0.095 0.083-0.216 0.128-0.34 0.128zM12.247 30.925h7.514v-2.342c0-2.263-2.662-2.844-2.775-2.868-0.049-0.010-0.095-0.027-0.138-0.050-0.23-0.086-1.422-0.080-1.686 0.016-0.023 0.008-0.079 0.029-0.104 0.033-0.114 0.024-2.775 0.606-2.775 2.868l-0.035 2.342z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 23.764c-1.464 0-2.655-1.195-2.655-2.664s1.191-2.665 2.655-2.665 2.654 1.196 2.654 2.665c0 1.47-1.191 2.664-2.655 2.664zM16 19.467c-0.894 0-1.622 0.733-1.622 1.633s0.728 1.632 1.622 1.632 1.622-0.732 1.622-1.632c0-0.9-0.728-1.633-1.622-1.633z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M30.968 32c-0.023 0-0.045-0.002-0.069-0.005l-0.287-0.038h-8.198c-0.138 0-0.27-0.055-0.367-0.154s-0.151-0.232-0.149-0.37l0.043-2.858c0-2.437 2.215-3.569 3.555-3.862 0.511-0.178 1.899-0.202 2.44 0.002 1.341 0.295 3.547 1.428 3.547 3.867v2.901c0 0.149-0.064 0.291-0.176 0.389-0.094 0.083-0.215 0.127-0.34 0.127zM22.938 30.925h7.513v-2.342c0-2.263-2.662-2.844-2.775-2.868-0.048-0.010-0.096-0.027-0.139-0.051-0.229-0.085-1.421-0.079-1.685 0.016-0.023 0.009-0.079 0.029-0.104 0.034-0.114 0.024-2.775 0.605-2.775 2.868l-0.035 2.342z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.691 23.764c-1.464 0-2.654-1.195-2.654-2.664s1.191-2.665 2.654-2.665c1.464 0 2.655 1.196 2.655 2.665s-1.191 2.664-2.655 2.664zM26.691 19.467c-0.894 0-1.622 0.733-1.622 1.633s0.728 1.632 1.622 1.632c0.895 0 1.623-0.732 1.623-1.632s-0.728-1.633-1.623-1.633z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M9.585 32c-0.023 0-0.046-0.002-0.069-0.005l-0.286-0.038h-8.198c-0.138 0-0.27-0.055-0.367-0.154s-0.151-0.232-0.149-0.37l0.043-2.858c0-2.437 2.215-3.569 3.556-3.862 0.51-0.178 1.899-0.202 2.44 0.002 1.341 0.295 3.547 1.428 3.547 3.867v2.901c0 0.149-0.064 0.291-0.177 0.389-0.095 0.083-0.216 0.127-0.34 0.127zM1.556 30.925h7.513v-2.342c0-2.263-2.662-2.844-2.775-2.868-0.049-0.010-0.096-0.027-0.139-0.051-0.229-0.085-1.422-0.079-1.685 0.016-0.023 0.009-0.079 0.029-0.104 0.034-0.113 0.024-2.775 0.605-2.775 2.868l-0.035 2.342z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M5.309 23.764c-1.464 0-2.655-1.195-2.655-2.664s1.191-2.665 2.655-2.665 2.654 1.196 2.654 2.665c0 1.47-1.191 2.664-2.654 2.664zM5.309 19.467c-0.894 0-1.623 0.733-1.623 1.633s0.728 1.632 1.623 1.632c0.894 0 1.622-0.732 1.622-1.632s-0.728-1.633-1.622-1.633z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M19.42 6.354h1.032v5.259h-1.032v-5.259z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M21.503 8.242h1.032v3.37h-1.032v-3.37z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M23.51 6.686h1.032v4.927h-1.032v-4.927z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.278 2.702h1.032v8.911h-1.032v-8.911z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M29.461 13.925h-14.997c-0.285 0-0.516-0.231-0.516-0.516s0.231-0.516 0.516-0.516h14.481v-11.86h-17.336v9.363c0 0.285-0.231 0.516-0.516 0.516s-0.516-0.231-0.516-0.516v-9.879c0-0.286 0.231-0.516 0.516-0.516h18.368c0.286 0 0.516 0.231 0.516 0.516v12.892c0 0.285-0.231 0.516-0.516 0.516z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M6.56 6.654c-1.596 0-2.895-1.304-2.895-2.907 0-1.602 1.299-2.906 2.895-2.906s2.895 1.304 2.895 2.906c0 1.603-1.299 2.907-2.895 2.907zM6.56 1.873c-1.027 0-1.863 0.841-1.863 1.874s0.836 1.875 1.863 1.875c1.027 0 1.863-0.841 1.863-1.875s-0.836-1.874-1.863-1.874z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M9.421 17.606h-5.555c-0.286 0-0.516-0.231-0.516-0.516v-0.786c-0.238 0.075-0.495 0.090-0.75 0.038-0.68-0.137-1.175-0.759-1.175-1.477v-2.5c0-1.426 0.425-2.801 1.23-3.976 0.281-0.41 0.653-0.721 1.075-0.898 0.434-0.183 0.892-0.275 1.364-0.275h3.084c0.076 0 0.153 0.003 0.229 0.009 0.857 0.069 1.662 0.575 2.152 1.354l1.16 1.844 2.292 1.249c0.788 0.43 1.162 1.338 0.888 2.158-0.158 0.473-0.492 0.848-0.943 1.055-0.441 0.204-0.954 0.216-1.406 0.034-0.019-0.007-0.037-0.016-0.054-0.026l-2.55-1.395-0.011 3.593c-0.002 0.284-0.232 0.514-0.517 0.514zM4.382 16.574h4.525l0.011-3.946 0.002-0.805c0.001-0.285 0.232-0.514 0.516-0.514h0.002c0.285 0.001 0.515 0.232 0.515 0.516v0.002l-0.002 0.498 3.012 1.647c0.185 0.068 0.383 0.059 0.562-0.024 0.189-0.087 0.33-0.245 0.396-0.444 0.113-0.34-0.060-0.738-0.403-0.925l-2.41-1.313c-0.077-0.042-0.142-0.103-0.19-0.179l-1.232-1.958c-0.318-0.505-0.827-0.832-1.362-0.875-0.048-0.004-0.097-0.006-0.145-0.006h-3.084c-0.333 0-0.657 0.066-0.964 0.194-0.239 0.1-0.455 0.284-0.623 0.529-0.687 1.003-1.050 2.176-1.050 3.393v2.501c0 0.226 0.15 0.426 0.348 0.466 0.187 0.038 0.318-0.040 0.378-0.089 0.105-0.086 0.166-0.214 0.166-0.351v-3.434c0-0.285 0.231-0.516 0.516-0.516s0.516 0.231 0.516 0.516v5.117z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.184 12.066l3.485-5.172 0.856 0.577-3.485 5.172-0.856-0.577z"></path>
</symbol>
<symbol id="icon-Corporate-Trainings" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 3.2c0.294 0 0.533-0.239 0.533-0.533v-2.133c0-0.295-0.239-0.533-0.533-0.533s-0.533 0.239-0.533 0.533v2.133c0 0.295 0.239 0.533 0.533 0.533z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M9.405 2.444l1.067 1.847c0.146 0.256 0.471 0.346 0.727 0.2s0.346-0.471 0.2-0.727c-0.001-0.002-0.002-0.004-0.004-0.006l-1.067-1.847c-0.146-0.256-0.471-0.346-0.727-0.2s-0.346 0.471-0.2 0.727c0.001 0.002 0.002 0.004 0.004 0.006z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M5.104 7.125c0.002 0.001 0.004 0.002 0.006 0.003l1.847 1.067c0.254 0.149 0.581 0.064 0.73-0.19s0.064-0.581-0.19-0.73c-0.002-0.001-0.004-0.002-0.006-0.004l-1.847-1.067c-0.254-0.149-0.581-0.064-0.73 0.19s-0.064 0.581 0.19 0.73z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M6.4 12.8c0-0.295-0.239-0.533-0.533-0.533h-2.133c-0.295 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h2.133c0.295 0 0.533-0.239 0.533-0.533z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M6.964 17.401c-0.002 0.001-0.004 0.002-0.006 0.004l-1.847 1.067c-0.256 0.146-0.346 0.471-0.2 0.727s0.471 0.346 0.727 0.2c0.002-0.001 0.004-0.002 0.006-0.004l1.847-1.067c0.256-0.145 0.346-0.471 0.2-0.727s-0.471-0.346-0.727-0.2z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.896 18.475c-0.002-0.001-0.004-0.002-0.006-0.004l-1.847-1.067c-0.254-0.149-0.581-0.064-0.73 0.19s-0.064 0.581 0.19 0.73c0.002 0.001 0.004 0.002 0.006 0.004l1.847 1.067c0.254 0.149 0.581 0.064 0.73-0.19s0.064-0.581-0.19-0.73z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M28.267 12.267h-2.133c-0.294 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h2.133c0.295 0 0.533-0.239 0.533-0.533s-0.239-0.533-0.533-0.533z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.776 8.267c0.094 0 0.186-0.025 0.267-0.071l1.847-1.067c0.256-0.146 0.346-0.471 0.2-0.727s-0.471-0.346-0.727-0.2c-0.002 0.001-0.004 0.002-0.006 0.004l-1.847 1.067c-0.255 0.147-0.343 0.473-0.195 0.729 0.095 0.165 0.271 0.267 0.462 0.267z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M20.799 4.486c0 0 0 0 0.001 0 0.255 0.147 0.581 0.060 0.728-0.196l0-0 1.067-1.847c0.149-0.254 0.064-0.581-0.19-0.73s-0.581-0.064-0.73 0.19c-0.001 0.002-0.002 0.004-0.004 0.006l-1.067 1.847c-0.148 0.255-0.060 0.581 0.195 0.729z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M17.067 21.333c0.295 0 0.533-0.239 0.533-0.533v-5.867h1.067c1.178 0 2.133-0.955 2.133-2.133s-0.955-2.133-2.133-2.133c-1.178 0-2.133 0.955-2.133 2.133v1.067h-1.067v-1.067c0-1.178-0.955-2.133-2.133-2.133s-2.133 0.955-2.133 2.133c0 1.178 0.955 2.133 2.133 2.133h1.067v5.867c0 0.294 0.239 0.533 0.533 0.533s0.533-0.239 0.533-0.533v-5.867h1.067v5.867c0 0.294 0.239 0.533 0.533 0.533zM17.6 12.8c0-0.589 0.478-1.067 1.067-1.067s1.067 0.478 1.067 1.067c0 0.589-0.477 1.067-1.067 1.067h-1.067v-1.067zM14.4 13.867h-1.067c-0.589 0-1.067-0.477-1.067-1.067s0.477-1.067 1.067-1.067c0.589 0 1.067 0.478 1.067 1.067v1.067z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16.414 4.277c-4.707-0.226-8.707 3.407-8.933 8.114-0.13 2.695 1.024 5.293 3.11 7.005 0.376 0.294 0.6 0.742 0.609 1.22v1.251c0.003 0.676 0.43 1.277 1.067 1.502v0.631c0.001 0.395 0.15 0.775 0.416 1.067-0.555 0.603-0.555 1.53 0 2.133-0.593 0.65-0.547 1.658 0.103 2.251 0.295 0.269 0.681 0.418 1.081 0.416 0.287 0.008 0.526-0.219 0.533-0.506 0.003-0.112-0.030-0.222-0.095-0.314-0.017-0.033-0.037-0.064-0.060-0.092-0.044-0.040-0.094-0.073-0.148-0.097-0.015-0.008-0.031-0.014-0.047-0.021-0.054-0.020-0.111-0.031-0.168-0.034-0.005 0-0.010-0.003-0.015-0.003-0.295 0-0.533-0.239-0.533-0.533s0.239-0.533 0.533-0.533h2.133c0.294 0 0.533-0.239 0.533-0.533s-0.239-0.533-0.533-0.533h-2.133c-0.295 0-0.533-0.239-0.533-0.533s0.239-0.533 0.533-0.533h2.133c0.294 0 0.533-0.239 0.533-0.533s-0.239-0.533-0.533-0.533h-2.133c-0.295 0-0.533-0.239-0.533-0.533v-0.533h2.667c0.294 0 0.533-0.239 0.533-0.533s-0.239-0.533-0.533-0.533h-3.2c-0.294 0-0.533-0.239-0.533-0.533v-1.251c-0.009-0.797-0.376-1.549-1-2.045-3.186-2.618-3.646-7.323-1.028-10.509 1.498-1.822 3.768-2.83 6.125-2.717 3.94 0.234 7.036 3.464 7.103 7.411 0.019 2.27-1.002 4.424-2.771 5.847-0.619 0.51-0.974 1.274-0.963 2.076v1.189c0 0.295-0.239 0.533-0.533 0.533h-1.6c-0.294 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h1.067v0.533c0 0.295-0.239 0.533-0.533 0.533h-0.533c-0.294 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h0.533c0.295 0 0.533 0.239 0.533 0.533s-0.239 0.533-0.533 0.533h-0.533c-0.294 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h0.533c0.295 0 0.533 0.239 0.533 0.533s-0.239 0.533-0.533 0.533h-2.667c-0.294 0-0.533 0.239-0.533 0.533s0.239 0.533 0.533 0.533h2.042c-0.294 0.833-1.209 1.27-2.042 0.975-0.255-0.090-0.483-0.244-0.663-0.446-0.196-0.22-0.533-0.24-0.753-0.044s-0.24 0.533-0.044 0.753c0.975 1.099 2.657 1.2 3.756 0.224 0.454-0.403 0.757-0.949 0.858-1.547 0.835-0.261 1.301-1.15 1.040-1.985-0.069-0.222-0.187-0.426-0.344-0.597 0.555-0.603 0.555-1.53 0-2.133 0.266-0.292 0.415-0.672 0.416-1.067v-0.631c0.637-0.225 1.064-0.826 1.067-1.502v-1.189c-0.007-0.479 0.2-0.936 0.566-1.246 2.023-1.626 3.19-4.089 3.167-6.685-0.077-4.511-3.615-8.202-8.119-8.47z"></path>
</symbol>
<symbol id="icon-Device-managment" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.318 6.169c-0.4 0-0.768 0.153-1.041 0.426-0.085 0.090-0.085 0.229 0 0.319 0.045 0.045 0.099 0.067 0.157 0.067s0.117-0.022 0.157-0.067c0.189-0.189 0.444-0.292 0.723-0.296 0.278 0 0.539 0.103 0.727 0.296 0.090 0.090 0.229 0.090 0.319 0s0.090-0.229 0-0.319c-0.269-0.274-0.642-0.426-1.041-0.426z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M23.789 7.309c-0.139 0.144-0.22 0.332-0.22 0.534 0.005 0.198 0.081 0.386 0.22 0.525 0.148 0.148 0.337 0.22 0.53 0.22s0.386-0.072 0.53-0.22c0.292-0.296 0.287-0.768 0-1.059-0.278-0.278-0.777-0.278-1.059 0z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M25.688 6.272c0.045 0.045 0.103 0.067 0.157 0.067s0.117-0.022 0.157-0.067c0.090-0.090 0.090-0.229 0-0.319-0.911-0.911-2.456-0.916-3.371-0.005-0.090 0.085-0.090 0.229 0 0.319 0.085 0.085 0.229 0.090 0.319 0 0.745-0.736 1.998-0.736 2.738 0.005z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.325 5.63c0.045 0.045 0.103 0.067 0.157 0.067 0.058 0 0.117-0.022 0.157-0.067 0.085-0.090 0.085-0.229 0-0.319-1.261-1.257-3.389-1.257-4.651 0-0.090 0.085-0.090 0.229 0 0.319 0.085 0.090 0.229 0.090 0.319 0 1.091-1.086 2.931-1.086 4.018 0z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.684 21.472v-2.684c0.341-0.036 0.606-0.319 0.606-0.669v-1.257c0-0.35-0.265-0.633-0.606-0.664v-6.702h1.894c1.122 0 2.038-0.911 2.038-2.034 0-1.127-0.916-2.038-2.038-2.038-0.108 0-0.215 0.009-0.323 0.027 0.027-0.171 0.036-0.341 0.036-0.507 0-1.93-1.571-3.506-3.506-3.506-1.562 0-2.909 1.015-3.358 2.496-0.193-0.063-0.39-0.094-0.588-0.094-1.122 0-2.034 0.916-2.034 2.038 0 0.126 0.009 0.242 0.027 0.355-0.741 0.157-1.293 0.817-1.293 1.612 0 0.911 0.741 1.652 1.656 1.652h6.096v6.702c-0.328 0.031-0.584 0.296-0.602 0.628h-4.327v-2.195c0-0.799-0.651-1.445-1.45-1.445h-11.941v-2.352c2.204-0.337 3.905-2.24 3.905-4.538 0-2.541-2.065-4.61-4.597-4.61-2.536 0-4.597 2.069-4.597 4.61 0 2.298 1.697 4.202 3.905 4.538v2.352h-2.702c-0.799 0-1.45 0.646-1.45 1.445v11.734c0 0.799 0.651 1.45 1.45 1.45h5.311v1.504h-1.63c-0.359 0-0.651 0.292-0.651 0.651 0 0.355 0.292 0.646 0.651 0.646h8.664c0.355 0 0.646-0.292 0.646-0.646 0-0.359-0.292-0.651-0.646-0.651h-1.63v-1.504h5.311c0.799 0 1.45-0.651 1.45-1.45v-8.206h4.327c0.018 0.332 0.274 0.593 0.602 0.628v2.684c-2.204 0.337-3.901 2.244-3.901 4.547 0 2.536 2.061 4.597 4.597 4.597s4.597-2.061 4.597-4.597c0-2.303-1.697-4.211-3.901-4.547zM2.133 6.295c0-2.294 1.858-4.161 4.148-4.161 2.285 0 4.148 1.867 4.148 4.161 0 2.285-1.863 4.143-4.148 4.143-2.289 0-4.148-1.858-4.148-4.143zM6.524 10.878v2.307h-0.485v-2.307c0.081 0.005 0.162 0.009 0.242 0.009s0.162-0.004 0.242-0.009zM2.358 14.635c0-0.296 0.238-0.534 0.53-0.534h16.026c0.292 0 0.53 0.238 0.53 0.534v8.821c0 0.296-0.238 0.534-0.53 0.534h-16.026c-0.292 0-0.53-0.238-0.53-0.534v-8.821zM18.913 27.366h-16.026c-0.552 0-1.001-0.449-1.001-1.001v-1.863c0.26 0.251 0.611 0.404 1.001 0.404h16.026c0.386 0 0.736-0.153 0.997-0.399l0.005 1.858c0 0.552-0.449 1.001-1.001 1.001zM24.686 17.71h-4.323v-0.435h4.323v0.435zM19.196 9.046c-0.669 0-1.208-0.539-1.208-1.203 0-0.646 0.498-1.172 1.136-1.194 0.072 0 0.139-0.040 0.18-0.099s0.049-0.135 0.027-0.202c-0.054-0.144-0.076-0.296-0.076-0.471 0-0.875 0.709-1.589 1.585-1.589 0.215 0 0.431 0.049 0.651 0.148 0.063 0.027 0.135 0.022 0.193-0.005 0.058-0.031 0.103-0.085 0.117-0.153 0.319-1.41 1.549-2.393 2.985-2.393 1.688 0 3.057 1.374 3.057 3.057 0 0.251-0.031 0.512-0.094 0.763-0.018 0.081 0.009 0.171 0.072 0.224s0.153 0.072 0.229 0.040c0.166-0.067 0.341-0.099 0.53-0.099 0.875 0 1.589 0.709 1.589 1.589 0 0.875-0.714 1.585-1.589 1.585h-2.11c-0.005 0-0.005 0-0.009 0s-0.009 0-0.009 0h-0.925c-0.005 0-0.005 0-0.009 0s-0.009 0-0.009 0h-6.312zM25.741 16.189v-6.693h0.494v6.693h-0.494zM26.235 18.792v2.631c-0.081-0.005-0.162-0.009-0.247-0.009s-0.166 0.005-0.247 0.009v-2.631h0.494zM25.988 30.168c-2.285 0-4.148-1.858-4.148-4.148 0-2.294 1.863-4.157 4.148-4.157 2.289 0 4.148 1.863 4.148 4.157 0 2.289-1.858 4.148-4.148 4.148z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M28.282 24.817l0.256-0.422c0.094-0.157 0.067-0.355-0.058-0.485l-0.382-0.382c-0.13-0.135-0.332-0.157-0.489-0.063l-0.422 0.26c-0.139-0.076-0.283-0.135-0.426-0.18l-0.117-0.476c-0.040-0.18-0.202-0.305-0.386-0.305h-0.539c-0.184 0-0.341 0.126-0.386 0.305l-0.117 0.48c-0.144 0.045-0.287 0.103-0.422 0.175l-0.426-0.26c-0.157-0.094-0.355-0.072-0.485 0.063l-0.382 0.382c-0.13 0.13-0.153 0.332-0.058 0.489l0.256 0.413c-0.072 0.135-0.13 0.278-0.18 0.431l-0.476 0.117c-0.18 0.040-0.305 0.198-0.305 0.386v0.539c0 0.184 0.126 0.346 0.301 0.386l0.48 0.117c0.049 0.153 0.108 0.292 0.18 0.431l-0.256 0.413c-0.094 0.157-0.072 0.359 0.058 0.489l0.382 0.382c0.13 0.13 0.328 0.157 0.485 0.063l0.426-0.26c0.135 0.072 0.278 0.13 0.422 0.175l0.117 0.48c0.045 0.18 0.202 0.305 0.386 0.305h0.539c0.184 0 0.346-0.126 0.386-0.305l0.117-0.476c0.144-0.045 0.287-0.103 0.426-0.18l0.422 0.256c0.157 0.099 0.359 0.076 0.489-0.058l0.382-0.382c0.126-0.13 0.153-0.332 0.058-0.485l-0.256-0.422c0.072-0.139 0.13-0.278 0.175-0.426l0.48-0.117c0.175-0.040 0.301-0.202 0.301-0.386v-0.539c0-0.189-0.126-0.346-0.305-0.386l-0.476-0.117c-0.045-0.144-0.103-0.287-0.175-0.426zM25.988 27.604c-0.875 0-1.589-0.709-1.589-1.589 0-0.875 0.718-1.589 1.589-1.589 0.88 0 1.589 0.718 1.589 1.589 0 0.88-0.709 1.589-1.589 1.589z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M10.95 22.168c1.724 0 3.124-1.401 3.124-3.124s-1.401-3.124-3.124-3.124c-1.724 0-3.124 1.401-3.124 3.124s1.405 3.124 3.124 3.124zM10.95 16.373c1.477 0 2.675 1.199 2.675 2.675s-1.199 2.675-2.675 2.675c-1.477 0-2.675-1.199-2.675-2.675s1.203-2.675 2.675-2.675z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M10.133 20.027c0.094 0.094 0.215 0.144 0.346 0.144s0.256-0.049 0.346-0.144l1.719-1.719c0.090-0.090 0.090-0.229 0-0.319s-0.229-0.090-0.319 0l-1.719 1.719h-0.058l-0.781-0.781c-0.090-0.090-0.229-0.090-0.319 0s-0.090 0.229 0 0.319l0.786 0.781z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M7.071 9.284l0.117-0.476c0.144-0.045 0.287-0.103 0.426-0.18l0.422 0.256c0.157 0.099 0.359 0.076 0.489-0.058l0.382-0.382c0.126-0.13 0.153-0.332 0.058-0.485l-0.256-0.422c0.072-0.139 0.13-0.278 0.175-0.426l0.48-0.117c0.175-0.040 0.301-0.202 0.301-0.386v-0.539c0-0.189-0.126-0.346-0.305-0.386l-0.476-0.117c-0.045-0.144-0.103-0.287-0.175-0.426l0.256-0.422c0.094-0.157 0.067-0.355-0.058-0.485l-0.382-0.382c-0.13-0.135-0.332-0.157-0.489-0.063l-0.422 0.26c-0.139-0.076-0.283-0.135-0.426-0.18l-0.117-0.476c-0.040-0.18-0.202-0.305-0.386-0.305h-0.539c-0.184 0-0.341 0.126-0.386 0.305l-0.117 0.48c-0.144 0.045-0.287 0.103-0.422 0.175l-0.426-0.26c-0.157-0.094-0.355-0.072-0.485 0.063l-0.382 0.382c-0.13 0.13-0.153 0.332-0.058 0.489l0.256 0.413c-0.072 0.135-0.13 0.278-0.18 0.431l-0.476 0.117c-0.18 0.040-0.305 0.198-0.305 0.386v0.539c0 0.184 0.126 0.346 0.301 0.386l0.48 0.117c0.049 0.153 0.108 0.292 0.18 0.431l-0.256 0.413c-0.094 0.157-0.072 0.359 0.058 0.489l0.382 0.382c0.13 0.13 0.328 0.157 0.485 0.063l0.426-0.26c0.135 0.072 0.278 0.13 0.422 0.175l0.117 0.48c0.045 0.18 0.202 0.305 0.386 0.305h0.539c0.184 0 0.346-0.126 0.386-0.305zM4.827 6.34c0-0.875 0.718-1.589 1.589-1.589 0.88 0 1.589 0.718 1.589 1.589 0 0.88-0.709 1.589-1.589 1.589-0.875 0-1.589-0.709-1.589-1.589z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M10.896 25.544c-0.368 0-0.664 0.301-0.664 0.673 0 0.368 0.296 0.669 0.664 0.669s0.669-0.301 0.669-0.669c0-0.373-0.301-0.673-0.669-0.673z"></path>
</symbol>
<symbol id="icon-E-Surveillance" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M18.5 7.875c-0.345 0-0.625 0.28-0.625 0.625s0.28 0.625 0.625 0.625c0.345 0 0.625-0.28 0.625-0.625s-0.28-0.625-0.625-0.625z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M31.375 4.125h-30.75c-0.345 0-0.625 0.28-0.625 0.625v3.75c0 1.639 1.268 2.986 2.875 3.114v3.136c0 4.846 2.63 9.094 6.562 11.368 0.005 0.003 0.010 0.006 0.015 0.008 0 0 0 0 0.001 0 1.982 1.143 4.246 1.748 6.548 1.748 2.382 0 4.656-0.649 6.563-1.756l-0 0c1.959-1.133 3.602-2.763 4.752-4.713 1.184-2.009 1.81-4.311 1.81-6.656v-3.136c1.607-0.128 2.875-1.475 2.875-3.114v-3.75c0-0.345-0.28-0.625-0.625-0.625zM21.625 25.21c-1.72 0.926-3.657 1.415-5.625 1.415s-3.905-0.488-5.625-1.415v-5.46c0-3.102 2.523-5.625 5.625-5.625s5.625 2.523 5.625 5.625v5.46zM27.875 14.75c0 3.852-1.891 7.468-5 9.682v-4.682c0-3.791-3.084-6.875-6.875-6.875s-6.875 3.084-6.875 6.875v4.682c-3.109-2.214-5-5.829-5-9.682v-3.125h23.75v3.125zM30.75 7.875h-9.75c-0.345 0-0.625 0.28-0.625 0.625s0.28 0.619 0.625 0.619h9.642c-0.258 0.727-0.953 1.256-1.767 1.256-2.285 0-22.587 0-25.75 0-1.034 0-1.875-0.841-1.875-1.875v-3.125h29.5v2.5z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 15.375c-2.412 0-4.375 1.963-4.375 4.375s1.963 4.375 4.375 4.375c2.412 0 4.375-1.963 4.375-4.375s-1.963-4.375-4.375-4.375zM16 22.875c-1.723 0-3.125-1.402-3.125-3.125s1.402-3.125 3.125-3.125c1.723 0 3.125 1.402 3.125 3.125s-1.402 3.125-3.125 3.125z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 17.875c-1.034 0-1.875 0.841-1.875 1.875s0.841 1.875 1.875 1.875c1.034 0 1.875-0.841 1.875-1.875s-0.841-1.875-1.875-1.875zM16 20.375c-0.345 0-0.625-0.28-0.625-0.625s0.28-0.625 0.625-0.625c0.345 0 0.625 0.28 0.625 0.625s-0.28 0.625-0.625 0.625z"></path>
</symbol>
<symbol id="icon-Event-Monitoring-Services" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M30.004 21.135h-1.867v-1.4c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-4.668c-0.124 0-0.242 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v1.4h-1.914c-0.108-0.527-0.395-1-0.812-1.34s-0.938-0.526-1.476-0.527h-0.062l0.45-0.675c0.051-0.077 0.078-0.167 0.078-0.259v-0.934c0-0.743-0.295-1.455-0.82-1.98s-1.238-0.82-1.98-0.82c-0.743 0-1.455 0.295-1.98 0.82s-0.82 1.238-0.82 1.98v0.934c0 0.092 0.027 0.182 0.078 0.259l0.45 0.674h-0.062c-0.538 0.001-1.059 0.187-1.476 0.527s-0.703 0.814-0.812 1.34h-0.513v-2.334c0-0.124-0.049-0.242-0.137-0.33s-0.206-0.137-0.33-0.137v-0.934h-0.934v0.934h-0.934c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v2.334h-0.934v-2.334c0-0.124-0.049-0.242-0.137-0.33s-0.206-0.137-0.33-0.137v-0.934h-0.934v0.934h-0.934c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v2.334h-2.334c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v1.867c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137h0.467v6.068h0.934v-6.068h7.936v3.82c-0.311 0.11-0.574 0.326-0.741 0.61s-0.228 0.619-0.172 0.944c0.056 0.325 0.225 0.62 0.478 0.832s0.572 0.329 0.902 0.328h8.402c0.33 0.001 0.649-0.116 0.902-0.328s0.422-0.507 0.478-0.832c0.056-0.325-0.005-0.66-0.172-0.944s-0.429-0.501-0.741-0.61v-3.82h7.936v6.068h0.934v-6.068h0.467c0.124 0 0.242-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-1.867c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137zM23.469 20.201h3.734v0.934h-3.734v-0.934zM14.133 18.194v-0.794c0-0.495 0.197-0.97 0.547-1.32s0.825-0.547 1.32-0.547 0.97 0.197 1.32 0.547c0.35 0.35 0.547 0.825 0.547 1.32v0.794l-0.717 1.074h-2.301l-0.717-1.074zM13.666 20.201h4.668c0.371 0 0.728 0.148 0.99 0.41s0.41 0.619 0.41 0.99v6.068h-7.469v-6.068c0-0.371 0.148-0.728 0.41-0.99s0.619-0.41 0.99-0.41zM8.998 19.268h0.934v1.867h-0.934v-1.867zM5.264 19.268h0.934v1.867h-0.934v-1.867zM2.463 23.002v-0.934h8.869v0.934h-8.869zM20.201 29.537h-8.402c-0.124 0-0.242-0.049-0.33-0.137s-0.137-0.206-0.137-0.33c0-0.124 0.049-0.243 0.137-0.33s0.206-0.137 0.33-0.137h8.402c0.124 0 0.242 0.049 0.33 0.137s0.137 0.206 0.137 0.33-0.049 0.242-0.137 0.33c-0.088 0.088-0.206 0.137-0.33 0.137zM29.537 23.002h-8.869v-0.934h8.869v0.934z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.93 8.065h7.469c0.124 0 0.243-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137zM3.397 2.463h6.535v4.668h-6.535v-4.668z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M12.266 8.065h7.469c0.124 0 0.243-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.242 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137zM12.733 2.463h6.535v4.668h-6.535v-4.668z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M21.601 8.065h7.469c0.124 0 0.242-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137zM22.068 2.463h6.535v4.668h-6.535v-4.668z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M2.93 15.533h7.469c0.124 0 0.243-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137zM3.397 9.932h6.535v4.668h-6.535v-4.668z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M12.266 15.533h0.934v-0.934h-0.467v-4.668h6.535v4.668h-0.467v0.934h0.934c0.124 0 0.243-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.242 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M21.601 15.533h7.469c0.124 0 0.242-0.049 0.33-0.137s0.137-0.206 0.137-0.33v-5.602c0-0.124-0.049-0.243-0.137-0.33s-0.206-0.137-0.33-0.137h-7.469c-0.124 0-0.243 0.049-0.33 0.137s-0.137 0.206-0.137 0.33v5.602c0 0.124 0.049 0.242 0.137 0.33s0.206 0.137 0.33 0.137zM22.068 9.932h6.535v4.668h-6.535v-4.668z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M4 5.4l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M6.8 5.401l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.334 5.401l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16.135 5.402l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M22.67 5.402l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M25.47 5.403l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M22.669 12.87l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M25.47 12.87l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.333 12.87l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16.134 12.87l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M3.998 12.868l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M6.799 12.868l1.867-1.867 0.66 0.66-1.867 1.867-0.66-0.66z"></path>
</symbol>
<symbol id="icon-Foreign-Language" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M30.5 19.5h-3v-1.5c0-0.827-0.673-1.5-1.5-1.5h-5c-0.431 0-0.817 0.186-1.091 0.477l-5.409-0.901v-1.253c1.492-0.866 2.5-2.477 2.5-4.323h0.5c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-0.24l0.274-0.636c0.514-1.191 0.422-2.566-0.245-3.678-0.423-0.705-1.041-1.258-1.79-1.597l-1.396-0.635c-1.647-0.75-3.667-0.53-5.115 0.555l-0.788 0.591 0.001 0.002c-0.78 0.204-1.468 0.705-1.891 1.41-0.551 0.918-0.593 2.038-0.115 2.995l0.497 0.993h-0.191c-0.827 0-1.5 0.673-1.5 1.5s0.673 1.5 1.5 1.5h0.5c0 1.846 1.008 3.457 2.5 4.323v1.253l-6.075 1.012c-1.694 0.282-2.925 1.734-2.925 3.453v10.459c0 0.276 0.224 0.5 0.5 0.5h29.5c0.552 0 1-0.448 1-1v-10c0-0.552-0.448-1-1-1zM26.5 18v1.5h-3.166c-0.268-0.855-0.853-1.567-1.619-2h4.285c0.276 0 0.5 0.224 0.5 0.5zM20.5 18.098c0.788 0.162 1.437 0.691 1.765 1.402h-1.765v-1.402zM18 9c0 0.275-0.224 0.5-0.5 0.5h-0.5v-1h0.5c0.276 0 0.5 0.225 0.5 0.5zM7.167 4.027c0.38-0.633 1.075-1.026 1.813-1.026 0.784 0 1.511 0.389 1.947 1.042l0.157 0.236 0.832-0.554-0.157-0.236c-0.451-0.676-1.123-1.151-1.886-1.362 1.132-0.702 2.598-0.816 3.816-0.262l1.396 0.635c0.563 0.256 1.028 0.671 1.346 1.202 0.502 0.837 0.571 1.871 0.184 2.767l-0.034 0.078-0.635-1.27c-0.066-0.133-0.188-0.229-0.332-0.263s-0.296-0.002-0.415 0.087l-0.8 0.6c-0.688 0.516-1.54 0.801-2.4 0.801s-1.712-0.284-2.4-0.8l-0.8-0.6c-0.119-0.090-0.271-0.122-0.415-0.087-0.145 0.034-0.266 0.13-0.332 0.263l-0.678 1.356-0.286-0.572c-0.325-0.65-0.296-1.41 0.078-2.034zM6.5 9.5c-0.276 0-0.5-0.225-0.5-0.5s0.224-0.5 0.5-0.5h0.5v1h-0.5zM8 10.5v-2.882l0.679-1.359 0.321 0.24c0.86 0.645 1.925 1 3 1s2.14-0.355 3-1l0.321-0.24 0.679 1.359v2.882c0 2.206-1.794 4-4 4s-4-1.794-4-4zM12 15.5c0.523 0 1.026-0.081 1.5-0.23v1.023l-1.5 1.5-1.5-1.5v-1.024c0.474 0.149 0.977 0.23 1.5 0.23zM11.838 21h0.323l0.816 2.040-0.978 4.236-0.977-4.236 0.816-2.040zM12.948 18.927l-0.716 1.073h-0.465l-0.716-1.073 0.167-0.5 0.428 0.428c0.098 0.097 0.226 0.146 0.354 0.146s0.256-0.049 0.354-0.146l0.428-0.428 0.166 0.501zM6.5 30.5v-8.5h-1v8.5h-4v-9.959c0-1.227 0.878-2.264 2.089-2.466l6.239-1.040 0.6 0.599-0.402 1.207c-0.049 0.146-0.027 0.307 0.059 0.436l0.854 1.281-0.902 2.256c-0.038 0.095-0.046 0.198-0.023 0.298l1.5 6.5c0.053 0.227 0.255 0.387 0.488 0.387s0.435-0.16 0.488-0.387l1.5-6.5c0.023-0.099 0.015-0.203-0.023-0.298l-0.902-2.256 0.854-1.281c0.085-0.128 0.107-0.289 0.059-0.436l-0.402-1.207 0.6-0.599 5.336 0.889c-0.001 0.026-0.008 0.049-0.008 0.076v1.5h-3c-0.552 0-1 0.448-1 1v10h-9zM17 30.5h-0.5v-1h14.001v1h-13.501zM30.5 28.5h-14v-4.056c0.636 0.651 1.521 1.055 2.5 1.055h3v0.5c0 0.827 0.673 1.5 1.5 1.5s1.5-0.673 1.5-1.5v-0.5h3c0.979 0 1.864-0.405 2.5-1.055v4.056zM23 26v-2.5h1v2.5c0 0.276-0.224 0.5-0.5 0.5s-0.5-0.224-0.5-0.5zM30.5 22c0 1.378-1.122 2.5-2.5 2.5h-3v-1.5c0-0.276-0.224-0.5-0.5-0.5h-2c-0.276 0-0.5 0.224-0.5 0.5v1.5h-3c-1.378 0-2.5-1.122-2.5-2.5v-1.5h14v1.5z"></path>
</symbol>
<symbol id="icon-internet-of-things-1" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 17.5c-0.297 0-0.587 0.088-0.833 0.253s-0.439 0.399-0.552 0.673c-0.114 0.274-0.143 0.576-0.085 0.867s0.201 0.558 0.411 0.768c0.21 0.21 0.477 0.353 0.768 0.41s0.593 0.028 0.867-0.085c0.274-0.113 0.508-0.306 0.673-0.552s0.253-0.537 0.253-0.833c0-0.398-0.158-0.779-0.439-1.061s-0.663-0.439-1.061-0.439zM16 19.5c-0.099 0-0.196-0.029-0.278-0.084s-0.146-0.133-0.184-0.224c-0.038-0.091-0.048-0.192-0.028-0.289s0.067-0.186 0.137-0.256 0.159-0.118 0.256-0.137c0.097-0.019 0.198-0.009 0.289 0.028s0.169 0.102 0.224 0.184c0.055 0.082 0.084 0.179 0.084 0.278 0 0.133-0.053 0.26-0.146 0.354s-0.221 0.146-0.354 0.146z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 15.5c-0.601-0.003-1.192 0.151-1.716 0.445s-0.962 0.72-1.272 1.235c-0.069 0.113-0.090 0.249-0.058 0.378s0.113 0.24 0.226 0.309 0.249 0.090 0.378 0.058c0.129-0.032 0.24-0.113 0.309-0.226 0.223-0.366 0.536-0.669 0.909-0.879s0.795-0.32 1.223-0.32c0.428 0 0.85 0.11 1.223 0.32s0.687 0.513 0.909 0.879c0.069 0.113 0.18 0.195 0.309 0.226s0.265 0.011 0.378-0.058 0.195-0.18 0.226-0.309c0.032-0.129 0.011-0.265-0.058-0.378-0.31-0.515-0.748-0.941-1.272-1.235s-1.115-0.448-1.716-0.445z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 13.5c-0.854-0.003-1.697 0.195-2.462 0.577s-1.428 0.938-1.938 1.623c-0.080 0.106-0.114 0.239-0.095 0.371s0.089 0.25 0.195 0.329 0.239 0.114 0.371 0.095c0.131-0.019 0.25-0.089 0.329-0.195 0.419-0.559 0.963-1.012 1.588-1.325s1.314-0.475 2.012-0.475 1.388 0.163 2.012 0.475c0.625 0.312 1.168 0.766 1.588 1.325 0.039 0.052 0.089 0.097 0.145 0.13s0.119 0.055 0.184 0.065c0.065 0.009 0.131 0.006 0.195-0.011s0.123-0.045 0.176-0.084 0.097-0.089 0.13-0.145c0.033-0.056 0.055-0.119 0.065-0.184s0.006-0.131-0.011-0.195c-0.016-0.064-0.045-0.123-0.084-0.176-0.51-0.685-1.174-1.241-1.938-1.623s-1.607-0.58-2.462-0.577z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 12.5c0.964-0.002 1.917 0.213 2.788 0.627s1.638 1.019 2.244 1.768c0.041 0.051 0.093 0.093 0.15 0.124s0.121 0.051 0.186 0.057c0.065 0.007 0.131 0.001 0.194-0.018s0.122-0.050 0.172-0.091 0.093-0.092 0.124-0.15c0.031-0.058 0.051-0.121 0.058-0.187s0.001-0.131-0.018-0.194c-0.019-0.063-0.050-0.122-0.091-0.172-0.702-0.864-1.587-1.56-2.592-2.038s-2.103-0.726-3.216-0.726c-1.113 0-2.211 0.248-3.216 0.726s-1.89 1.175-2.592 2.038c-0.084 0.103-0.123 0.235-0.109 0.367s0.079 0.253 0.182 0.337c0.103 0.084 0.235 0.123 0.367 0.109s0.253-0.079 0.337-0.182c0.607-0.75 1.374-1.354 2.244-1.768s1.823-0.629 2.788-0.627z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.474 16.5h2.575c0.124 0.607 0.469 1.146 0.968 1.514s1.117 0.536 1.733 0.474c0.616-0.062 1.188-0.351 1.603-0.811s0.645-1.057 0.645-1.677-0.23-1.217-0.645-1.677c-0.416-0.46-0.987-0.748-1.603-0.811s-1.234 0.107-1.733 0.474-0.844 0.907-0.968 1.514h-2.575c-0.11-1.904-0.861-3.714-2.13-5.137l3.206-3.207c0.806 0.627 1.821 0.922 2.837 0.827s1.959-0.575 2.634-1.34c0.676-0.766 1.034-1.76 1.002-2.78s-0.451-1.991-1.173-2.712c-0.722-0.722-1.692-1.142-2.712-1.173s-2.015 0.327-2.78 1.002c-0.766 0.676-1.245 1.618-1.34 2.634s0.2 2.031 0.827 2.837l-3.206 3.207c-1.423-1.27-3.234-2.021-5.137-2.131v-2.575c0.607-0.124 1.146-0.469 1.514-0.968s0.536-1.117 0.474-1.733c-0.062-0.616-0.351-1.188-0.811-1.603s-1.057-0.646-1.677-0.646c-0.62 0-1.217 0.23-1.677 0.646s-0.748 0.987-0.811 1.603c-0.062 0.616 0.107 1.234 0.474 1.733s0.907 0.844 1.514 0.968v2.576c-1.904 0.11-3.714 0.861-5.137 2.13l-3.207-3.206c0.627-0.806 0.922-1.821 0.827-2.837s-0.575-1.959-1.34-2.634c-0.766-0.676-1.76-1.034-2.78-1.002s-1.991 0.451-2.712 1.173c-0.722 0.722-1.142 1.692-1.173 2.712s0.327 2.015 1.002 2.78c0.676 0.766 1.618 1.245 2.634 1.34s2.031-0.2 2.837-0.827l3.207 3.207c-1.27 1.423-2.021 3.234-2.131 5.138h-2.575c-0.124-0.607-0.469-1.146-0.968-1.514s-1.117-0.536-1.733-0.474c-0.616 0.062-1.188 0.351-1.603 0.811s-0.646 1.057-0.646 1.677c0 0.62 0.23 1.217 0.646 1.677s0.987 0.748 1.603 0.811c0.616 0.062 1.234-0.107 1.733-0.474s0.844-0.907 0.968-1.514h2.576c0.11 1.904 0.861 3.714 2.13 5.137l-3.206 3.206c-0.806-0.627-1.821-0.922-2.837-0.827s-1.959 0.575-2.634 1.34c-0.676 0.766-1.034 1.76-1.002 2.78s0.451 1.991 1.173 2.712c0.722 0.722 1.692 1.142 2.712 1.173s2.015-0.326 2.78-1.002c0.766-0.676 1.245-1.617 1.34-2.634s-0.2-2.031-0.827-2.837l3.207-3.206c1.423 1.27 3.234 2.021 5.138 2.131v2.575c-0.607 0.124-1.146 0.469-1.514 0.968s-0.536 1.117-0.474 1.733c0.062 0.616 0.351 1.188 0.811 1.603s1.057 0.645 1.677 0.645 1.217-0.23 1.677-0.645c0.46-0.416 0.748-0.987 0.811-1.603s-0.107-1.234-0.474-1.733-0.907-0.844-1.514-0.968v-2.575c1.904-0.11 3.714-0.861 5.137-2.13l3.207 3.206c-0.627 0.806-0.922 1.821-0.827 2.837s0.575 1.959 1.34 2.634c0.766 0.676 1.76 1.034 2.78 1.002s1.991-0.451 2.712-1.173c0.722-0.722 1.142-1.692 1.173-2.712s-0.326-2.015-1.002-2.78c-0.676-0.766-1.617-1.245-2.634-1.34s-2.031 0.2-2.837 0.827l-3.206-3.206c1.27-1.423 2.021-3.234 2.131-5.137zM29.5 14.5c0.297 0 0.587 0.088 0.833 0.253s0.439 0.399 0.552 0.673c0.114 0.274 0.143 0.576 0.085 0.867s-0.201 0.558-0.41 0.768c-0.21 0.21-0.477 0.353-0.768 0.41s-0.593 0.028-0.867-0.085c-0.274-0.113-0.508-0.306-0.673-0.552s-0.253-0.537-0.253-0.833c0-0.398 0.158-0.779 0.439-1.061s0.663-0.439 1.061-0.439zM28 1c0.593 0 1.173 0.176 1.667 0.506s0.878 0.798 1.105 1.346 0.287 1.151 0.171 1.733c-0.116 0.582-0.401 1.117-0.821 1.536s-0.954 0.705-1.536 0.821c-0.582 0.116-1.185 0.056-1.733-0.171s-1.017-0.612-1.346-1.105c-0.33-0.493-0.506-1.073-0.506-1.667 0.001-0.795 0.317-1.558 0.88-2.12s1.325-0.879 2.12-0.88zM14.5 2.5c0-0.297 0.088-0.587 0.253-0.833s0.399-0.439 0.673-0.552c0.274-0.114 0.576-0.143 0.867-0.085s0.558 0.201 0.768 0.411c0.21 0.21 0.353 0.477 0.41 0.768s0.028 0.593-0.085 0.867c-0.113 0.274-0.306 0.508-0.552 0.673s-0.537 0.253-0.833 0.253c-0.398 0-0.779-0.158-1.061-0.439s-0.439-0.663-0.439-1.061zM1 4c0-0.593 0.176-1.173 0.506-1.667s0.798-0.878 1.346-1.105c0.548-0.227 1.151-0.286 1.733-0.171s1.117 0.401 1.536 0.821c0.42 0.42 0.705 0.954 0.821 1.536s0.056 1.185-0.171 1.733c-0.227 0.548-0.612 1.017-1.105 1.346s-1.073 0.506-1.667 0.506c-0.795-0.001-1.558-0.317-2.12-0.88s-0.879-1.325-0.88-2.12zM2.5 17.5c-0.297 0-0.587-0.088-0.833-0.253s-0.439-0.399-0.552-0.673c-0.114-0.274-0.143-0.576-0.085-0.867s0.201-0.558 0.411-0.768c0.21-0.21 0.477-0.353 0.768-0.411s0.593-0.028 0.867 0.085c0.274 0.114 0.508 0.306 0.673 0.552s0.253 0.537 0.253 0.833c0 0.398-0.158 0.779-0.439 1.061s-0.663 0.439-1.061 0.439zM16 8.5c1.483 0 2.933 0.44 4.167 1.264s2.195 1.995 2.762 3.366c0.568 1.37 0.716 2.878 0.427 4.333s-1.004 2.791-2.053 3.84c-1.049 1.049-2.385 1.763-3.84 2.053s-2.963 0.141-4.333-0.427c-1.37-0.568-2.542-1.529-3.366-2.762s-1.264-2.683-1.264-4.167c0.002-1.988 0.793-3.895 2.199-5.301s3.312-2.197 5.301-2.199zM4 31c-0.593 0-1.173-0.176-1.667-0.506s-0.878-0.798-1.105-1.346-0.286-1.151-0.171-1.733c0.116-0.582 0.401-1.116 0.821-1.536s0.954-0.705 1.536-0.821c0.582-0.116 1.185-0.056 1.733 0.171s1.017 0.612 1.346 1.105c0.33 0.493 0.506 1.073 0.506 1.667-0.001 0.795-0.317 1.558-0.88 2.12s-1.325 0.879-2.12 0.88zM17.5 29.5c0 0.297-0.088 0.587-0.253 0.833s-0.399 0.439-0.673 0.552c-0.274 0.114-0.576 0.143-0.867 0.085s-0.558-0.201-0.768-0.41c-0.21-0.21-0.353-0.477-0.411-0.768s-0.028-0.593 0.085-0.867c0.114-0.274 0.306-0.508 0.552-0.673s0.537-0.253 0.833-0.253c0.398 0 0.779 0.158 1.061 0.439s0.439 0.663 0.439 1.061zM31 28c0 0.593-0.176 1.173-0.506 1.667s-0.798 0.878-1.346 1.105-1.151 0.287-1.733 0.171c-0.582-0.116-1.116-0.401-1.536-0.821s-0.705-0.954-0.821-1.536c-0.116-0.582-0.056-1.185 0.171-1.733s0.612-1.017 1.105-1.346c0.493-0.33 1.073-0.506 1.667-0.506 0.795 0.001 1.558 0.317 2.12 0.88s0.879 1.325 0.88 2.12z"></path>
</symbol>
<symbol id="icon-IOT" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 17.5c-0.297 0-0.587 0.088-0.833 0.253s-0.439 0.399-0.552 0.673c-0.114 0.274-0.143 0.576-0.085 0.867s0.201 0.558 0.411 0.768c0.21 0.21 0.477 0.353 0.768 0.41s0.593 0.028 0.867-0.085c0.274-0.113 0.508-0.306 0.673-0.552s0.253-0.537 0.253-0.833c0-0.398-0.158-0.779-0.439-1.061s-0.663-0.439-1.061-0.439zM16 19.5c-0.099 0-0.196-0.029-0.278-0.084s-0.146-0.133-0.184-0.224c-0.038-0.091-0.048-0.192-0.028-0.289s0.067-0.186 0.137-0.256 0.159-0.118 0.256-0.137c0.097-0.019 0.198-0.009 0.289 0.028s0.169 0.102 0.224 0.184c0.055 0.082 0.084 0.179 0.084 0.278 0 0.133-0.053 0.26-0.146 0.354s-0.221 0.146-0.354 0.146z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 15.5c-0.601-0.003-1.192 0.151-1.716 0.445s-0.962 0.72-1.272 1.235c-0.069 0.113-0.090 0.249-0.058 0.378s0.113 0.24 0.226 0.309 0.249 0.090 0.378 0.058c0.129-0.032 0.24-0.113 0.309-0.226 0.223-0.366 0.536-0.669 0.909-0.879s0.795-0.32 1.223-0.32c0.428 0 0.85 0.11 1.223 0.32s0.687 0.513 0.909 0.879c0.069 0.113 0.18 0.195 0.309 0.226s0.265 0.011 0.378-0.058 0.195-0.18 0.226-0.309c0.032-0.129 0.011-0.265-0.058-0.378-0.31-0.515-0.748-0.941-1.272-1.235s-1.115-0.448-1.716-0.445z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 13.5c-0.854-0.003-1.697 0.195-2.462 0.577s-1.428 0.938-1.938 1.623c-0.080 0.106-0.114 0.239-0.095 0.371s0.089 0.25 0.195 0.329 0.239 0.114 0.371 0.095c0.131-0.019 0.25-0.089 0.329-0.195 0.419-0.559 0.963-1.012 1.588-1.325s1.314-0.475 2.012-0.475 1.388 0.163 2.012 0.475c0.625 0.312 1.168 0.766 1.588 1.325 0.039 0.052 0.089 0.097 0.145 0.13s0.119 0.055 0.184 0.065c0.065 0.009 0.131 0.006 0.195-0.011s0.123-0.045 0.176-0.084 0.097-0.089 0.13-0.145c0.033-0.056 0.055-0.119 0.065-0.184s0.006-0.131-0.011-0.195c-0.016-0.064-0.045-0.123-0.084-0.176-0.51-0.685-1.174-1.241-1.938-1.623s-1.607-0.58-2.462-0.577z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 12.5c0.964-0.002 1.917 0.213 2.788 0.627s1.638 1.019 2.244 1.768c0.041 0.051 0.093 0.093 0.15 0.124s0.121 0.051 0.186 0.057 0.131 0.001 0.194-0.018c0.063-0.019 0.122-0.050 0.172-0.091s0.093-0.092 0.124-0.15c0.031-0.058 0.051-0.121 0.058-0.187s0.001-0.131-0.018-0.194c-0.019-0.063-0.050-0.122-0.091-0.172-0.702-0.864-1.587-1.56-2.592-2.038s-2.103-0.726-3.216-0.726c-1.113 0-2.211 0.248-3.216 0.726s-1.89 1.175-2.592 2.038c-0.084 0.103-0.123 0.235-0.109 0.367s0.079 0.253 0.182 0.337c0.103 0.084 0.235 0.123 0.367 0.109s0.253-0.079 0.337-0.182c0.607-0.75 1.374-1.354 2.244-1.768s1.823-0.629 2.788-0.627z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.474 16.5h2.575c0.124 0.607 0.469 1.146 0.968 1.514s1.117 0.536 1.733 0.474c0.616-0.062 1.188-0.351 1.603-0.811s0.645-1.057 0.645-1.677-0.23-1.217-0.645-1.677c-0.416-0.46-0.987-0.748-1.603-0.811s-1.234 0.107-1.733 0.474-0.844 0.907-0.968 1.514h-2.575c-0.11-1.904-0.861-3.714-2.13-5.137l3.206-3.207c0.806 0.627 1.821 0.922 2.837 0.827s1.959-0.575 2.634-1.34c0.676-0.766 1.034-1.76 1.002-2.78s-0.451-1.991-1.173-2.712c-0.722-0.722-1.692-1.142-2.712-1.173s-2.015 0.327-2.78 1.002c-0.766 0.676-1.245 1.618-1.34 2.634s0.2 2.031 0.827 2.837l-3.206 3.207c-1.423-1.27-3.234-2.021-5.137-2.131v-2.575c0.607-0.124 1.146-0.469 1.514-0.968s0.536-1.117 0.474-1.733c-0.062-0.616-0.351-1.188-0.811-1.603s-1.057-0.646-1.677-0.646c-0.62 0-1.217 0.23-1.677 0.646s-0.748 0.987-0.811 1.603c-0.062 0.616 0.107 1.234 0.474 1.733s0.907 0.844 1.514 0.968v2.576c-1.904 0.11-3.714 0.861-5.137 2.13l-3.207-3.206c0.627-0.806 0.922-1.821 0.827-2.837s-0.575-1.959-1.34-2.634c-0.766-0.676-1.76-1.034-2.78-1.002s-1.991 0.451-2.712 1.173c-0.722 0.722-1.142 1.692-1.173 2.712s0.327 2.015 1.002 2.78c0.676 0.766 1.618 1.245 2.634 1.34s2.031-0.2 2.837-0.827l3.207 3.207c-1.27 1.423-2.021 3.234-2.131 5.138h-2.575c-0.124-0.607-0.469-1.146-0.968-1.514s-1.117-0.536-1.733-0.474c-0.616 0.062-1.188 0.351-1.603 0.811s-0.646 1.057-0.646 1.677c0 0.62 0.23 1.217 0.646 1.677s0.987 0.748 1.603 0.811c0.616 0.062 1.234-0.107 1.733-0.474s0.844-0.907 0.968-1.514h2.576c0.11 1.904 0.861 3.714 2.13 5.137l-3.206 3.206c-0.806-0.627-1.821-0.922-2.837-0.827s-1.959 0.575-2.634 1.34c-0.676 0.766-1.034 1.76-1.002 2.78s0.451 1.991 1.173 2.712c0.722 0.722 1.692 1.142 2.712 1.173s2.015-0.326 2.78-1.002c0.766-0.676 1.245-1.617 1.34-2.634s-0.2-2.031-0.827-2.837l3.207-3.206c1.423 1.27 3.234 2.021 5.138 2.131v2.575c-0.607 0.124-1.146 0.469-1.514 0.968s-0.536 1.117-0.474 1.733c0.062 0.616 0.351 1.188 0.811 1.603s1.057 0.646 1.677 0.646 1.217-0.23 1.677-0.646c0.46-0.415 0.748-0.987 0.811-1.603s-0.107-1.234-0.474-1.733-0.907-0.844-1.514-0.968v-2.575c1.904-0.11 3.714-0.861 5.137-2.13l3.207 3.206c-0.627 0.806-0.922 1.821-0.827 2.837s0.575 1.959 1.34 2.634c0.766 0.676 1.76 1.034 2.78 1.002s1.991-0.451 2.712-1.173c0.722-0.722 1.142-1.692 1.173-2.712s-0.326-2.015-1.002-2.78c-0.676-0.766-1.617-1.245-2.634-1.34s-2.031 0.2-2.837 0.827l-3.206-3.206c1.27-1.423 2.021-3.234 2.131-5.137zM29.5 14.5c0.297 0 0.587 0.088 0.833 0.253s0.439 0.399 0.552 0.673c0.114 0.274 0.143 0.576 0.085 0.867s-0.201 0.558-0.41 0.768c-0.21 0.21-0.477 0.353-0.768 0.41s-0.593 0.028-0.867-0.085c-0.274-0.113-0.508-0.306-0.673-0.552s-0.253-0.537-0.253-0.833c0-0.398 0.158-0.779 0.439-1.061s0.663-0.439 1.061-0.439zM28 1c0.593 0 1.173 0.176 1.667 0.506s0.878 0.798 1.105 1.346 0.287 1.151 0.171 1.733c-0.116 0.582-0.401 1.117-0.821 1.536s-0.954 0.705-1.536 0.821c-0.582 0.116-1.185 0.056-1.733-0.171s-1.017-0.612-1.346-1.105c-0.33-0.493-0.506-1.073-0.506-1.667 0.001-0.795 0.317-1.558 0.88-2.12s1.325-0.879 2.12-0.88zM14.5 2.5c0-0.297 0.088-0.587 0.253-0.833s0.399-0.439 0.673-0.552c0.274-0.114 0.576-0.143 0.867-0.085s0.558 0.201 0.768 0.411c0.21 0.21 0.353 0.477 0.41 0.768s0.028 0.593-0.085 0.867c-0.113 0.274-0.306 0.508-0.552 0.673s-0.537 0.253-0.833 0.253c-0.398 0-0.779-0.158-1.061-0.439s-0.439-0.663-0.439-1.061zM1 4c0-0.593 0.176-1.173 0.506-1.667s0.798-0.878 1.346-1.105c0.548-0.227 1.151-0.286 1.733-0.171s1.117 0.401 1.536 0.821c0.42 0.42 0.705 0.954 0.821 1.536s0.056 1.185-0.171 1.733c-0.227 0.548-0.612 1.017-1.105 1.346s-1.073 0.506-1.667 0.506c-0.795-0.001-1.558-0.317-2.12-0.88s-0.879-1.325-0.88-2.12zM2.5 17.5c-0.297 0-0.587-0.088-0.833-0.253s-0.439-0.399-0.552-0.673c-0.114-0.274-0.143-0.576-0.085-0.867s0.201-0.558 0.411-0.768c0.21-0.21 0.477-0.353 0.768-0.411s0.593-0.028 0.867 0.085c0.274 0.114 0.508 0.306 0.673 0.552s0.253 0.537 0.253 0.833c0 0.398-0.158 0.779-0.439 1.061s-0.663 0.439-1.061 0.439zM16 8.5c1.483 0 2.933 0.44 4.167 1.264s2.195 1.995 2.762 3.366c0.568 1.37 0.716 2.878 0.427 4.333s-1.004 2.791-2.053 3.84c-1.049 1.049-2.385 1.763-3.84 2.053s-2.963 0.141-4.333-0.427c-1.37-0.568-2.542-1.529-3.366-2.762s-1.264-2.683-1.264-4.167c0.002-1.988 0.793-3.895 2.199-5.301s3.312-2.197 5.301-2.199zM4 31c-0.593 0-1.173-0.176-1.667-0.506s-0.878-0.798-1.105-1.346-0.286-1.151-0.171-1.733c0.116-0.582 0.401-1.116 0.821-1.536s0.954-0.705 1.536-0.821c0.582-0.116 1.185-0.056 1.733 0.171s1.017 0.612 1.346 1.105c0.33 0.493 0.506 1.073 0.506 1.667-0.001 0.795-0.317 1.558-0.88 2.12s-1.325 0.879-2.12 0.88zM17.5 29.5c0 0.297-0.088 0.587-0.253 0.833s-0.399 0.439-0.673 0.552c-0.274 0.114-0.576 0.143-0.867 0.085s-0.558-0.201-0.768-0.41c-0.21-0.21-0.353-0.477-0.411-0.768s-0.028-0.593 0.085-0.867c0.114-0.274 0.306-0.508 0.552-0.673s0.537-0.253 0.833-0.253c0.398 0 0.779 0.158 1.061 0.439s0.439 0.663 0.439 1.061zM31 28c0 0.593-0.176 1.173-0.506 1.667s-0.798 0.878-1.346 1.105-1.151 0.287-1.733 0.171c-0.582-0.116-1.116-0.401-1.536-0.821s-0.705-0.954-0.821-1.536c-0.116-0.582-0.056-1.185 0.171-1.733s0.612-1.017 1.105-1.346c0.493-0.33 1.073-0.506 1.667-0.506 0.795 0.001 1.558 0.317 2.12 0.88s0.879 1.325 0.88 2.12z"></path>
</symbol>
	
	<symbol id="icon-online-seminar" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M7.492 23.544c-0.64 0-1.266-0.19-1.798-0.545s-0.947-0.861-1.192-1.452c-0.245-0.591-0.309-1.242-0.184-1.87s0.433-1.204 0.886-1.657c0.453-0.453 1.029-0.761 1.657-0.886s1.278-0.061 1.87 0.184 1.097 0.66 1.452 1.192c0.356 0.532 0.545 1.158 0.545 1.798-0.001 0.858-0.342 1.68-0.949 2.287s-1.429 0.948-2.287 0.949zM7.492 17.973c-0.462 0-0.914 0.137-1.298 0.394s-0.684 0.622-0.86 1.048-0.223 0.897-0.133 1.35c0.090 0.453 0.313 0.869 0.639 1.196s0.743 0.549 1.196 0.639c0.453 0.090 0.923 0.044 1.35-0.133s0.792-0.476 1.048-0.86c0.257-0.384 0.394-0.836 0.394-1.298-0-0.619-0.247-1.213-0.685-1.651s-1.032-0.684-1.651-0.685z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M15.976 23.544c-0.64 0-1.266-0.19-1.798-0.545s-0.947-0.861-1.192-1.452c-0.245-0.591-0.309-1.242-0.184-1.87s0.433-1.204 0.886-1.657c0.453-0.453 1.029-0.761 1.657-0.886s1.278-0.061 1.87 0.184 1.097 0.66 1.452 1.192c0.356 0.532 0.545 1.158 0.545 1.798-0.001 0.858-0.342 1.68-0.949 2.287s-1.429 0.948-2.287 0.949zM15.976 17.973c-0.462 0-0.914 0.137-1.298 0.394s-0.684 0.622-0.86 1.048-0.223 0.897-0.133 1.35c0.090 0.453 0.313 0.869 0.639 1.196s0.743 0.549 1.196 0.639c0.453 0.090 0.923 0.044 1.35-0.133s0.792-0.476 1.048-0.86c0.257-0.384 0.394-0.836 0.394-1.298 0-0.62-0.246-1.214-0.684-1.652s-1.032-0.684-1.652-0.684z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M24.46 23.544c-0.64 0-1.266-0.19-1.798-0.545s-0.947-0.861-1.192-1.452c-0.245-0.591-0.309-1.242-0.184-1.87s0.433-1.204 0.886-1.657c0.453-0.453 1.029-0.761 1.657-0.886s1.278-0.061 1.87 0.184 1.097 0.66 1.452 1.192c0.356 0.532 0.545 1.158 0.545 1.798-0.001 0.858-0.342 1.68-0.949 2.287s-1.429 0.948-2.287 0.949zM24.46 17.973c-0.462 0-0.914 0.137-1.298 0.394s-0.684 0.622-0.86 1.048-0.223 0.897-0.133 1.35c0.090 0.453 0.313 0.869 0.639 1.196s0.743 0.549 1.196 0.639c0.453 0.090 0.923 0.044 1.35-0.133s0.792-0.476 1.048-0.86c0.257-0.384 0.394-0.836 0.394-1.298 0-0.62-0.246-1.214-0.684-1.652s-1.032-0.684-1.652-0.684z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M11.573 27.273h-8.208c-0.163-0-0.319-0.065-0.435-0.18s-0.18-0.272-0.18-0.435v-1.264c0.001-0.73 0.291-1.431 0.808-1.947s1.216-0.807 1.947-0.808h3.929c0.731 0.001 1.431 0.291 1.948 0.808s0.807 1.217 0.808 1.948v1.264c-0 0.163-0.065 0.319-0.18 0.435s-0.272 0.18-0.435 0.18zM3.65 26.372h7.637v-0.979c0-0.492-0.196-0.964-0.544-1.312s-0.82-0.544-1.312-0.544h-3.927c-0.492 0-0.964 0.196-1.312 0.544s-0.544 0.82-0.544 1.312l0.002 0.979z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M20.104 27.273h-8.208c-0.163-0-0.319-0.065-0.435-0.18s-0.18-0.272-0.181-0.435v-1.264c0.001-0.731 0.291-1.431 0.808-1.948s1.217-0.807 1.948-0.808h3.927c0.731 0.001 1.431 0.291 1.948 0.808s0.807 1.217 0.808 1.948v1.264c-0 0.163-0.065 0.319-0.181 0.435s-0.272 0.18-0.435 0.18zM12.181 26.372h7.637v-0.979c0-0.492-0.196-0.964-0.544-1.312s-0.82-0.544-1.312-0.544h-3.926c-0.492 0-0.964 0.196-1.312 0.544s-0.544 0.82-0.544 1.312l0.001 0.979z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M28.635 27.273h-8.208c-0.163-0-0.319-0.065-0.435-0.18s-0.18-0.272-0.18-0.435v-1.264c0.001-0.731 0.291-1.431 0.808-1.948s1.217-0.807 1.948-0.808h3.929c0.731 0.001 1.431 0.291 1.948 0.808s0.807 1.217 0.808 1.948v1.264c-0 0.081-0.016 0.161-0.047 0.236s-0.076 0.142-0.134 0.2c-0.057 0.057-0.125 0.102-0.2 0.133s-0.155 0.047-0.236 0.047zM20.713 26.372h7.637v-0.979c0-0.492-0.196-0.964-0.544-1.312s-0.82-0.544-1.312-0.544h-3.926c-0.492 0-0.964 0.196-1.312 0.544s-0.544 0.82-0.544 1.312l0.001 0.979z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M10.336 13.872c-0.462 0-0.914-0.137-1.298-0.394s-0.684-0.621-0.86-1.048-0.223-0.897-0.133-1.35c0.090-0.453 0.313-0.869 0.639-1.196s0.743-0.549 1.196-0.639c0.453-0.090 0.923-0.044 1.35 0.133s0.792 0.476 1.048 0.86c0.257 0.384 0.394 0.836 0.394 1.298 0 0.62-0.246 1.214-0.684 1.652s-1.032 0.684-1.652 0.684zM10.336 10.103c-0.284-0-0.561 0.084-0.797 0.242s-0.42 0.382-0.528 0.644c-0.109 0.262-0.137 0.55-0.082 0.829s0.192 0.534 0.392 0.734 0.456 0.337 0.734 0.393c0.278 0.055 0.567 0.027 0.829-0.082s0.486-0.292 0.644-0.528c0.158-0.236 0.242-0.513 0.242-0.797-0-0.38-0.152-0.745-0.42-1.014s-0.633-0.42-1.013-0.421z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M13.003 15.227c-0.059 0-0.118-0.012-0.172-0.034s-0.104-0.056-0.146-0.098c-0.042-0.042-0.075-0.091-0.098-0.146s-0.034-0.113-0.034-0.172v-0.697c0-0.055-0.022-0.109-0.061-0.148s-0.092-0.061-0.148-0.061h-4.017c-0.028 0-0.055 0.006-0.080 0.016s-0.049 0.026-0.068 0.046c-0.019 0.019-0.035 0.042-0.045 0.068s-0.016 0.052-0.016 0.080v0.696c-0.003 0.117-0.052 0.229-0.136 0.311s-0.197 0.128-0.314 0.128-0.23-0.046-0.314-0.128c-0.084-0.082-0.133-0.193-0.136-0.311v-0.696c0-0.294 0.117-0.577 0.325-0.785s0.49-0.325 0.785-0.325h4.017c0.294 0 0.576 0.117 0.784 0.326s0.325 0.49 0.325 0.785v0.696c0 0.059-0.011 0.118-0.034 0.173s-0.056 0.104-0.098 0.146c-0.042 0.042-0.092 0.075-0.146 0.098s-0.113 0.034-0.172 0.034z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M22.49 8.621c-0.119 0-0.234-0.047-0.319-0.131s-0.132-0.199-0.133-0.318c-0-0.119 0.047-0.234 0.131-0.319s0.199-0.132 0.318-0.133c1.171-0.005 1.584-0.008 1.76-0.009h0.31c0.177 0 0.591 0.004 1.763 0.009 0.119 0 0.234 0.047 0.318 0.132s0.132 0.199 0.132 0.318c0 0.119-0.047 0.234-0.132 0.318s-0.199 0.132-0.318 0.132c-1.173-0.004-1.589-0.007-1.766-0.009-0.149 0-0.149 0-0.297 0-0.177 0-0.591 0.004-1.763 0.009h-0.004z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M19.971 8.621c-0.098-0-0.194-0.033-0.272-0.092s-0.135-0.143-0.161-0.238c-0.026-0.095-0.021-0.195 0.015-0.287s0.101-0.168 0.185-0.219c0.075-0.046 0.162-0.072 0.25-0.074h0.113c0.062 0.001 0.124 0.014 0.181 0.039s0.108 0.061 0.151 0.107c0.062 0.064 0.103 0.144 0.119 0.231s0.006 0.177-0.028 0.258c-0.035 0.081-0.092 0.151-0.166 0.2s-0.16 0.075-0.249 0.075h-0.013l-0.053-0.002-0.056 0.002h-0.016z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M22.427 12.751c-0.117-0.003-0.229-0.052-0.311-0.136s-0.128-0.197-0.128-0.314c-0-0.117 0.045-0.23 0.127-0.315s0.193-0.133 0.311-0.137c1.171-0.004 1.584-0.007 1.76-0.009h0.31c0.177 0 0.591 0.004 1.763 0.009 0.117 0.003 0.229 0.052 0.311 0.137s0.127 0.197 0.127 0.315c-0 0.117-0.046 0.23-0.128 0.314s-0.194 0.133-0.311 0.136h-0.002c-1.173-0.004-1.589-0.008-1.766-0.009-0.148 0-0.148 0-0.297 0-0.177 0-0.591 0.004-1.763 0.009h-0.002z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M20.048 12.751h-0.016l-0.053-0.002-0.055 0.002c-0.1 0.003-0.198-0.026-0.278-0.085s-0.14-0.142-0.168-0.237c-0.028-0.096-0.024-0.198 0.012-0.291s0.102-0.171 0.187-0.223c0.075-0.047 0.161-0.072 0.25-0.074h0.058c0 0 0.040 0 0.055 0 0.062 0.001 0.124 0.014 0.181 0.039s0.109 0.062 0.151 0.107c0.061 0.064 0.103 0.144 0.119 0.231s0.006 0.177-0.028 0.258c-0.035 0.081-0.092 0.151-0.166 0.2s-0.16 0.075-0.248 0.075l0-0z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M28.687 16.445h-11.712c-0.119 0-0.234-0.047-0.318-0.132s-0.132-0.199-0.132-0.318v-10.816c0-0.119 0.047-0.234 0.132-0.318s0.199-0.132 0.318-0.132h11.712c0.059-0 0.118 0.012 0.172 0.034s0.104 0.056 0.146 0.098c0.042 0.042 0.075 0.091 0.098 0.146s0.034 0.113 0.034 0.172v10.816c0 0.059-0.012 0.118-0.034 0.172s-0.056 0.104-0.098 0.146c-0.042 0.042-0.091 0.075-0.146 0.098s-0.113 0.034-0.172 0.034zM17.428 15.544h10.81v-9.917h-10.81v9.917z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M5.86 18.501c-0.059 0-0.118-0.012-0.172-0.034s-0.104-0.056-0.146-0.098c-0.042-0.042-0.075-0.091-0.098-0.146s-0.034-0.113-0.034-0.172v-3.274c0-0.12 0.047-0.234 0.132-0.319s0.199-0.132 0.319-0.132h8.681c0.12 0 0.234 0.047 0.319 0.132s0.132 0.199 0.132 0.319v3.143c-0.003 0.117-0.052 0.229-0.136 0.311s-0.197 0.128-0.314 0.128-0.23-0.046-0.314-0.128c-0.084-0.082-0.133-0.193-0.136-0.311v-2.693h-7.78v2.824c0 0.119-0.047 0.234-0.132 0.318s-0.199 0.132-0.318 0.132z"></path>
</symbol>
<symbol id="icon-knowledge-1" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M28.060 15.953l-1.535-1.535c-0.843-0.843-1.308-1.965-1.308-3.158 0-2.964-1.306-5.751-3.582-7.648-1.015-0.846-2.161-1.503-3.404-1.953-1.24-0.448-2.536-0.675-3.855-0.675h-0.26c-2.537 0-4.996 0.909-6.922 2.561-2.509 2.15-3.948 5.279-3.948 8.583 0 1.832 0.452 3.657 1.307 5.277l2.458 4.655c0.817 1.547 1.248 3.289 1.248 5.039v3.293c0 0.327 0.265 0.592 0.592 0.592s0.592-0.265 0.592-0.592v-3.293c0-1.941-0.479-3.875-1.385-5.591l-2.457-4.655c-0.766-1.451-1.171-3.084-1.171-4.725 0-2.958 1.288-5.759 3.535-7.684 1.712-1.468 3.897-2.276 6.152-2.276h0.26c1.181 0 2.342 0.203 3.452 0.605 1.113 0.403 2.139 0.991 3.049 1.749 2.006 1.671 3.156 4.128 3.156 6.739 0 1.509 0.588 2.928 1.654 3.995l1.535 1.535c0.013 0.013 0.047 0.047 0.022 0.11s-0.074 0.062-0.093 0.062h-1.59c-0.327 0-0.592 0.265-0.592 0.592v5.88c0 0.492-0.192 0.955-0.54 1.303s-0.811 0.54-1.303 0.54h-0.749c-1.425 0-2.584 1.159-2.584 2.584v2.532c0 0.327 0.265 0.592 0.592 0.592s0.592-0.265 0.592-0.592v-2.532c0-0.772 0.628-1.4 1.4-1.4h0.749c0.808 0 1.569-0.315 2.14-0.886s0.887-1.332 0.887-2.141v-5.288h0.998c0.521 0 0.987-0.311 1.186-0.793s0.090-1.031-0.278-1.399z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M21.565 13.078c-0.112-0.141-0.283-0.223-0.463-0.223h-0.017c-0.487 0-0.884-0.396-0.884-0.884v-0.030c0-0.487 0.396-0.883 0.884-0.883h0.063c0.175 0 0.343-0.078 0.455-0.213s0.16-0.313 0.128-0.486c-0.001-0.004-0.002-0.008-0.002-0.012-0.311-1.528-1.082-2.901-2.228-3.973-0.005-0.004-0.009-0.009-0.014-0.013-0.131-0.115-0.308-0.166-0.48-0.14-0.173 0.027-0.327 0.129-0.418 0.279-0.176 0.291-0.508 0.456-0.846 0.421-0.123-0.013-0.241-0.051-0.349-0.114l-0.027-0.016c-0.204-0.118-0.35-0.309-0.411-0.537s-0.030-0.466 0.088-0.67c0.002-0.003 0.004-0.007 0.006-0.011 0.083-0.15 0.096-0.329 0.037-0.49s-0.186-0.289-0.346-0.35c-0.009-0.003-0.018-0.007-0.027-0.010-0.751-0.245-1.535-0.37-2.33-0.37-0.733 0-1.458 0.106-2.156 0.316-0.167 0.050-0.305 0.173-0.374 0.333s-0.064 0.343 0.013 0.498c0.206 0.415 0.052 0.923-0.35 1.155l-0.028 0.016c-0.413 0.239-0.935 0.109-1.188-0.295-0.091-0.146-0.243-0.245-0.413-0.271-0.174-0.027-0.352 0.026-0.484 0.143-1.142 1.016-1.937 2.333-2.299 3.808-0.042 0.168-0.008 0.346 0.092 0.487s0.258 0.232 0.43 0.247c0.003 0 0.005 0 0.008 0.001 0.456 0.035 0.813 0.421 0.813 0.879v0.032c0 0.48-0.376 0.868-0.856 0.882-0.171 0.005-0.333 0.084-0.442 0.217-0.112 0.136-0.157 0.316-0.123 0.489 0.292 1.503 1.030 2.864 2.134 3.937 0.007 0.007 0.015 0.014 0.023 0.021 0.128 0.112 0.3 0.164 0.469 0.142s0.321-0.117 0.415-0.259c0.002-0.003 0.004-0.006 0.005-0.008 0.255-0.397 0.775-0.523 1.183-0.286l0.027 0.016c0.204 0.118 0.351 0.308 0.412 0.537s0.030 0.466-0.088 0.669l-0.010 0.016c-0.002 0.004-0.005 0.008-0.007 0.012-0.082 0.148-0.096 0.326-0.039 0.485s0.181 0.288 0.338 0.351c0.008 0.003 0.017 0.006 0.025 0.009 0.793 0.277 1.624 0.417 2.47 0.417 0.704 0 1.403-0.098 2.073-0.291 0.173-0.049 0.315-0.176 0.384-0.342s0.059-0.356-0.028-0.514c-0.002-0.003-0.004-0.007-0.006-0.010-0.242-0.421-0.097-0.961 0.324-1.204l0.027-0.016c0.204-0.118 0.442-0.149 0.67-0.088s0.419 0.207 0.537 0.412l0.036 0.061c0.003 0.004 0.005 0.009 0.007 0.013 0.091 0.149 0.244 0.25 0.416 0.277s0.348-0.025 0.479-0.139c1.191-1.037 2.012-2.393 2.375-3.927 0.040-0.175-0.002-0.36-0.115-0.501zM18.973 16.187c-0.237-0.21-0.521-0.364-0.836-0.448-0.534-0.143-1.091-0.070-1.569 0.206l-0.027 0.016c-0.756 0.437-1.132 1.283-1.010 2.098-0.377 0.069-0.76 0.104-1.147 0.104-0.511 0-1.016-0.061-1.508-0.181 0.053-0.296 0.041-0.602-0.039-0.901-0.143-0.533-0.485-0.979-0.963-1.255l-0.027-0.015c-0.736-0.425-1.626-0.349-2.27 0.133-0.579-0.678-1.004-1.464-1.253-2.317 0.77-0.3 1.307-1.046 1.307-1.924v-0.032c0-0.827-0.498-1.554-1.215-1.881 0.289-0.839 0.75-1.603 1.359-2.251 0.645 0.507 1.553 0.595 2.306 0.16l0.028-0.016c0.727-0.42 1.107-1.224 1.020-2.018 0.867-0.175 1.778-0.165 2.639 0.027-0.047 0.286-0.034 0.582 0.044 0.87 0.143 0.534 0.485 0.979 0.963 1.255l0.027 0.016c0.254 0.147 0.53 0.236 0.82 0.266 0.54 0.056 1.074-0.107 1.489-0.432 0.599 0.675 1.042 1.461 1.306 2.318-0.813 0.279-1.399 1.050-1.399 1.957v0.030c0 0.883 0.557 1.639 1.337 1.934-0.292 0.851-0.761 1.625-1.383 2.282z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M14.442 8.099c-0.009 0-0.019 0-0.029 0-0.327 0.002-0.59 0.269-0.587 0.596 0.003 0.325 0.267 0.588 0.592 0.588h0.005c0.665-0.005 1.292 0.249 1.759 0.716 0.957 0.957 0.957 2.513 0 3.47s-2.513 0.957-3.47 0c-0.459-0.459-0.714-1.068-0.719-1.717-0.002-0.325-0.267-0.587-0.592-0.587-0.002 0-0.003 0-0.005 0-0.327 0.002-0.59 0.269-0.587 0.596 0.007 0.961 0.385 1.865 1.065 2.545 0.709 0.709 1.64 1.063 2.572 1.063s1.863-0.354 2.572-1.063c1.418-1.418 1.418-3.726 0-5.144-0.686-0.686-1.6-1.063-2.576-1.063z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M12.321 10.289c0.027 0 0.053-0.002 0.080-0.005l0.022-0.003c0.324-0.044 0.551-0.342 0.507-0.666s-0.343-0.55-0.666-0.507l-0.022 0.003c-0.324 0.044-0.551 0.342-0.507 0.666 0.040 0.297 0.294 0.512 0.586 0.512z"></path>
</symbol>
<symbol id="icon-On-Demand-Video-Retrieval" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M31.375 3.313h-30.75c-0.345 0-0.625 0.28-0.625 0.625v21.084c0 0.345 0.28 0.625 0.625 0.625h10.883v1.844h-3.346c-0.345 0-0.625 0.28-0.625 0.625s0.28 0.625 0.625 0.625h15.676c0.345 0 0.625-0.28 0.625-0.625s-0.28-0.625-0.625-0.625h-3.346v-1.844h10.883c0.345 0 0.625-0.28 0.625-0.625v-8.042c0-0.345-0.28-0.625-0.625-0.625s-0.625 0.28-0.625 0.625v7.417h-29.5v-19.834h29.5v7.417c0 0.345 0.28 0.625 0.625 0.625s0.625-0.28 0.625-0.625v-8.042c0-0.345-0.28-0.625-0.625-0.625zM19.242 25.646v1.844h-6.484v-1.844h6.484z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M12.602 17.127c0.108 0 0.216-0.028 0.313-0.084l6.796-3.924c0.193-0.112 0.313-0.318 0.313-0.541s-0.119-0.43-0.313-0.541l-6.796-3.924c-0.194-0.112-0.432-0.112-0.625 0s-0.313 0.318-0.313 0.541v7.848c0 0.223 0.119 0.43 0.313 0.541 0.097 0.056 0.204 0.084 0.313 0.084zM13.227 9.737l4.921 2.842-4.921 2.841v-5.683z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M7.65 20.896c0 0.345 0.28 0.625 0.625 0.625h19.781c0.345 0 0.625-0.28 0.625-0.625s-0.28-0.625-0.625-0.625h-19.781c-0.345 0-0.625 0.28-0.625 0.625z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M3.15 19.162v3.469c0 0.345 0.28 0.625 0.625 0.625s0.625-0.28 0.625-0.625v-3.469c0-0.345-0.28-0.625-0.625-0.625s-0.625 0.28-0.625 0.625z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M5.4 19.162v3.469c0 0.345 0.28 0.625 0.625 0.625s0.625-0.28 0.625-0.625v-3.469c0-0.345-0.28-0.625-0.625-0.625s-0.625 0.28-0.625 0.625z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M31.375 13.854c-0.344 0-0.625 0.281-0.625 0.625s0.281 0.625 0.625 0.625 0.625-0.281 0.625-0.625c0-0.345-0.281-0.625-0.625-0.625z"></path>
</symbol>
<symbol id="icon-Revenue-Enhancement" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M4.8 21.333c-2.386 0-4.8 0.733-4.8 2.133v6.4c0 1.401 2.414 2.133 4.8 2.133s4.8-0.733 4.8-2.133v-6.4c0-1.401-2.414-2.133-4.8-2.133zM4.8 22.4c2.425 0 3.733 0.757 3.733 1.067s-1.308 1.067-3.733 1.067c-2.425 0-3.733-0.757-3.733-1.067s1.308-1.067 3.733-1.067zM4.8 30.933c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM4.8 28.8c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM4.8 26.667c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M16 17.067c-2.386 0-4.8 0.733-4.8 2.133v10.667c0 1.401 2.414 2.133 4.8 2.133s4.8-0.733 4.8-2.133v-10.667c0-1.401-2.414-2.133-4.8-2.133zM16 18.133c2.425 0 3.733 0.757 3.733 1.067s-1.308 1.067-3.733 1.067c-2.425 0-3.733-0.757-3.733-1.067s1.308-1.067 3.733-1.067zM16 30.933c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM16 28.8c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM16 26.667c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM16 24.533c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM16 22.4c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M27.2 10.667c-2.386 0-4.8 0.733-4.8 2.133v17.067c0 1.401 2.414 2.133 4.8 2.133s4.8-0.733 4.8-2.133v-17.067c0-1.401-2.414-2.133-4.8-2.133zM27.2 11.733c2.425 0 3.733 0.757 3.733 1.067s-1.308 1.067-3.733 1.067c-2.425 0-3.733-0.757-3.733-1.067s1.308-1.067 3.733-1.067zM27.2 30.933c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 28.8c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 26.667c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 24.533c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 22.4c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 20.267c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 18.133c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067zM27.2 16c-2.425 0-3.733-0.757-3.733-1.067v-0.747c1.172 0.529 2.448 0.785 3.733 0.747 1.285 0.038 2.562-0.217 3.733-0.747v0.747c0 0.309-1.308 1.067-3.733 1.067z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M26.133 0v1.067h4.046l-10.133 10.133h-11.18l-8.684 7.598 0.703 0.803 8.382-7.335h11.22l10.446-10.446v4.046h1.067v-5.867h-5.867z"></path>
</symbol>
<symbol id="icon-Skill-Development" viewBox="0 0 32 32">
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M8.974 17.635h16.293"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M8.974 20.655h16.293"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M8.974 23.675h16.293"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M8.974 26.696h16.293"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M25.267 11.451h-5.987"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M25.267 8.974h-5.987"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M25.779 3.205v-1.36c0-0.759-0.615-1.375-1.375-1.375h-19.545c-0.759 0-1.375 0.615-1.375 1.375v25.579c0 0.759 0.615 1.375 1.375 1.375h1.36"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M8.936 7.523v-0.367c0-0.534 0.433-0.966 0.966-0.966h4.93c0.534 0 0.966 0.433 0.966 0.966v6.113c0 0.499-0.378 0.91-0.864 0.961l-0 0c-0.007 0.001-0.013 0.001-0.020 0.002-0 0-0.001 0-0.001 0-0.013 0.001-0.026 0.002-0.039 0.002-0.001 0-0.001 0-0.002 0-0.006 0-0.013 0-0.019 0.001-0.001 0-0.001 0-0.002 0-0.006 0-0.013 0-0.019 0h-4.93c-0.007 0-0.013-0-0.019-0-0.001-0-0.001-0-0.002-0-0.006-0-0.013-0-0.019-0.001-0.001-0-0.001-0-0.002-0-0.013-0.001-0.026-0.001-0.039-0.002l-0.001-0c-0.007-0.001-0.013-0.001-0.020-0.002h-0c-0.486-0.051-0.864-0.462-0.864-0.961v-3.54M28.513 25.6v-21.021c0-0.759-0.615-1.375-1.375-1.375h-19.545c-0.759 0-1.375 0.615-1.375 1.375v25.579c0 0.759 0.615 1.375 1.375 1.375h19.545c0.759 0 1.375-0.615 1.375-1.375v-2.367"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M14.914 14.232c-0.013 0.001-0.026 0.002-0.039 0.002"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M9.82 14.232c-0.007-0.001-0.013-0.001-0.020-0.002"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M9.86 14.235c-0.013-0.001-0.026-0.001-0.039-0.002"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M9.881 14.235c-0.006-0-0.013-0-0.019-0.001"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M14.873 14.235c-0.006 0-0.013 0-0.019 0.001"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M14.935 14.23c-0.007 0.001-0.013 0.001-0.020 0.002"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M15.761 13.534c-0.406-1.128-1.358-1.995-2.537-2.282"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M11.511 11.251c-1.179 0.287-2.131 1.155-2.537 2.282"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.25" d="M13.224 11.251c0.412-0.276 0.683-0.746 0.683-1.279 0-0.85-0.689-1.539-1.539-1.539s-1.539 0.689-1.539 1.539c0 0.533 0.271 1.003 0.683 1.279 0.245 0.164 0.54 0.26 0.857 0.26s0.612-0.096 0.857-0.26z"></path>
</symbol>
<symbol id="icon-Software-Solutions" viewBox="0 0 32 32">
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M0.625 9.703h28.456"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M5.841 7.045c0.818 0 1.486-0.665 1.486-1.483s-0.668-1.483-1.486-1.483c-0.816 0-1.484 0.665-1.484 1.483s0.668 1.483 1.484 1.483z"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M18.738 4.079h5.589c0.816 0 1.484 0.667 1.484 1.483s-0.668 1.483-1.484 1.483h-5.589c-0.816 0-1.484-0.667-1.484-1.483s0.668-1.483 1.484-1.483z"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M11.32 7.045c0.818 0 1.486-0.665 1.486-1.483s-0.668-1.483-1.486-1.483c-0.816 0-1.484 0.665-1.484 1.483s0.668 1.483 1.484 1.483z"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M10.146 14.508l-1.25 5.232"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M13.025 19.267l1.769-1.986c0.078-0.087 0.078-0.228 0-0.315l-1.769-1.986"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M6.017 19.267l-1.769-1.986c-0.078-0.087-0.078-0.228 0-0.315l1.769-1.986"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M25.27 17.269c0.683 0.152 1.323 0.421 1.898 0.782l0.512-0.51c0.303-0.304 0.8-0.304 1.105 0l0.806 0.805c0.305 0.304 0.305 0.802 0 1.104l-0.51 0.511c0.36 0.57 0.625 1.204 0.779 1.88h0.717c0.43 0 0.783 0.352 0.783 0.78v1.142c0 0.428-0.352 0.78-0.783 0.78h-0.721c-0.154 0.673-0.42 1.303-0.776 1.869l0.51 0.51c0.305 0.304 0.305 0.802 0 1.104l-0.806 0.807c-0.305 0.304-0.802 0.304-1.105 0l-0.512-0.51c-0.568 0.358-1.201 0.623-1.877 0.777v0.726c0 0.43-0.352 0.782-0.781 0.782h-1.142c-0.429 0-0.781-0.352-0.781-0.782v-0.727c-0.673-0.152-1.305-0.419-1.874-0.775l-0.51 0.51c-0.305 0.304-0.802 0.304-1.105 0l-0.807-0.807c-0.303-0.303-0.303-0.8 0-1.104l0.512-0.51c-0.358-0.566-0.623-1.196-0.777-1.869h-0.724c-0.43 0-0.781-0.352-0.781-0.78v-1.142c0-0.428 0.351-0.78 0.781-0.78h0.723c0.152-0.669 0.414-1.296 0.767-1.86l-0.514-0.515c-0.305-0.303-0.305-0.8 0-1.104l0.806-0.805c0.305-0.304 0.802-0.304 1.105 0l0.508 0.506c0.567-0.359 1.197-0.627 1.87-0.784v-0.72c0-0.43 0.351-0.782 0.781-0.782h1.14c0.43 0 0.783 0.352 0.783 0.782v0.71z"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M23.94 19.975c1.778 0 3.219 1.441 3.219 3.219 0 1.777-1.441 3.218-3.219 3.218-1.78 0-3.221-1.441-3.221-3.218 0-1.779 1.441-3.219 3.221-3.219z"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M6.649 24.545h-3.697c-1.278 0-2.327-1.251-2.327-2.779v-17.613c0-1.529 1.046-2.779 2.327-2.779h23.803c1.28 0 2.327 1.251 2.327 2.779v13.684M17.302 24.545h-5.070"></path>
<path fill="none" stroke="#1ab4d8" style="stroke: var(--color1, #1ab4d8)" stroke-linejoin="round" stroke-linecap="round" stroke-miterlimit="10" stroke-width="1.2604" d="M9.447 24.545h0.012"></path>
</symbol>
<symbol id="icon-working-at-home-1" viewBox="0 0 32 32">
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M30.579 10.937l-13.5-10.565c-0.308-0.241-0.688-0.372-1.079-0.372s-0.771 0.131-1.079 0.372l-13.5 10.565c-0.272 0.213-0.476 0.503-0.584 0.831s-0.116 0.682-0.024 1.016c0.093 0.333 0.282 0.632 0.545 0.857s0.586 0.369 0.929 0.411c0.072 0.009 0.144 0.013 0.216 0.013 0.39 0 0.769-0.131 1.075-0.372l0.421-0.33v15.636h-1.5c-0.133 0-0.26 0.053-0.354 0.146s-0.146 0.221-0.146 0.354v2c0 0.133 0.053 0.26 0.146 0.354s0.221 0.146 0.354 0.146h27c0.133 0 0.26-0.053 0.354-0.146s0.146-0.221 0.146-0.354v-1.89c0.157-0.139 0.282-0.31 0.368-0.502s0.131-0.399 0.132-0.608v-7c-0-0.398-0.159-0.779-0.44-1.060s-0.663-0.439-1.060-0.44h-1v-6.636l0.421 0.33c0.181 0.142 0.388 0.246 0.609 0.308s0.453 0.079 0.681 0.051 0.449-0.1 0.649-0.213c0.2-0.113 0.376-0.264 0.518-0.445 0.286-0.366 0.415-0.83 0.358-1.29s-0.293-0.88-0.658-1.167zM29 31h-26v-1h26v1zM16 27.571c0.344 0.090 0.657 0.269 0.909 0.52s0.431 0.565 0.52 0.909h-1.429v-1.429zM18.455 29c-0.095-0.559-0.346-1.079-0.725-1.5h1.77v1.5h-1.045zM20.25 20.209c-0.311 0.181-0.547 0.469-0.664 0.81-0.389-0.204-0.805-0.35-1.235-0.434 0.361-0.327 0.65-0.726 0.848-1.171s0.3-0.927 0.301-1.414v-2c0-0.133-0.053-0.26-0.146-0.354l-1.5-1.5c-0.050-0.049-0.11-0.088-0.175-0.113s-0.136-0.036-0.206-0.033c-0.070 0.004-0.139 0.023-0.201 0.055s-0.118 0.077-0.161 0.132l-0.407 0.509c-0.422 0.529-0.982 0.932-1.617 1.163s-1.323 0.283-1.987 0.15c-0.072-0.014-0.147-0.013-0.219 0.005s-0.139 0.052-0.196 0.098c-0.057 0.047-0.103 0.106-0.135 0.173s-0.048 0.14-0.048 0.214v1.5c0 0.487 0.102 0.968 0.3 1.413s0.486 0.844 0.847 1.17c-0.691 0.134-1.341 0.43-1.897 0.863v-5.196c0-1.127 0.448-2.208 1.245-3.005s1.878-1.245 3.005-1.245 2.208 0.448 3.005 1.245c0.797 0.797 1.245 1.878 1.245 3.005v3.959zM13.5 18v-0.929c0.756 0.053 1.514-0.078 2.208-0.383s1.303-0.774 1.776-1.366l0.058-0.073 0.959 0.958v1.793c0 0.663-0.263 1.299-0.732 1.768s-1.105 0.732-1.768 0.732-1.299-0.263-1.768-0.732c-0.469-0.469-0.732-1.105-0.732-1.768zM11 28.5v-3.5c0.001-0.928 0.37-1.818 1.026-2.474s1.546-1.025 2.474-1.026h3c0.716-0.002 1.415 0.218 2 0.63v4.37h-6.5c-0.133 0-0.26 0.053-0.354 0.146s-0.146 0.221-0.146 0.354c0 0.133 0.053 0.26 0.146 0.354s0.221 0.146 0.354 0.146h2v1.5h-3.5c-0.133-0-0.26-0.053-0.353-0.147s-0.146-0.221-0.147-0.353zM29.5 21.5v7c-0 0.133-0.053 0.26-0.147 0.353s-0.221 0.146-0.353 0.147h-8.5v-7.5c0-0.133 0.053-0.26 0.147-0.353s0.221-0.146 0.353-0.147h8c0.133 0 0.26 0.053 0.353 0.147s0.146 0.221 0.147 0.353zM27 20h-5.75v-3.75c0-1.392-0.553-2.728-1.538-3.712s-2.32-1.538-3.712-1.538c-1.392 0-2.728 0.553-3.712 1.538s-1.538 2.32-1.538 3.712v6.268c-0.49 0.735-0.751 1.599-0.75 2.482v3.5c0.002 0.171 0.033 0.34 0.092 0.5h-5.092v-16.419l11-8.608 11 8.608v7.419zM30.091 12.777c-0.125 0.153-0.305 0.252-0.501 0.276s-0.394-0.029-0.552-0.147l-12.73-9.961c-0.088-0.069-0.196-0.106-0.308-0.106s-0.22 0.037-0.308 0.106l-12.73 9.962c-0.077 0.063-0.166 0.11-0.262 0.137s-0.196 0.037-0.295 0.025-0.195-0.042-0.282-0.091c-0.087-0.049-0.163-0.114-0.225-0.192s-0.107-0.168-0.133-0.264-0.033-0.196-0.020-0.295c0.013-0.099 0.045-0.194 0.095-0.28s0.117-0.161 0.196-0.221l13.5-10.565c0.132-0.103 0.295-0.16 0.462-0.16s0.331 0.056 0.462 0.16l13.5 10.564c0.156 0.123 0.258 0.303 0.282 0.5s-0.031 0.396-0.154 0.553z"></path>
<path fill="#1ab4d8" style="fill: var(--color1, #1ab4d8)" d="M25 27c0.396 0 0.782-0.117 1.111-0.337s0.585-0.532 0.737-0.898 0.191-0.768 0.114-1.156c-0.077-0.388-0.268-0.744-0.547-1.024s-0.636-0.47-1.024-0.547c-0.388-0.077-0.79-0.038-1.156 0.114s-0.678 0.408-0.898 0.737c-0.22 0.329-0.337 0.716-0.337 1.111 0.001 0.53 0.211 1.039 0.586 1.414s0.883 0.586 1.414 0.586zM25 24c0.198 0 0.391 0.059 0.556 0.169s0.293 0.266 0.368 0.449 0.096 0.384 0.057 0.578c-0.039 0.194-0.134 0.372-0.274 0.512s-0.318 0.235-0.512 0.274c-0.194 0.039-0.395 0.019-0.578-0.057s-0.339-0.204-0.449-0.368c-0.11-0.164-0.169-0.358-0.169-0.556 0-0.265 0.106-0.519 0.293-0.707s0.442-0.293 0.707-0.293z"></path>
</symbol>
</defs>
</svg>