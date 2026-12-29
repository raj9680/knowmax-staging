<?php 
/*
Template Name: New Home 25 version~2
*/
get_header("secondary");
?>
<html>
	
<style>
@import url('https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Titillium+Web:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700&display=swap');
* {
    font-family: Titillium Web;
    text-underline-position: from-font;
    text-decoration-skip-ink: none;
}
.sticky {
    background-color: #fff !important;
}	

h1 {
    font-size: 60px !important;
    font-weight: 700 !important;
}

h3 {
    font-size: 40px !important;
    font-weight: 700 !important;
    color: #444444 !important;
    line-height: 55px !important;
}
	 p{font-size: 20px;
		font-weight: 400;
		line-height: 30px;
	}
	.bg-white {
    --bs-bg-opacity: 1;
    background-color: transparent !important;
}
	
.white-text {
    color: #fff;
    line-height: 76px;
}

.text-gray {
    color: #9BECFF;
}

.btn-org {
    color: #fff;
    background-color: #EF7730;
    padding: 10px 30px;
    font-size: 18px;
    font-weight: 700;
    border-radius: 50px;
    text-decoration: none;
}

.sec-1-para {
    color: #fff;
    font-size: 20px;
    font-weight: 400;
    line-height: 30px;
}


/* header */

.sec-1 {

	background: linear-gradient(180deg, #12AFD3 0%, #12AFD3 100%);
    padding: 13rem 0;
    background-image: url(https://ph.maxicus.com/video/video/ktech.gif);
    background-repeat: no-repeat;
    background-size: cover;
	background-position:center;
}
	

.sec-1-row {
    justify-content: center;
    display: flex;
    align-items: center; text-align:center;
}

.our-clients { padding: 0px 0 0;}

.clients-logo-bg {
    z-index: 0;
    margin: auto 2px;
	background: #fff;
	border-radius:10px;
}

.client-logo1 {
    padding: 1px;
    width: 90% !important;
    filter: grayscale(1);
    opacity: 0.9;
    height: 85px;
	aspect-ratio: 3 / 2;
    object-fit: contain;
}
	.logo-area {display:flex; justify-content:center;}

.client-logo1:hover {
    filter: grayscale(0);
    opacity: 1;
}
/* 	.counter{grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); display: grid !important;gap: 1rem;} */
	.counter{display: flex !important;gap: 10px 0; flex-wrap:wrap;padding-top:20px;}
	.sec-2{background-color:#D7F2F9;padding:2rem 0 20px;}
	.sec-2-img img {width:100%; filter: drop-shadow(-20px -20px #2AC8ED);  border-radius: 38px 10px 10px 10px; position:relative; top:50px;}
.bn::after,
.counter-value,
.counter-value::after,
.k::after {
    content: "+";
    font-size: 30px;
    font-weight: 600;
    color: #0F93B2;
	text-align:left;
}

.edge-mob {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    margin: auto;
    border-radius: 5px;
    width: 175px !important;
	border:1px solid #D2D2D2;
	padding:5px 0;
	gap:10px;
	}

.count-para {
    margin-bottom: 0px !important;
    color: #0F93B2;
	 font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 15px !important;
	text-align:left;
}
	.sec-2 h3{text-align:left;}
	.sec-2 p{font-size: 20px;text-align:left;
		font-weight: 400;
		line-height: 30px;
	}
	.bw-btn{    justify-content: left; display: flex; margin-top: 15px;}
	.border-btn{padding:10px 20px; border:1px solid #000; color:#000; text-decoration:none; font-size:18px; font-weight:700;border-radius: 5px;}
	.sec-3 {
		padding: 65px 0 40px;
		text-align: center;
	}
	.sec-4 p{font-size: 20px; margin-bottom:40px;font-weight: 400;line-height: 30px;}

.sec-3 p {
    font-size: 20px;
    font-weight: 400;
    color: rgba(0, 0, 0, 1);
}

.sec-3 h4 {
    font-size: 30px;
    font-weight: 600;
    line-height: 45px;
    color: rgba(0, 0, 0, 1);
    padding: 20px 0 30px;
}
	.sec-3 img {width: 100%;}
	.red-c {text-decoration-color: red;}
	.sec-4 {text-align: center; background-color: #FAFAFA; padding: 40px 0;}
	.sol-text{text-decoration:none; width:auto;}

.box-img1 {
    background-image: linear-gradient(to top, #184355, #184355a3), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-70.png);
    background-position: center;
    background-repeat: no-repeat;
    backdrop-filter: blur(5px);
	background-size: cover;
}
	.box-img1:hover{
		background-image: linear-gradient(to top, #1ab4d8, #1ab4d8b0), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-70.png);
	}

.box-img2 {
    background-image: linear-gradient(to top, #184355, #184355a3), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-73.png);
    background-position: center;
    background-repeat: no-repeat;
    backdrop-filter: blur(5px);
	background-size: cover;
}
	.box-img2:hover{
		background-image: linear-gradient(to top, #1ab4d8, #1ab4d8b0), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-73.png);}

.box-img3 {
    background-image:linear-gradient(to top, #184355, #184355a3), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-72.png);
    background-position: center;
    background-repeat: no-repeat;
    backdrop-filter: blur(5px);
	background-size: cover;
}
	.box-img3:hover{
		background-image: linear-gradient(to top, #1ab4d8, #1ab4d8b0), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-72.png);}

.box-img4 {
    background-image:linear-gradient(to top, #184355, #184355a3), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-74.png);
    background-position: center;
    background-repeat: no-repeat;
    backdrop-filter: blur(5px);
	background-size: cover;
}
	.box-img4:hover{
		background-image: linear-gradient(to top, #1ab4d8, #1ab4d8b0), url(https://www.kochartech.com/wp-content/uploads/2020/07/Rectangle-74.png);}

.box {
/*     width: 267px; */
    height: 215px;
    text-align: left;
    padding: 5px 20px;
	border-radius: 9px 9px 0 0;
}

.sol-box {
    width: 268px !important;
    height: 280px;
    margin: auto;
    border: 2px solid #184355;
    border-radius: 15px;
    padding: 0;
}
	.sol-box:hover{border: 2px solid #0dcaf0;}

.sol-box h4 {
    color: #fff;
    font-size: 32px;
    font-weight: 700;
	padding-top: 20px;
}

.sol-box p {
    color: #fff;
    font-weight: 400;
    font-size: 18px;
    line-height: 24px;
    margin-bottom: 0;
	padding-top: 20px;
}

.down-area {
    position: relative;
    top: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 40px;
    padding: 0 20px;
}

.sec-5 {
    text-align: center;
    padding: 40px 0;
}

.social {
    background-image: url("https://www.kochartech.com/wp-content/uploads/2020/07/Group-1000007534.png");
    background-repeat: no-repeat;
    background-position: center;
    width: 100%;
    padding: 40px 0;
    text-align: center;
	background-size:cover;
}

.div-logo {
    text-align: left;
}

.div-logo-img {
    background: #fff;
    padding: 10px 40px 10px 10px;
    border-radius: 0 70px 70px 0;
}

.div-text {
    text-align: center;
    color: #fff !important;
    padding:0 20px;
}

.div-text h3 {color: #fff !important;}
.div-text h4{font-size: 30px; font-weight: 400; padding: 0px 0 10px;}
.div-head{display:none;}
.div-head h3 {
    color: #fff !important;
    padding-bottom: 20px;
}
	.abhya{display:flex;}
.si {
    display: flex;
    justify-content: space-around;
    background: #fff;
    color: #095E72;
    font-weight: 600;
    font-size: 18px;
    align-items: center;
    padding: 10px;
    border-radius: 5px;
}

.si p {
    margin: 0;
}

#social .owl-item.active.center {
    z-index: 99;
    opacity: 1;
}

#social .owl-item.active {
    opacity: 0.5;
}

#social .owl-item {
    opacity: 0;
}

#social .item {
    text-align: center;
    padding: 0px 5px 5px;
    opacity: 1;
    -webkit-transform: scale3d(0.8, 0.8, 1);
    transform: scale3d(0.8, 0.8, 1);
    -webkit-transition: all 0.3s ease-in-out;
    -moz-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
/*     background-color: #FFF; */
    border-radius: 20px;
}

#social .owl-item.active.center .item {
    opacity: 1;
    -webkit-transform: scale3d(1.0, 1.0, 1);
    transform: scale3d(1.0, 1.0, 1);
    background-color: #FFF;
    border-radius: 20px;
    padding: 0 0;
}

#social .owl-carousel .owl-item img {
    transform-style: preserve-3d;
    max-width: 100%;
    margin: 10px auto 10px;
	height:350px !important;
}

#social.owl-carousel .owl-dots {
    display: block;
}

#social.owl-carousel .owl-nav {
    display: none;
    position: relative;
    bottom: 15rem;
}
	
#social.owl-carousel .owl-nav button.owl-next, .owl-carousel .owl-nav button.owl-prev, .owl-carousel button.owl-dot{
	width: 10px;
    height: 10px;
    background-color: #7a7777;
    border-radius: 50px;
    margin-left: 4px;
	}	

#social	button.owl-dot.active {
    width: 10px;
    height: 10px;
    background-color: #b5b5b5;
    border-radius: 50px;
}
	

#social.owl-carousel .owl-nav .owl-prev span {
/*     display: none; */
}
	
	

#social.owl-carousel .owl-nav .owl-next span {
/*     display: none; */
}
	.text-muted{
		display: block;
    bottom: 0;
    position: absolute;
    font-size: 20px;
    font-weight: 600;
    color: #fff !important;
    background-image: linear-gradient(177deg, #ffffff94, #134f54);
    padding: 10px 0;
    border-radius: 0px 0px 15px 15px;
    margin-bottom: 0 !important;
		width:100%;
	}
	.img-soc {max-height: 300px; border-radius:15px 15px 25px 25px;}
	
.caro {padding-top: 40px;}

.indus {
    padding-top: 2%;
    text-align: center;
    background: #f7f7f7;
}
.indus h3 {color: #1AB4D8 !important;}
.indus p {color: #EF7730;}
.news-list img {width: 100%;}

.maxlab {
    padding: 50px 0;
}

.max-logo {
    padding: 30px 0;
	width: 30%;
}

.maxlab h4 {
    color: #EF7730;
    font-size: 24px;
    font-weight: 600;
    padding: 10px 0 10px;
}

.max-be {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFAEC;
    border-radius: 5px;
    padding: 10px;
}

.max-be p {
    margin-bottom: 0;
	    font-size: 16px !important;
    line-height: 20px !important;
}

.max-be a {
    background: #EF7730;
    padding: 10px 20px;
    text-decoration: none;
    color: #fff;
    border-radius: 50px;
}
	.c-img{
		width:100%;
	}

.faq {
    padding: 40px 0;
    text-align: center;
}
	
.al-maxlb{align-items: flex-end;}
	
.abt-btn {
    background: #EF7730;
    color: #fff;
    padding: 5px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 24px;
    font-weight: 700;
    margin-right: 20px;
	border:1px solid #444 !important;
}
	.sol-link{text-decoration:none; width:auto;}

.sol-btn {
    background: #f4f4f4;
    color: #444444 !important;
    padding: 5px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 24px;
    font-weight: 700;
	border:1px solid #444 !important;
}
	.sol-btn:hover{
	background: #EF7730;
    color: #fff;
	}
	.sol-btn:active{
	background: #EF7730;
    color: #fff;
	}

.faq-btn {
    padding: 20px 0 40px;
	padding: 20px 0 40px;
    margin: 0 auto;
    justify-content: center;
    text-align: -webkit-auto;
    display: flex;
	flex-wrap:wrap;
}

.faq-question {
    color: #1B1139;
    font-size: 18px;
    font-weight: 600;
}

.accordion-item {
    padding: 15px 10px;
    margin-bottom: 15px;
    box-shadow: 0px 24.56px 32.74px -14.73px #95959540;
	border: 1px solid #e5e3e361;
}

.faq .accordion-button::after {
    width: 20px;
    background-size: auto;
    height: auto;
    background-position: center;
    content: '+' !important;
    background-image: none !important;
    color: #EF7730;
    font-weight: 600;
    font-size: 30px;
}

.faq .accordion-button:not(.collapsed)::after {
    width: 19px;
    background-size: auto;
    height: 41px;
    background-position: center;
    content: '-' !important;
    background-image: none !important;
}

.accordion-body.para {
    text-align: left;
}
	.news-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
}
	.company_awards_single_new {
    width: 200px;
    text-align: center;
    padding: 30px 5px;
    margin-right: 4%;
    align-self: center;
    margin-top: 20px;
}
	.company_awards_single_new .company_awards_single_new_inner {
    background-image: url(https://www.kochartech.com/wp-content/uploads/2020/07/Award.webp);
    background-size: cover;
    background-repeat: no-repeat;
    font-family: 'Oswald', sans-serif;
    font-size: 15px;
    line-height: 24px;
    height: 156px;
    padding-top: 28px;
    letter-spacing: 0.1px;
    font-weight: 600;
    padding: 28px 18px 0;
    margin: 0 0px;
}
	.company_awards_single_new h5 {
    font-family: 'Oswald', sans-serif;
    font-size: 16px;
    color: #1AB4D8;
    margin-top: 20px;
}

	 .careers h2 {
    color: #000;
    font-size: 40px;
    margin-bottom: 0;
    letter-spacing: -.3px;
/*     text-transform: uppercase; */
	margin-top: 30px;
	font-weight: 700;
}
	.careers p {
    font-size: 17px;
    padding-top: 20px;
    padding-bottom: 20px;
    font-weight: 600;
}
	.bring{
		padding:40px 0;
		    background: linear-gradient(0deg, #EBFBFF, #EBFBFF);
	}
	.bring img{width:100%;}
	.careers a {
    background: #ef7730;
    color: #fff;
    text-decoration: none;
    text-align: center;
    padding: 10px 25px;
    border-radius:50px;
    font-weight: 600;
	font-size: 18px;
}
	.c_ta {margin-left: 10px; background:#fff !important; color:#ef7730 !important; border:1px solid #ef7730; }
	.for-desktop{display:block;}
	.for-mobile{display:none;}
	.about-faq {
    display: flex;
    flex-wrap: wrap;
}
	.faq-col {
    width: 45%;
    margin: 5px 20px;
}
/* 	.solu-faq{display:none;} */
	
	.tablink {
  background-color: #f4f4f4;
  color: #444;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  font-size: 17px;
  width: 25%;
}
	.tablink:hover {background-color: #d1d1d1;}
	.sec-4-row{gap: 0 20px;}
	.accelerate_cta_left a:hover {color: #FFF; background-color: #10abcf; border: 2px solid #fff;}
	
	@media only screen and (max-width:767px){
		h3 {font-size: 30px !important;}
		.sec-1 {padding:8rem 0;}
		.accelerate_cta_left {display: flex;align-items: center;justify-content: center;padding: 30px 15px;flex-wrap: wrap;text-align: center;}
		.accelerate_cta_left h2 {font-size: 30px !important;font-weight: 700;text-align: center !important;margin: 15px 0 !important;}
		.tab {font-size:20px;}
		.tablink{width:auto;}
		.sec-2-row{flex-direction: column-reverse;}
		.solu-faq{flex-wrap:wrap;}
		.faq-col {width: 100%; margin:0;}
		.faq {padding: 40px 0 0;}
		.faq h3{font-size: 30px !important; line-height: 40px !important;}
		.abt-btn {padding: 5px 25px; font-size: 20px;}
		.sol-btn {padding: 5px 25px; font-size: 20px;}
		.maxlab {padding: 30px 0;}
		.max-be {display: flex; justify-content: center; flex-wrap: wrap; gap: 10px;}
		.max-logo {padding: 15px 0;width: 40%; display:none;}
		.maxlab h3 {text-align: center; line-height: 35px !important;font-size: 30px !important;}
		.maxlab h4 {text-align: center;}
		.maxlab p {text-align: center;    font-size: 18px!important;}
		.indus h3 {color: #1AB4D8 !important;font-size: 30px !important;line-height: 35px !important;}
		.abhya {display: flex; flex-wrap: wrap; justify-content: center;}
		.div-logo-img {padding: 10px 40px;border-radius: 5px;}
		.div-text h3 {font-size: 30px !important;}
		.div-text h4{font-size:22px !important; font-weight:600;}
		.div-text p{font-size:18px !important;}
		.company_awards_single_new {margin-right:0;}
		.sec-5 h3 {font-size: 30px !important;}
		.sec-4 p{font-size: 18px;}
		.box {padding: 5px 10px;}
		.sol-box {margin:10px auto; width:90% !important;}
		.sec-5 {padding:0 0;}
		.down-img{width:100px; }
		.sec-4-row { gap: 0 0px;}
		.sol-box h4 {font-size: 22px;}
		.sol-box p {padding-top: 10px;}
		.for-desktop{display:none;}
		.for-mobile{display:block;}
		.sec-3 {padding: 30px 0 30px;}
		.edge-mob { margin: 10px 5px; width: 45% !important;padding:0 0 0 25px;}
		.edge-mob-one{padding: 4px 0 4px 10px!important;}
		.bn::after, .counter-value, .counter-value::after, .k::after {font-size: 20px;}
		.count-para {font-size: 12px !important; line-height: 14px !important;padding:5px 0px !important;}
		#counter{gap:12px 0;}
		.sec-2 p {font-size: 18px; width:100%; padding: 0 0 0 5px;}
		.sec-2 h3{font-size:30px !important;  text-align: center;}
		.col {flex: none;}
		.bw-btn {padding:0 15px;}
		.our-clients {padding: 1rem 0 1rem;}
		.clients-logo-bg {padding: 0rem 0 0rem;}
		.sec-1 h1{font-size:32px!important;}
		.sec-1-row { text-align: center; gap: 20px 0;}	
		.company_awards_single_new .company_awards_single_new_inner{ font-size:14px; }
		.careers h2 {font-size:26px; text-align:center;}
		.bring-row {flex-direction:column-reverse;}
	}
	
	@media only screen and (max-width: 500px){
		 #counter { gap: 10px 0; justify-content:center;}
		.edge-mob { padding: 0 0 0 10px;}
		.sec-3 h4 { padding: 20px 10px 30px;line-height:26px; font-size:24px;}
		.client-logo1 {height:50px; width:100% !important;}
		
	}
	
	
	@media only screen and (max-width:1200px){
		 .careers {position: static;width: 90%;margin: 0 auto;background: rgb(255 255 255 / .9);padding-top: 10px;padding-bottom: 40px;padding-left: 20px;}
		 .careers a {display: block;margin: 20px 0;width: 95%; }

	}
	
</style>

<body>
    <section class="sec-1">
        <div class="container">
            <div class="row sec-1-row">
                <div class="col-md-8">
                    <h1><span class="white-text">Enabling </span><span class="text-gray">Converged CX</span></h1>
                    <h2 class="sec-1-para">We empower businesses to create exceptional customer experiences through our technology solutions & managed services.</h2>
                    <br>
                    <a href="https://www.kochartech.com/contact/" class="btn-org">Learn More</a>
                </div>
                
            </div>
        </div>
	</section>
	<section class="our-clients">
		<div class="container">
			<div class="row align-items-center text-left">
				<div class="col-md-12">
					<div class="clients-logo-bg">
						<div class="brand-carousel owl-carousel">
							<div class="logo-area">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Airtel-1.svg" alt="ajio" class="client-logo1 ">
							</div>
							<div class="logo-area">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Frame-138.svg" alt="swiggy" class="client-logo1 big-logo">
							</div>
							<div class="logo-area">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Frame-136.svg" alt="vodaphone" class="client-logo1">
							</div>
							<div class="logo-area">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Frame-140.svg" alt="icici" class="client-logo1">
							</div>
							<div class="logo-area">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Frame-139.svg" alt="oredoo" class="client-logo1">
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
    <section class="sec-2">
        <div class="container">
            <div class="row align-items-center text-center sec-2-row">
				<div class="col-md-4 sec-2-img">
					<img src="https://www.kochartech.com/wp-content/uploads/2020/07/KBP-asr.png">
				</div>
                <div class="col-md-8">
                    <h3>Who We are?</h3>
                    <p>With over 25 years of experience managing billions of meaningful interactions, we truly understand the customer engagement space and the ever-evolving perspectives shaping the future of CX. We enable brands to provide outstanding customer experiences at every touchpoint because we recognise how important each interaction is to you. </p>
					<div id="counter" class="d-grid  align-items-center g-2 align-items-center counter">
                        <div class="edge-mob edge-mob-one">
                            <div class="counter-value" data-count="25">25</div>
                            <p class="count-para">Years in Business</p>
                        </div>
                        <div class="edge-mob">
                            <div class="counter-value" data-count="50">50</div>
                            <p class="count-para">Countries<br>Products Deployed</p>
                        </div>
                        <div class="edge-mob">
                            <div class="counter-value" data-count="100">100</div>
                            <p class="count-para">Enterprise<br>Clients</p>
                        </div>
                        <div class="edge-mob">
                            <div class="counter-value" data-count="5">5000</div>
                            <p class="count-para">Happy<br>Employees</p>
                        </div>
                    </div>
<!-- 					<div class="bw-btn">
						<a href=" " class="border-btn">Learn More</a>
					</div> -->
					
                </div>

            </div>
        </div>
    </section>

    
    <section class="sec-3">
        <div class="container">
            <div class="row">
                <h3>What we do?</h3>
                <p>We believe that the customer experience is essential to business today, and it is the business itself. We empower brands to enhance customer experiences with agility and innovation, using cutting-edge technology to deliver exceptional,
                    omnichannel and unified customer engagement</p>
                <h4>Customer Experience is the <span class="cross"><del class="red-c">key to</del></span> business today</h4>
                <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-1000007566.svg" class="for-desktop">
				<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-1000007593.svg" class="for-mobile">
            </div>
        </div>
    </section>
    <section class="sec-4" id="solutions">
        <div class="container">
            <div  class="row d-flex gx-4 sec-4-row" >
                <h3>Our Portfolio Offerings</h3>
                <p>Our comprehensive CX solutions seamlessly integrate people, processes, and managed services to drive digital transformation, empowering businesses to deliver outstanding customer experiences</p>
				
                <div class="col-md-3 col-sm-12 sol-box">
					<a href="https://maxicus.com/" class="sol-link">
                    <div class="box box-img1">
                        <h4>CX<br>Solutions</h4>
                        <p>Enabling enterprises deliver great CX</p>
					</div>
                        <div class="down-area">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/image-30.png" class="down-img">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Vector.png">
                        </div>
						</a>
                </div>
				
			
                <div class="col-md-3 col-sm-12  sol-box">
						<a href="https://kocharsoft.com/" class="sol-link">
                    <div class="box box-img2">
                        <h4>SaaS<br>Solutions</h4>
                        <p>AI driven unified product suite for digital transformation</p>
						  </div>
                        <div class="down-area">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/K-Soft-Logo-1.png" class="down-img">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Vector.png">
                        </div>
							</a>
                </div>
				
				
                <div class="col-md-3 col-sm-12  sol-box">
					<a href="https://igzy.com/" class="sol-link">
                    <div class="box box-img3">
                        <h4>Phygital<br>Solutions</h4>
                        <p>AIoT platform helping organizations in phygital transformation</p>
						</div>
                        <div class="down-area">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/image-8-1.png" class="down-img">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Vector.png">
                        </div>
						</a>
                </div>
				
				
                <div class="col-md-3 col-sm-12  sol-box">
					<a href="https://kochiva.com/" class="sol-link">
                    <div class="box box-img4">
                        <h4>Upskilling<br>Solutions</h4>
                        <p>Skilling arm of KocharTech on a mission to offer industry relevant online courses.</p>
						 </div>
                        <div class="down-area">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/1925620078848.png" class="down-img">
                            <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Vector.png">
                        </div>
							</a>
                     </div>
			
            </div>
        </div>
    </section>
    <section class="sec-5">
        <div class="container">
            <div class="row">
                <h3>Converged CX Framework </h3>
                <p>Human Brilliance Augmented By Tech Innovation​</p>
                <img src="https://ph.maxicus.com/video/video/KochartechWebsite.gif">
            </div>
        </div>
    </section>

    
    <section class="indus">
        <div class="container">
            <div class="row">
                <h3>Industry-Recognized Excellence</h3>
                <p>We push boundaries and set the standard, as recognized by industry leaders.</p>
                <div class="news-list">
<!--                     <img src="https://www.kochartech.com/wp-content/uploads/2020/07/image-51.png"> -->
					<div class="company_awards_single_new">
						<div class="company_awards_single_new_inner">Leader in<br>Driving CX <br>Excellence</div>
						<h5>- Gain Skills Media</h5>
					</div>
					<div class="company_awards_single_new">
						<div class="company_awards_single_new_inner">Best Knowledge<br>Management<br>Software Award</div>
						<h5>- Times Ascent</h5>
					</div>
					<div class="company_awards_single_new">
						<div class="company_awards_single_new_inner">CX Innovator<br>of the Year 2024</div>
						<h5>- UBS Forums</h5>
					</div>
					<div class="company_awards_single_new">
						<div class="company_awards_single_new_inner">20 Most<br>Promising Enterprise<br>Mobility Companies</div>
						<h5>- CIO Review</h5>
					</div>
                </div>
            </div>
        </div>
    </section>
    <section class="maxlab">
        <div class="container">
            <div class="row al-maxlb">
                <div class="col-md-6">
                    <img src="https://www.kochartech.com/wp-content/uploads/2020/07/logo-1-1.png" class="max-logo">
                    <h3>Your Partner for Innovation</h3>
                    <h4>Support Beyond Just Funding</h4>
                    <p>At KocharTech, we’re more than investors—we’re your dedicated partners, guiding you through every step of your entrepreneurial journey. From inspiring workspaces to expert mentorship and industry connections, we provide the tools and
                        support you need to launch, grow, and scale your innovative ideas into impactful businesses.</p>
                    <div class="max-be">
                        <img src="https://www.kochartech.com/wp-content/uploads/2020/07/icons8_idea.png">
                        <p>Want to co-create a venture with MaxLabs?</p>
                        <a href="https://www.kochartech.com/contact/">Submit Your Ideas!</a>
                    </div>
                </div>
				<div class="col-md-6">
					<div id="maxlab-caro" class="owl-carousel">
						<div class="item shadow-lg">
							<div class="itemdiv rounded">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/image-photo-generated-by-ai-scaled.jpg" class="c-img">						</div>
						</div>
<!-- 						<div class="item shadow-lg">
							<div class="itemdiv rounded">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/sustainable-growth-concept-with-green-sprouts-human-hands-1.png" class="c-img">						</div>
						</div>
						<div class="item shadow-lg">
							<div class="itemdiv rounded">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/group-1.png" class="c-img">						</div>
						</div>
						
						<div class="item shadow-lg">
							<div class="itemdiv rounded">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/group-2.png" class="c-img">						</div>
						</div>
						<div class="item shadow-lg">
							<div class="itemdiv rounded">
								<img src="https://www.kochartech.com/wp-content/uploads/2020/07/group-3.png" class="c-img">						</div>
						</div> -->
					</div>
				</div>
            </div>
        </div>
    </section>
	
	<section class="bring">
		<div class="container">
			<div class="row align-items-center bring-row">
				<div class="col-md-6">
					<img src="https://www.kochartech.com/wp-content/uploads/2020/07/group-4-1.png">
				</div>
				<div class="col-md-6 careers">
					<h2>Bring Your Personality to Work</h2>
					<p>We empower individuals to transform into Solution Providers across BPM, IoT &amp; Digital Transformation.</p>
					<a href="https://www.kochartech.com/careers">Current Career Opportunities</a>
					<a href="https://www.kochartech.com/contact/" class="c_ta">Contact Us</a>
				</div>
			</div>
		</div>
	</section>
	
	<section class="social">
		<div class="abhya">	
		<div class="col-md-2 div-logo">
			<a href="https://kocharfoundation.org/" target="_blank"> <img src="https://www.kochartech.com/wp-content/uploads/2020/07/logo-2.png" class="div-logo-img"></a>
            
			</div>
                <div class="col-md-8 div-text">
                    <h3>Our CSR Initiatives</h3>
					<h4>Empowering Lives, Creating Opportunities</h4>
                    <p>At Kochar Foundation, we believe in making a positive impact and creating opportunities for the underprivileged in society. Founded in 2018 as the Corporate Social Responsibility (CSR) arm of the Kochar Group, our mission is to provide education, employment, and entrepreneurship to those who need it the most.</p>
                </div>
			</div>
                
		<div class="container">
            <div class="row">
                <div class="caro">
                    <div class="col-md-12 col-sm-12">
                        <div id="social" class="owl-carousel">
                            <!--social -->
                            <div class="item shadow-lg">
                                <div class="itemdiv rounded">
                                    <div class="social-box">
										<a href="https://kocharfoundation.org/" target="_blank">                                        <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Education-1.png" alt="" class="img-soc">
                                        <p class="mb-4 text-muted">Education</p></a>

                                    </div>
                                </div>
                            </div>
                            <!--social 2 -->
                            <div class="item shadow-lg">
                                <div class="itemdiv rounded">
                                    <div class="social-box">
										<a href="https://kocharfoundation.org/" target="_blank">
                                        <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Employement-1.png" alt="" class="img-soc">
											<p class="mb-4 text-muted">Employment</p></a>
                                    </div>
                                </div>
                            </div>
                            <!--social 3 -->
                            <div class="item shadow-lg">
                                <div class="itemdiv rounded">
                                    <div class="social-box">
										<a href="https://kocharfoundation.org/" target="_blank">
                                        <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Entepreneurship-1.png" alt="" class="img-soc">
											<p class="mb-4 text-muted">Entrepreneurship</p></a>
                                    </div>
                                </div>
                            </div>
							<!--social 3 -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
	<style>
	.tab {
            display: flex;
            cursor: pointer;
            padding: 10px 50px;
           font-weight:700;
			font-size:24px;
            margin-right: 15px;
            border-radius: 50px;
			background:#fff;
			border:1px solid #444444;
		color: #444;
        }
        .tab.active {
            background: #EF7730;
            border: none;
            color:#fff;
        }
        .tab-container {
            display: flex;
			gap: 12px;
/*             border-bottom: 1px solid #ccc; */
        }
        .tab-content {
            display: none;
            padding: 20px;
/*             border: 1px solid #ccc; */
        }
        .tab-content.active {
            display: flex;
			flex-wrap:wrap;
        }
	</style>
	
	<section class="faq">
		<div class="container">
			<div class="row">
				<h3>Got Questions? We've got Answers</h3>
				<div class="tab-container faq-btn">
					<div class="tab active" onclick="openTab(event, 'tab1')">About us</div>
					<div class="tab" onclick="openTab(event, 'tab2')">Our Solutions</div>
				</div>
				<div id="tab1" class="tab-content active">
						
                <div class="col-12 col-lg-6 faq-col">
                    <div class="accordion1" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header " id="flush-headingOne">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    What is KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech is a Converged Customer Experience (CX) solutions provider, established in 2002, with over 25 years of expertise in serving global enterprises.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                   How many divisions come under KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech operates through four divisions: Maxicus, KocharSoft, Igzy, and Kochiva, each offering unique solutions in CX and technology.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                   Where is KocharTech located?
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech is headquartered in Amritsar, with a corporate office in Gurgaon and five offices in Amritsar, Gurgaon, Vadodara, Kolkata, and Bangalore.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 faq-col faq-mob">
                    <div class="accordion1" id="accordionFlushExample-2">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                    Who is the founder of KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Jitendra Jain (JJ), a visionary entrepreneur, founded KocharTech and has led its growth into a global CX solutions provider.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                   How many employees work at KocharTech?
    
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">KocharTech has a team of 5,000+ skilled professionals delivering innovative solutions to clients worldwide.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingSix">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                   How can I apply for a job at KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">You can visit maxicus.com/careers to explore current job openings and apply directly.</div>
                            </div>

                        </div>
                    </div>
                </div>
				</div>
				
				<div id="tab2" class="tab-content">
					
                <div class="col-12 col-lg-6 faq-col">
                    <div class="accordion1" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header " id="flush-headingOne">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    What services does KocharTech provide?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">
									KocharTech offers:

1. D2C Solutions: Helping brands connect directly with customers to improve engagement and retention.

2. Managed Services: Offering secure, scalable IT solutions to enhance business efficiency.

3. Omni-Channel Support: Providing seamless customer experiences across multiple channels.

4. Phygital Solutions: Merging IoT with physical and digital environments for smarter operations.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                   What is Maxicus, and what does it do?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">Maxicus is a KocharTech division specializing in managed CX and back-office services, enhancing efficiency and satisfaction
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                   What does KocharSoft focus on?
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharSoft develops software solutions that simplify operations and enhance customer journeys for businesses globally.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 faq-col faq-mob">
                    <div class="accordion1" id="accordionFlushExample-2">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                   What is Igzy’s role in KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Igzy delivers IoT-based solutions for real-time monitoring, smart security, and automated operations across industries.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                   What is Kochiva, and how does it help
    
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Kochiva offers training in languages, IT, and professional skills, preparing individuals for better career opportunities.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingSix">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                  Can KocharTech customize solutions for businesses?
                                </button>
                            </h2>
                            <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Yes, KocharTech develops tailored solutions to address specific challenges and achieve business goals effectively.</div>
                            </div>

                        </div>
                    </div>
                </div>
				</div>

			</div>
		</div>
	</section>
       
	
	
	
	
	
<!--     <section class="faq">
        <div class="container">
            <div class="row">
                <h3>Got Questions? We've got Answers</h3>
                <div class="faq-btn">
					<button class="abt-btn tablink" onclick="openCity('about-us', this, '#EF7730')" id="defaultOpen">About us</button>
					<button class="sol-btn tablink" onclick="openCity('solu-us', this, '#EF7730')">Our Solutions</button>
                </div>
				<div id="about-us" class="about-faq tabcontent" >	
                <div class="col-12 col-lg-6 faq-col">
                    <div class="accordion1" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header " id="flush-headingOne">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    What is KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech is a Converged Customer Experience (CX) solutions provider, established in 2002, with over 25 years of expertise in serving global enterprises.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                   How many divisions come under KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech operates through four divisions: Maxicus, KocharSoft, Igzy, and Kochiva, each offering unique solutions in CX and technology.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                   Where is KocharTech located?
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharTech is headquartered in Amritsar, with a corporate office in Gurgaon and five offices in Amritsar, Gurgaon, Vadodara, Kolkata, and Bangalore.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 faq-col faq-mob">
                    <div class="accordion1" id="accordionFlushExample-2">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                    Who is the founder of KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Jitendra Jain (JJ), a visionary entrepreneur, founded KocharTech and has led its growth into a global CX solutions provider.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                   How many employees work at KocharTech?
    
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">KocharTech has a team of 5,000+ skilled professionals delivering innovative solutions to clients worldwide.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingSix">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                   How can I apply for a job at KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">You can visit maxicus.com/careers to explore current job openings and apply directly.</div>
                            </div>

                        </div>
                    </div>
                </div>
				</div>
				
				
				<div id="solu-us" class="solu-faq tabcontent">	
                <div class="col-12 col-lg-6 faq-col">
                    <div class="accordion1" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header " id="flush-headingOne">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    What services does KocharTech provide?
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">
									KocharTech offers:

1. D2C Solutions: Helping brands connect directly with customers to improve engagement and retention.

2. Managed Services: Offering secure, scalable IT solutions to enhance business efficiency.

3. Omni-Channel Support: Providing seamless customer experiences across multiple channels.

4. Phygital Solutions: Merging IoT with physical and digital environments for smarter operations.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingTwo">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                   What is Maxicus, and what does it do?
                                </button>
                            </h2>
                            <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">Maxicus is a KocharTech division specializing in managed CX and back-office services, enhancing efficiency and satisfaction
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingThree">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                   What does KocharSoft focus on?
                                </button>
                            </h2>
                            <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body para">KocharSoft develops software solutions that simplify operations and enhance customer journeys for businesses globally.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 faq-col faq-mob">
                    <div class="accordion1" id="accordionFlushExample-2">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFour">
                                <button class="accordion-button collapsed h3-heading accordion-button-js faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                   What is Igzy’s role in KocharTech?
                                </button>
                            </h2>
                            <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Igzy delivers IoT-based solutions for real-time monitoring, smart security, and automated operations across industries.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingFive">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                   What is Kochiva, and how does it help
    
                                </button>
                            </h2>
                            <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Kochiva offers training in languages, IT, and professional skills, preparing individuals for better career opportunities.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingSix">
                                <button class="accordion-button collapsed h3-heading faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                  Can KocharTech customize solutions for businesses?
                                </button>
                            </h2>
                            <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix" data-bs-parent="#accordionFlushExample-2">
                                <div class="accordion-body para">Yes, KocharTech develops tailored solutions to address specific challenges and achieve business goals effectively.</div>
                            </div>

                        </div>
                    </div>
                </div>
				</div>
					
            </div>
        </div>

    </section> -->


<?php get_footer("secondary"); ?>
				
 <script>
        function openTab(event, tabId) {
            let tabs = document.querySelectorAll(".tab");
            let contents = document.querySelectorAll(".tab-content");
            
            tabs.forEach(tab => tab.classList.remove("active"));
            contents.forEach(content => content.classList.remove("active"));
            
            event.currentTarget.classList.add("active");
            document.getElementById(tabId).classList.add("active");
        }
    </script> 				
<script>
        $(document).ready(function() {
            $('.brand-carousel').owlCarousel({
                stagePadding: 0,
                loop: true,
                margin: 10,
                autoplay: true,
                slideTransition: 'linear',
                autoplayTimeout: 1000,
                autoplaySpeed: 9000,
				dots: false,
                        autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 3,
                        autoplay: true,
                        loop: true
                    },
                    600: {
                        items: 3,
                        autoplay: true,
                        loop: true
                    },
                    1000: {
                        items: 5,
                        autoplay: true
                    }
                }
            });
            $('.brand-carousel').trigger('play.owl.autoplay', [2000]);

            function setSpeed() {
                $('.brand-carousel').trigger('play.owl.autoplay', [6000]);
            }
            setTimeout(setSpeed, 1000);
        });
    </script>
    <script>
   var a = 0;
   $(window).scroll(function() {   
   var oTop = $('#counter').offset().top - window.innerHeight;
   if (a == 0 && $(window).scrollTop() > oTop) {
     $('.counter-value').each(function() {
       var $this = $(this),
         countTo = $this.attr('data-count');
       $({
         countNum: $this.text()
       }).animate({
           countNum: countTo
         },
   
         {
   
           duration: 2000,
           easing: 'swing',
           step: function() {
             $this.text(Math.floor(this.countNum));
           },
           complete: function() {
             $this.text(this.countNum);
             //alert('finished');
           }
   
         });
     });
     a = 1;
   }
   
   });
   
</script>
    <script>
        $(document).ready(function($) {
            "use strict";
            //  social
            $('#social').owlCarousel({
                loop: true,
                center: true,
                margin: -15,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                smartSpeed: 550,
                responsive: {
                    0: {
                        items: 1,
                        nav: false
                    },
                    768: {
                        items: 1,
                        nav: false
                    },
                    1170: {
                        items: 3,
                        nav: true
                    }
                }
            });
        });
    </script>
	<script>
        $(document).ready(function($) {
            "use strict";
            $('#maxlab-caro').owlCarousel({
                loop: true,
                center: true,
//                 margin: -15,
                dots: false,
                autoplay: false,
                autoplayTimeout: 5000,
				autoplayHoverPause: true,
                smartSpeed: 450,
                responsive: {
                    0: {
                        items: 1,
                        nav: false
                    }
                   
                }
            });
        });
    </script>
	<script>
		function openCity(usName,elmnt,color,background) {
			var i, tabcontent, tablinks;
			tabcontent = document.getElementsByClassName("tabcontent");
			for (i = 0; i < tabcontent.length; i++) {
				tabcontent[i].style.display = "none";
			}
			tablinks = document.getElementsByClassName("tablink");
			for (i = 0; i < tablinks.length; i++) {
				tablinks[i].style.backgroundColor = "";
			}
			document.getElementById(usName).style.display = "flex";
			elmnt.style.backgroundColor = color;
			
		}
		document.getElementById("defaultOpen").click();
	</script>
	
</body>

</html>