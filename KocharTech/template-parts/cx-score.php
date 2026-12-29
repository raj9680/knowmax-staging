<?php 
/*
Template Name: CX Score
*/
get_header();
?>
<style type="text/css">

html {
    height: 100%;
}
#particle-canvas {
  width: 100%;
  height: 100%;
  left: 0px;
}
#particle-canvas>div 
{
	background: rgba(0,0,0,0)!important;
}
.footer, .copyright_footer
{
    display: none;
}
header img
{
    padding-top: 0px;
}
.left-img
{
position: absolute;
left: -308px;
top: 50px;
z-index: -1;
animation-name: moveup;
animation-fill-mode: forwards;
animation-duration: 1s;
animation-delay: 1s;
opacity: 0;
}
.right-img
{
position: absolute;
right: -462px;
transition: .5s all ease-out;
animation-name: moveupn;
animation-fill-mode: forwards;
animation-duration: 1s;
animation-delay: 2s;
z-index: -1;
opacity: 0;
}
@keyframes moveup
{
	0%
	{
	opacity: 0;
	top: 530px;
	}
	100%
	{
	opacity: 1;
	top: 50px;
	}
}
@keyframes moveupn
{
	0%
	{
	opacity: 0;
	top: 530px;
	}
	100%
	{
	opacity: 1;
	top: 50px;
	}
}
.right-img img
{
filter:drop-shadow(0 0 5px #aaa);
}
.head .fa
{
	color:#4371E6;
}
#report_form h1
{
    padding: 20px;
    font-size: 28px;
    color: #000;
    text-align: center;
    margin:0px;
    text-transform: uppercase;
    font-family: 'Oswald', sans-serif;

}
#report_form .form-control {
    border: 0px;
    box-shadow: none;
    border-bottom: 1px solid rgba(10,24,74,.4);
    margin-bottom: 0px;
    border-radius: 0px;
}
textarea
{
    resize: none;
}
div.wpcf7-response-output
{
    display: none!important;
}
.wpcf7-form
{
    float: left;
    background:#fff;
    padding: 10px 0px;
}
#report_form .col-md-6:nth-child(even) {
    padding-left: 0px;
}
#downbro
{
    background: -webkit-linear-gradient(150deg, #ffba00, #ff7200);
    color: #fff;
    font-size: 16px;
    border: 0px;
    text-transform: uppercase;
    padding: 10px 35px;
    margin-top: 15px;
}
#report_form .col-md-12 {
    padding: 10px 0px;
}
#report_form .col-md-12:nth-child(5) {
    padding: 0px 15px;
}
body {
    padding: 0;
    margin: 0;
    background: #fff;
    overflow: hidden;
    height: 100%;
}

:root {
    --cyan: rgb(68, 191, 232);
    --blue: rgb(67, 114, 232);
    --red: rgb(251, 91, 75);
    --skyblue: rgb(247, 252, 255);
    --gray: rgb(69, 80, 108);
}
.navbar-fixed
{
    display: none;
}

.container-fluid {
    height: 100%;
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    background: -webkit-linear-gradient(#D5D1F4,#C7DBF4)
}

.head {         /********** "header" *******/
    background: #F3F1FC;
    padding: 15px 0;
}

header {
    color: #000;
    padding:0px;
    background: none;
}

header h1 {
    text-indent: -9999px;
    margin: 0;
    float: left;
    margin-left: 10%;
    background: url('<?php echo get_template_directory_uri(); ?>/images/logo.png') no-repeat;
    height: 29px;
    width: 160px;
    background-size: 100%;
    margin-top: 9px;
}

header nav {
    float: right;
    margin-right: 10%;
    margin-top: 10px;
}

header ul {
    list-style: none;
    padding: 0;
}

header li {
    display: inline;
    font-size: 13.5px;
    font-weight: 500;
}

header li:nth-child(2) {
    margin-left: 28px;
}

header li > i {
    font-size: 20px;
}
        /********** "header" ends *********/

main {
    clear: both;
    text-align: center;
    margin: 0 auto;
}

main .salute {
    margin-top: 130px;
}

main .salute h2 {
    font-weight: 400;
    font-size: 32px;
    letter-spacing: 0.8px;
    line-height: 44px;
    color: #414B66;
}

main .salute button {
    background: var(--blue);
    border: 0;
    outline: none;
    padding: 13px 40px;
    border-radius: 50px;
    color: #fff;
    font-weight: 500;
    margin-top: 34px;
    transition: all 0.2s;
}
.back_privacy{
    display: none;
}

main .salute button:hover {
    transform: translateY(2px);
}

main #tab {
    display: none;
    width: 100%;
    overflow: hidden;
/*    opacity: 0;
*//*    margin-top: -1000px;
*/}
.after_tab
{
opacity: 1;
display: block!important;
animation-name: tabmove;
animation-duration: 1s;
animation-fill-mode: forwards;
}
.after_tab1
{
opacity: 1;
display: block!important;
animation-name: tabmove1;
animation-duration: 1s;
animation-fill-mode: forwards;
}
@keyframes tabmove
{
0%
{
margin-top: -1000px;
opacity: 0;
}
100%
{
	margin-top: 38px;
	opacity: 1;
}
}
@keyframes tabmove1
{
0%
{
  margin-top: -1000px;
opacity: 0;
}
100%
{
	margin-top: 38px;
	opacity: 1;
}
}


#tab img {
    margin: 0 auto;
    width: 100%;
    max-width: 589px;
    /*height: 448px;*/
}

.questions {
    margin: 0 auto;
    position: absolute;
    height: 391px;
    overflow-y: hidden;
    width: 100%;
    max-width: 526px;
    left: 50.1%;
    transform: translateX(-50%) scale(1.05, 1.05);
    top: 29px;
    border-radius: 9px;
    background:#fff;
/*    opacity: 0;
*/    display: none;
/*        margin-top: -1000px;
*/}

.question {
    position: absolute;
    transition: all 0.6s;
    height: 391px;
    border-radius: 9px;
    width: 100%;
    max-width: 528px;
    break-inside: avoid;
    page-break-inside: avoid;
    background: var(--skyblue) url('<?php bloginfo('template_url'); ?>/images/cx_score/Buildings.png') no-repeat bottom;
}

.question .question-header {
    color: #fff;
    width: 100%;
    background: var(--gray);
}

.question .question-header p {
    text-align: center;
    margin: 0;
    font-weight: 600;
    font-size: 16px;
    padding: 10px;
}

.question .options {
    width: 100%;
    margin: 0 auto;
    font-weight: 400;
    max-width: 350px;
    text-align: left;
    break-inside: avoid;
    page-break-inside: avoid;
    padding-top: 60px;
}

#question5 > .options,
#question6 > .options,
#question7 > .options,
#question8 > .options {
    height: 200px;
    padding-left: 200px;
}

.question .options input {
    opacity: 0;
    display: none;
}

.question .options label, #question9 label {
    display: inline-block;
    background-image: url('<?php bloginfo('template_url'); ?>/images/cx_score/unchecked.png');
    background-size: 17px 17px;
    background-repeat: no-repeat;
    background-position: left, center;
    margin: 12px 0;
    padding-left: 25px;
    font-weight: 700;
    font-size: 14px;
    margin-left: 10px;
    transition: all 0.3s;
    width: 100%;
}           


#question3 label {
    margin: 8px 0;
}

#question9 table {
    border: solid 1px;
    border-collapse: collapse;
    width: 100%;
    max-width: 490px;
    margin-top: 10px;
}
  
#question9 td, th {
    border: solid 1px rgba(0, 0, 0, 0.2);
    text-align: left;
}
  
#question9 td {
    width: 99px;
    padding: 7px 0;
    text-align: center;
    text-transform: uppercase;
    font-size: 10.3px;
    font-weight: bolder;
}
  
#question9 th {
    padding: 0 10px;
}

#question9 input {
    display: none;
}

#question9 label {
    display: inline-block;
    background-image: url('<?php bloginfo('template_url'); ?>/images/cx_score/unchecked.png');
    background-size: 14px 14px;
    background-repeat: no-repeat;
    background-position: left center;
    transition: all 0.2s;
    margin: 4px;
    padding-left: 17px;
}

#question9 label:hover {
    cursor: pointer;
}

.question .options label:hover {
    cursor: pointer;
}

.question .options input[type="checkbox"]:checked + label,
.question .options input[type="radio"]:checked + label,
#question9 input[type="radio"]:checked + label {
    background-image: url('<?php bloginfo('template_url'); ?>/images/cx_score/checked.png');
    background-size: 17px 17px;
    background-repeat: no-repeat;
    background-position: left, center;
}

#question9 input[type="radio"]:checked + label {
    background-size: 14px 14px;
}

.questions #great {
    background: url('<?php bloginfo('template_url'); ?>/images/cx_score/thumb-up.png') no-repeat center;
    background-position-y: 28px;
    padding-top: 140px;
}

.questions #great h2 {
    color: var(--blue);
    font-size: 40px;
}

.questions #great h3 {
    font-weight: 300;
    color: var(--gray);
    margin: 0;
}

.buttons {
    width: 100%;
    max-width: 300px;
    margin: 0 auto;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    top: 345px;
    display: none;
}

.buttons button {
    color: #fff;
    font-weight: 500;
    font-size: 14px;
    padding: 9px 0;
    width: 110px;
    border: none;
    outline: none !important;
    border-radius: 50px;
    z-index: 999;
    transition: all 0.3s;
}

.buttons button:hover {
    cursor: pointer;
}

.buttons #back {
    background: var(--red);
    float: left;
}

.buttons #proceed {
    background: var(--blue);
    float: right;
}

.buttons #proceed:disabled,
.buttons #back:disabled {
    background: gray;
}

button:disabled:hover {
    cursor: auto;
}

#calculator {
    visibility: hidden;
    position: absolute;
    top: 80px;
    left: 50%;
    transform: translateX(-50%);
}

#calculator a {
    background: var(--blue);
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    display: block;
    font-size: 16px;
    text-align: center;
    margin: 0 auto;
    padding: 15px 0;
    border-radius: 50px;
    width: 230px;
    transition: all 0.3s;
}

#calculator a:hover {
    background: rgba(0, 0, 0, 0.5);
}

#report_form {
    display: none;
    width: 90%;
    margin: 0 auto;
    max-width: 400px;
    background: white;
    margin-top: 43px;
    border-radius: 0px;

}


#score, #score1, #score2, #score3, #score4, #score5, #score6, #score7, #score8, #score9 {
    position: absolute;
    top: 87px;
    font-size: 0.1px;
}

#score1 {
    top: 120px;
}
#score2 {
    top: 140px;
}
#score3 {
    top: 160px;
}
#score4 {
    top: 180px;
}
#score5 {
    top: 200px;
}
#score6 {
    top: 220px;
}
#score7 {
    top: 240px;
}
#score8 {
    top: 260px;
}

#score9 {
    top: 280px;
}


@media (max-width: 800px) {
	.left-img, .right-img
	{
		display: none;
	}
    main .salute h2
    {
            padding: 0px 10px;
    }
    body {
        overflow: hidden;
    }

    .head {
        padding: 11px 0 6px 0;
    }

    nav {
        display: none;
    }

    header h1 {
        text-align: center;
        background-size: 100px;
        height: auto;
        padding: 0;
    }

    #tab img {
        opacity: 0;
    }

    .questions {
        left: 0;
        top: 0px;
        border-radius: 0;
        transform:unset;
    }

    .question {
        border-radius: 0;
    }

    .question .question-header p {
        padding-left: 22px;
    }

    #question9 table {
        margin-top: 16px;
        max-width: 300px;
        transform: translateX(10px);
    }
      
    #question9 td {
        width: 70px; /* in consideration */
        padding: 6px 0;
        font-size: 7px;
    }
      
    #question9 th {
        padding: 0 4px;
        font-size: 10px;
    }

    #question9 label {
        font-size: 8px;
        font-weight: 600;
        background-size: 11px 11px;
        padding-left: 13px;
    }

    #question9 input[type="radio"]:checked + label {
        background-size: 11px 11px;
    }

    .buttons {
        top: 342px;
    }

    .buttons #back, .buttons #proceed {
        float: none;
    }
}
@media screen and (max-width: 767px)
{
#report_form .col-md-6:nth-child(even), .form-c .col-md-6:nth-child(odd) {
    padding: 8px 15px;
}
#report_form .col-md-12 {
    padding: 0px 0px;
}
.wpcf7-form
{
float: none;
}
#downbro
{
    margin-top: 20px;
}
}
</style>
 
<div class="container-fluid">
            <div class="row head">
                <header>
                    <h1>Kochar Tech</h1>

                    <nav>
                        <ul>
                            <li><img src="<?php bloginfo('template_url'); ?>/images/cx_score/smartphone.png" style="width: 12px"> + 91-98770-98771</li>
                            <li><img src="<?php bloginfo('template_url'); ?>/images/cx_score/envelope.png" style="width: 20px"> sales@kochartech.com</li>
                        </ul>
                    </nav>
                </header>
            </div>
  				<div id="particle-canvas"></div>
            <div class="row" style="position: relative;z-index: 9; overflow: hidden;    height: 100%;">

            	<div class="left-img">
            		<img src="<?php bloginfo('template_url'); ?>/images/cx_score/right-img.png" class="img-responsive">
            	</div>
            	<div class="right-img">
            		<img src="<?php bloginfo('template_url'); ?>/images/cx_score/left-img.png" class="img-responsive">
                    <img src="<?php bloginfo('template_url'); ?>/images/cx_score/checked.png" style="visibility: hidden;">
            	</div>
            	  

                <main id="main">
                    <div class="salute">
                        <h2 id="begin">What is your Customer<br>Experience Score</h2>
                        <button id="start">Find out now</button>
                    </div>

                    <div id="tab">
                        <img src="<?php bloginfo('template_url'); ?>/images/cx_score/Tab-frame--wo-shadow.png" alt="iPad">
                        <div class="ipad"></div>

                        <form class="questions" id="myForm">
                            <div class="question" id="great">
                                <h2>GREAT!</h2>
                                <h3>You are just one step away</h3>
                                
                            </div>

                           <?php /*  <div class="question" id="question9">
                                <div class="question-header">
                                    <p class="question-text">
                                        Have you integrated the below support tools across the below mentioned customer touch points?
                                    </p>
                                </div>
                
                                <div class="table">
                                    <table align="center" id="final_inputs">  
                                        <tr>
                                            <th></th>
                                            <td>Picture Guide</td>
                                            <td>Decision tree</td>
                                            <td>Chatbot</td>
                                            <td>cms</td>
                                        </tr>
                                        <tr>
                                            <th>Calls</th>
                                            <td>
                                                <input type="radio" id="calls_pg_y" name="calls_pg" value="yt if(ques9value[i].value=="yt")
                {
                    ques9values.push("5");
                }">
                                                <label for="calls_pg_y">Y</label>
                                                <input type="radio" id="calls_pg_n" name="calls_pg" value="nt">
                                                <label for="calls_pg_n">N</label> <br>
                                                <input type="radio" id="calls_pg_na" name="calls_pg" value="nat">
                                                <label for="calls_pg_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="calls_dt_y" name="calls_dt" value="yt">
                                                <label for="calls_dt_y">Y</label>
                                                <input type="radio" id="calls_dt_n" name="calls_dt" value="nt">
                                                <label for="calls_dt_n">N</label> <br>
                                                <input type="radio" id="calls_dt_na" name="calls_dt" value="nat">
                                                <label for="calls_dt_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="calls_cb_y" name="calls_cb" value="yt">
                                                <label for="calls_cb_y">Y</label>
                                                <input type="radio" id="calls_cb_n" name="calls_cb" value="nt">
                                                <label for="calls_cb_n">N</label> <br>
                                                <input type="radio" id="calls_cb_na" name="calls_cb" value="nat">
                                                <label for="calls_cb_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="calls_cms_y" name="calls_cms" value="yt">
                                                <label for="calls_cms_y">Y</label>
                                                <input type="radio" id="calls_cms_n" name="calls_cms" value="nt">
                                                <label for="calls_cms_n">N</label> <br>
                                                <input type="radio" id="calls_cms_na" name="calls_cms" value="nat">
                                                <label for="calls_cms_na">NA</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>In-app</th>
                                            <td>
                                                <input type="radio" id="app_pg_y" name="app_pg" value="yt">
                                                <label for="app_pg_y">Y</label>
                                                <input type="radio" id="app_pg_n" name="app_pg" value="nt">
                                                <label for="app_pg_n">N</label> <br>
                                                <input type="radio" id="app_pg_na" name="app_pg" value="nat">
                                                <label for="app_pg_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="app_dt_y" name="app_dt" value="yt">
                                                <label for="app_dt_y">Y</label>
                                                <input type="radio" id="app_dt_n" name="app_dt" value="nt">
                                                <label for="app_dt_n">N</label> <br>
                                                <input type="radio" id="app_dt_na" name="app_dt" value="nat">
                                                <label for="app_dt_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="app_cb_y" name="app_cb" value="yt">
                                                <label for="app_cb_y">Y</label>
                                                <input type="radio" id="app_cb_n" name="app_cb" value="nt">
                                                <label for="app_cb_n">N</label> <br>
                                                <input type="radio" id="app_cb_na" name="app_cb" value="nat">
                                                <label for="app_cb_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="app_cms_y" name="app_cms" value="yt">
                                                <label for="app_cms_y">Y</label>
                                                <input type="radio" id="app_cms_n" name="app_cms" value="nt">
                                                <label for="app_cms_n">N</label> <br>
                                                <input type="radio" id="app_cms_na" name="app_cms" value="nat">
                                                <label for="app_cms_na">NA</label>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Website</th>
                                            <td>
                                                <input type="radio" id="web_pg_y" name="web_pg" value="yt">
                                                <label for="web_pg_y">Y</label>
                                                <input type="radio" id="web_pg_n" name="web_pg" value="nt">
                                                <label for="web_pg_n">N</label> <br>
                                                <input type="radio" id="web_pg_na" name="web_pg" value="nat">
                                                <label for="web_pg_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="web_dt_y" name="web_dt" value="yt">
                                                <label for="web_dt_y">Y</label>
                                                <input type="radio" id="web_dt_n" name="web_dt" value="nt">
                                                <label for="web_dt_n">N</label><br>
                                                <input type="radio" id="web_dt_na" name="web_dt" value="nat">
                                                <label for="web_dt_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="web_cb_y" name="web_cb" value="yt">
                                                <label for="web_cb_y">Y</label>
                                                <input type="radio" id="web_cb_n" name="web_cb" value="nt">
                                                <label for="web_cb_n">N</label> <br>
                                                <input type="radio" id="web_cb_na" name="web_cb" value="nat">
                                                <label for="web_cb_na">NA</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="web_cms_y" name="web_cms" value="yt">
                                                <label for="web_cms_y">Y</label>
                                                <input type="radio" id="web_cms_n" name="web_cms" value="nt">
                                                <label for="web_cms_n">N</label> <br>
                                                <input type="radio" id="web_cms_na" name="web_cms" value="nat">
                                                <label for="web_cms_na">NA</label>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div> */?>
                
                            <div class="question" id="question8">
                                <div class="question-header">
                                    <p class="question-text">
                                        Do you use Content Management Service /Knowledge Base to handle customer queries?
                                    </p>
                                </div>
                
                                <div class="options" style="background: url('<?php bloginfo('template_url'); ?>/images/cx_score/CMS.png') no-repeat; background-size: 192px 187px; background-position: 7px 15px;">
                                    <input type="radio" name="cms_kb" id="ck_yes" value='y'>
                                    <label for="ck_yes">Yes</label>
                                    
                                    <input type="radio" name="cms_kb" id="ck_no" value='n'>
                                    <label for="ck_no">No</label>
                                    
                                    <input type="radio" name="cms_kb" id="ck_ns" value='na'>
                                    <label for="ck_ns">Not Sure</label>
                                </div>
                            </div>
                
                            <div class="question" id="question7">
                                <div class="question-header">
                                    <p class="question-text">
                                        Have you deployed a chatbot on your website or mobile app?
                                    </p>
                                </div>
                
                                <div class="options" style="background: url('<?php bloginfo('template_url'); ?>/images/cx_score/Bot.png') no-repeat; background-position: 6px 16px; background-size: 183px 185px;">
                                    <input type="radio" name="web_mobile" id="wm_yes" value='y'>
                                    <label for="wm_yes">Yes</label>
                                    
                                    <input type="radio" name="web_mobile" id="wm_no" value='n'>
                                    <label for="wm_no">No</label>
                                    
                                    <input type="radio" name="web_mobile" id="wm_ns" value='na'>
                                    <label for="wm_ns">Not Sure</label>
                                </div>
                            </div>
                
                            <div class="question" id="question6">
                                <div class="question-header">
                                    <p class="question-text">
                                        Do you use Decision Trees to handle customer queries?
                                    </p>
                                </div>
                
                                <div class="options" style="background: url('<?php bloginfo('template_url'); ?>/images/cx_score/Decision-Tree.png') no-repeat; background-position: 0 30px; background-size: 195px 170px">
                                    <input type="radio" name="tree_guide" id="tg_yes" value='y'>
                                    <label for="tg_yes">Yes</label>
                                    
                                    <input type="radio" name="tree_guide" id="tg_no" value='n'>
                                    <label for="tg_no">No</label>
                                    
                                    <input type="radio" name="tree_guide" id="tg_ns" value='na'>
                                    <label for="tg_ns">Not Sure</label>
                                </div>
                            </div>
                
                            <div class="question" id="question5">
                                <div class="question-header">
                                    <p class="question-text">
                                        Do you use Picture Guides to handle customer queries?
                                    </p>
                                </div>

                               <!--  <img src="<?php bloginfo('template_url'); ?>/images/cx_score/Picture-Guide.png" alt="picture guide"> -->
                
                                <div class="options" style="background: url('<?php bloginfo('template_url'); ?>/images/cx_score/Picture-Guide.png') no-repeat; background-position: 14px 26px">
                                    <input type="radio" name="picture_visual" id="pv_yes" value='y'>
                                    <label for="pv_yes">Yes</label>
                                    
                                    <input type="radio" name="picture_visual" id="pv_no" value='n'>
                                    <label for="pv_no">No</label>
                                    
                                    <input type="radio" name="picture_visual" id="pv_ns" value='na'>
                                    <label for="pv_ns">Not Sure</label>
                                </div>
                            </div>
                
                            <div class="question" id="question4">
                                <div class="question-header">
                                    <p class="question-text">
                                        No. of queries received per day?
                                    </p>
                                </div>
                
                                <div class="options" style="column-count: 2">
                                    <input type="radio" name="queries" id="hundred" value="100-1000">
                                    <label for="hundred">100-1,000</label>
                                    
                                    <input type="radio" name="queries" id="thousand" value="1000-2000">
                                    <label for="thousand">1,000-2,000</label>
                                    
                                    <input type="radio" name="queries" id="two_thousand" value="2000-5000">
                                    <label for="two_thousand">2,000-5,000</label>
                                    
                                    <input type="radio" name="queries" id="five_thousand" value="5000-10000">
                                    <label for="five_thousand">5,000-10,000</label>
                                    
                                    <input type="radio" name="queries" id="ten_thousand" value="10000+">
                                    <label for="ten_thousand">10,000+</label>
                                </div>
                            </div>
                
                            <div class="question" id="question3">
                                <div class="question-header">
                                    <p class="question-text">
                                        Which of the following channels you use to provide the customer support
                                    </p>
                                </div>
                
                                <div class="options" style="column-count: 2; transform: translateY(-30px);">
                                    <input type="checkbox" id="calls" name="channel" value="Calls">
                                    <label for="calls">Calls</label>
                                    
                                    <input type="checkbox" id="chat" name="channel" value="Chat">
                                    <label for="chat">Chat</label>
                                   
                                    <input type="checkbox" id="email" name="channel" value="Email">
                                    <label for="email">Email</label>
                                    
                                    <input type="checkbox" id="inapp" name="channel" value="In-app">
                                    <label for="inapp">In-app</label>
                                    
                                    <input type="checkbox" id="website" name="channel" value="Website">
                                    <label for="website">Website</span></label>
                                    
                                    <input type="checkbox" id="social" name="channel" value="Social">
                                    <label for="social">Social</label>
                                    
                                    <input type="checkbox" id="field" name="channel" value="Field">
                                    <label for="field">Field</label>
                                    
                                    <input type="checkbox" id="stores" name="channel" value="Stores/Branches">
                                    <label for="stores">Stores / Branches</label>
                                    
                                    <input type="checkbox" id="all" value="">
                                    <label for="all">Select all</label>
                                </div>

                                <script>
                                    // Select ALL button
                                      
                                    (function() {

                                        var all = document.getElementById('all');
                                        var channels = document.getElementsByName('channel');
                                         
                                        all.addEventListener('click', function() {
                                            channels.forEach(function(channel) {
                                                if (!all.checked) {
                                                    channel.checked = false;
                                                                                                      
                                                }
                                              /*  else if()
*/
                                                 else {
                                                    channel.checked = true;
                                                }

                                            });



                                        }, false);




                                        channels.forEach(function(channel) {
                                            channel.addEventListener('click', function() {
                                                all.checked = false;
                                            }, false);
                                        });


                                    })();
                                </script>
                            </div>
                
                            <div class="question" id="question2">
                                <div class="question-header">
                                    <p class="question-text">
                                        What kind of CRM do you use?
                                    </p>
                                </div>
                
                                <div class="options">
                                    <input type="radio" name="crm" id="custom" value="Custom Build CRM">
                                    <label for="custom">Custom Build CRM (Developed In-house)</label>
                                    
                                    <input type="radio" name="crm" id="third" value="3rd Party CRM">
                                    <label for="third">3rd Party CRM (Salesforce, Freshdesk, etc)</label>
                                </div>
                            </div>
                
                            <div class="question" id="question1">
                                <div class="question-header">
                                    <p>Your Industry?</p>
                                </div>
                
                                <div class="options" style="column-count: 2">
                                    <input type="radio" id="bfsi" name="industry" value="BFSI/FinTech">
                                    <label for="bfsi">BFSI/FinTech</label>
                                    
                                    <input type="radio" id="ecom" name="industry" value="E-Commerce">
                                    <label for="ecom">E-commerce</label>
                                    
                                    <input type="radio" id="travel" name="industry" value="Travel">
                                    <label for="travel">Travel</label>
                 
                                    
                                    <input type="radio" id="fmcg" name="industry" value="FMCG/FMCD">
                                    <label for="fmcg">FMCG/FMCD</label>
                                    
                                    <input type="radio" id="telecom" name="industry" value="Telecom">
                                    <label for="telecom">Telecom</label>
                                    
                                    <input type="radio" id="others" name="industry" value="Others">
                                    <label for="others">Others</label>
                                </div>
                            </div>
                        </form>
                    </div>

                    
                    <div class="buttons">
                        <button id="back" disabled>Back</button>
                        <button id="proceed" disabled>Proceed</button>
                    </div>
                </main>

                <div id="calculator">
                    <canvas id="canvas1" height="300" width="300"></canvas>
                    <div class="a"></div>
                    <div class="b"></div>
                    <a href="#" id="report">Get Report</a>
                </div>

                <div id="report_form">
                <h1>Get the Complete Report</h1>
                    <?php echo do_shortcode('[contact-form-7 id="86" title="CX Score"]'); ?>

                </div>

                <p style="position: absolute; top: 10px;" id="scores">
                   
                </p>
            </div>
        </div>

<?php get_footer(); ?>
<script src="<?php bloginfo('template_url'); ?>/js/script.js"></script>
<script type="text/javascript">
	// particle.min.js hosted on GitHub
// Scroll down for initialisation code

!function(a){var b="object"==typeof self&&self.self===self&&self||"object"==typeof global&&global.global===global&&global;"function"==typeof define&&define.amd?define(["exports"],function(c){b.ParticleNetwork=a(b,c)}):"object"==typeof module&&module.exports?module.exports=a(b,{}):b.ParticleNetwork=a(b,{})}(function(a,b){var c=function(a){this.canvas=a.canvas,this.g=a.g,this.particleColor=a.options.particleColor,this.x=Math.random()*this.canvas.width,this.y=Math.random()*this.canvas.height,this.velocity={x:(Math.random()-.5)*a.options.velocity,y:(Math.random()-.5)*a.options.velocity}};return c.prototype.update=function(){(this.x>this.canvas.width+20||this.x<-20)&&(this.velocity.x=-this.velocity.x),(this.y>this.canvas.height+20||this.y<-20)&&(this.velocity.y=-this.velocity.y),this.x+=this.velocity.x,this.y+=this.velocity.y},c.prototype.h=function(){this.g.beginPath(),this.g.fillStyle=this.particleColor,this.g.globalAlpha=.7,this.g.arc(this.x,this.y,1.5,0,2*Math.PI),this.g.fill()},b=function(a,b){this.i=a,this.i.size={width:this.i.offsetWidth,height:this.i.offsetHeight},b=void 0!==b?b:{},this.options={particleColor:void 0!==b.particleColor?b.particleColor:"#0098da",background:void 0!==b.background?b.background:"#eee",interactive:void 0!==b.interactive?b.interactive:!0,velocity:this.setVelocity(b.speed),density:this.j(b.density)},this.init()},b.prototype.init=function(){if(this.k=document.createElement("div"),this.i.appendChild(this.k),this.l(this.k,{position:"absolute",top:0,left:0,bottom:0,right:0,"z-index":1}),/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.background))this.l(this.k,{background:this.options.background});else{if(!/\.(gif|jpg|jpeg|tiff|png)$/i.test(this.options.background))return console.error("Please specify a valid background image or hexadecimal color"),!1;this.l(this.k,{background:'url("'+this.options.background+'") no-repeat center',"background-size":"cover"})}if(!/(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(this.options.particleColor))return console.error("Please specify a valid particleColor hexadecimal color"),!1;this.canvas=document.createElement("canvas"),this.i.appendChild(this.canvas),this.g=this.canvas.getContext("2d"),this.canvas.width=this.i.size.width,this.canvas.height=this.i.size.height,this.l(this.i,{position:"absolute"}),this.l(this.canvas,{"z-index":"1",position:"relative"}),window.addEventListener("resize",function(){return this.i.offsetWidth===this.i.size.width&&this.i.offsetHeight===this.i.size.height?!1:(this.canvas.width=this.i.size.width=this.i.offsetWidth,this.canvas.height=this.i.size.height=this.i.offsetHeight,clearTimeout(this.m),void(this.m=setTimeout(function(){this.o=[];for(var a=0;a<this.canvas.width*this.canvas.height/this.options.density;a++)this.o.push(new c(this));this.options.interactive&&this.o.push(this.p),requestAnimationFrame(this.update.bind(this))}.bind(this),500)))}.bind(this)),this.o=[];for(var a=0;a<this.canvas.width*this.canvas.height/this.options.density;a++)this.o.push(new c(this));this.options.interactive&&(this.p=new c(this),this.p.velocity={x:0,y:0},this.o.push(this.p),this.canvas.addEventListener("mousemove",function(a){this.p.x=a.clientX-this.canvas.offsetLeft,this.p.y=a.clientY-this.canvas.offsetTop}.bind(this)),this.canvas.addEventListener("mouseup",function(a){this.p.velocity={x:(Math.random()-.5)*this.options.velocity,y:(Math.random()-.5)*this.options.velocity},this.p=new c(this),this.p.velocity={x:0,y:0},this.o.push(this.p)}.bind(this))),requestAnimationFrame(this.update.bind(this))},b.prototype.update=function(){this.g.clearRect(0,0,this.canvas.width,this.canvas.height),this.g.globalAlpha=1;for(var a=0;a<this.o.length;a++){this.o[a].update(),this.o[a].h();for(var b=this.o.length-1;b>a;b--){var c=Math.sqrt(Math.pow(this.o[a].x-this.o[b].x,2)+Math.pow(this.o[a].y-this.o[b].y,2));c>120||(this.g.beginPath(),this.g.strokeStyle=this.options.particleColor,this.g.globalAlpha=(120-c)/120,this.g.lineWidth=.7,this.g.moveTo(this.o[a].x,this.o[a].y),this.g.lineTo(this.o[b].x,this.o[b].y),this.g.stroke())}}0!==this.options.velocity&&requestAnimationFrame(this.update.bind(this))},b.prototype.setVelocity=function(a){return"fast"===a?1:"slow"===a?.33:"none"===a?0:.66},b.prototype.j=function(a){return"high"===a?5e3:"low"===a?2e4:isNaN(parseInt(a,10))?1e4:a},b.prototype.l=function(a,b){for(var c in b)a.style[c]=b[c]},b});

// Initialisation

var canvasDiv = document.getElementById('particle-canvas');
var options = {
  particleColor: '#fff',
  interactive: true,
  speed: 'high',
  density: 'high'
};
var particleCanvas = new ParticleNetwork(canvasDiv, options);
</script>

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
    window.history.pushState({}, document.title, "/" + "/kk/cx-score");
</script>