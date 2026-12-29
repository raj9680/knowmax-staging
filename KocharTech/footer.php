<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Kochar_Tech
 * @since 1.0.0
 */

//error_reporting(0);
$cookie_name="hellobar";
$c= $_COOKIE[$cookie_name];
?>

<?php if(!get_field('hide_blue_cta')) { ?>
<style>
.btn-got {
    border-radius: 50px;
}
</style>
<div class="accelerate_cta">
 <div id="particle2">
     <div class="accelerate_cta_inner flexible">
        <div class="accelerate_cta_left">
           <h2><?php if(get_field('transform_text')==""){ echo "Are you ready to transform your business?" ; } else { the_field('transform_text');}?></h2>

        </div>
        <div class="accelerate_cta_right">
            <a <?php if(get_field("popup_check" )) { echo " data-toggle='modal' data-target='#myModalcontact'" ; }  else{ ?> href="<?php if(get_field('cta_link')==""){ echo esc_url( home_url( '/' ) )."contact"; } else { the_field('cta_link'); } ?>" 
          <?php  }?>
        ><?php if(get_field('cta_text')==""){ echo "Get Started" ; } else { the_field('cta_text');}?>       </a>	<?php  if(get_field("cta_check" )) { ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>contact" class="second_cta"> Contact Us </a>
        <?php } ?>
        </div>
    </div>
</div>
</div>
    <?php } ?>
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
	</style>
<div class="footer-inner">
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
                 <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>blog">Blog</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>case-study">Case Studies</a></li>
            </ul>
            </div>
   <div class="resources">
              <div class="subscribe">
      <h4>Get monthly updates</h4> 
     <script type="text/javascript" src="https://zcs1.maillist-manage.com/js/optin_min.js"></script><script type="text/javascript">var $ZC = jQuery.noConflict();var trackingText='ZCFORMVIEW';var new_optin_response_in=1;var duplicate_optin_response_in=1;$ZC(document).ready( function($) {$ZC("#zc_trackCode").val(trackingText);$ZC("#fieldBorder").val($ZC("[changeItem='SIGNUP_FORM_FIELD']").css("border-color"));_setOptin(false,function(th){/*Before submit, if you want to trigger your event, "include your code here"*/});/*Load Captcha For this*/   /*Tracking Enabled*/  trackSignupEvent(trackingText); });</script><style>#customForm p{display:inline;}#customForm *{-webkit-box-sizing: border-box !important;-moz-box-sizing: border-box !important;box-sizing: border-box !important;word-break:break-word;overflow-wrap: break-word;}/*** RESPONSIVE START */@media only screen and (max-width: 200px){[name='SIGNUP_BODY']{width:100% !important;min-width:100% !important;margin: 0px auto !important;padding:0px !important}}/*Major Mobiles*/@media screen and (min-width: 320px) and (max-width: 580px) and (orientation : portrait){[name='SIGNUP_BODY']{margin: 0px auto !important;padding:0px !important;}}/* iPads*/@media only screen and (min-device-width : 768px) and (max-device-width : 1024px){[name='SIGNUP_BODY']{max-width:500px !important;margin: 0px auto !important;}}@media only screen and (min-device-width : 768px) and (max-device-width : 1024px) and (orientation : landscape){[name='SIGNUP_BODY']{max-width:700px !important;margin: 0px auto !important;}}@media screen and (min-width: 475px) and (max-width: 980px) and (orientation : landscape){[name='SIGNUP_BODY']{margin: 0px auto !important;padding:0px !important;}}/*** RESPONSIVE END */.quick_form_18_css form{text-align:left}.quick_form_18_css::placeholder{color:rgb(55,55,55)}.quick_form_18_css ::-webkit-input-placeholder {color: rgb(55,55,55);}.quick_form_18_css :-moz-placeholder { /* Firefox 18- */color:rgb(55,55,55);}.quick_form_18_css::-moz-placeholder { /* Firefox 19+ */color: rgb(55,55,55);Â Â }.quick_form_18_css :-ms-input-placeholder {Â color: rgb(55,55,55);Â }</style><div id="customForm" style="width: 100%;"><input type="hidden" id="signupFormType" value="QuickForm_Vertical"><div><table class="quick_form_18_css" border="0" cellspacing="0" align="left" cellpadding="0" align="center" name="SIGNUP_BODY" id="SIGNUP_BODY" style=" color: rgb(255, 255, 255); padding: 10px 0px; float: left;bottom: 2px; width: 100%; font-size: 11px; text-align: left;"><tbody><tr><td align="center" valign="top" style=""><!-- <div style="color: rgb(1, 176, 255); padding: 15px; font-family: Arial; background: none; letter-spacing: 1px; font-size: 22px; border-left-style: none; font-weight: 100; text-align: left;" id="SIGNUP_HEADING" name="SIGNUP_HEADING" changeid="SIGNUP_MSG" changetype="SIGNUP_HEADER">Join Our Newsletter</div> --><div><div style="position:relative;"><div id="Zc_SignupSuccess" style="display:none;position:absolute;margin-left:4%;width:90%;background-color: white; padding: 3px; border: 3px solid rgb(194, 225, 154);  margin-top: 10px;margin-bottom:10px;word-break:break-all"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tbody><tr><td width="10%"><img class="successicon" src="https://zcs1.maillist-manage.com/images/challangeiconenable.jpg" align="absmiddle"></td><td><span id="signupSuccessMsg" style="color: rgb(73, 140, 132); font-family: sans-serif; font-size: 14px;word-break:break-word">&nbsp;&nbsp;Thank you for Signing Up</span></td></tr></tbody></table></div></div><form method="POST" id="zcampaignOptinForm" style="margin:0px;" action="https://zcs1.maillist-manage.com/campaigns/weboptin.zc" target="_zcSignup"><div style="display:none;background-color:#FFEBE8;padding:10px 10px; color:#d20000; font-size:11px; margin:0px;border:solid 1px #ffd9d3; margin-top:0px;" id="errorMsgDiv">&nbsp;&nbsp;Please correct the marked field(s) below.</div><div style="padding-bottom:5px; padding-top:5px;"><input name="CONTACT_EMAIL" changetype="CONTACT_EMAIL" changeitem="SIGNUP_FORM_FIELD" type="email" required="true" id="CONTACT_EMAIL" style="width: 100%; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border: 1px solid #e2e2e2;  padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px; border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Email"><span style="display:none" id="dt_CONTACT_EMAIL">1,true,6,Subscriber Email,2</span></div><div style="padding-bottom:5px; padding-top:5px;"><input name="FIRSTNAME" changetype="FIRSTNAME" required="true" changeitem="SIGNUP_FORM_FIELD" type="text" id="FIRSTNAME" style="width: 100%;     margin-top: 10px; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border-top: none; border-right: none; border: 1px solid #e2e2e2; padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px;  border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Name"><span style="display:none" id="dt_FIRSTNAME">1,false,1,First Name,2</span></div><div style="padding-bottom:15px;padding-top:5px;"><button name="SIGNUP_SUBMIT_BUTTON" id="zcWebOptin" style=" color: rgb(255, 255, 255); cursor: pointer; border: none; padding: 8px 18px; outline: 0px; border-radius: 50px; font-size: 16px; ;    text-transform: uppercase;margin-top: 10px; font-weight: 600; text-align: center;">Join Now</button></div><input type="hidden" id="fieldBorder" value="rgb(113, 106, 106) rgb(113, 106, 106) rgb(1, 176, 255)"><input type="hidden" id="submitType" name="submitType" value="optinCustomView"><input type="hidden" id="lD" name="lD" value="13cc3250ce4f4e51"><input type="hidden" name="emailReportId" id="emailReportId" value=""><input type="hidden" id="formType" name="formType" value="QuickForm"><input type="hidden" name="zx" id="cmpZuid" value="1275696f6"><input type="hidden" name="zcvers" value="2.0"><input type="hidden" name="oldListIds" id="allCheckedListIds" value=""><input type="hidden" id="mode" name="mode" value="OptinCreateView"><input type="hidden" id="zcld" name="zcld" value="13cc3250ce4f4e51"><input type="hidden" id="document_domain" value="zoho.com"><input type="hidden" id="zc_Url" value="zcs1.maillist-manage.com"><input type="hidden" id="new_optin_response_in" value="1"><input type="hidden" id="duplicate_optin_response_in" value="1"><input type="hidden" name="zc_trackCode" id="zc_trackCode" value="" onload=""><input type="hidden" id="zc_formIx" name="zc_formIx" value="506ae5982c3fe8d5d2d267717d305776c98e811ca5f0889b"></form></div></td></tr></tbody></table></div><img src="https://zcs1.maillist-manage.com/images/spacer.gif" id="refImage" onload="referenceSetter(this)" style="display:none;"></div><div id="zcOptinOverLay" oncontextmenu="return false" style="display:none;text-align: center; background-color: rgb(0, 0, 0); opacity: 0.5; z-index: 100; position: fixed; width: 100%; top: 0px; left: 0px; height: 988px;"></div><div id="zcOptinSuccessPopup" style="display:none;z-index: 9999;width: 800px; height: 40%;top: 84px;position: fixed; left: 26%;background-color: #FFFFFF;border-color: #E6E6E6; border-style: solid; border-width: 1px;  box-shadow: 0 1px 10px #424242;padding: 35px;"><span style="position: absolute;top: -16px;right:-14px;z-index:99999;cursor: pointer;" id="closeSuccess"><img src="https://zcs1.maillist-manage.com/images/videoclose.png"></span><div id="zcOptinSuccessPanel"></div>
                  </div>
        </div>
        </div>
        <div class="company">
            <h4>Company</h4>
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>about-us/">About Us</a></li>
                <li><a href="https://www.kochartech.com/careers/">Careers</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>industry-recognition/">Industry Recognition</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>become-a-partner/">Become a Partner</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>privacy-policy/">Privacy Policy</a></li>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>contact/">Contact Us</a></li>
				<li><a href="https://kocharfoundation.org/" target="_blank">CSR Initiatives</a></li>
            </ul>
        </div>
<div class="company_detail">
        <h4>Kochar Infotech Limited</h4>
        <p>
<!-- 			<img src="<//?php echo get_template_directory_uri(); ?>/images/index/Call.png">  -->
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Call.webp" width="20px" height="20px" >
			&nbsp;+91- 9877098771 (9AM - 6PM, Mon - Sat)
	</p>
        <p><img src="https://www.kochartech.com/wp-content/uploads/2020/07/Email.webp"  width="20px" height="20px"> &nbsp;info@kochartech.com</p>
        <h5><img src="https://www.kochartech.com/wp-content/uploads/2020/07/Location.webp"  width="20px" height="20px"> &nbsp;Corporate office Address</h5>
        <p class="p-left">76-B, Udyog Vihar, Phase-IV, Gurugram, Haryana- 122001 </p>
        <h5><img src="https://www.kochartech.com/wp-content/uploads/2020/07/Location.webp"  width="20px" height="20px"> &nbsp;Registered Office Address</h5>
        <p class="p-left">Nidhi-2, Lawrence Road, Amritsar, Punjab-143001</p>
        <p><b class="p-left">CIN - </b>U80302PB1995PLC017324</p>
        </div>
</div>
    </footer>
<div class="container-fluid footer_copyright">
<div class="container">
<hr>
  <p>Copyright © 2025 KocharTech. All Rights Reserved.</p>
<?php if(is_page([2871,2891,2914,2917,2918,2926])) { ?>
    <p style="margin-bottom: 0px"><a href="<?php echo esc_url(home_url()); ?>/privacy-policy" target="_blank">Privacy Policy</a></p>
<?php } ?>
</div>
</div>
<?php if(!is_page (3664)): ?>

<div id="myModalbrochure" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title">Download Brochure</h2>
      </div>
      <div class="modal-body">
        <p><?php echo do_shortcode('[contact-form-7 id="1497" title="Download Brochure"]')?></p>
      </div>
    </div>
  </div>
</div>
<div id="myModalget" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2 class="modal-title">Get a free Need Analysis</h2>
      </div>
      <div class="modal-body">
        <p><?php echo do_shortcode('[contact-form-7 id="1540" title="Landing Page"]')?></p>
      </div>
    </div>
  </div>
</div>

<?php endif; ?>
<?php if (!(isset($_COOKIE["disclaimer"]) || (isset($_COOKIE["decline"]) ) ))
{
?>
<style type="text/css">
  .chat_inner, .siq_bR
{
    bottom: 86px!important;
}
@media screen and (max-width:767px)
{
  .chat_inner, .siq_bR {
    bottom: 144px!important;
}
}
@media screen and (max-width:427px)
{
  .chat_inner , .siq_bR{
    bottom: 165px!important;
}
}
</style>
<div class="container-fluid  back_privacy">
    <div class="col-md-12 privacy_text">
        We are using cookies to enhance user experience. Click Accept to give us your permission.
    </div>
     <div class="col-md-12 text-center privacy_text_right">
        <a href="javascript:void(0)" class="btn btn-got">Accept</a>
		<a href="javascript:void(0)" class="btn btn-privacy">Decline</a>
     </div>
</div>
    <?php
} 
else
{
?>
<style type="text/css">
    .chat_inner, .siq_bR
{
    bottom: 16px!important;
}
</style>
<?php
}
?>
<?php wp_footer(); ?>
<!--3.3.1-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<?php if(!is_page(3664)): ?>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<?php endif; ?>
<!-- 
<script src="https://cdn.usebootstrap.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->

<?php if(!is_page(2)) { ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<?php } if(!get_field('hide_blue_cta')) { ?>
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/index.js"></script>
<?php } ?>
<?php 
 if(get_field("add_brochure" )) { 
 	$br= get_field('select_brochure');
?>
<span class="<?php echo $br; ?>"></span>
<script type="text/javascript">
jQuery(document).ready(function() {
    var b_name="<?php echo get_the_title($br); ?>";
    var b_link="<?php echo get_field('upload_brochure', $br) ?>";  
                    jQuery('#myModalbrochure #brochure_link').attr('value',b_link);
                    jQuery('#myModalbrochure #brochure_name').attr('value',b_name);    
})
</script>
<?php 
} ?>
<script type="text/javascript">
jQuery(function(){
     jQuery('.btn-got').click(function(){
        jQuery('.back_privacy').slideUp();
        jQuery('.chat_inner').addClass("nobottom");
        jQuery('.siq_bR').addClass("nobottom");
        var nDays = 90;
        var cookieName = "disclaimer";
        var cookieValue = "true";
        var today = new Date();
        var expire = new Date();
        expire.setTime(today.getTime() + 3600000*24*nDays);
        document.cookie = cookieName+"="+escape(cookieValue)+";expires="+expire.toGMTString()+";path=/";
     });
});
</script>
<script type="text/javascript">
jQuery(function(){
     jQuery('.btn-privacy').click(function(){
        jQuery('.back_privacy').slideUp();
        jQuery('.chat_inner').addClass("nobottom");
        jQuery('.siq_bR').addClass("nobottom");
        var nDays = 30;
        var cookieName = "decline";
        var cookieValue = "true";
        var today = new Date();
        var expire = new Date();
        expire.setTime(today.getTime() + 3600000*24*nDays);
        document.cookie = cookieName+"="+escape(cookieValue)+";expires="+expire.toGMTString()+";path=/";
        location.reload();
     });
});
</script>
 <script>
        jQuery(document).ready(function() {
            jQuery('.slider').slick({
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 4000,
                 dots: true
            });
<?php if(!is_page(2)) { ?>
        jQuery('.clients .owl-carousel').owlCarousel({
			autoplay:true,
            autoplayTimeout: 1500,
            autoplayHoverPause: true,
            responsiveClass: true,
            nav:true,
            responsive: {
                0: {
                    items: 1,
                }, 
                500:
                {
                    items: 2,
                },
                768: {
                    items: 4,
                },
                992: {
                    items: 5
                }
            }
        }); <?php } ?> });
	 
	 jQuery(document).ready(function() {
            jQuery("#menu").click(function(){
                jQuery("#nav").toggleClass("hidemenu");
            });
        });
    </script>
<?php if(!get_field('hide_blue_cta')) { ?>
    <script type="text/javascript">
var a = 0;
jQuery(window).scroll(function() {
  var oTop = jQuery('.company_awards_full').offset().top - window.innerHeight+210;
  if (a == 0 && jQuery(window).scrollTop() > oTop) {
const spans = document.querySelectorAll('.company_awards span');
const spanArr = Array.from(spans);
function rollUp(object,number,max,delay)
{
  number = parseInt(number, 10) + 1;
  if(number > max){return}
  else
  {
    object.innerHTML = number;
      setTimeout(() => {rollUp(object,number,max,delay)}, delay);
  }
}
spanArr.forEach( (span) => {
/*  rollUp(span, span.dataset.init, span.dataset.max,50)*/
  rollUp(span, span.dataset.init, span.dataset.max, span.dataset.anim)
});
a=1;
}
})
</script>
<?php } ?>
<script type="text/javascript">
    jQuery(window).on("load", function () {
    var urlHash = window.location.href.split("#")[1];
    if (urlHash &&  jQuery('#' + urlHash).length )
          jQuery('html,body').animate({
              scrollTop: jQuery('#' + urlHash).offset().top-60
          }, 100);
});
</script>
<script>

	// 	Journey Tracker

	window.addEventListener('load',() => {

		sessionStorage.setItem('jouney', sessionStorage.getItem("jouney") + window.location.href + ' >>> ');

		if(document.querySelector('.journey_field_js')){

			sessionStorage.setItem('jouney',(sessionStorage.getItem("jouney")).replace(/https:\/\//g,'\nhttps:\/\/').replace(/null/g,''));	

			var urljourney = sessionStorage.getItem("jouney");

			jQuery('input.wpcf7-form-control.wpcf7-hidden').attr("value",urljourney) ; 	

// 			document.querySelector('.journey_field_js').value = sessionStorage.getItem("jouney");

			document.addEventListener('wpcf7mailsent', ()=> {

				sessionStorage.removeItem('jouney');

				sessionStorage.clear();	

			}, false);

		}

	})	

</script>
</body>
</html> 