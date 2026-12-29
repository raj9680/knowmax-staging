<?php

/**

* The template for displaying the footer

*

* Contains the closing of the #content div and all content after

*

* @package WordPress

* @subpackage KocharTech

* @since KocharTech 1.0

*/?>
 
<style>

.footer-inner {

    display: flex;

    flex-wrap: wrap;

    justify-content: center;

}

.footer-inner>div>div {

    width: 24.3%;

    margin-right: 3%;

}

	footer>div ul {

    padding: 0;

    margin: 0;

    list-style: none;

}

	footer>div ul li {

    margin: 8px 0;

}

	footer>div ul a {

    color: #fff;

    text-decoration: none;

    transition: color 0.3s;

    display: block;

    font-size: 15px;

}
 
a 

	footer>div ul li {

    margin: 8px 0;

}

	footer>div ul a {

    color: #fff;

    text-decoration: none;

    transition: color 0.3s;

    display: block;

    font-size: 15px;

}

	footer>div ul li {

    margin: 8px 0;

}

	footer>div ul a {

    color: #fff;

    text-decoration: none;

    transition: color 0.3s;

    display: block;

    font-size: 15px;

}

	footer>div ul li {

    margin: 8px 0;

}

	footer>div ul a {

    color: #fff;

    text-decoration: none;

    transition: color 0.3s;

    display: block;

    font-size: 15px;

}

	footer>div ul li {

    margin: 8px 0;

}

	footer>div ul a {

    color: #fff;

    text-decoration: none;

    transition: color 0.3s;

    display: block;

    font-size: 15px;

}

	footer>div ul {

    padding: 0;

    margin: 0;

    list-style: none;

}

	.footer_copyright {

    padding: 10px 15px;

    background: #000;

    padding-top: 15px;

}

	hr {

    margin-top: 20px;

    margin-bottom: 20px;

    border: 0;

    border-top: 1px solid #eee;

}

	.footer_copyright p {

    text-align: center;

    color: #fff;

    font-size: 16px;

}

</style>
 
<?php wp_footer(); ?>
 
 
<footer>

	<style>

		@media (max-width:600px){

		  .footer-inner {

          display: flex;

          flex-direction: row;

        }

        .footer-inner :nth-child(1) { order: 2; }

        .footer-inner :nth-child(2) { order: 1; }

        .footer-inner :nth-child(3) { order: 3; }

        .footer-inner :nth-child(4) { order: 4; }

		}

		#customForm * {

    -webkit-box-sizing: border-box !important;

    -moz-box-sizing: border-box !important;

    box-sizing: border-box !important;

    word-break: break-word;

    overflow-wrap: break-word;

}

		.quick_form_18_css form {

    text-align: left;

}

		.subscribe{

			width: 100% !important;

		}

	</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<div class="footer-inner">
	<?php wp_footer(); ?>
        <div class="our-offerings">
 
            <h4>Our Solutionss</h4>
 
            <ul>
				<li><a href="https://maxicus.com/">CX Solutions</a></li>
                <li><a href="https://kocharsoft.com/">SaaS Solutions</a></li>
                <li><a href="https://igzy.com/">Phygital Solutions</a></li>
                <li><a href="https://kochiva.com/">Upskilling Solutions</a></li>

            </ul>
 
            <hr>

            <h4>Resources</h4>
 
            <ul>

                 <li><a href="<?php echo home_url(); ?>/blog">Blog</a></li>
 
                <li><a href="<?php echo home_url(); ?>/case-study">Case Studies</a></li>
 
               

            </ul>

 
            </div>
 
   <div class="resources">

              <div class="subscribe">
 
      <h4>Get monthly updates</h4> 

<form method="POST" id="zcampaignOptinForm" style="margin:0px;" action="https://zcs1.maillist-manage.com/campaigns/weboptin.zc" target="_zcSignup"><div style="display:none;background-color:#FFEBE8;padding:10px 10px; color:#d20000; font-size:11px; margin:0px;border:solid 1px #ffd9d3; margin-top:0px;" id="errorMsgDiv">&nbsp;&nbsp;Please correct the marked field(s) below.</div><div style="padding-bottom:5px; padding-top:5px;"><input name="CONTACT_EMAIL" changetype="CONTACT_EMAIL" changeitem="SIGNUP_FORM_FIELD" type="email" required="true" id="CONTACT_EMAIL" style="width: 100%; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border: 1px solid #e2e2e2;  padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px; border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Email"><span style="display:none" id="dt_CONTACT_EMAIL">1,true,6,Subscriber Email,2</span></div><div style="padding-bottom:5px; padding-top:5px;"><input name="FIRSTNAME" changetype="FIRSTNAME" required="true" changeitem="SIGNUP_FORM_FIELD" type="text" id="FIRSTNAME" style="width: 100%;     margin-top: 10px; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border-top: none; border-right: none; border: 1px solid #e2e2e2; padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px;  border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Name"><span style="display:none" id="dt_FIRSTNAME">1,false,1,First Name,2</span></div><div style="padding-bottom:15px;padding-top:5px;"><button name="SIGNUP_SUBMIT_BUTTON" id="zcWebOptin" style=" color: rgb(255, 255, 255); cursor: pointer; border: none; padding: 8px 18px; outline: 0px; border-radius: 0px; font-size: 16px; ;    text-transform: uppercase;margin-top: 10px; font-weight: 600; text-align: center;" onclick="	saveOptin($ZC(this).closest('form').find('#zcWebOptin'),false,function(th){/*Before submit, if you want to trigger your event, &quot;include your code here&quot;*/});return false;">Join Now</button></div><input type="hidden" id="fieldBorder" value="rgb(226, 226, 226)"><input type="hidden" id="submitType" name="submitType" value="optinCustomView"><input type="hidden" id="lD" name="lD" value="13cc3250ce4f4e51"><input type="hidden" name="emailReportId" id="emailReportId" value=""><input type="hidden" id="formType" name="formType" value="QuickForm"><input type="hidden" name="zx" id="cmpZuid" value="1275696f6"><input type="hidden" name="zcvers" value="2.0"><input type="hidden" name="oldListIds" id="allCheckedListIds" value=""><input type="hidden" id="mode" name="mode" value="OptinCreateView"><input type="hidden" id="zcld" name="zcld" value="13cc3250ce4f4e51"><input type="hidden" id="document_domain" value="zoho.com"><input type="hidden" id="zc_Url" value="zcs1.maillist-manage.com"><input type="hidden" id="new_optin_response_in" value="1"><input type="hidden" id="duplicate_optin_response_in" value="1"><input type="hidden" name="zc_trackCode" id="zc_trackCode" value="ZCFORMVIEW" onload=""><input type="hidden" id="zc_formIx" name="zc_formIx" value="506ae5982c3fe8d5d2d267717d305776c98e811ca5f0889b"></form>

        </div>

        </div>
 
 
        <div class="company">

            <h4>Company</h4>

            <ul>

                <li><a href="<?php echo home_url(); ?>/about-us/">About Us</a></li>

                <li><a href="https://www.kochartech.com/careers/">Careers</a></li>
 
                <li><a href="<?php echo home_url(); ?>/industry-recognition/">Industry Recognition</a></li>

                <li><a href="<?php echo home_url(); ?>/become-a-partner/">Become a Partner</a></li>

                <li><a href="<?php echo home_url(); ?>/privacy-policy/">Privacy Policy</a></li>

                <li><a href="<?php echo home_url(); ?>/contact/">Contact Us</a></li>

				<li><a href="https://kocharfoundation.org/" target="_blank">CSR Initiatives</a></li>

            </ul>

        </div>
 
 
<div class="company_detail">

        <h4>Kochar Infotech Limited</h4>

        <p><img src="https://www.kochartech.com/wp-content/themes/kochartech/images/index/Call.png" alt="Kochartech"> &nbsp;+91- 9877098771 (9AM - 6PM, Mon - Sat)</p>

        <p><img src="https://www.kochartech.com/wp-content/themes/kochartech/images/index/Email.png" alt="Kochartech"> &nbsp;info@kochartech.com</p>

        <h5><img src="https://www.kochartech.com/wp-content/themes/kochartech/images/index/Location.png"> &nbsp;Corporate office Address</h5>

        <p class="p-left">76-B, Udyog Vihar, Phase-IV, Gurugram, Haryana- 122001 </p>

        <h5><img src="https://www.kochartech.com/wp-content/themes/kochartech/images/index/Location.png" alt="Kochartech"> &nbsp;Registered Office Address</h5>

        <p class="p-left">Nidhi-2, Lawrence Road, Amritsar, Punjab-143001</p>

        <p><b class="p-left">CIN - </b>U80302PB1995PLC017324</p>

        </div>

</div>

    </footer>
 
 
<div class="container-fluid footer_copyright">
	<div class="container">
	<hr>
	  <p>Copyright © 2024 KocharTech. All Rights Reserved.</p>
	</div>
</div>
