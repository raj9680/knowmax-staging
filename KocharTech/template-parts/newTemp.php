<?php
/*
 * Template Name: aboutus new 2025
 * */
get_header("secondary");

?>
<style>
/* 	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>	 */
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
	 <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
/* 	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> */
@import url('https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap');
	* { font-family: jost, sans-serif !important;   }
	body{overflow-x: hidden;}
	.sub_pages { display: none;}
	.get_in_touch{display:none;}
	.top-menu {background: linear-gradient(90.07deg, #081f3e 0.07%, #522d26 99.94%);}
	#headerbg img { max-width: 161px;}
	.top-menu a {color: #fff;}
	.line-color {color: #fff;}
	header ul#nav {padding-right: 20px;}
	#menu-company { margin-left: 0;}
	footer ul li {margin-bottom: 0px; list-style-type: none;}
	.sec-1{
		position:relative; 
		overflow:hidden;}
	.content-area::before {
    content: "";
    position: absolute;
    z-index: 1;
    width: 100%;
    height: 100%;
    background: linear-gradient(90.07deg, #124066bf .07%, #0a58ca 99.94%);
    top: 0;
    mix-blend-mode: multiply;
    z-index: 0;
}
 
.content-area{position:relative;}
	
	#myVideo {width: 100%;height: 100%;object-fit: cover;position: absolute;left: 0;right: 0;top: 0;bottom: 0;}
	.myvideo::before {content: '';width: 100%;height: 100%;background: #3333335c;position: absolute;z-index: 1;top: 0;}
	.content-area{ position: relative; overflow: hidden; vertical-align: baseline; margin: auto 0; padding-top: 15%;  padding-bottom:10%; background: linear-gradient(90.07deg, #12406680 0.07%, #ef773059 99.94%);}
	.content-about{padding:60px 0;}
	.org-text{color:#47C2E0; font-size:76px;}
	.top-text h4{font-size:20px; font-weight:600;text-decoration: underline #EF7730; text-underline-offset: 5px;}
	.top-text h2{font-size:50px; font-weight:700; color:#fff;text-align: center; line-height: 70px; letter-spacing:3px;}
	.org-text h2 span{color:#EF7730;font-size:76px !important;}
	.about-content {position: relative; bottom: 100px;}
	.about-content h2{ font-size: 45px;font-weight: 600;font-family: 'Jost';}
	.top-text { padding: 0 5rem; position:relative; z-index:2;}
	.about-box{ justify-content: center;text-align:left;}
	.about-box h3{font-size:30px; font-weight:700;color:#000; line-height:0px; margin-bottom:30px;}
	.about-box p{font-size: 18px; color: #000; font-weight: 400; line-height:31px; letter-spacing:0; margin-bottom:0;}
	.cube{ align-items: center; display: grid; justify-content: center; padding: 25px 30px;
    background: linear-gradient(180deg, #FFFAEC -158.53%, #FFFFFF 131.45%);
    box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.15);
    border-radius: 20px;}
	.counter-p p{color:#fff !important; line-height:20px;margin: 0 0 0 5px; }
	
	.about-img{filter:drop-shadow(15px 15px #124066); width:100%; border-radius:15px;}
	.cube-db{background: #1AB4D8;}
	.cube-lb {background: #2688d9;  border-right: 1px solid #124066;}
	.cube-lb:hover{background: rgba(239, 119, 48, 1);}
/* 	.cube-org {background: rgba(239, 119, 48, 1);} */
	.bn::after, .counter-value, .counter-value::after, .k::after { font-size: 32px; font-weight: 500; color: #fff;}
	.counter-value::after {content: '+';}
	.k::after { content: 'k+' !important;}
	#counter {margin-top: 15px;padding: 5px 0 20px;justify-content: space-around;display: flex;align-items: center;}
	.cont-box{display: flex;align-items: center;padding: 10px; margin-top: 50px; justify-content: center; border-radius: 8px;max-width: 240px; height: 68px;}
	
	.client h2{font-size:40px; font-weight:700; color: rgba(18, 64, 102, 1); text-align:center;}
	.logo-list {display: flex;flex-wrap: wrap;justify-content: center;}
	.logo-size {margin: 0 25px;filter: grayscale(1);}
	.cta-ab-btn{background-color: #EF7730; color:#fff; border-radius:50px; padding:10px 20px; text-decoration:none;}
	.cta-ab-btn:hover{color:#fff;}
	@media only screen and (max-width:1024px){
		.top-text h2 {font-size: 40px; line-height:50px; letter-spacing:1px;}
		.org-text {font-size: 50px;}
		.c-img img{width:100%;}
		.g-img img{width:100%;}
		.rt-side {  width: 100% !important; text-align: center;}
		.about-content {bottom: 55px;}
	}
	
	@media only screen and (max-width:600px){
		.about-box h3{font-size:20px; font-weight:700;color:#000; line-height:0px; margin-bottom:20px;}
	    .about-box p{font-size: 14px; color: #000; font-weight: 400; line-height:26px; letter-spacing:0;}
		.about-img {width:100%;}
		.content-area {padding-top: 25%; padding-bottom: 18%;}
		.top-text {padding: 0 3rem;}
		.top-text h4 { font-size: 16px;}
		.top-text h2 {font-size: 25px;font-weight: 600;line-height: 32px; letter-spacing:1px;}
		.org-text {color: #EF7730;  font-size: 30px;}
		.about-content { bottom: 50px;}
		.cube {margin-bottom:15px;}
		
/* 		end 1 */
		.client h2 { font-size: 30px;}
		.logo-size { width: 70px; margin: auto 9px;}
		.logo-mob-ajio{width:auto;}
		.logo-mob-acko{width:50px;}
		.global h2 { font-size: 30px !important;font-weight: 600 !important;}
		.oper h2 { font-size: 30px !important;font-weight: 600!important;}
		.manage { padding: 0px 0!important;}
		.manage h2 { font-size: 30px !important;font-weight: 600!important;}
		.supp h2 { font-size: 30px !important;font-weight: 600!important;}
		.supp-p {font-size: 16px !important;}
		.location h2 {font-size: 30px!important;}
		.location { padding: 0px !important;}
		.cta-ab h2 { font-size: 30px !important;}
		.rt-side {width: 100% !important;}
		.lt-side {width: 100% !important;}		
		.cont-box {display: flex;flex-wrap: wrap;align-items: center;padding: 10px;margin-top: 25px;justify-content: center;border-radius: 8px;max-width: 185px;height: 50px;}
		
	}	
	.c-btn{margin-top:20px;}
</style>
<section class="sec-1">
	<div class="vid-over">
	<div class="video-wala">
		<video class="myvideo" autoplay muted loop id="myVideo">
			<source src="https://maxicus.com/static/video.mp4" type="video/mp4"/ class="sec-1-video"> 
		</video>
	</div>
	<div class="content-area">
		<div class="top-text">
			  <h2>Shaping the Future of<br>
			  <span class="org-text">Customer Engagement</span></h2>
		</div>
	</div>
	</div> 
</section>
<section class="about-content">
	<div class="container">
		<div class="row about-box">		
			<div class="col-md-6 cube">
				<h3>About Us</h3>
				<p>With 25+ years of expertise in customer engagement, KocharTech enhances CX by enabling seamless interactions at every touchpoint. Since 2003, we’ve empowered Fortune 500 companies, MNCs, and unicorn startups across Asia, Africa, Europe, and the Middle East. Our scalable, innovative solutions blend human and digital engagements to meet diverse business needs. We are committed to accelerating value for our clients—and theirs.</p>
				<div class="c-btn">
					<a href="https://www.kochartech.com/contact/" Class="cta-ab-btn">Contact Us</a>
				</div>
				
			</div>
			<div class="col-md-5" style=" text-align: center;">
				<img src="https://www.kochartech.com/wp-content/uploads/2020/07/KBP-asr.png" class="about-img">
			</div>
			<div id="counter" class="row w-100 align-items-center counter pb-1">
		<div class="col-md-3  cont-box cube-db">
			<div class="counter-value" data-count="20">0</div>
			<div class="counter-p"><p>Years Of Experience</p></div>
		</div>
		<div class="col-md-3 cont-box cube-db">
			<div class="counter-value" data-count="4">0</div>
			<div class="counter-p"><p>Divisions offering</p></div>
		</div>
		<div class="col-md-3 cont-box cube-db">
			<div class="counter-value k" data-count="5">0</div>
			<div class="counter-p"><p>Team with 6 cities</p></div>
		</div>
		<div class="col-md-3 cont-box cube-db">
			<div class="counter-value" data-count="25">0</div>
			<div class="counter-p"><p>Countries Globally</p></div>
		</div>
	</div>
		</div>
		
	</div>
</section>
<style>
	.client-logo1 {
    padding: 1px;
    width: 100% !important;
    filter: grayscale(1);
    opacity: 0.9;
/*     height: 85px; */
    aspect-ratio: 3 / 2;
    object-fit: contain;
}
/* 	.logo-area {
    display: flex;
    justify-content: center;
} */
	.client-logo1:hover {
    filter: grayscale(0);
    opacity: 1;
}
	.brand-carousel{
		display:flex;
		justify-content:space-around;
	}
</style>	
<section class="client">
	<div class="container">
		<div class="row ">
			<h2>Our Clients</h2>
			<div class="logo-list">
				
				<div class="brand-carousel owl-carousel">
<!--                             <div class="logo-area">
                                <img src="https://www.kochartech.com/wp-content/uploads/2020/07/samsung-1.svg" alt="samsung" class="client-logo1">
                            </div> -->
                            <div class="logo-area">
                                <img src="https://www.kochartech.com/wp-content/uploads/2020/07/ONEPLUS.svg" alt="oneplus" class="client-logo1 ">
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
                                <img src="https://www.kochartech.com/wp-content/uploads/2020/07/Airtel-1.svg" alt="oredoo" class="client-logo1">
                            </div>
                        </div>
				
			</div>
		</div>
	</div>
</section>
<style>
	.trust-c{background:#F5F5F5; margin: 40px 0;}
	.trust-row{display:flex; flex-wrap:wrap; align-items:center;justify-content:space-between;}
	.o-text { background-image: linear-gradient(180deg, #124066 0%, #2688D9 100%); border-bottom-right-radius: 163px;    padding: 80px 115px;}
	.o-text h3{color:#fff; font-weight:600; font-size: 35px; line-height: 44px;}
	.light-text{font-weight:400; color: rgba(138, 191, 234, 1);}
	.for-desk{display:block;}
	.for-mobile{display:none;}
@media only screen and (max-width:600px){
		.o-text {  border-bottom-right-radius: 0px; padding: 30px 30px 5px;}
		.o-text h3 {font-size: 25px; line-height: 36px;}
		.c-img { background: #2688d9;border-bottom-right-radius: 85px; padding-bottom: 25px;}
		.for-desk{display:none;}
		.for-mobile{display:block;}
	}
</style>
<section class="trust-c">
<div class="container-fluid">
	<div class="row trust-row">
		<div class="col-md-6 o-text">
			<h3>
				Trusted by clients across all major sectors, <span class="light-text">Fortune 500 companies, Unicorns across more than 30 countires</span>
			</h3>
		</div>
		<div class="col-md-6 c-img for-desk">
			<img src="https://maxicus.com/wp-content/uploads/2025/03/Capa_1.png">
		</div>
		<div class="col-md-6 c-img for-mobile">
			<img src="https://maxicus.com/wp-content/uploads/2025/03/Capa_1-1.png">
		</div>
	</div>
	</div>
</section>
		
<style>
	.global h2{font-size:40px; font-weight:700; color: #124066; text-align:center; padding-bottom: 25px;}
	#g-counter {justify-content: center;}
.g-box {display: flex;justify-content: left;width: 259px;height: 96px;box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.15);align-items: center;margin: 10px;border-radius: 5px;}
	.g-img, .g-text{text-align:center;}
	.g-row{display: flex; flex-wrap: wrap; align-items: center; justify-content: center;}
	.g-count-para {margin-bottom: 0 !important;padding:0 15px;color: #124066;font-size: 16px;font-weight: 600;line-height:20px; text-align:left;}
	.g-box, .counter-value{font-size: 32px; font-weight: 600; color: #fff;}
	.g-plus::after { content: '+'; font-size: 32px; font-weight: 600; color: #f57921;}
	.gk-plus::after{content: 'K+'; font-size: 32px; font-weight: 600; color: #f57921;}
	.g-per::after{content: '%'; font-size: 32px; font-weight: 600; color: #f57921;}
	.g-none::after{content:" ";}
	.text-org{ font-size: 20px; font-weight: 600; color: #f57921;}
	.g-note{ font-size: 20px; font-weight: 600; color: #000; text-align: center; padding: 20px 0;}
		
	@media only screen and (max-width:600px){
		.g-box { width: 170px;height: 90px; margin: 10px auto;}
		.bn::after, .counter-value, .counter-value::after, .k::after {
    font-size: 20px !important;
		font-weight: 500 !important;}
		.g-count-para { padding: 0 10px;    line-height: 16px;  font-size: 14px;}
	}
	
</style>
<section class="global for-desk">
<div class="container">
	<div class="row g-row">
		<h2>Our Customer Engagement Journey</h2>
		<div class="col g-img">	
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Journey.svg">			
		</div>	
	</div>
	</div>		
</section>
<style>
	.year{
		background-color:#fff;
		border:1px solid #EEEEEE;
		border-radius:33px;
    padding: 25px 18px 35px;
		box-shadow: 0px 23px 52px #305DEF08;
		width: 219px;
		height: 185px;
		margin: 0 20px;
	}
	.year-num{
		font-size:33px;
		font-weight:800;
		opacity:0.6;
		margin-bottom: 25px;
	}
	.year-num1{color:#6E6E6E;}
	.year-num2{color:#869EB1;}
	.year-num3{color:#527FA5;}
	.year-num4{color:#E8A266;}
	.year-num5{color:#E5B378;}
	.year-num6{color:#58A0DE;}
	.year-num7{color:#58C2DE;}
	.year-num8{color:#30C8C3;}
	.year-num9{color:#869EB1;}
	.year-num10{color:#527FA5;}
	.year-num11{color:#E8A062;}
	.year-num12{color:#E5B378;}
	.year-num13{color:#527FA5;}	
	.year-num14{color:#E8A062;}
	
	
	.year-text{
		color: #6E6E6E;
		font-size:16px;
		font-weight:400;
	}
	#jour-path {
    top: -65px;
}

     #jour-path .owl-dots {
            margin: 40px 0px 0;
            display: flex !important;
            justify-content: center;
        }
       #jour-path .owl-dots>.owl-dot.active {
            background: #EF7730 !important;
            margin: 10px 10px;
            transition: 0.5s ease-in-out;
		   width: 13px!important;
            height: 13px!important;
		   opacity:1;
        }
       #jour-path .owl-dot {
            width: 10px!important;
            height: 10px!important;
            background: #6E6E6E!important;
		   opacity:0.35;
            border-radius: 100px;
            margin: 10px 5px;
            transition: 0.5s ease-in-out;
        }
	.viru-btn{
		background: none;
		border: none;
		font-size: 18px;
		text-decoration: underline;
		color: #EF7730;
		font-weight: 800;
		text-underline-offset: 10px;
	}
	.journey h2 {
    color: #fff;
    position: relative;
    top: 145px;
    z-index: 1;

}
	.journeyh2{
	font-size: 28px;
    font-weight: 700;
    color: #124066;
    text-align: center;
    padding-bottom: 25px;}
	
	@media only screen and (max-width: 600px) {
		.for-mobile{display:block;}
		.for-desk{display:none !important;}
		.pro-img, .virtual-img{height:125px; width: 100%;}
	}
</style>
<section class="for-mobile">
<div class="container-fluid py-3">
		<div class="row">	
			<h2 class="journeyh2">Our Customer Engagement Journey</h2>
			<div class="col-md-4 p-0 ">				
				<img src="https://www.kochartech.com/wp-content/uploads/2020/07/ab-bg.png" class="virtual-img"><div class="c-cion"></div>			
			</div>
			<div class="col-md-8 p-0" id="journeyimgcs" >
				<div class="owl-carousel" id="jour-path">
					<div class="year">
						<p class="year-num year-num1">2002</p>
						<p class="year-text">Consultant to BT - Airtel Internet JV</p>
					</div>
					<div class="year">
						<p class="year-num year-num2">2004</p>
						<p class="year-text">Moved from Consulting to Delivery model</p>
					</div>
					<div class="year">
						<p class="year-num year-num3">2006</p>
						<p class="year-text">Knowmax — Knowledge Management Platform Launched for Telecom</p>
					</div>
					<div class="year">
						<p class="year-num year-num4">2008</p>
						<p class="year-text">Bangalore Centre Started - Blackberry Tech Support started for 3 large Telco's</p>
					</div>

					<div class="year">
						<p class="year-num year-num5">2010</p>
						<p class="year-text">Kolkata & Vadodara centers started. Total 4 Delivery Centers by 2010.</p>
					</div>
					<div class="year">
						<p class="year-num year-num6">2012</p>
						<p class="year-text">Ludhiana added <br>as 5th</p>
					</div>
					<div class="year">
						<p class="year-num year-num7">2014</p>
						<p class="year-text">Added BFSI vertical and diversified from telecom</p>
					</div>
					<div class="year">
						<p class="year-num year-num8">2016</p>
						<p class="year-text">Gurgoan Center <br>Started</p>
					</div>
					<div class="year">
						<p class="year-num year-num9">2017</p>
						<p class="year-text">Ecommerce <br>vertical added</p>
					</div>
					<div class="year">
						<p class="year-num year-num10">2018</p>
						<p class="year-text">KM 2.0 Al based with AR Capability launched</p>
					</div>
					<div class="year">
						<p class="year-num year-num11">2019</p>
						<p class="year-text">LEAP - WFH platform launched </p>
					</div>

					<div class="year">
						<p class="year-num year-num12">2020</p>
						<p class="year-text">Launched Industry first Phygital platform for sales</p>
					</div>
					<div class="year">
						<p class="year-num year-num13">2021</p>
						<p class="year-text">Launched <br>GiG@maxicus</p>
					</div>
					<div class="year">
						<p class="year-num year-num14">2022</p>
						<p class="year-text">Amritsar Campus = 1.5 acres, Innovation & Skilling center</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>




<style>
	.oper{padding:40px 0;}
	.oper h2{font-size:40px; font-weight:700; color: #124066; text-align:center; padding-bottom: 25px;}
	.op-lt{border-right: #000 1px solid; text-align: center;}
	.oper img{width:100%;}
	
</style>
<section class="oper">
<div class="container">
	<div class="row">
		<h2>Driven by Core Values</h2>
<!-- 		<div class="col-md-6 op-lt">
			<img src="https://ludhiana.com/maxicus/wp-content/uploads/2024/09/Group.png">
		</div> -->
		<div class="col-md-12" style="text-align: center;">
			<img src="https://maxicus.com/wp-content/uploads/2025/03/HAART-1.png">
		</div>
	</div>
	</div>
</section>

<style>
.indus {
    padding-top: 2%;
    text-align: center;
    background: #f7f7f7;
}
	.indus h3 {
    color: rgba(18, 64, 102, 1) !important; font-size:40px;
}
	.indus p {
    color: rgba(239, 119, 48, 1); font-size:20px;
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
	@media only screen and (max-width:600px){
		.indus h3 {font-size:30px;}
		.company_awards_single_new .company_awards_single_new_inner{     font-size: 12px;
    line-height: 20px; height: 130px;  padding: 30px 18px 0; margin: 0 0px;}
		.company_awards_single_new h5 {margin-top:0;}
		.company_awards_single_new {width: 165px;padding:10px 5px;}
	}
	
</style>
<!-- <section class="indus">
        <div class="container">
            <div class="row">
                <h3>Industry-Recognized Excellence</h3>
                <p>We push boundaries and set the standard, as recognized by industry leaders.</p>
                <div class="news-list">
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
    </section> -->




<style>
.social {
    background-image: url(https://www.kochartech.com/wp-content/uploads/2020/07/Group-1000007534.png);
    background-repeat: no-repeat;
    background-position: center;
    width: 100%;
    padding: 40px 0;
    text-align: center;
    background-size: cover;
}
	.abhya {
    display: flex;
}
	.div-logo-img {
    background: #fff;
    padding: 10px 40px 10px 10px;
    border-radius: 0 70px 70px 0;
}
	.div-logo {
    text-align: left;padding: 0;
}
	.div-text {
    text-align: center;
    color: #fff !important;
    padding: 0 20px;
}
	.div-text h3 {
    color: #fff !important;
	font-size: 40px;
    font-weight: 600;
}
	.div-text h4 {
    font-size: 30px;
    font-weight: 600;
    padding: 0px 0 10px;
	color: #fff;
}
	
	.div-text p {
	font-size: 20px;
    font-weight: 400;
    line-height: 26px;
	color: #fff;
	}
	.caro {
    padding-top: 40px;
}
	#social .owl-item {
    opacity: 0;
}
	#social .owl-item.active {
    opacity: 0.5;
}
	#social .owl-item.active.center {
    z-index: 99;
    opacity: 1;
}
	#social .item {
    text-align: center;
    padding: 0px 5px 5px;
    opacity: 1;
    -webkit-transform: scale3d(0.8, 0.8, 1);
    transform: scale3d(0.8, 0.8, 1);
    -webkit-transition: all 0.3sease-in-out;
    -moz-transition: all 0.3s ease-in-out;
    transition: all 0.3sease-in-out;
    /* background-color: #FFF; */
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
	.img-soc {
    max-height: 300px;
    border-radius: 15px 15px 25px 25px;
}
	.text-muted {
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
    width: 100%;
}
	#social.owl-carousel .owl-dots {
    display: block;
}
	#social button.owl-dot.active {
    width: 10px;
    height: 10px;
    background-color: #b5b5b5;
    border-radius: 50px;
}
	#social.owl-carousel .owl-nav button.owl-next, .owl-carousel .owl-nav button.owl-prev, .owl-carousel button.owl-dot {
    width: 10px;
    height: 10px;
    background-color: #7a7777;
    border-radius: 50px;
    margin-left: 4px;
}
	@media only screen and (max-width: 767px) {
		.abhya {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }
		.div-logo {
    text-align: center;
    margin-bottom: 15px;
}
    .div-logo-img {
        padding: 10px 40px;
        border-radius: 5px;
    }
	    .div-text h3 {
        font-size: 30px !important;
    }
		    .div-text h4 {
        font-size: 22px !important;
        font-weight: 600;
    }
		    .div-text p {
        font-size: 18px !important;
    }
		
	
</style>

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
	.location{padding:40px 0;}
	.location h2{font-size:40px; font-weight:700; color: #124066; text-align:center;padding:20px 0;}
	.loc-1, .loc-2, .loc-3, .loc-4, .loc-5{transition: all 0.4s;  margin-left:10px;}

	.loc-1:hover, .loc-2:hover, .loc-3:hover,.loc-4:hover, .loc-5:hover{ transform:scale(1.2,1.2); z-index: 9;}

	.loc-para{ transition: .5s ease; opacity: 0; position: absolute; bottom: 10%; left: 50%; transform: translate(-50%, -50%); -ms-transform: translate(-50%, -50%); text-align: center;}
	.loc-para p{color:#ffffff; font-size:18px; margin-bottom:0; font-weight:bold;}
	.loc-image {opacity: 1; border-radius: 10px; width:100%;}	
	.md-all{display:flex; flex-wrap:wrap; justify-content:center;}
	.lt-side{display: flex; width: 55%; flex-wrap: wrap; align-items: center; justify-content: center;}
	.rt-side{width: 43%;}
	.loc-add{
	 margin-bottom: 0;
    position: relative;
    top: 35px;
    color: #fff;
    background: #124066;
    border-radius: 0 20px 20px 0;
    max-width: fit-content;
    padding: 0 20px; font-weight:500; font-size:14px; 
	}
	.loc-area{display:flex;}
	.md-all a{text-decoration:none;}
	@media only screen and (max-width: 600px) {
		.location h2 {font-size: 30px !important;padding: 30px 0 0 !important;}
   		.loc-area{display:flex; flex-wrap:wrap; justify-content:center;}
		.loc-image {width:100%;}
	}
</style>
<section class="location">
	<div class="container">
		<div class="row">
			<h2>Explore Our Locations</h2>
			<div class="md-all">			
				<div class="lt-side">
					<div class="loc-area">	
					
					<div class="loc-2">
						<a href="https://maxicus.com/jobs-in-gurgaon/" target="_blank">
							<p class="loc-add">Gurugram</p>
							<img src="https://www.kochartech.com/wp-content/uploads/2020/07/gurgaon-1.png" class="loc-image">
						</a>
					</div>
						<div class="loc-4">
						<a href="https://maxicus.com/jobs-in-kolkata/" target="_blank">
							<p class="loc-add">Kolkata</p>
							<img src="https://www.kochartech.com/wp-content/uploads/2020/07/kolkata-3.png" class="loc-image">
						</a>
					</div>
					</div>
<div class="loc-area">	
						
					<div class="loc-3">
						<a href="https://maxicus.com/jobs-in-vadodara/" target="_blank">
							<p class="loc-add">Vadodora</p>
							<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Vadodara-1.png" class="loc-image">

						</a>
					</div>
	<div class="loc-1">
						<a href="https://maxicus.com/jobs-in-bangalore/" target="_blank">
							<p class="loc-add">Bengaluru</p>
							<img src="https://www.kochartech.com/wp-content/uploads/2020/07/bengaluru-2.png" class="loc-image">
						</a>
					</div>
					
				</div>
				</div>
				<div class="rt-side">
					<div class="loc-5">
						<a href="https://maxicus.com/jobs-in-amritsar/" target="_blank">
							<p class="loc-add">Amritsar</p>
							<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Amritsar.png" class="loc-image">
						</a>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>




<style>
	.accelerate_cta {
    display: none !important;
}
.cta-ab{text-align:center; padding:40px 0; }
	.accelerate_cta_inner.flexible {
    background-color: #ef7730;
    color: #fff;
    text-align: center;
    border-radius: 5px;

}
	.accelerate_cta_left {
    display: flex;
	flex-wrap:wrap;
    align-items: center;
    justify-content: space-evenly;
    padding: 40px 0;
}
	.accelerate_cta_left h2 {font-size: 40px; font-weight: 700; text-align: left; color:#fff;  line-height: 49px; display:flex; align-items:center; flex-wrap:wrap;}
	.accelerate_cta_left a {
    FONT-WEIGHT: 600;
    border-radius: 5px;
    color: #ef7730;
    background-color: #fff;
    text-decoration: none;
    padding: 10px 20px;
    font-size: 18px;
}
	@media only screen and (max-width: 600px) {
		.accelerate_cta_left h2 {font-size: 25px !important; line-height: 30px; font-weight:600 !important; text-align: center !important;}
	}
</style>
<section class="cta-ab">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="accelerate_cta_inner flexible">
					<div class="col-md-12 accelerate_cta_left">
						<img src="https://www.kochartech.com/wp-content/uploads/2020/07/technology-1.png" class="acc-img">
						<h2>Ready to transform your<br>business?</h2>
						<a href="https://maxicus.com/contact-us/">Get in Touch </a>        
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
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
			autoplay: false,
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
        $(document).ready(function() {
            $('.brand-carousel').owlCarousel({
                stagePadding: 0,
                // loop: true,
                margin: 10,
                // autoplay: true,
                slideTransition: 'linear',
                //         autoplayTimeout: 1000,
                autoplaySpeed: 9000,
				dots: false,
                //         autoplayHoverPause: false,
                responsive: {
                    0: {
                        items: 3,
                        autoplay: true,
                        loop: true
                    },
                    600: {
                        items: 4,
                        autoplay: true,
                        loop: true
                    },
                    1000: {
                        items: 5,
                        autoplay: false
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
	$(document).ready((function() {
		$("#jour-path").each((function() {
			$(this).owlCarousel({
				items: 1.5,
				nav: false,
				loop: true,
				margin: 15,
// 				center: true,
				dotsEach: true,
				responsive: {
					600: {
						items: 1.5
					}
				}
			})
		}))
	}))
</script>
			
<?php// wp_footer(); ?>
<?php get_footer("secondary"); ?>