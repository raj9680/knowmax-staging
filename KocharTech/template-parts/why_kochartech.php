<?php 
/*
Template Name: Why KocharTech
*/
get_header();
?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_home_new.css">


<style>
	.flex_ser_logo{
	display: flex;
    justify-content: space-between;
    align-items: flex-start;
	}
/* 	.flex-logo{
		margin-top: 10px;
	} */
	.what_icon_flex{
		display: flex;
    align-items: center;
		gap: 1.5rem;
		margin-top:1.25rem
	}
	.what_icon_flex img{
		width: 34px;
	}
	.what_icon_flex h3{
		font-weight: 600;
		font-size: 16px;
		margin-top: 8px;
    margin-bottom: 8px;
		line-height: 24px;
	}
	.flex-service h4 {
    font-size: 18px;
    margin-top: 20px;
    color: #101329;
		font-weight: 600;
}
	.flex-box p{
		font-size: 16px;
		margin-bottom:20px;
    color: #4F4F4F;
	}
	.flex-box{

    border-radius: 10px;
    box-shadow: -1px 1px 2px 3px #eaeaea47;
		padding:20px;
		background-color:#fff;
		width: calc(25% - 1.5rem);
	}
	.what_we_do .flexible{
	gap: 1.5rem;
	}
	.flex-logo img{
		width: 120px;
    height: 46px;
    object-fit: contain;
		
	}
	.banner{
		background-image:url('https://www.kochartech.com/wp-content/uploads/2020/07/Banner_BG.jpg');
		background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
	}
	.banner .flexible{
		align-items:center;
		padding-top: 2rem;
	}
	.banner-list, .client_logo, .banner-text, .what_we_do{
		padding:0px 87px;
	}
	
	.left-side{
		width: 40%;
	}
	.left-side h1{
		color: #1db5d9;
    text-transform: capitalize;
    font-weight: 300;
    font-size: 60px;
	}
	.left-side p{
		color: #63c7e1eb;
    font-size: 30px;
    font-weight: 200;
	}
	.client_logo .flexible{
			gap: 1rem;
		}
	.right-side {
    width: 47%;
    margin-left: 0%;
}
	.peek{
		color:#9eedfe;
	}
	.logo{
		width: 12%;
    padding: 7px;
	}
	.client_logo .flexible{
		width: 90%;
    margin: auto;
	}
	.heading{
		font-size: 40px;
    letter-spacing: 1.3px;
   margin-bottom: 6rem;
    margin-top: 0px;
		text-align: center;
    text-transform: capitalize;
		line-height:54px;
	}
	.client_logo, .banner-text, .tech, .number_figure, .wondering, .what_we_do{
		padding-top:40px;
		padding-bottom:40px;
	}
	.banner-text p{
		width: 80%;
    margin: auto;
    line-height: 25px;
    letter-spacing: .7px;
		text-align:center;
		font-size:20px;
	}
	.footer-bg{
			background-image:url('https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Footer-BG.jpg');
		background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
		padding-top: 40px;
}
	
	.center-img, .tech-img{
		text-align:center;
		position:relative;
	}
	.center-img .content{
		position: absolute;
    top: 23rem;
    left: 0;
    right: 0;
		margin: auto;
    max-width: 480px;
	}
	.center-img h3{
		color:#17b1d7;
	}
	.center-img p{
		color:#fff;
	}
	.tech{
	background-color:#f9faff;
	}
	.figure{
		
	}
	.banner-logo{
		font-size: 36px;
    font-weight: 600;
    color: #9feeff;
	}
	.number{
		background-image:url('https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Count.png');
		height: 500px;
		background-size:cover;
}
	.number_figure{
		padding-bottom:0px;
		
	}
	.figure {
    background: #101329;
    margin-top: -1px;
		padding-bottom: 40px;
}
	@media only screen and (max-width: 480px){
		.number{height: 166px !important;
  background-size: 100%;
  background-repeat: no-repeat;
  background-position: bottom;}
		
		.flexiBleIcon{
			justify-content:space-around;
			
		}
		.center-img .content h3{
			font-size:24px;
			margin-top: 16px;
    margin-bottom: 10px;
			
		}
		.center-img p {
    color: #fff;
			font-size: 14px;
			display:none;
}
		.flexiBleIcon .card img{width:54px;}
		.flexiBleIcon .card h3{font-size: clamp(16px, 4vw, 24px);
  line-height: 1.3;}
		.center-img .content{
			top: 14rem !important;
			left: 40px;
        right: 40px;
		}
		
	}
	.card{
		width: 26%;
   text-align: center;
	}
	.card h3{
		margin-top: 15px;
		  color: #fff;
	}
	.card h4{
		  color: #18b3d5;
	}
	@media screen and (max-width:1024px){
		.banner-list, .client_logo, .banner-text, .what_we_do{
		padding: 40px 20px;
		}
		.right-side img, .map img, .wondering_flex_right img, .food img{
			width:100% !important;
		}
	}
	
	@media screen and (max-width:912px){
		.right-side img, .tech-img img, .center-img img, .left-side, .right-side, .wondering_flex_left, .wondering_flex_right, .map img, .food img, .wondering_flex_right img, .banner-text p, .flex-box {
			width:100% !important;
		}
		.number{height: 297px;
  background-size: 100%;
  background-repeat: no-repeat;
  background-position: bottom;}
		.flex-box{
		 padding:20px;	
		}
		.flex-service h4{
			font-size: 22px;
		}
		
		 .client_logo, .banner-text, .wondering_flex_right, .what_we_do {
			padding:40px 20px !important;
		}
		.banner-list{
			padding:20px 20px 80px !important;
		}
		.banner .flexible{
			gap:5rem;
		}
		.wondering-text{
			padding: 48px 20px !important;
		}
		.map, .food, .city{
			padding: 0px !important;
		}
		.clock{
			background-color:#fff !important;
		}
		.logo {
   width: 45%;
        margin: auto;
    }

		.client_logo .flexible{
			gap: 2rem;
		}
		.center-img .content{
			top: 16rem;
		}
	.heading{
		font-size: 28px;
		line-height: 40px;
	}
	}
	
</style>

<div class="banner">
	<div class="banner-list">
	<div class="flexible">
			<div class="left-side">
				<h1>Ambarsar</h1>
				<p> City in Punjab<br> (Punjabi for Amritsar)</p>
				<div style="border: 2px solid #5db8d4;
    width: 257px;margin-bottom: 14px;
    margin-top: 14px;"></div>
					
				
			
				<p class="peek">A peek into the heart of </p>
				<span class="banner-logo">KocharTech</span>
			</div>
		<div class="right-side">
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/golden_temple.webp" alt="golden_temple">
			</div>
			</div>
</div>
</div>

<div class="banner-text">
	
<p>	KocharTech, born out of Amritsar (or Ambarsar, as we like to call it), initially started operations with just 5 people; we’re now of the size of a large village (5000+).


	</p>
</div>




<div class="what_we_do" style="background-color:#f9faff;">
	<h2 class="heading">What we do</h2>
	<div class="flexible">
		<div class="flex-box">
			<div class="flex-logo">
				 
				<img src="https://maxicus.com/wp-content/themes/maxicus/images/Maxicus-Logo.svg" style="width:162px; height:auto">
			</div>
			<div class="flex-service">
				<h4>Business Process Management</h4>
			</div>
			<p>Maximizing Customer Experience</p>
			<div class="what_icon_flex" style="margin-top:3rem">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-471.png">
				</div>
				
				<div>
					<h3>Omni Channel CX</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-472.png">
				</div>
				
				<div>
					<h3>Revenue Enhancement</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-473.png">
				</div>
				
				<div>
						<h3>Content & Cataloging</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-474.png">
				</div>
				
				<div>
						<h3>E-Surveillance</h3>
				</div>
			</div>
			
		</div>
		
		<div class="flex-box">
			
			
			<div class="flex-logo">
				<img src="https://kocharsoft.com/wp-content/themes/KocharSoft/assets/images/logo.svg" style="width:164px; height:auto">
	
			</div>
			<div class="flex-service">
				<h4>SaaS Solutions</h4>
			</div>
			<p>Simplifying a connected ecosystem with technology</p>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/channels-Omni.png">
				</div>
				
				<div>
					<h3>Knowledge Management
Platform</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-475.png">
				</div>
				
				<div>
					<h3>Work From Home
Platform</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-476.png">
				</div>
				
				<div>
						<h3>Device Management
Platform</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-477.png">
				</div>
				
				<div>
						<h3>IoT & M2M
Platform
</h3>
				</div>
			</div>
			
		</div>
		
		
			<div class="flex-box">
			
			
			<div class="flex-logo">
				<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Updated-Logo-with-Tagline-2.png">
			</div>
		<div class="flex-service">
				<h4>IoT Solutions</h4>
			</div>
			<p>Solutions for the digitally connected customer</p>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-478.png">
				</div>
				
				<div>
					<h3>Cloud-based Sensors
& Cameras</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-479.png">
				</div>
				
				<div>
					<h3>On Demand Video
Retrieval</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-476-1.png">
				</div>
				
				<div>
						<h3>Event based Monitoring
Services</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Group-4710.png">
				</div>
				
				<div>
						<h3>Actionable
Analytics</h3>
				</div>
			</div>
			
		</div>
		
		
			<div class="flex-box">
			
			<div class="flex-logo">
				<img src="https://kochiva.com/wp-content/themes/Kochiva/kasset/assets/kochiva-logo.svg">
			
			</div>
				<div class="flex-service">
		
				<h4>Upskilling Solutions</h4>
			</div>
			<p>Expert-led courses for the Dream Career</p>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/foregin-lang.png">
				</div>
				
				<div>
					<h3>Foreign Language
Courses</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/IT-Course.png">
				</div>
				
				<div>
					<h3>IT
Courses</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/skill.png">
				</div>
				
				<div>
						<h3>Skill
Development</h3>
				</div>
			</div>
			<div class="what_icon_flex">
				<div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Corprate-Training.png">
				</div>
				
				<div>
						<h3>Corporate
Trainings</h3>
				</div>
			</div>
			
		</div>
	</div>
</div>


<div class="wondering">
	<h2 class="heading" style="padding:0px 10px">Wondering Why should you move to Amritsar?</h2>
	<div class="flexible">
		<div class="wondering_flex_left">
			<div class="wondering-text">
				<h3>
					To spend less, and live more
				</h3>
			<p>Cost of living, commuting and even entertainment take a back seat when you move a little further up north. Compared to the likes of NCR, Mumbai and Bangalore, Amritsar will ask a little less of your wallet</p>
			</div>
			<img src="https://www.kochartech.com/wp-content/uploads/2020/07/Pic-change.png">
		
		</div>
		
		<div class="wondering_flex_right">
			<h3>To have more time for yourself and your family </h3>
			<p>When you take less than 30 minutes to commute back-and-forth from the office, there are more than 2 hours added to your regular day. Go home to have a quick lunch or spend the evening with your family even on workdays, KocharTech has got your back. </p>
			<div class="clock">
		  <img src="https://www.kochartech.com/wp-content/uploads/2020/07/clock.webp">
			</div>
		</div>
	</div>
	
	
	
	<div class="flexible">
		<div class="wondering_flex_left">
			<div class="wondering-text">
				<h3>
					To travel to your heart’s content
				</h3>
			<p>Entertainment on the weekends, you ask?</p>
				<p>
					Apart from the thriving metro city-like nightlife that’s gaining popularity in Punjab, there are a lot more places to visit than just bars and eateries.
				</p>
				
				<ul>
					<li> Lush fields at 20 minutes drive, to get away from the city for better air and, of course, for your DDLJ and Rang De Basanti photo ops.</li>
						<li> Travel to nearby cities, hilltops or riverbanks for an overnight trip, even on a small budget.</li>					
				</ul>
			</div>
			
		<div class="map">
		  <img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/map.png">
			</div>
		</div>
		
		<div class="wondering_flex_right">
			<h3>To have the best of both worlds</h3>
			<p>Live the urban-desi life in Amritsar, with the feel (and prices) of a small town and the benefits of a metropolitan city.</p>
			<div class="icon-flex">
				<div>
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/School.png">
				</div>
				
				<div>
					<p>International Schools & Pre-Schools</p>
				</div>
			</div>
			
			<div class="icon-flex">
				<div>
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Train.png">
				</div>
				
				<div>
					<p>Rail & Road Connectivity to all major cities</p>
				</div>
			</div>
			
			<div class="icon-flex">
				<div>
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Travel.png">
				</div>
				
				<div>
					<p>International Airport</p>
				</div>
			</div>
			
			<div class="icon-flex">
				<div>
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Res.png">
				</div>
				
				<div>
					<p>Popular restaurant franchisees</p>
				</div>
			</div>
			<div class="icon-flex">
				<div>
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Mall.png">
				</div>
				
				<div>
					<p>Shopping malls and Cinema chains</p>
				</div>
			</div>
		
			
		</div>
	</div>
	
	
	
	
	
	<div class="flexible">
		<div class="wondering_flex_left">
			<div class="wondering-text">
				<h3>To eat.... A lot</h3>
			<p>Kulchas being synonymous with the city, you get nothing but the best versions of the dish here. Ask anybody at KT how they like theirs, the answer would most likely be: “With an extra dollop of makkhan (butter), please.”  


</p>
			</div>
			<div class="food">
			<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Kulcha.jpg">
			</div>
			<div class="wondering-text">
				<p >
There are authentic dhabhas serving lip-smacking food within a 3 km radius from the office. Just saying.</p>
			</div>
		</div>
		
		
		
		<div class="wondering_flex_right">
			<h3>To discover the punjabi in you</h3>
			<p>Seva at the Golden Temple is nothing like anything else you might’ve witnessed before. Also known as Harmandir Sahib, the place instills a sense of serene security as volunteers lay out Guru Ka Langar and Kada Prasad, from the kitchen that feeds over 50,000 mouths a day. While customers are moving from legacy voice support to newer digital channels of engagement, industries are transforming at hyper speed. With Technology designed to learn from Human Intelligence</p>
		
		  <img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/People-at-GT.png">
			<p style="padding-top: 30px;
    padding-bottom: 30px;">While there are the usual PVRs and shopping malls, one visit to the local markets, looking at Kara’s, Punjabi Juttis, handmade Phulkari attire and handicrafts in such variety that you’d want to ditch the old mall.  

</p>
			<div class="city">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/City.png">
			</div>
			<p style="padding-top: 30px;
    padding-bottom: 30px;">Fulfill your lifelong dream of singing along to (and actually understanding) Punjabi music. In all probability, you’ll have all the help you need, since your neighbors and colleagues would be pros at it.</p>
		</div>
	</div>
</div>






<div class="tech">
	<h2 class="heading">Tech we Use</h2>
	<div class="tech-img"> 
	<img src="https://www.kochartech.com/wp-content/uploads/2020/07/man.webp">
	</div>
</div>


<div class="number_figure">
<h2 class="heading">Numbers & Figures</h2>
<div class="number">
</div>
</div>

<div class="figure">
	<div class="flexible flexiBleIcon">
		<div class="card"> 
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Kulcha-icon.png">
			<h4>2.5Mn+</h4>
			<h3>Kulcha Devoured</h3>
		</div>
		
		<div class="card"> 
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Trips.png">
			<h4>100+</h4>
			<h3> Trip Taken</h3>
		</div>
		
		<div class="card"> 
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Girl.png">
			<h4>26 Years</h4>
			<h3>Average Age at KT</h3>
		</div>
	
	</div>
</div>


<div class="client_logo">
	<h2 class="heading">Don't mean to brag, but we have powered some of the best brands worldwide.</h2>
	<div class="flexible">
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Samsung.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Voda.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Esisalat.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Orendo.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Celcom.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Singtel.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/carphone.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Swiggy.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Cars24.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Airtel.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/ICICI-bank.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Myntra.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Monte-carlo.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/meesho.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/cred.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/indian-mart.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Music.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/LPU.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Kama-ayurvedic.svg">
		</div>
		<div class="logo">
		<img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/HDFCERGO.svg">
		</div>
	</div>
</div>
<style>
	.wondering_flex_left{
		width:50%;
		
	}
	.wondering_flex_left img{
		width:100%;
	}
	.wondering_flex_right{
		width: 50%;
    padding-right: 120px;
    padding-left: 87px;
	}
	.clock{
		display: flex;
    justify-content: center;
    padding: 53px;
/*     background: #f9faff; */
		margin-top: 60px;
	}
	.wondering h3{
		font-size: 32px;
    line-height: 38px;
	}
	.wondering p{
		font-size:18px;
	}
	.wondering-text {
    background: #f9faff;
    padding: 48px 87px;
}
	.wondering .flexible:nth-child(odd){
		flex-direction: row-reverse;
	}
	.wondering .wondering_flex_left:nth-child(odd){
		background: #f9faff;
	}

	.map, .food, .city{
		padding: 0px 87px;
		
	}
	.map img, .food img{
		width:auto;
	}
	.icon-flex{
		display: flex;
    align-items: center;
    gap: 2rem;
		margin-top: 30px;
	}
	.icon-flex p{
		font-size: 16px;
    margin-bottom: 0px;
    margin-top: 10px;
	}
	.wondering-text li{
		font-size: 18px;
    line-height: 26px;
    margin-bottom: 8px;
	}
</style>







<div class="footer-bg">
	<div class="center-img"><img src="https://ludhiana.com/kochartech/wp-content/uploads/2024/05/Footer_img.png">
		<div class="content">
		<h3>Our little city of Nector has much to give</h3>
		<p>	All of us here believe that one must rise with no fear, but feet on the ground. We might all be cut from different kinds of cloth; but here at KocharTech, we do everything we can to make work feel less like work, and more like home. </p>
		</div>
	</div>
</div>


<?php get_footer(); ?>
