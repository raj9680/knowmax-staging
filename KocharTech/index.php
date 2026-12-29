<?php

/**

 * The main template file

 *

 * This is the most generic template file in a WordPress theme

 * and one of the two required files for a theme (the other being style.css).

 * It is used to display a page when nothing more specific matches a query.

 * E.g., it puts together the home page when no home.php file exists.

 *

 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/

 *

 * @package WordPress

 * @subpackage Kochar_Tech

 * @since 1.0.0

 */



get_header();

?>


<style type="text/css">
    main.blog-main .blogs .path
    {
        justify-content: left;
    }
</style>









	 <main class="blog-main">











        <div class="blogs">



            <div class="path">
                


            <?php if ( have_posts() ) : ?>







					<?php



					// Start the loop.

                    $p_s=1;

					while ( have_posts() ) : the_post(); $cid = get_the_id();?>









                    <?php if($p_s==1)
                    {
                    ?>

                    <div class="col-md-8">


 					<a href="<?php the_permalink(); ?>">
                    <div class="post-img"><?php the_post_thumbnail(); ?></div>



                   <h3><?php the_title(); ?></h3>



                    <p style="margin-top: 20px"><?php the_excerpt(); ?><p style="color: #23527c; font-size: 14px;">Read More</p></p>



                    <label style="color: #000"><?php the_date('F j, Y'); ?></label>

                    </a>

                </div>


                <div class="col-md-4">
                 <?php echo do_shortcode('[wpbsearch]') ?>



                    <h4>Subscribe to get monthly updates</h4> 
     <script type="text/javascript" src="https://zcs1.maillist-manage.com/js/optin_min.js"></script><script type="text/javascript">var $ZC = jQuery.noConflict();var trackingText='ZCFORMVIEW';var new_optin_response_in=1;var duplicate_optin_response_in=1;$ZC(document).ready( function($) {$ZC("#zc_trackCode").val(trackingText);$ZC("#fieldBorder").val($ZC("[changeItem='SIGNUP_FORM_FIELD']").css("border-color"));_setOptin(false,function(th){/*Before submit, if you want to trigger your event, "include your code here"*/});/*Load Captcha For this*/   /*Tracking Enabled*/  trackSignupEvent(trackingText); });</script><style>#customForm p{display:inline;}#customForm *{-webkit-box-sizing: border-box !important;-moz-box-sizing: border-box !important;box-sizing: border-box !important;word-break:break-word;overflow-wrap: break-word;}/*** RESPONSIVE START */@media only screen and (max-width: 200px){[name='SIGNUP_BODY']{width:100% !important;min-width:100% !important;margin: 0px auto !important;padding:0px !important}}/*Major Mobiles*/@media screen and (min-width: 320px) and (max-width: 580px) and (orientation : portrait){[name='SIGNUP_BODY']{max-width:300px !important;margin: 0px auto !important;padding:0px !important;}}/* iPads*/@media only screen and (min-device-width : 768px) and (max-device-width : 1024px){[name='SIGNUP_BODY']{max-width:500px !important;margin: 0px auto !important;}}@media only screen and (min-device-width : 768px) and (max-device-width : 1024px) and (orientation : landscape){[name='SIGNUP_BODY']{max-width:700px !important;margin: 0px auto !important;}}@media screen and (min-width: 475px) and (max-width: 980px) and (orientation : landscape){[name='SIGNUP_BODY']{max-width:400px !important;margin: 0px auto !important;padding:0px !important;}}/*** RESPONSIVE END */.quick_form_18_css form{text-align:left}.quick_form_18_css::placeholder{color:rgb(55,55,55)}.quick_form_18_css ::-webkit-input-placeholder {color: rgb(55,55,55);}.quick_form_18_css :-moz-placeholder { /* Firefox 18- */color:rgb(55,55,55);}.quick_form_18_css::-moz-placeholder { /* Firefox 19+ */color: rgb(55,55,55);Â Â }.quick_form_18_css :-ms-input-placeholder {Â color: rgb(55,55,55);Â }</style><div id="customForm" style="width: 100%;"><input type="hidden" id="signupFormType" value="QuickForm_Vertical"><div><table class="quick_form_18_css" border="0" cellspacing="0" align="left" cellpadding="0" align="center" name="SIGNUP_BODY" id="SIGNUP_BODY" style=" color: rgb(255, 255, 255); padding: 10px 0px; float: left;bottom: 2px; width: 100%; font-size: 11px; text-align: left;"><tbody><tr><td align="center" valign="top" style=""><!-- <div style="color: rgb(1, 176, 255); padding: 15px; font-family: Arial; background: none; letter-spacing: 1px; font-size: 22px; border-left-style: none; font-weight: 100; text-align: left;" id="SIGNUP_HEADING" name="SIGNUP_HEADING" changeid="SIGNUP_MSG" changetype="SIGNUP_HEADER">Join Our Newsletter</div> --><div><div style="position:relative;"><div id="Zc_SignupSuccess" style="display:none;position:absolute;margin-left:4%;width:90%;background-color: white; padding: 3px; border: 3px solid rgb(194, 225, 154);  margin-top: 10px;margin-bottom:10px;word-break:break-all"><table width="100%" cellpadding="0" cellspacing="0" border="0"><tbody><tr><td width="10%"><img class="successicon" src="https://zcs1.maillist-manage.com/images/challangeiconenable.jpg" align="absmiddle"></td><td><span id="signupSuccessMsg" style="color: rgb(73, 140, 132); font-family: sans-serif; font-size: 14px;word-break:break-word">&nbsp;&nbsp;Thank you for Signing Up</span></td></tr></tbody></table></div></div><form method="POST" id="zcampaignOptinForm" style="margin:0px;" action="https://zcs1.maillist-manage.com/campaigns/weboptin.zc" target="_zcSignup"><div style="display:none;background-color:#FFEBE8;padding:10px 10px; color:#d20000; font-size:11px; margin:0px;border:solid 1px #ffd9d3; margin-top:0px;" id="errorMsgDiv">&nbsp;&nbsp;Please correct the marked field(s) below.</div><div style="padding-bottom:5px; padding-top:5px;"><input name="CONTACT_EMAIL" changetype="CONTACT_EMAIL" changeitem="SIGNUP_FORM_FIELD" type="email" required="true" id="CONTACT_EMAIL" style="width: 100%; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border: 1px solid #e2e2e2;  padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px; border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Email"><span style="display:none" id="dt_CONTACT_EMAIL">1,true,6,Subscriber Email,2</span></div><div style="padding-bottom:5px; padding-top:5px;"><input name="FIRSTNAME" changetype="FIRSTNAME" required="true" changeitem="SIGNUP_FORM_FIELD" type="text" id="FIRSTNAME" style="width: 100%;     margin-top: 10px; color: rgb(113, 106, 106); background-color: rgb(225, 225, 225); border-top: none; border-right: none; border: 1px solid #e2e2e2; padding: 4px; text-align: left; border-image: initial; box-sizing: border-box; text-indent: 5px; outline: 0px;  border-radius: 0px; font-size: 14px; height: 35px;" placeholder="Name"><span style="display:none" id="dt_FIRSTNAME">1,false,1,First Name,2</span></div><div style="padding-bottom:15px;padding-top:5px;"><button name="SIGNUP_SUBMIT_BUTTON" id="zcWebOptin" style=" color: rgb(255, 255, 255); cursor: pointer; border: none; padding: 8px 18px; outline: 0px; border-radius: 0px; font-size: 16px; ;    text-transform: uppercase;margin-top: 10px; font-weight: 600; text-align: center;">Join Now</button></div><input type="hidden" id="fieldBorder" value="rgb(113, 106, 106) rgb(113, 106, 106) rgb(1, 176, 255)"><input type="hidden" id="submitType" name="submitType" value="optinCustomView"><input type="hidden" id="lD" name="lD" value="13cc3250ce4f4e51"><input type="hidden" name="emailReportId" id="emailReportId" value=""><input type="hidden" id="formType" name="formType" value="QuickForm"><input type="hidden" name="zx" id="cmpZuid" value="1275696f6"><input type="hidden" name="zcvers" value="2.0"><input type="hidden" name="oldListIds" id="allCheckedListIds" value=""><input type="hidden" id="mode" name="mode" value="OptinCreateView"><input type="hidden" id="zcld" name="zcld" value="13cc3250ce4f4e51"><input type="hidden" id="document_domain" value="zoho.com"><input type="hidden" id="zc_Url" value="zcs1.maillist-manage.com"><input type="hidden" id="new_optin_response_in" value="1"><input type="hidden" id="duplicate_optin_response_in" value="1"><input type="hidden" name="zc_trackCode" id="zc_trackCode" value="" onload=""><input type="hidden" id="zc_formIx" name="zc_formIx" value="506ae5982c3fe8d5d2d267717d305776c98e811ca5f0889b"></form></div></td></tr></tbody></table></div><img src="https://zcs1.maillist-manage.com/images/spacer.gif" id="refImage" onload="referenceSetter(this)" style="display:none;"></div><div id="zcOptinOverLay" oncontextmenu="return false" style="display:none;text-align: center; background-color: rgb(0, 0, 0); opacity: 0.5; z-index: 100; position: fixed; width: 100%; top: 0px; left: 0px; height: 988px;"></div><div id="zcOptinSuccessPopup" style="display:none;z-index: 9999;width: 800px; height: 40%;top: 84px;position: fixed; left: 26%;background-color: #FFFFFF;border-color: #E6E6E6; border-style: solid; border-width: 1px;  box-shadow: 0 1px 10px #424242;padding: 35px;"><span style="position: absolute;top: -16px;right:-14px;z-index:99999;cursor: pointer;" id="closeSuccess"><img src="https://zcs1.maillist-manage.com/images/videoclose.png"></span><div id="zcOptinSuccessPanel"></div>
                  </div>
                </div>
                <?php
                    } else {
                    ?>
				<div class="full-blog-block">



                    <div class="post-img"><?php the_post_thumbnail(); ?></div>



                    <a href="<?php the_permalink(); ?>"><h3><?php the_title(); ?></h3></a>



                    <p><?php the_excerpt(); ?><a href="<?php the_permalink(); ?>" style="margin-left: 20px;">Read More</a></p>



                    <label><?php the_date('F j, Y'); ?></label>



                </div>





					<?php

}
$p_s++;
					endwhile; ?>

<?php if(function_exists('wp_page_numbers')) : wp_page_numbers(); endif;   endif;?>







</div>

</div>

</main>









<?php

get_footer();

