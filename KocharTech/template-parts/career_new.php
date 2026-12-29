<?php
/*

Template Name: KT Career New

*/
get_header();?>

<!-- <head> -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&family=Titillium+Web:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&display=swap" rel="stylesheet">
    <title>KocharTech | Career</title>
<!-- </head>
<body> -->
<style>
/* html {scroll-behavior: smooth;} */
:root {--o: #f68e34;--b: #024D6F;--lb: #06b6e3; }
body{margin: 0px; padding:0px; overflow-x:hidden; }
h1, h2, h3, h4, h5, h6{font-family: 'Oswald', sans-serif; text-transform: capitalize;}
p, li, a,span{font-family: 'Titillium Web', sans-serif;}
.container-js{width:auto;margin:0 auto;padding:0 15px}@media (min-width:576px){.container-js{width:530px}}@media (min-width:768px){.container-js{width:720px}}@media (min-width:992px){.container-js{width:960px}}@media (min-width:1200px){.container-js{width:1140px}}
.flex-js{display:flex;flex-wrap: wrap;}
.flex-center-js{justify-content: center;align-items:center;}
.relative-js{position: relative;}
.img-js{width:100%;height: auto;}
.full-nav{top:0px !important;}
.footer_bg{width: auto;}
.location-card .h4-value, .department-card .h4-value, .How-Work-card .h4-value{text-transform: capitalize !important;}

.hero-banner{
height: calc(625px - 70px);
display: flex;
flex-wrap: wrap;
align-items: center;
justify-content: center;
align-content: center;
}

.section-1{
overflow-x:hidden;
}

.section-1 h1{
margin:auto;
font-weight: 700;
font-size: 40px;
text-align: center;
color: #FFFFFF;
width: 100%;
}

.hero-bg-overlay{
position:absolute;
width: auto;
height: 100%;
z-index: -1;
left: 50%;
top: 50%;
transform:      
translate(-50%,-50%);
}

.hero-bg{
z-index: -2;
/* width: 100%; */
}


.basic-btn-style{
font-weight: bold;
font-size: 22px;
color: #FFFFFF;
text-decoration: none;
cursor: pointer;
background: #1AB4D8;
transition: all 0.5s ease-out;
padding: 0.6rem 2rem;
}
	.basic-btn-style:hover{color:#fff; text-decoration: none; background-color: #318ea5;}
.section-1 .basic-btn-style{
margin-top: 40px !important;
}

.section-2{
padding: 20px 0px;
}
.h2{
font-weight: 700;
font-size: 36px;
line-height: 53px;
text-align: center;
color: #000;
margin-bottom: 0px;
}
.p{
font-weight: 400;
font-size: 16px;
line-height: 27px;
text-align: center;
color: #154961;
word-wrap: break-word;
margin:auto;
}


.section-2 .p{
width: 60%;
}

	#counter {
    margin-top: 25px;
}

.s2-no{
    margin: 0px 10px;
    text-align: center;
    border: 1px solid #ECECEC;
    padding: 20px 50px;
}

.h2.no{
color: #1AB4D8;
}

.s2-no>.p{
margin-top: 0px;
word-wrap: none;
width: 100%;
font-size: 16px;
	font-weight:600;
}


.h3{
font-weight: 700;
font-size: 20px;
line-height: 27px;
text-align: center;
color: #154961;
}
.section-3{
margin: 50px 0px;
}
.section-3 .h3{
margin-top: 0px;
}

.what-do-slider{
display: flex;
justify-content: center;
padding: auto;
}

.what-do-slider .center-js{
width: 550px !important;
height: 280px !important;
border-radius: 10px;
margin:10px;
background: url('https://www.kochartech.com/wp-content/uploads/2020/07/ak-7.png') no-repeat center center / cover ;
z-index: -1;
}
.what-do-slider .side-js{
display: flex;
margin: auto 0px 10px 0px;
width: 250px !important;
height: 250px !important;
border-radius:10px;
background: no-repeat center center / cover ;
/* background-repeat: no-repeat; */
}

.what-do-slider .left-js{
background-image: url('https://www.kochartech.com/wp-content/uploads/2020/07/ak-9.png');
z-index: -1;
}
.what-do-slider .right-js{
background-image: url('https://www.kochartech.com/wp-content/uploads/2020/07/ak-8.png');
z-index: -1;
}

.what-do-slider > div{
background: no-repeat center center / cover;
transition: 1s ease-in-out;
}

.what-do-slider img{
border-radius: 10px;
}

.what-do-info{
justify-content: center;
background: #F1F1F1;
border-radius: 10px;
width: 90%;
display: flex;
margin: auto;
margin-top: -60px;
z-index: 100;
padding: 10px 20px;
}

.info-body{
border-radius: 10px;
width:100%;
margin:10px 5px;
background-color: #fff;
padding: 10px 0px;
}
.info-body svg{
display: flex;
margin: 10px auto 0px auto;
filter: sepia(01) saturate(12.5) hue-rotate(175deg);
/* 	filter: invert(57%) sepia(90%) saturate(453%) hue-rotate(146deg) brightness(89%) contrast(89%); */
}
	.guide-card svg{filter: sepia(01) saturate(12.5) hue-rotate(175deg);}
.h4{
text-align: center;
font-weight: 400;
font-size: 16px;
line-height: 24px;
text-align: center;
color: var(--b);
}

	.info-body .h4{
		width: 90%;
		margin: 5px auto;
		color: #000;
		font-weight: 600;
	}

.section-4{
background: #F1F1F1;
padding-bottom:50px;
}
.section-4 .h2{
margin: 0px;
padding: 30px;
}

.job-card-holder{  
display: flex;
justify-content: center;
flex-direction: row;
align-items: center;
align-content: center;
flex-wrap: wrap;
}
	.job-card-holder > span, .job-card-holder > a{
		order:2
	}
.job-card-holder	.job-card-holder-table{order:0}

.job-card{
background: #FFFFFF;
border: 1px solid #EDEDED;
box-shadow: 0px 14px 34px rgba(26, 84, 102, 0.05);
border-radius: 10px;
padding: 20px 30px;
margin:10px;
width: 40%;

}
.job-card .h3{
font-weight: 700;
font-size: 26px;
color: #024D6E;
text-align:start;
margin-bottom:20px;
}
.job-card .p{
text-align:start;
}
.more-info {
justify-content: space-between;
border: 1px solid rgba(0, 0, 0, 0.1); border-width: 1px 0px 1px 0px;
padding: 20px 0px;
text-align:start;
margin: 30px 0px;
}
.location-card, .department-card, .How-Work-card{
display: flex;
}
.location-card .icon, .department-card .icon , .How-Work-card .icon {
margin: 4px 5px 0px 0px;
}
.location-card .h4, .department-card .h4 , .How-Work-card .h4{
font-style: normal;
font-weight: 700;
font-size: 18px;
letter-spacing: 0.1em;
text-transform: uppercase;
color: #024D6E;
margin:0px auto;
text-align: start;
}
.location-card .h4-value, .department-card .h4-value , .How-Work-card .h4-value{
font-weight: 600;
margin-top: 0px;
text-align: start;
font-size: 14px;
}
.time-btn{
display: flex;
justify-content: space-between;
margin: 10px 0px 0px 0px;
}

.time-btn .time{
font-weight: 500;
font-size: 16px;
color: #154961;
opacity: 0.5;
margin: auto auto auto 0px;
}
.time-btn .basic-btn-style{
margin: auto 0px auto auto;
font-weight: 500;
font-size: 14px;
padding: 10px 30px;
}


.job-card#coming-soon{
background-color: transparent;
border: none;
box-shadow: none;
}
.job-card#coming-soon .h3{
color: #e3e3e3;
font-size: 50px;
text-align:center;
}

.job-card{
display:none;
transition-duration: 0.5s ease-in-out;
}

.more_job_card {
font-weight: 700;
font-size: 18px;    
display: block;
margin: 20px 0px;
line-height: 24px;
text-align: center;
color: #154961;
cursor: pointer;
text-decoration: underline;
text-underline-offset: 10px;
}

.section-5{
background-color: #ffffff;
padding:30px 0px;
}
.section-5 .h2{
color: #000;
margin:20px 0px 0px 0px;
}
.guide-card-holder{
justify-content:center;
margin: 40px 0px;
}

	.guide-card {
		width: 175px;
		background-color: #fff;
		border-radius: 0px;
		padding: 20px;
		display: flex;
		margin: 5px 10px;
		justify-content: center;
		flex-wrap: wrap;
		align-content: initial;
		align-items: stretch;
		border: 1px solid #ECECEC;
	}

.guide-card .p{
word-wrap: break-word;
width: 150px;  
font-weight: 600;
}

/* Responsive Start */

.section-3{
padding:20px 0px 30px 0px;
margin-top: 15px;
}

.hero-bg-overlay-left{
margin-left: -25%;
}
.hero-bg-overlay-right{
margin-left: 25%;
}

@media (max-width:2300px) {
.hero-bg-overlay-left{
margin-left: -35%;
}
.hero-bg-overlay-right{
margin-left: 35%;
}
}

@media (max-width:1440px) {
.hero-bg-overlay-left{
margin-left: -37%;
}
.hero-bg-overlay-right{
margin-left: 35%;
}
}
@media (max-width:1200px) {
.section-3{
background: #F1F1F1;
}
.what-do-slider .left-js, .what-do-slider .right-js , .what-do-slider .center-js {
z-index: 1;
}
.what-do-info{
margin-top: 0px;
flex-wrap: wrap;
}
.info-body{
width:200px;
}
.section-4{
background:none;
}
.more-info{
display: block;
}
.location-info, .department-info, .How-Work-info {
display: flex;
margin: auto;
justify-content: space-between;
width: 100%;
margin: 5px 0px 5px 5px;
}
.location-info  .h4,.department-info .h4, .How-Work-info .h4{
margin:0px;
}
.location-card .icon, .department-card .icon, .How-Work-card .icon {
display: flex;
margin: auto;
}
.job-card#coming-soon .h3 {
font-size: 30px;
line-height: 35px;
}
.hero-bg-overlay-left{
margin-left: -40%;
}
.hero-bg-overlay-right{
margin-left: 40%;
}
}

@media (max-width:992px) {
.what-do-slider .side-js{
display: none;
}
.info-body{
width: 180px;
}
.job-card{
margin: 5px;
}
.hero-bg-overlay-left{
margin-left: -55%;
}
.hero-bg-overlay-right{
margin-left: 55%;
}
}


@media (max-width:768px) {
	.job-card-holder{  
		display: none;}
.hero-bg-overlay-left{
margin-left: -65%;
}
.hero-bg-overlay-right{
margin-left: 65%;
}
.section-2 .p {
width: 100%;
}
.job-card{
width: 70%;
}
.job-card#coming-soon {
display: none !important;
}
}


@media (max-width: 576px) {
.hero-bg-overlay-left{
margin-left: -80%;
}
.hero-bg-overlay-right{
margin-left: 80%;
}
.hero-banner h1{
font-size:30px;
}
.hero-banner a{
font-size: 18px;
margin-top: 20px;
}
.h2{
font-size: 28px;
}
.h3{
font-size: 18px;
}
.info-body {
width: 140px;
margin: 5px;
}
.job-card{
width: 100%;
}
.what-do-info{
width: 90%;
}
}

@media (max-width: 450px) {
.hero-bg-overlay-left{
margin-left: -80%;
}
.hero-bg-overlay-right{
margin-left: 90%;
}
}

@media (max-width: 405px) {
.hero-bg-overlay-left{
margin-left: -90%;
}
.hero-bg-overlay-right{
margin-left: 95%;
}
.what-do-info{
width: auto;
}
}


@media (max-width: 375px) {
.hero-bg-overlay-left{
margin-left: -100%;
}
.hero-bg-overlay-right{
margin-left: 100%;
}
.section-1 .basic-btn-style {
margin-top: 10px !important;
}
.what-do-info{
padding: 10px 0px;
}
.info-body{
padding: 5px 0px;
width: 140px;
margin: 2px;
}
.location-card .h4, .department-card .h4, .How-Work-card .h4 {
font-size: 14px;
}
.location-card .h4-value, .department-card .h4-value, .How-Work-card .h4-value {
font-size:12px;
}
.time-btn .time{
font-size: 12px;
}
.time-btn .basic-btn-style {
padding: 10px 24px;
}
.p {
font-size: 14px;
line-height: 22px;
}
.job-card .h3 {
font-size: 22px;
margin: 10px 0px;
}
}

</style>
    <style>
        td, th, tr{font-family: 'Titillium Web', sans-serif;}
         table {
            border-collapse: collapse;
            width: 100%;
            text-align: center;
        }
		.text-pos-d{text-align:left;}
       .job-card-holder td, th {
            border: 1px solid #dddddd;
            padding: 16px;
            background-color: #fff;
            color: #000;
            font-weight: 600;
        }
      .job-card-holder th {
            padding-top: 12px;
            padding-bottom: 12px;
            background-color: #000;
            color: white;
            min-width: 60px;
		  text-align:center;
        }
		.apply_js{
			background: #fff;
			padding: 6px 40px;
			text-align: center;
			color: #000;
			text-decoration: none;
			border-radius: 0;
			font-size: 14px;
			border: 1px solid #000;
		}
		.apply_js:hover{
			color: #fff;
			border: 1px solid #1AB4D8;
			background-color: #1AB4D8;
			text-decoration:none;
		}

        .job-info{
            width: 100%;		
   			text-align: left;
        }

        .job-info > h3{
            margin: 10px 0px;
            color: #000;
            font-weight: 600;
            font-family: 'Titillium Web', sans-serif;
        }
        .info-btn-row{
            display: flex;
            width: -webkit-fill-available;
        }
        .short-info, .short-info > div{
            display:flex;
        }
        .location-info, .dep-info, .work-type-info {
            justify-content: auto;
            width: auto;
            margin:0px;
        }
        .location-info > img, .dep-info > img, .work-type-info > img , .location-info > h4, .dep-info > h4, .work-type-info > h4 {
            margin: auto;
        }
        .location-info > h4, .dep-info > h4, .work-type-info > h4 {
            font-size: 14px;
            font-weight: 400;
            color: #676767;
            font-family: 'Titillium Web', sans-serif;
        }
        .vertical-bar{
            width: 1px;
            height: 20px;
            background-color: rgba(155, 155, 155, 0.2);
            margin: auto 20px;
        }
        .short-info img{
            width: 15px;
            height: 15px;
            margin-right: 5px;
        }
        .btn-cont{
            margin: auto 0px;
            justify-content:center;
        }        
        .btn-cont >a{
            padding: 4px 30px;
            background-color: #000;
			color:#fff;
        }
        .mobile-job-card-holder{
            width: 100%;
			text-align:center;
        }
        .hor-bar{
            width: 100%;
            height: 1px;
            background-color:rgba(155, 155, 155, 0.2);
        }
        .mob-job-card{
            margin: 20px 0px;
			border: 1px solid #EDEDED;
    		padding: 15px;
        }
        .mobile-job-card-holder{
            display: none;
        }
        .job-card-holder-table{
            display: table;
        }
		
        @media (max-width: 992px) {
            td, th {
                font-size: 14px;
                padding: 10px;
            }
            td > a {
                padding: 4px 30px;
                font-size: 12px;
            }
        }
        @media (max-width: 768px) {
            .section-4 .h2{
                padding-bottom: 0px;
            }
            .short-info img{
                width: 20px;
                height: 20px;
            }
            .mobile-job-card-holder{
                display: block;
            }
            .job-card-holder-table{
                display: none;
            }
			.s2-no {
				margin: 5px 10px;
				text-align: center;
				border: 1px solid #ECECEC;
				padding: 20px 0px;
				width: 154px;
				height: 164px;
			}
        }
        @media (max-width:520px) {
			.s2-no {
				margin: 5px 10px;
				text-align: center;
				border: 1px solid #ECECEC;
				padding: 20px 0px;
				width: 154px;
				height: 164px;
			}
            .vertical-bar {
                width: 1px;
                height: 20px;
                background-color: rgba(155, 155, 155, 0.2);
                margin: auto 10px;
            }
            .short-info > .vertical-bar{
                display:none;
            }
            .short-info, .short-info > div {
                display: block;
                justify-content: space-between;
                flex-wrap: wrap;
                margin: 2px 5px;
            }
            .short-info >.location-info, .short-info > .dep-info, .short-info > .work-type-info {
                justify-content: flex-start;
                width: auto;
                display: flex;
                flex-wrap: wrap;
            }
            .short-info img{
                margin:5px;
            }
            .short-info h4{
                margin: auto 0px;
            }
        }
		@media (max-width:375px) {
			.s2-no {
				margin: 5px 10px;
				text-align: center;
				border: 1px solid #ECECEC;
				padding: 20px 0px;
				width: 125px;
				height: 164px;
			}
		}
        @media (max-width:320px) {
            .short-info, .short-info > div {
                justify-content: start;
            }
        }
		.page-numbers.current {
			border: 1px solid #000;
			padding: 5px 10px;
			margin: 15px 5px 0;
			color:#fff;
			background-color:#000;
		}
		.page-numbers {
			border: 1px solid #000;
			padding: 5px 10px;
			margin: 15px 5px 0;
			color:#000;
		}
    </style>

<section style="height:0px;"></section>
<section class="section-1 relative-js">
	<img src="https://www.kochartech.com/wp-content/uploads/2020/07/carrer-hero-bg.png.png" alt="" class="hero-bg-overlay hero-bg">
	<img src="https://www.kochartech.com/wp-content/uploads/2020/07/hero-overlay-left.png" alt="" class="hero-bg-overlay hero-bg-overlay-left">
	<img src="https://www.kochartech.com/wp-content/uploads/2020/07/hero-overlay-right.png" alt="" class="hero-bg-overlay hero-bg-overlay-right">
	<div class="container-js">
		<div class="hero-banner">
			<h1>Land Your Next Big Step in Kochartech</h1>        
			<a class="basic-btn-style" href="#explore_more_js"> Explore Opportunities</a>
		</div>
	</div>
</section>
    <section class="section-2">
        <div class="container-js">
            <h2 class="h2">What Does Kochartech Do</h2>
            <p class="p ">At Kochartech, we're experts in enhancing customer experiences through engagement and streamlined business processes. Our AI and Machine Learning technologies are designed to revolutionize business process management and transform your organization.</p>
            <div class="flex-js flex-center-js" id='counter'>
                <div class="s2-no">
                    <h2 class="h2 no counter-value" data-count="15">0 </h2>
                    <p class="p">Years in the<br>Business</p>
                </div>
                <div class="s2-no">
                    <h2 class="h2 no counter-value" data-count="4200">0 </h2>
                    <p class="p">Solution<br>Providers</p>
                </div>
                <div class="s2-no">
					<h2 class="h2 no counter-value counter-value-bn" data-count="4">0 </h2>
                    <p class="p">Transactions<br>Handled</p>
                </div>
                <div class="s2-no">  
                    <h2 class="h2 no counter-value" data-count="25">0 </h2>
                    <p class="p">Solutions deployed<br>in 25+ countries</p>
                </div>
            </div>
        </div>
    </section>
    <section class="section-3">
        <div class="container-js">
            <h2 class="h2">Why Kochartech</h2>
            <h3 class="h3">Because We Believe In Giving The Best</h3>
            <div class="what-do-slider">
                <div class="side-js left-js" ></div>
                <div class="center-js"></div>
                <div class="side-js right-js"></div>
            </div>
            <div class="what-do-info">
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_92_227)">
                        <path d="M10.0448 18.8328L11.9874 19.0197C11.2403 18.1042 10.6052 16.9833 10.1382 15.881L8.84933 12.7423C7.37367 13.4896 6.71989 15.1524 7.28027 16.7217C7.65385 17.8987 8.75592 18.7394 10.0448 18.8328Z" fill="#F68E34"/>
                        <path d="M11.8007 15.2271C13.1829 18.8328 16.5078 21.3176 20.2997 21.5979L24.4652 21.9715L25.3805 24.2882L28.7054 22.9056L27.8835 20.6824L30.7414 17.3569C33.0576 14.6853 33.7861 10.8927 32.6841 7.56725L30.648 1.47673C30.5546 1.2899 30.3678 1.10308 30.181 0.916251C29.9942 0.822838 29.714 0.822838 29.4339 0.916251L9.95141 7.9409C9.48442 8.12773 9.20424 8.6882 9.39103 9.13658L11.8007 15.2271ZM27.9769 3.49445C28.1637 3.8681 32.9642 11.528 27.8835 16.6096L26.5946 15.3205C30.6667 11.2477 26.5012 4.50331 26.5012 4.42858L27.9769 3.49445Z" fill="#F68E34"/>
                        <path d="M34.9816 9.58504L36.0837 8.20253C37.0924 6.91343 36.999 5.06386 35.7101 3.96159C35.5233 3.77476 35.2431 3.58794 34.9629 3.49452C34.4026 3.21429 33.7675 3.21429 33.2071 3.3077L34.4026 6.91343C34.7201 7.73547 34.8882 8.66959 34.9816 9.58504Z" fill="#F68E34"/>
                        <path d="M33.7862 41.6443L41.0897 38.0386C41.5567 37.8517 41.7435 37.2913 41.5567 36.9363L41.0897 35.7406L36.7562 37.2165L36.1958 35.4604L40.436 34.0779L39.3339 31.126L34.9069 32.6019L34.3465 30.8458L38.6801 29.3699L37.578 26.418L33.0577 27.8939L32.4973 26.1378L37.0177 24.6618L36.2705 22.7189C36.0837 22.2518 35.5233 21.9715 35.075 22.1584L24.8388 26.5861C24.5586 26.6796 24.3718 26.9598 24.2784 27.24L23.5312 30.6589L26.9495 40.9157L33.2258 41.663C33.4126 41.8311 33.5994 41.7377 33.7862 41.6443Z" fill="#25B8E3"/>
                        <path d="M33.1511 43.5872L34.3465 47.0995L37.6714 45.9973L36.1958 42.5784L34.6267 43.3257C34.1597 43.5872 33.5994 43.6806 33.1511 43.5872Z" fill="#F68E34"/>
                        <path d="M42.5654 47.66H38.8669L34.8882 48.9491L31.7501 51.901C31.4699 52.1812 31.3765 52.5549 31.5633 52.9098L31.7501 53.4703L43.5741 48.7623L43.3873 48.2018C43.2192 47.8282 42.939 47.66 42.5654 47.66Z" fill="#F68E34"/>
                        <path d="M18.2637 33.3305L20.6733 40.6354L19.0109 41.1959L16.6012 33.9844L14.4718 34.8064L17.7033 44.5027L25.175 41.2706L22.0556 31.948L18.2637 33.3305Z" fill="#25B8E3"/>
                        <path d="M1.37762 39.7013V51.5273L15.9661 45.25L12.7346 35.4603L1.37762 39.7013Z" fill="#25B8E3"/>
                        <path d="M45.1618 15.6008V15.059C45.1618 12.3874 43.1631 10.2576 40.548 10.0708V8.94984C43.1631 8.76302 45.1618 6.65189 45.1618 3.9616V3.4198H46.2639V3.9616C46.2639 6.63321 48.2626 8.76302 50.8777 8.94984V10.0708C48.2626 10.2576 46.2639 12.3687 46.2639 15.059V15.6008H45.1618ZM45.386 7.08159C44.8629 7.94098 44.1718 8.65092 43.2939 9.17404L42.7522 9.49164L43.2939 9.80924C44.1531 10.3324 44.8629 11.0236 45.386 11.9017L45.7035 12.4435L46.0211 11.9017C46.5441 11.0423 47.2352 10.3324 48.1131 9.80924L48.6548 9.49164L48.1131 9.17404C47.2539 8.65092 46.5441 7.95967 46.0211 7.08159L45.7035 6.53979L45.386 7.08159Z" fill="#F68E34"/>
                        <path d="M4.51575 34.0591V33.5173C4.51575 30.8457 2.51707 28.7159 -0.0980225 28.5291V27.4081C2.51707 27.2213 4.51575 25.1101 4.51575 22.4199V21.8781H5.61783V22.4199C5.61783 25.0915 7.61651 27.2213 10.2316 27.4081V28.5291C7.61651 28.7159 5.61783 30.827 5.61783 33.5173V34.0591H4.51575ZM4.7399 25.5585C4.21688 26.4179 3.52575 27.1279 2.64783 27.651L2.10613 27.9686L2.64783 28.2862C3.50707 28.8093 4.21688 29.5005 4.7399 30.3786L5.05745 30.9204L5.375 30.3786C5.89801 29.5192 6.58915 28.8093 7.46707 28.2862L8.00878 27.9686L7.46707 27.651C6.60783 27.1279 5.89801 26.4366 5.375 25.5585L5.05745 25.0167L4.7399 25.5585Z" fill="#F68E34"/>
                        <path d="M48.8416 34.0591V33.5173C48.8416 30.8457 46.8429 28.7159 44.2278 28.5291V27.4081C46.8429 27.2213 48.8416 25.1101 48.8416 22.4199V21.8781H49.9437V22.4199C49.9437 25.0915 51.9424 27.2213 54.5575 27.4081V28.5291C51.9424 28.7159 49.9437 30.827 49.9437 33.5173V34.0591H48.8416ZM49.0844 25.5585C48.5614 26.4179 47.8703 27.1279 46.9924 27.651L46.4507 27.9686L46.9924 28.2862C47.8516 28.8093 48.5614 29.5005 49.0844 30.3786L49.402 30.9204L49.7195 30.3786C50.2426 29.5192 50.9337 28.8093 51.8116 28.2862L52.3533 27.9686L51.8116 27.651C50.9524 27.1279 50.2426 26.4366 49.7195 25.5585L49.402 25.0167L49.0844 25.5585Z" fill="#F68E34"/>
                        </g>
                        <defs>
                        <clipPath id="clip0_92_227">
                        <rect width="55" height="55" fill="white"/>
                        </clipPath>
                        </defs>
                    </svg>
                    <h4 class="h4">Continued Growth and Success</h4>
                </div>
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M26.6602 8.67517C19.0928 8.67517 12.9401 14.829 12.9401 22.4148C12.9401 30.0006 19.0928 36.1545 26.6602 36.1545C34.2276 36.1545 40.3804 30.0006 40.3804 22.4148C40.3804 14.829 34.2276 8.67517 26.6602 8.67517ZM25.8251 20.8295H27.4783C29.6258 20.8295 31.3813 22.5853 31.3813 24.7332V26.3867C31.3813 28.2789 30.0178 29.8642 28.2282 30.2222V30.4609C28.2282 31.3303 27.5124 32.0462 26.6432 32.0462C25.774 32.0462 25.0581 31.3303 25.0581 30.4609V30.2222C23.2685 29.8642 21.905 28.2789 21.905 26.3867C21.905 25.5173 22.6038 24.8014 23.4901 24.8014C24.3593 24.8014 25.0752 25.5173 25.0752 26.3867C25.0752 26.7958 25.416 27.1368 25.8251 27.1368H27.4783C27.8874 27.1368 28.2282 26.7958 28.2282 26.3867V24.7332C28.2282 24.3241 27.8874 23.9831 27.4783 23.9831H25.8251C23.6776 23.9831 21.9221 22.2273 21.9221 20.0794V18.4259C21.9221 16.5337 23.2856 14.9484 25.0752 14.5904V14.3517C25.0752 13.4823 25.791 12.7664 26.6602 12.7664C27.5295 12.7664 28.2453 13.4653 28.2453 14.3517V14.5904C30.0349 14.9484 31.3984 16.5337 31.3984 18.4259C31.3984 19.2953 30.6996 20.0112 29.8133 20.0112C28.9441 20.0112 28.2282 19.3123 28.2282 18.4259C28.2282 18.0168 27.8874 17.6758 27.4783 17.6758H25.8251C25.416 17.6758 25.0752 18.0168 25.0752 18.4259V20.0794C25.0922 20.4886 25.416 20.8295 25.8251 20.8295Z" fill="#F68E34"/>
                        <path d="M49.0727 20.267C49.0727 17.7782 47.8626 15.4257 45.8174 13.9767C44.7607 13.2267 44.0448 12.0505 43.9255 10.6867C43.5506 6.51027 39.8691 3.37368 35.6252 3.73166C34.2958 3.83394 33.0005 3.37368 32.0631 2.43611C29.0634 -0.547063 24.2401 -0.547063 21.2404 2.43611C20.2859 3.39073 18.9906 3.85099 17.6782 3.73166C13.4685 3.37368 9.76997 6.49323 9.37797 10.6867C9.25866 12.0164 8.55987 13.2096 7.48612 13.9767C5.44088 15.4087 4.23077 17.7611 4.23077 20.267C4.23077 21.8353 4.708 23.3524 5.61131 24.648C6.39532 25.7731 6.59985 27.1539 6.27602 28.3812C6.10558 29.029 6.02036 29.6938 6.02036 30.3416C6.02036 33.2054 7.58838 35.8136 10.1108 37.1432C10.6051 37.3989 11.1335 37.6205 11.6789 37.7569C12.9912 38.1149 14.0309 39.0184 14.5933 40.1946C15.8546 42.8709 18.5816 44.6097 21.5472 44.6097H21.5642C22.672 44.6097 23.7458 44.371 24.7684 43.8937C25.9785 43.3312 27.3591 43.3312 28.5692 43.8937C29.5918 44.354 30.6655 44.5926 31.7734 44.6097H31.7904C34.756 44.6097 37.483 42.8709 38.7442 40.1946C39.2896 39.0354 40.3293 38.1149 41.6417 37.7569C44.9652 36.8534 47.3172 33.8532 47.3172 30.3416C47.3172 29.6768 47.232 29.0119 47.0616 28.3812C46.7377 27.1368 46.9422 25.7731 47.7263 24.648C48.6125 23.3524 49.0727 21.8353 49.0727 20.267ZM26.6603 39.3082C17.3544 39.3082 9.76997 31.7224 9.76997 22.4149C9.76997 13.1074 17.3374 5.52156 26.6603 5.52156C35.9832 5.52156 43.5506 13.1074 43.5506 22.4149C43.5506 31.7224 35.9661 39.3082 26.6603 39.3082Z" fill="#25B8E3"/>
                        <path d="M22.9447 47.6952L19.6383 53.3717C19.0247 54.4116 17.4908 54.4286 16.8942 53.3376L13.7582 47.6781L7.29865 47.7293C6.08854 47.7463 5.30454 46.4167 5.91811 45.3427L8.98597 40.1094C10.7585 40.9617 11.321 40.6719 11.73 41.5413C13.7241 45.803 18.2918 48.3088 22.9447 47.6952Z" fill="#25B8E3"/>
                        <path d="M46.0219 47.7293L39.5453 47.6782L36.4263 53.3377C35.8298 54.4116 34.2958 54.4287 33.6823 53.3718L30.3758 47.6952C34.9776 48.3089 39.5794 45.8371 41.5905 41.5584C41.9996 40.689 42.562 40.9788 44.3346 40.1265L47.3854 45.3598C47.999 46.3997 47.249 47.7293 46.0219 47.7293Z" fill="#25B8E3"/>
                        </svg>
                       
                    <h4 class="h4">Competitive perks & Incentive</h4>
                </div>
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M44.1512 12.3853C44.1512 6.54088 39.4013 1.69226 33.5579 1.69226C31.2891 1.69226 29.1509 2.67178 27.5023 4.41859C25.8537 2.67178 23.7318 1.69226 21.4467 1.69226C15.6033 1.69226 10.8535 6.54088 10.8535 12.3853C10.8535 18.2625 15.1626 21.299 20.1572 24.8089C22.2138 26.2619 24.3521 27.7638 26.5066 29.6412L27.5023 30.5064L28.498 29.6412C30.9463 27.5189 33.2641 25.87 35.3207 24.4008C40.2501 20.8908 44.1512 18.1155 44.1512 12.3853ZM32.0562 16.9238H29.0366V19.944H26.017V16.9238H22.9973V13.9036H26.017V10.8834H29.0366V13.9036H32.0562V16.9238Z" fill="#F68E34"/>
                        <path d="M51.5125 15.5361C48.4276 15.5361 47.6278 29.8861 47.5625 30.1799C47.2524 32.2859 45.767 35.3877 43.2697 37.2651L36.7081 42.0321L34.8963 39.616L41.4579 34.8653C44.0532 32.9226 45.2447 29.5922 41.9966 29.5922C39.0912 29.5922 33.6558 32.9552 32.0399 34.2939C30.1139 35.8938 29.0039 38.261 29.0039 40.7587V53.3456H38.0792C38.0792 51.8926 38.8627 50.309 40.0705 48.7908C41.3437 47.1256 43.1555 45.4278 45.0325 43.6973C48.6072 40.3343 52.3123 36.8896 52.7857 33.3797C53.0795 31.0289 53.308 26.9802 53.308 23.3723C53.3243 19.3399 52.9816 15.6667 51.5125 15.5361Z" fill="#25B8E3"/>
                        <path d="M22.6056 34.0001C18.3454 31.0615 15.0972 29.5759 13.008 29.5759C9.75982 29.5759 10.9514 32.9063 13.5466 34.849L20.1082 39.5996L18.2964 42.0158L11.7348 37.2488C9.2375 35.404 7.75216 32.2859 7.44204 30.1799C7.37675 29.8698 6.57695 15.5361 3.49201 15.5361C1.79448 15.6831 1.61494 20.6296 1.71288 25.3476C1.77817 28.7923 2.03933 32.1553 2.20255 33.396C2.69222 36.906 6.39741 40.3506 9.95569 43.7136C11.8328 45.4441 13.6445 47.1419 14.9177 48.8071C16.1256 50.3254 16.909 51.9089 16.909 53.3619H25.9843V40.8077C26.0006 38.1304 24.7438 35.6163 22.6056 34.0001Z" fill="#25B8E3"/>
                        </svg>
                                           
                    <h4 class="h4">Flexible leave structure</h4>
                </div>
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M47.145 3.38464H42.3745V8.15599C42.3745 9.1138 41.5765 9.75235 40.7785 9.75235C39.9804 9.75235 39.1824 9.1138 39.1824 8.15599V3.38464H13.787V8.15599C13.787 9.1138 12.989 9.75235 12.191 9.75235C11.3929 9.75235 10.5949 9.1138 10.5949 8.15599V3.38464H5.82439C3.44801 3.38464 1.69232 5.44218 1.69232 8.15599V13.8674H52.5362V8.13825C52.5539 5.44217 49.6988 3.38464 47.145 3.38464Z" fill="#F68E34"/>
                        <path d="M1.71005 17.202V46.2913C1.71005 49.147 3.46574 51.0626 6.00173 51.0626H47.3224C49.8584 51.0626 52.7313 49.0051 52.7313 46.2913V17.202H1.71005Z" fill="#25B8E3"/>
                        <path d="M17.0147 44.8546H13.2018C12.5634 44.8546 11.925 44.3757 11.925 43.5775V39.6044C11.925 38.9658 12.4038 38.3273 13.2018 38.3273H17.1743C17.8127 38.3273 18.4511 38.8062 18.4511 39.6044V43.5775C18.2738 44.3757 17.8127 44.8546 17.0147 44.8546Z" fill="white"/>
                        <path d="M18.522 33.2543H11.5525C10.3821 33.2543 9.22934 32.3852 9.22934 30.9307V23.6584C9.22934 22.4878 10.0983 21.3348 11.5525 21.3348H18.8235C19.994 21.3348 21.1467 22.204 21.1467 23.6584V30.9307C20.863 32.3852 19.9763 33.2543 18.522 33.2543Z" fill="white"/>
                        <path d="M14.0176 30.4696C13.9998 30.4696 13.9821 30.4696 13.9644 30.4696C13.7516 30.4518 13.5742 30.3631 13.4324 30.2035L11.6944 28.0573C11.4284 27.738 11.4816 27.2768 11.8008 27.0108C12.12 26.7447 12.5811 26.7979 12.8471 27.1172L14.0885 28.6426L17.5999 25.2902C17.9014 25.0064 18.3625 25.0242 18.6462 25.308C18.9299 25.6095 18.9122 26.0707 18.6285 26.3545L14.5319 30.2744C14.39 30.3986 14.1949 30.4696 14.0176 30.4696Z" fill="#F68E34"/>
                        <path d="M29.7301 44.8546H25.7576C25.1192 44.8546 24.4807 44.3757 24.4807 43.5775V39.6044C24.4807 38.9658 24.9596 38.3273 25.7576 38.3273H29.7301C30.3685 38.3273 31.0069 38.8062 31.0069 39.6044V43.5775C30.9892 44.3757 30.5104 44.8546 29.7301 44.8546Z" fill="white"/>
                        <path d="M29.7301 30.5582H25.7576C25.1192 30.5582 24.4807 30.0793 24.4807 29.2811V25.308C24.4807 24.6694 24.9596 24.0309 25.7576 24.0309H29.7301C30.3685 24.0309 31.0069 24.5098 31.0069 25.308V29.2811C30.9892 30.0793 30.5104 30.5582 29.7301 30.5582Z" fill="white"/>
                        <path d="M42.4277 44.8546H38.4553C37.8168 44.8546 37.1784 44.3757 37.1784 43.5775V39.6044C37.1784 38.9658 37.6572 38.3273 38.4553 38.3273H42.4277C43.0661 38.3273 43.7046 38.8062 43.7046 39.6044V43.5775C43.7046 44.3757 43.2258 44.8546 42.4277 44.8546Z" fill="white"/>
                        <path d="M42.4277 30.5582H38.4553C37.8168 30.5582 37.1784 30.0793 37.1784 29.2811V25.308C37.1784 24.6694 37.6572 24.0309 38.4553 24.0309H42.4277C43.0661 24.0309 43.7046 24.5098 43.7046 25.308V29.2811C43.7046 30.0793 43.2258 30.5582 42.4277 30.5582Z" fill="white"/>
                        </svg>
                       
                    <h4 class="h4">Learning and development</h4>
                </div>
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_92_268)">
                        <path d="M42.3023 31.2734V50.8589H41.2447C36.7326 50.8589 32.3086 51.9519 28.3076 54.0321V38.2544H29.7C32.0089 38.2544 33.8949 36.3681 33.8949 34.0588V31.7494C35.4988 31.4321 37.1204 31.2734 38.7419 31.2734H42.3023V31.2734Z" fill="#25B8E3"/>
                        <path d="M23.3548 33.3182H30.4579V34.4994C30.4579 35.1516 29.9291 35.6805 29.277 35.6805H24.5357C23.8835 35.6805 23.3548 35.1516 23.3548 34.4994V33.3182Z" fill="#25B8E3"/>
                        <path d="M26.9328 23.6754L29.3475 27.3951H24.4828L26.9328 23.6754Z" fill="#F68E34"/>
                        <path d="M25.5227 17.188C25.0821 16.6238 25.0292 15.8305 25.3993 15.2135C25.7166 14.6847 26.2806 14.3497 26.8975 14.3674C27.532 14.3674 28.1137 14.7023 28.4309 15.2664C28.8011 15.9011 28.7482 16.6767 28.3076 17.2585L26.9328 19.3563L25.5227 17.188Z" fill="#F68E34"/>
                        <path d="M17.4326 17.2585V16.7296C17.4326 11.4939 21.6803 7.24536 26.9151 7.24536C32.1499 7.24536 36.3977 11.4939 36.3977 16.7296C36.3977 20.6079 34.7409 24.2923 31.8327 26.8661L28.3428 21.5246L30.2464 18.6159C31.251 17.2585 31.3215 15.4251 30.4403 13.9972C29.6647 12.6926 28.2194 11.917 26.7036 11.9875C25.1878 12.058 23.8307 12.9571 23.1785 14.3497C22.5264 15.7248 22.685 17.3466 23.6015 18.563L25.5227 21.507L21.7861 27.2011C19.0013 24.6273 17.4326 21.031 17.4326 17.2585Z" fill="#F68E34"/>
                        <path d="M30.4579 29.7572H23.3548V30.9383H30.4579V29.7572Z" fill="#25B8E3"/>
                        <path d="M11.528 31.2734H15.0708C16.7099 31.2734 18.3315 31.4321 19.9354 31.7494V34.0588C19.9354 36.3681 21.8213 38.2544 24.1303 38.2544H25.5227V54.0321C21.5393 51.9519 17.0977 50.8589 12.5855 50.8589H11.528V31.2734V31.2734Z" fill="#25B8E3"/>
                        <path d="M5.92308 34.0586H8.72555V52.2514C8.72555 53.0271 9.36007 53.6441 10.118 53.6441H12.5679C15.3704 53.6441 18.1729 54.1201 20.8167 55.0368H5.92308V34.0586Z" fill="#25B8E3"/>
                        <path d="M47.8896 55.0545H32.9783C35.6398 54.1378 38.4246 53.6618 41.2271 53.6618H43.6771C44.4526 53.6618 45.0695 53.0272 45.0695 52.2691V32.9304L47.872 32.7542V55.0545H47.8896Z" fill="#25B8E3"/>
                        <path d="M10.7348 23.7635H11.9158L12.0215 24.0985C12.1801 24.5921 12.3564 25.068 12.5679 25.5264H14.0837C13.6783 24.6802 13.3611 23.7988 13.1143 22.8997C13.0438 22.6 12.7618 22.3885 12.4445 22.3885H10.7348C9.74781 22.3885 8.93704 21.5775 8.93704 20.5903V18.1047C8.93704 17.1175 9.74781 16.3066 10.7348 16.3066H12.4445C12.7618 16.3066 13.0262 16.095 13.1143 15.7953C13.4492 14.5084 13.9603 13.2744 14.6301 12.1286C14.7887 11.8641 14.7535 11.5115 14.5243 11.3L13.3082 10.0836C12.9733 9.74868 12.7794 9.29033 12.7794 8.81436C12.7794 8.33838 12.9733 7.88003 13.3082 7.54509L15.0707 5.78222C15.4056 5.44727 15.8639 5.25336 16.3398 5.25336C16.8157 5.25336 17.2739 5.44727 17.6088 5.78222L18.825 6.9986C18.9484 7.122 19.1246 7.19251 19.3185 7.19251C19.4419 7.19251 19.5653 7.15726 19.671 7.10437C20.8167 6.41685 22.0505 5.90562 23.3371 5.5883C23.6368 5.51779 23.8483 5.23573 23.8483 4.91841V3.20842C23.8483 2.22122 24.659 1.4103 25.6461 1.4103H28.1313C29.1183 1.4103 29.9291 2.22122 29.9291 3.20842V4.91841C29.9291 5.23573 30.1406 5.50016 30.4402 5.5883C31.7269 5.92325 32.9607 6.43448 34.1064 7.10437C34.2121 7.17488 34.3355 7.19251 34.4589 7.19251C34.6351 7.19251 34.8114 7.122 34.9524 6.9986L36.1685 5.78222C36.5034 5.44727 36.9617 5.25336 37.4376 5.25336C37.9135 5.25336 38.3717 5.44727 38.7066 5.78222L40.4692 7.54509C40.8041 7.88003 40.998 8.33838 40.998 8.81436C40.998 9.29033 40.8041 9.74868 40.4692 10.0836L39.253 11.3C39.0239 11.5292 38.9886 11.8641 39.1473 12.1286C39.8347 13.2744 40.3458 14.5084 40.6631 15.7953C40.7336 16.095 41.0156 16.3066 41.3328 16.3066H43.0425C44.0296 16.3066 44.8403 17.1175 44.8403 18.1047V20.5903C44.8403 21.5775 44.0296 22.3885 43.0425 22.3885H41.3328C41.0156 22.3885 40.7512 22.6 40.6631 22.8997C40.4339 23.7988 40.099 24.6802 39.6937 25.5264H41.2095C41.421 25.0504 41.5972 24.5744 41.7559 24.0985L41.8616 23.7635H43.0425C44.7875 23.7635 46.2151 22.3356 46.2151 20.5903V18.1047C46.2151 16.3594 44.7875 14.9315 43.0425 14.9315H41.8616L41.7559 14.5966C41.4915 13.768 41.1566 12.9571 40.7512 12.1814L40.5926 11.8818L41.4386 11.0356C42.0379 10.4362 42.3727 9.64291 42.3727 8.79673C42.3727 7.95055 42.0379 7.13963 41.4386 6.54025L39.676 4.77738C39.0768 4.178 38.2836 3.84306 37.42 3.84306C36.5739 3.84306 35.7808 4.178 35.1815 4.77738L34.3355 5.62356L34.0359 5.4649C33.2603 5.05944 32.4496 4.72449 31.6211 4.46006L31.2863 4.35429V3.17317C31.2863 1.42793 29.8586 0 28.1137 0H25.6285C23.8835 0 22.4559 1.42793 22.4559 3.17317V4.35429L22.121 4.46006C21.2926 4.72449 20.4818 5.05944 19.7063 5.4649L19.4066 5.62356L18.5606 4.77738C17.9613 4.178 17.1682 3.84306 16.3222 3.84306C15.4761 3.84306 14.6653 4.178 14.0661 4.77738L12.3035 6.54025C11.7043 7.13963 11.3694 7.93292 11.3694 8.79673C11.3694 9.64291 11.7043 10.4362 12.3035 11.0356L13.1496 11.8818L12.9909 12.1814C12.5855 12.9571 12.2506 13.768 11.9863 14.5966L11.8805 14.9315H10.6996C8.95466 14.9315 7.52699 16.3594 7.52699 18.1047V20.5903C7.56224 22.3532 8.98991 23.7635 10.7348 23.7635Z" fill="#F68E34"/>
                        </g>
                        <defs>
                        <clipPath id="clip0_92_268">
                        <rect width="55" height="55" fill="white"/>
                        </clipPath>
                        </defs>
                        </svg>
                       
                    <h4 class="h4">Continued Growth and Success</h4>
                </div>
                <div class="info-body">
                    <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M45.4704 43.7335C45.3524 43.1601 45.0151 42.671 44.5261 42.3505L38.6409 38.4882L36.4825 30.6793L41.3221 28.1494C42.3845 27.6097 42.6543 26.5808 41.8112 24.9954C41.8112 24.9954 38.27 18.9068 35.0491 14.4879C34.2903 13.4422 33.0424 12.8688 31.744 12.9531L28.0172 13.223C26.7862 13.3073 25.6733 14.0157 25.0494 15.0951C23.7846 17.2708 22.6211 19.7332 21.9634 21.1668C21.5924 21.9764 20.9517 22.6342 20.1254 23.0052L16.3649 24.7256C15.7579 25.2315 15.5386 25.8556 16.1626 27.2217C16.9045 28.0819 17.6465 28.5036 19.0461 27.8626L22.7054 26.2266C23.4811 25.8725 24.105 25.299 24.4929 24.5569L25.8757 21.9427L26.5502 31.5732L23.2956 39.146C22.756 40.4278 22.6717 41.8446 23.0764 43.177L25.0494 49.586C25.3866 50.7161 26.567 51.357 27.6968 51.0365C27.8992 50.9859 28.0847 50.9185 28.287 50.8679C28.8435 50.7161 29.3157 50.345 29.5855 49.839C29.8722 49.3331 29.9396 48.7259 29.771 48.1862L27.8318 41.4229L31.6765 33.3778L33.6663 39.7026C34.0879 41.0181 34.9479 42.1481 36.1283 42.8902L41.8112 46.4658C42.8061 47.0899 44.1214 46.82 44.7622 45.8418C44.8802 45.6731 44.9814 45.5045 45.0995 45.3358C45.4704 44.8973 45.5885 44.307 45.4704 43.7335ZM36.8872 25.0966C36.8872 25.0966 37.0727 25.3665 37.0389 25.7038C37.0052 26.0243 36.668 26.1423 36.668 26.1423L35.8417 26.5808L35.6056 23.2245L36.8872 25.0966Z" fill="#25B8E3"/>
                        <path d="M29.282 10.9966C32.318 10.9966 34.7793 8.53494 34.7793 5.49831C34.7793 2.46167 32.318 0 29.282 0C26.2459 0 23.7846 2.46167 23.7846 5.49831C23.7846 8.53494 26.2459 10.9966 29.282 10.9966Z" fill="#25B8E3"/>
                        <path d="M12.7899 55.0001C16.5059 55.0001 19.5183 51.9872 19.5183 48.2706C19.5183 44.5539 16.5059 41.541 12.7899 41.541C9.07399 41.541 6.06162 44.5539 6.06162 48.2706C6.06162 51.9872 9.07399 55.0001 12.7899 55.0001Z" fill="#F68E34"/>
                        </svg>
                       
                    <h4 class="h4">Work Hard, Play Hard</h4>
                </div>

            </div>
        </div>
    </section>
<div id="explore_more_js" style="visibility:hidden; margin-top:-70px;height:70px;"></div>
<script>var job_cards = [] </script>
    <section class="section-4" id="job">
        <div class="container-js">
            <h2 class="h2">Open Positions</h2>
            <div class="job-card-holder">
                <table class="job-card-holder-table">
                    <tr>
                      <th style="text-align:left;">Job Title</th>
                      <th>Location</th>
                      <th>Department</th>
<!--                       <th>How To Work</th> -->
                      <th>View and Apply</th>
                    </tr>
					<?php $the_query = new WP_Query( array('posts_per_page'=>7,'post_type'=>'career','paged' => get_query_var('paged') ? get_query_var('paged') : 1)  ); ?>
<?php while ($the_query -> have_posts()) : $the_query -> the_post(); ?>
<tr>  
	<td class="text-pos-d"><?php echo the_field("job_profile"); ?></td>
	<td><?php echo the_field("job_location"); ?></td>
	<td><?php echo the_field("job_department"); ?></td>
<!-- 	<td><?php //echo the_field("how_to_work"); ?></td> -->
	<td ><a class='apply_js' href="<?php the_permalink(); ?>">Apply Now</a></td>
</tr>
<?php
endwhile; $big = 999999999; 
echo paginate_links( array( 'base' => str_replace( $big, '%#%#job', get_pagenum_link( $big ) ), 'format' => '?paged=%#%','current' => max( 1, get_query_var('paged') ),'total' => $the_query->max_num_pages ) ); wp_reset_postdata();?>
										
                  </table>
			</div>
				<div class="mobile-job-card-holder">
					<?php $the_query = new WP_Query( array('posts_per_page'=>3,'post_type'=>'career','paged' => get_query_var('paged') ? get_query_var('paged') : 1)  ); ?>
					<?php while ($the_query -> have_posts()) : $the_query -> the_post(); ?>
					<div class="mob-job-card">	
						
						<div class="info-btn-row">							
							<div class="job-info">								
								<h3><?php echo the_field("job_profile"); ?></h3>
								<div class="short-info">
									<div class="location-info">
										<img src="https://www.kochartech.com/wp-content/uploads/2020/07/location-pin-1.png" alt="">
										<h4><?php echo the_field("job_location"); ?></h4>
									</div>
									<div class="vertical-bar"></div>
									<div class="work-type-info">
										<img src="https://www.kochartech.com/wp-content/uploads/2020/07/location-pin-2.png" alt="">
										<h4><?php echo the_field("job_department"); ?></h4>
									</div>
									<div class="vertical-bar"></div>
									<div class="dep-info">
										<img src="https://www.kochartech.com/wp-content/uploads/2020/07/location-pin-3.png" alt="">
										<h4><?php echo the_field("how_to_work"); ?></h4>
									</div>
								</div>
							</div>
							<div class="btn-cont">
								<a class="apply_js" href="<?php the_permalink(); ?>">Apply</a>
							</div>							
						</div>	
							
					</div>
                    <div style="display:flex; align-items:center; flex-flow:row wrap; gap:6px;">
				<?php
endwhile; $big = 999999999; 
echo paginate_links( array( 'base' => str_replace( $big, '%#%', get_pagenum_link( $big ) ), 'format' => '?paged=%#%','current' => max( 1, get_query_var('paged') ),'total' => $the_query->max_num_pages ) ); wp_reset_postdata();?>
</div>				
</div>			
            </div>
        
    </section>
    <section class="section-5">
        <div class="container-js">
            <h2 class="h2">Our Core Values: HAART</h2>
            <div class="guide-card-holder flex-js">
                <div class="guide-card">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_92_144" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="70" height="70">
                        <rect width="70" height="70" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_92_144)">
                        <path d="M36.8609 28.1641C33.4071 28.6523 30.3905 31.8948 30.3613 31.9239C30.3179 31.9689 30.269 32.008 30.2156 32.0405C25.5231 35.0863 22.8781 32.7691 22.7688 32.6307C19.7667 29.9274 22.521 25.3952 22.6376 25.2057C23.8673 23.1619 25.3564 21.2858 27.0678 19.6243H14.3237L8.79321 37.8697C8.85261 37.9026 8.90666 37.9444 8.95352 37.9936C17.537 47.6992 28.9332 56.3119 33.4289 59.5617C33.8968 59.9077 34.4786 60.063 35.0567 59.9963C35.6348 59.9296 36.1659 59.6458 36.5427 59.2024C36.9195 58.7589 37.1138 58.1889 37.0863 57.6077C37.0588 57.0264 36.8115 56.4773 36.3945 56.0714L30.2083 49.8852C30.0726 49.7487 29.9964 49.564 29.9964 49.3715C29.9964 49.179 30.0726 48.9943 30.2083 48.8578C30.276 48.7895 30.3566 48.7353 30.4454 48.6983C30.5342 48.6613 30.6294 48.6422 30.7256 48.6422C30.8218 48.6422 30.9171 48.6613 31.0059 48.6983C31.0947 48.7353 31.1752 48.7895 31.243 48.8578L34.5365 52.1513L37.4511 55.0659L38.9084 56.5596C39.4312 57.0688 40.1326 57.3529 40.8624 57.3512C41.5921 57.3494 42.2922 57.0618 42.8124 56.5501C43.3327 56.0384 43.6319 55.3432 43.6458 54.6136C43.6597 53.884 43.3872 53.1779 42.8868 52.6468L37.2106 46.7228L36.1322 45.608C36.0639 45.5403 36.0097 45.4597 35.9727 45.3709C35.9357 45.2821 35.9167 45.1868 35.9167 45.0906C35.9167 44.9945 35.9357 44.8992 35.9727 44.8104C36.0097 44.7216 36.0639 44.641 36.1322 44.5733C36.2 44.505 36.2806 44.4508 36.3694 44.4138C36.4581 44.3768 36.5534 44.3578 36.6496 44.3578C36.7458 44.3578 36.841 44.3768 36.9298 44.4138C37.0186 44.4508 37.0992 44.505 37.1669 44.5733L45.4517 53.1714C45.8529 53.5684 46.3607 53.8405 46.9135 53.9544C47.4663 54.0684 48.0403 54.0193 48.5658 53.8133C49.0913 53.6073 49.5457 53.2531 49.8737 52.7938C50.2018 52.3345 50.3894 51.7898 50.4138 51.2259C50.4259 50.8286 50.3543 50.4332 50.2037 50.0654C50.053 49.6976 49.8267 49.3656 49.5394 49.0909L44.57 44.2818L41.1089 40.9228C41.0319 40.8585 40.9689 40.779 40.924 40.6892C40.8792 40.5995 40.8533 40.5014 40.8481 40.4012C40.8428 40.301 40.8583 40.2008 40.8937 40.1069C40.929 40.013 40.9833 39.9273 41.0532 39.8554C41.1232 39.7834 41.2072 39.7267 41.3001 39.6887C41.393 39.6508 41.4927 39.6324 41.593 39.6348C41.6934 39.6372 41.7921 39.6603 41.8831 39.7026C41.9741 39.7449 42.0553 39.8056 42.1217 39.8808L51.9585 49.4043C52.2165 49.6693 52.5255 49.8793 52.8668 50.0216C53.2081 50.164 53.5747 50.2358 53.9445 50.2327C54.3143 50.2296 54.6797 50.1517 55.0186 50.0036C55.3574 49.8556 55.6628 49.6404 55.9163 49.3712C56.1699 49.1019 56.3662 48.7841 56.4936 48.4369C56.621 48.0897 56.6768 47.7204 56.6576 47.351C56.6385 46.9817 56.5447 46.6201 56.382 46.288C56.2194 45.9558 55.9911 45.6601 55.7111 45.4185L36.8609 28.1641Z" fill="#25B8E3"/>
                        <path d="M12.1013 15.3542C8.31861 13.6535 4.19389 12.8505 0.0494385 13.0079V41.5856H4.5015C4.97666 41.5868 5.43925 41.433 5.81922 41.1477C6.19918 40.8624 6.47585 40.4611 6.60731 40.0045L13.2963 17.9773C13.4492 17.4695 13.4123 16.9235 13.1925 16.4409C12.9726 15.9583 12.5848 15.5721 12.1013 15.3542Z" fill="#25B8E3"/>
                        <path d="M39.2218 16.7678C37.6504 16.1209 35.8946 16.082 34.2961 16.6585C31.5053 17.6786 27.4322 20.1269 23.8545 25.9706C23.8545 26.0144 21.6175 29.6139 23.7233 31.5521C23.7962 31.6177 25.6761 33.1916 29.3194 30.8672C29.844 30.3207 33.1302 27.0272 37.0139 26.6701C37.1143 26.6617 37.2154 26.6742 37.3107 26.7068C37.406 26.7394 37.4935 26.7915 37.5677 26.8596L56.6657 44.3472C56.7531 44.4274 56.8333 44.5148 56.9134 44.6023C59.0994 44.2671 60.5567 42.2706 60.9793 41.5419L54.0571 22.6771L39.2218 16.7678Z" fill="#F68E34"/>
                        <path d="M68.5427 16.4839C64.3865 16.4563 60.2643 17.2332 56.4033 18.7718C55.8841 18.9943 55.4712 19.4092 55.2511 19.9295C55.0311 20.4498 55.0209 21.035 55.2229 21.5626L63.3328 43.6334C63.4911 44.0592 63.7753 44.4267 64.1476 44.687C64.5198 44.9473 64.9625 45.0881 65.4167 45.0907H70V16.5203C69.6356 16.4984 69.1329 16.4839 68.5427 16.4839Z" fill="#F68E34"/>
                        </g>
                        </svg>                        
                    <p class="p">Honest Communication</p>
                </div>
                <div class="guide-card">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_92_155" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="70" height="70">
                        <rect width="70" height="70" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_92_155)">
                        <path d="M65.3712 41.6101C61.464 43.7664 56.09 45.7604 50.7306 46.6008C45.9624 47.3485 36.992 45.5453 36.992 43.4155C36.992 42.6083 44.8595 45.4041 49.6183 44.1342C53.2676 43.1606 52.7496 39.7472 50.7646 39.2969C48.7912 38.849 37.2296 34.6133 32.2912 34.4672C29.965 34.3983 24.2217 35.2763 21.4424 35.7291C20.4904 35.884 19.8934 35.8668 19.8339 36.7779C19.5573 41.012 19.0123 49.6711 18.715 54.1941C18.7089 54.2897 18.8415 55.5751 19.9024 54.6704C21.0632 53.6808 22.6913 52.5834 24.1972 52.925C26.5598 53.4612 46.999 57.2057 49.8183 56.5502C53.8516 55.6131 65.2686 48.8466 67.4576 46.7435C70.8507 43.4832 68.2134 40.0413 65.3712 41.6101Z" fill="#25B8E3"/>
                        <path d="M14.194 35.5638L3.4864 35.0363C2.65971 34.9954 1.8154 35.6186 1.60995 36.4202L-0.33681 54.0966C-0.542258 54.8984 -0.033437 55.5807 0.793642 55.6128L12.6603 55.6117C13.4875 55.6434 14.2157 54.9943 14.2792 54.1692L15.5822 37.1382C15.6452 36.3131 15.0207 35.6043 14.194 35.5638ZM7.8905 53.2695C6.25534 53.2695 4.93002 51.944 4.93002 50.3092C4.93002 48.6738 6.25554 47.3485 7.8905 47.3485C9.52566 47.3485 10.851 48.674 10.851 50.3092C10.851 51.9442 9.52547 53.2695 7.8905 53.2695Z" fill="#25B8E3"/>
                        <path d="M63.0543 26.9736L63.8152 24.4156C64.2778 22.8607 63.3924 21.225 61.8371 20.7622C60.2822 20.2998 58.6463 21.1852 58.1837 22.7403L57.4367 25.2515C57.4367 25.2515 57.321 25.8551 56.6408 25.6528C56.1743 25.5139 54.7753 25.0977 54.7753 25.0977C54.7753 25.0977 54.1394 24.9979 54.3266 24.3686C54.6 23.4495 55.4204 20.6923 55.4204 20.6923C55.883 19.1374 54.9976 17.5013 53.4424 17.0389C51.8873 16.5761 50.2515 17.4615 49.7887 19.017C49.7887 19.017 48.9685 21.7741 48.6951 22.6931C48.5042 23.3345 47.8731 23.0446 47.8731 23.0446L39.6327 20.593C39.054 20.4204 39.0444 19.543 39.0028 19.1108C38.5806 14.7166 35.559 10.799 31.0752 9.46471C25.1752 7.70929 18.9469 11.0813 17.1915 16.9813C15.4363 22.8813 18.8082 29.1096 24.7083 30.865C29.3965 32.2596 34.2899 30.4155 36.9836 26.6393C37.1199 26.4479 37.3941 26.057 37.9574 26.2247L61.2176 33.1443C62.7727 33.6071 64.4084 32.7216 64.8712 31.1662C65.2502 29.8916 64.7236 28.5627 63.6648 27.87C63.4323 27.7178 62.9284 27.3959 63.0543 26.9736ZM25.8248 27.1101C21.9949 25.9706 19.8061 21.9281 20.9456 18.0978C22.085 14.268 26.128 12.0793 29.9578 13.2188C33.7877 14.3582 35.9763 18.4008 34.8369 22.2311C33.6972 26.0609 29.6547 28.2496 25.8248 27.1101Z" fill="#F68E34"/>
                        </g>
                        </svg>                        
                    <p class="p">Accountability</p>
                </div>
                <div class="guide-card">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_92_175" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="70" height="70">
                        <rect width="70" height="70" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_92_175)">
                        <path d="M56.7043 48.2492L48.1436 48.2495C45.9599 51.6496 43.0492 54.5275 39.6277 56.6802H56.7043V62.9997L69.4881 52.4658L56.7043 41.9297V48.2492Z" fill="#F68E34"/>
                        <path d="M25.2561 56.6725C37.9827 56.5855 48.2755 46.2485 48.2755 33.501C48.2755 21.4111 39.0158 11.4938 27.2033 10.4278V4L14.56 14.5361L27.2033 25.07V18.9635C34.3327 19.997 39.8466 26.0899 39.8466 33.501C39.8466 41.6336 33.2287 48.2515 25.0961 48.2515H-2.43817V56.6804H25.2657C25.2614 56.6778 25.2602 56.675 25.2561 56.6725Z" fill="#25B8E3"/>
                        <path d="M14.8057 44.0372C12.0618 41.3569 10.3456 37.6302 10.3456 33.5012C10.3456 28.6036 12.7713 24.2862 16.4571 21.602L9.83521 16.0845C4.99086 20.3329 1.91672 26.5517 1.91672 33.5012C1.91672 37.3089 2.89447 40.868 4.52138 44.0372H14.8057Z" fill="#F68E34"/>
                        </g>
                        </svg>                        
                    <p class="p">Agility</p>
                </div>
                <div class="guide-card">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_92_129" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="70" height="70">
                        <rect width="70" height="70" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_92_129)">
                        <path d="M10.6085 45.0889L3.07153 52.6259C2.94477 52.7467 2.99216 52.9652 3.16884 53.0176L12.2462 55.775C13.534 56.1668 14.5375 57.1703 14.9291 58.4579L17.6865 67.5353C17.7388 67.712 17.9575 67.7594 18.0783 67.6326L28.1629 57.548C20.7015 55.6945 14.5415 51.0429 10.6085 45.0889Z" fill="#F68E34"/>
                        <path d="M67.6335 52.6259L60.0965 45.0889C56.1916 51.0003 50.0507 55.6828 42.5418 57.5481L52.6265 67.6327C52.7473 67.7595 52.9659 67.7121 53.0182 67.5354L55.7757 58.458C56.1674 57.1703 57.1709 56.1668 58.4586 55.7752L67.536 53.0178C67.7132 52.9651 67.76 52.7463 67.6335 52.6259Z" fill="#F68E34"/>
                        <path d="M61.1669 28.8144C61.1669 14.5809 49.5872 3 35.3525 3C21.1178 3 9.53812 14.5809 9.53812 28.8144C9.53812 41.684 19.0137 52.4104 31.3857 54.3255C47.0573 56.7633 61.1669 44.5651 61.1669 28.8144ZM15.23 35.1053C10.9727 21.4944 21.2212 7.73522 35.3525 7.73522C51.1386 7.73522 61.5727 24.7012 53.8776 38.87C44.9941 55.1664 20.8212 52.8897 15.23 35.1053Z" fill="#F68E34"/>
                        <path d="M35.3525 11.5266C25.8201 11.5266 18.0632 19.2822 18.0632 28.8146C18.0632 42.8389 33.9636 51.0175 45.3499 42.9116C47.7895 41.18 49.7762 38.8127 51.0545 36.0469C56.3662 24.6116 47.8986 11.5266 35.3525 11.5266ZM44.0786 26.3896C43.8627 26.5498 33.3592 34.3456 33.2989 34.3904C32.5402 34.9558 31.461 34.8799 30.7865 34.1654C25.9618 29.0236 26.3478 29.4342 26.232 29.3127C25.4213 28.4494 25.5905 27.053 26.6048 26.4112C26.6061 26.4099 26.6073 26.4086 26.6086 26.4086C27.3618 25.936 28.3665 26.0459 28.9971 26.7183C30.0174 27.8056 29.3306 27.0738 32.3953 30.3388C32.7256 30.0925 36.6127 27.2089 41.9605 23.2404C42.8009 22.6161 43.9889 22.7917 44.6118 23.6321C45.1827 24.3985 45.1807 25.5729 44.0786 26.3896Z" fill="#25B8E3"/>
                        </g>
                        </svg>
                    <p class="p">Respect</p>
                </div>
                <div class="guide-card">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <mask id="mask0_178_3" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="70" height="70">
                        <rect width="70" height="70" fill="#D9D9D9"/>
                        </mask>
                        <g mask="url(#mask0_178_3)">
                        <path d="M19.1445 16.4336C19.1445 23.3169 26.7258 28.9103 33.892 35.0659C34.224 35.3532 34.6352 35.496 35.0464 35.496C35.4576 35.496 35.8688 35.3532 36.199 35.0659C44.4331 27.9394 50.8555 23.7306 50.8555 17.0117C50.8555 11.7488 46.9966 7.625 42.071 7.625C38.5853 7.625 36.3712 9.59836 35.0464 11.5045C33.7217 9.59836 31.5092 7.625 28.0237 7.625C22.8796 7.625 19.1445 11.3291 19.1445 16.4336Z" fill="#F68E34"/>
                        <path d="M17.5942 56.2484C18.5809 57.2701 19.1445 58.4563 19.1445 59.8658V62.2383C19.1445 63.2247 19.9196 64 20.9062 64H31.4766C32.4632 64 33.2383 63.2247 33.2383 62.2383V46.6998C33.2383 46.2066 33.0621 45.7837 32.7096 45.4314L25.5924 38.3139C23.2118 35.9477 18.6563 35.3587 15.621 38.3139L24.4296 47.1577C24.8876 47.8624 24.8171 48.7786 24.2182 49.3775C23.5135 50.0822 22.4212 50.0822 21.7164 49.3775L12.6261 40.2869C12.2738 39.9348 12.0977 39.5121 12.0977 39.0187V23.4805C12.0977 20.5559 9.61962 18.1953 6.69505 18.1953C5.70837 18.1953 4.93333 18.9704 4.93333 19.957V43.0002C4.93333 43.4582 5.1095 43.8811 5.46197 44.2335L17.5942 56.2484Z" fill="#25B8E3"/>
                        <path d="M63.3049 18.1953C60.3804 18.1953 57.9023 20.5559 57.9023 23.4805V39.0187C57.9023 39.512 57.7262 39.9348 57.3737 40.2871L48.2834 49.3777C47.5787 50.0824 46.4864 50.0824 45.7816 49.3777C45.1827 48.7789 45.1121 47.8627 45.5702 47.158L54.3788 38.3141C51.3435 35.3589 46.788 35.9479 44.4073 38.3141L37.2901 45.4316C36.9377 45.7838 36.7615 46.2069 36.7615 46.7V62.2383C36.7615 63.2247 37.5365 64 38.5232 64H49.0935C50.0802 64 50.8552 63.2247 50.8552 62.2383V59.8658C50.8552 58.4563 51.4189 57.2701 52.4055 56.2484L64.538 44.2335C64.8905 43.8811 65.0667 43.4582 65.0667 43.0002V19.957C65.0667 18.9704 64.2916 18.1953 63.3049 18.1953Z" fill="#25B8E3"/>
                        </g>
                        </svg>                          
                    <p class="p">Trust</p>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js " integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin=" anonymous " referrerpolicy="no-referrer "></script>
    <script>
function height_equalizer(selected_element) {
const elements = document.querySelectorAll(`${selected_element}`);
var h_height = 0;
elements.forEach(function(element) {
// element.style.height;
if (element.offsetHeight > h_height) {
h_height = element.offsetHeight;
}
element.style.height = `${h_height}px`;
})
}

        var a = 0;
        $(window).scroll(function() {

        var oTop = $('#counter').offset().top - window.innerHeight;
        if (a == 0 && $(window).scrollTop() > oTop) {
            $('.counter-value').each(function(i) {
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
                   if(i !== 2){
// 						Change the upper 2 value into desire value if need 
						$this.text(Math.floor(this.countNum) + '+');
					}else{
						$this.text(Math.floor(this.countNum) + 'bn+');
					}
                },
                complete: function() {
                  if(i !== 2){
// 						Change the upper 2 value into desire value if need
						$this.text(this.countNum + '+');
					}else{
						$this.text(this.countNum + 'bn+');
					}
                 
                }
                });
            });
            a = 1;
        }

        });

       var x = 1
        setInterval(()=>{
            if(x !==8){
                var what_do_slider_div = document.querySelectorAll('.what-do-slider > div')
                what_do_slider_div.forEach(e => {
                    e.style.backgroundImage = 'url("https://www.kochartech.com/wp-content/uploads/2020/07/ak-'+x+'.png")';
                    x++;
                });
                x=x-2;
            }else{x=1;}
        },4000);
    </script>

<?php get_footer(); 
//wp_footer(); ?>