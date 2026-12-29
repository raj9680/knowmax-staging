<?php
   /* Template Name: Single career KT
   Template Post Type: career, page */
   get_header();
   ?>
<!-- HTML -->
<style>

   .section-1-a {
   background:url("https://www.kochartech.com/wp-content/uploads/2020/07/collage.png");
   background-repeat:no-repeat;
   width:100%;
   height:360px;
   background-size:cover;
   padding: 6rem 0rem;
   }
	.sec-1-desk {
    flex-direction: row-reverse;
}
	.section-1-a-img {
    width: 100%;
}
	.search-container {
    text-align: left;
}
	.search-1 {
    width: 80%;
    border: none;
    border-radius: 50px;
    font-size: 20px;
    padding: 15px;
}
	.se-icon {
    background: none;
    border: none;
    color: #a19c9ce0;
    margin-left: -45px;
}

   
   .row {
   --bs-gutter-x: 1.5rem;
   --bs-gutter-y: 0;
   display: flex;
   flex-wrap: wrap;
   margin-top: calc(var(--bs-gutter-y) * -1);
   margin-right: calc(var(--bs-gutter-x)/ -2);
   margin-left: calc(var(--bs-gutter-x)/ -2);
   }
   .jobs-sub-title {
   font-family: 'Titillium Web', sans-serif;
   font-style: normal;
   font-weight: 700;
   font-size: 18px;
   line-height: 20px;
   color: black;
   }
   .jobs-page-title {
   font-family: 'SancoaleSoftenedMedium';
   font-style: normal;
   font-weight: normal;
   font-size: 55px;
   line-height: 68px;
   letter-spacing: 0.01em;
   color: #000000;
   }
   /* 	jobs-text-go-back  code start*/
   .jobs-page-title-back {
   font-style: normal;
   font-weight: 600;
   font-size: 18px;
   line-height: 40px;
   display: flex;
   align-items: center;
   }
   .jobs-page-title-back a{
   color: #E40276;
   }
	.jobs-text-go-back {
    padding: 0 15px;
}
   /* 	jobs-page-title  code start*/
  
   .jobs-page-title {
   font-weight: normal;
   font-size: 55px;
   line-height: 68px;
   letter-spacing: 0.01em;
   color: #000000;
   }
   /* 	jobs-page-author code start */
   .jobs-page-author {
   font-family: Noto Sans;
   font-style: normal;
   font-weight: 300;
   font-size: 18px;
   line-height: 29px;
   color: #606060;
   padding-bottom: 10px;
   padding-top: 10px;
align-items: center;
    display: inline-flex;
   }
   .Map-Countries-Img img, svg {
   vertical-align: middle;
   }
   .jobs-sub-title {
 font-family: 'Titillium Web', sans-serif;
   font-style: normal;
   font-weight: 700;
   font-size: 18px;
   line-height: 20px;
   color: black;
   }
	.career-social-icons ul {
    padding-left: 0px;
    list-style-type: none;
    margin-top: 0px;
    display: flex;
		line-height:0;
	}
   /* 	jobs-boxes-category code start */
   .jobs-boxes-category {
   margin-top: 20px;
   }
   .jobs-boxes {
   height: 35px;
   color: #EF7730;
   border: 1px solid transparent;
   text-align: center;
   border-radius: 4px;
   background-origin: border-box;
   background-clip: content-box,border-box;
   background-image: linear-gradient(white,white),linear-gradient(to right,#E85C0B,#E40276);
   }
   .jobs-boxes-text-bold {
   font-family: 'Noto Sans';
   font-weight: bold;
   font-size: 15px;
   line-height: 30px;
   }
   .jobs-boxes-text {
   font-family: 'Noto Sans';
   font-size: 15px;
   line-height: 30px;
   }

   .jobs-btn-apply-now:hover{
   color:white;
   }
   .background-gradient-padrao {
   background: linear-gradient(90deg,#7A2180 16.67%,#E40276 95.31%);
   }
	.career-social-icons ul li{margin:0 10px 0 0;}
   .jobs-body-padding p {
   font-size: 17px;
   }
   p{
   font-weight:normal;
   }
   .jobs-body-padding ul li {
   font-size: 17px;
   }
   .jobs-body-padding ul {
   padding-left: 4rem;
   }
   .pri-btn-yellow {
   color: #FFF;
   font-size: 20px;
   padding: 15px 40px;
   font-weight: 600;
   background: transparent linear-gradient(291deg, #EF7730 0%, #F9BF00 100%) 0% 0% no-repeat padding-box;
   border-radius: 50px;
   border: none;
   }
	@media only screen and (max-width: 600px) { 
		.section-1-a {height:300px;}
	.kt-jobs-btn-apply-now-outline{padding: 20px 2rem !important;}
	}
   @media (min-width: 480px) {
   
   .jobs-btn-apply-now {
   text-align: center;
   text-decoration: none;
   color: #ffffff;
   font-size: 15px;
   font-weight: 500;
   /*     width: 30%; */
   height: 45px;
   line-height: 40px;
   }
   }
   .section-d{
   padding:3rem 0;
   }	
	.kt-apply-btn{
		display:flex;
		align-items:end;
		justify-content: end;
		margin:auto;
	}
	.kt-jobs-btn-apply-now {
    background-color: #1AB4D8;
    color: #fff;
    padding: 20px 8rem;
    font-size: 18px;
    font-weight: 600;
}
	.kt-jobs-btn-apply-now:hover{color:#fff;text-decoration: none; background-color: #318ea5;}
	
	.kt-jobs-btn-apply-now-outline{
	color: #000;
    padding: 20px 8rem;
    font-size: 18px;
    font-weight: 600;
	border:1px solid #000;
	margin-top:10px;
	}
	.kt-jobs-btn-apply-now-outline:hover{text-decoration: none;background-color: #1ab4d8;color: #fff; cursor:pointer;}
	.modal-content-side {
    top: 100px;
    border: none;
    position: absolute;
    width: 80%;
    left: 40rem;
}
	.accelerate_cta_right a:hover{text-decoration:none;}
	.modal-content {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 50%;
    pointer-events: auto;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0,0,0,.2);
    border-radius: 20px;
    outline: 0;
}
	.modal-head-side {
    background-color: #1AB4D8;
    border-radius: 4px 4px 0 0;
    padding: 1rem 2rem 0;
}
	.modal-head-side p {
    color: #fff;
    font-size: 20px;
    text-align: center;
}
	.modal-content-side span.closeexplore {
    position: absolute;
    right: 0;
    top: 0;
    padding: 12px;
    font-size: 20px;
}
	.model-form-content {
    padding: 3rem 0 10px;
}
	#downjd {
    margin: 15px 0 10px;
    text-align: center;
    padding: 15px 45px;
    background-color: rgb(26 180 216);
    color: #fff;
    font-size: 18px;
    border-radius: 0;
}
	.submit-row {
    display: flex;
    align-items: center;
    justify-content: center;
}
	#myModalside {
		background-color: rgb(87 91 92 / 43%);
	}
	@media (max-width: 480px) {
		.modal-content-side {left:35px;}
		.modal-content{width:100%;}
		.modal-content-side span.closeexplore{font-size:16px;}
		.modal-head-side p {font-size:16px;}
		#downjd{font-size: 16px;padding: 10px 35px;}
		.jbsp{padding-bottom:10px;}
		
	}
</style>
<section class="section-1-a"></section>
<section class="section">
   <div class="container">
      <div class="row">
         <div class="col-12  pb-4 pt-4">
            <div class="jobs-page-title-back">
               <div class="jobs-div-image-mobile">
                  <a href="<?php echo home_url(); ?>/careers">
                     
					  <svg width="15" height="11" viewBox="0 0 15 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						  <path d="M14 5.5L1 5.5M1 5.5L5.93571 10M1 5.5L5.93571 1" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					  </svg>
                  </a>
               </div>
               <div class="jobs-text-go-back">
                  <a href="<?php echo home_url(); ?>/careers" style="color:#000;">Back to career page</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<section class="section">
<div class="container">	
	<div class="jobs-header-padding">
	<div class="row">
		<div class="col-md-6 jobs-page-title">
			<h1><?php echo the_title(); ?></h1>
			<div class="col-12 jobs-page-author my-auto">
			<img class="Map-Countries-Img" src="https://www.kochartech.com/wp-content/uploads/2020/07/location-pin-1.png">
		<span class="jobs-sub-title">India · <?php echo the_field("job_location"); ?></span>	
		</div>
			<div class="row">
			<div class="col-12 col-sm-12 col-md-5 col-lg-3 career-social-icons">
				<ul>
					<li><a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(location.href),'facebook-share-dialog','width=626,height=436');return false;" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/facebook.png" alt="Faceook Icon"></a></li>
					<li><a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php the_permalink(); ?>&amp;title=<?php echo the_title(); ?>" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/linkedin.png" alt="Linkedin Icon"></a></li>
					<li><a href="https://api.whatsapp.com/send?text=<?php echo the_permalink(); ?>" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/whatsapp.png" alt="Whatsapp Icon"></a></li>
					<li><a href="https://twitter.com/share?url=<?php the_permalink(); ?>&amp;text=<?php echo the_title(); ?>" target="_blank"><img src="https://www.kochartech.com/wp-content/uploads/2020/07/twitter.png" alt="Twitter Icon"></a></li>
				</ul>
			</div>
		</div>
		</div>
		<div class="col-md-6 kt-apply-btn">
			<div>
				<?php if(get_field('department') == 'Customer Care Executive'): ?>
				<a href="https://dh.maxicus.com/validatemobile/633190214529e62d9edc2fff?formname=Lateral-Hiring-New&source=Maxicus%20Website&utm_medium=Career+Page&utm_campaign=website+leads+from+marketing&utm_term=website+leads+from+marketing" style="line-height: 18px; text-align:center;">Apply Now</a><?php elseif(get_field('department') == 'Gig Jobs (Part-Time)'): ?>
            <a href="https://dh.maxicus.com/validatemobile/633190214529e62d9edc2fff?formname=Lateral-Hiring-New&source=Maxicus%20Website&utm_medium=Career+Page&utm_campaign=website+leads+from+marketing&utm_term=website+leads+from+marketing">Apply Now</a><?php elseif(get_field('department') == 'Marketing' || get_field('department') == 'Sales and BD' || get_field('department') == 'Human Resource' || get_field('department') == 'Training'): ?>
            <a href="https://dh.maxicus.com/validatemobile/633190214529e62d9edc2fff?formname=Lateral-Hiring-New&source=Maxicus%20Website&utm_medium=Career+Page&utm_campaign=website+leads+from+marketing&utm_term=website+leads+from+marketing" class="btn-block botao kt-jobs-btn-apply-now" style="line-height: 18px; text-align:center;">Apply Now</a><?php else: ?>
            <a href="https://dh.maxicus.com/validatemobile/633190214529e62d9edc2fff?formname=Lateral-Hiring-New&source=Maxicus%20Website&utm_medium=Career+Page&utm_campaign=website+leads+from+marketing&utm_term=website+leads+from+marketing" class="btn-block botao kt-jobs-btn-apply-now" style="line-height: 18px; text-align:center;">Apply Now</a><?php endif; ?>
         
				<a href="#" id="downloadjd" class="btn-block botao kt-jobs-btn-apply-now-outline" style="line-height: 18px; text-align:center;">Download Job Description</a>
				
			</div>
		</div>
		<div id="myModalside" class="modal ">
			<div class="modal-content-side">		
				<div class="modal-content ">
					<div class="modal-head-side">
						<p class="form-head-side">Download Job Description</p> <span class="closeexplore">×</span>
					</div>
					<div class="model-form-content">
						<?php  echo do_shortcode('[contact-form-7 id="3517" title="Download_JD"]'); ?>
					</div>
				</div>
			</div>
		</div>
	</div>		
			</div>
		</div>
</section>



<section class="section-d">
	<div class="container">
		<div class="row">
			<div class="col-12   jobs-body-padding" id="job-des">
                 <?php echo the_field("job_description"); ?>
			</div>
			
		</div>
		
	</div>

</section>
<script>
document.querySelector("#jobdesinput").value = document.querySelector("#job-des").innerText;
</script>

<script>
var modal = document.getElementById("myModalside");
var btn = document.getElementById("downloadjd");
var span = document.getElementsByClassName("closeexplore")[0];

btn.onclick = function() {
  modal.style.display = "block";
}

span.onclick = function() {
  modal.style.display = "none";
}

window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";   //click anywhere on body then close the modal box "none"(hide)..."block"(show) 
  }

window.addEventListener('keydown', function (event) {
  if (event.key === 'Escape') {
    modal.style.display = 'none'
  }
	
})
}
if (!window.location.href.endsWith('/')) {
        window.location.href += '/?21/';
}
</script>
<?php get_footer("cb");  // wp_footer();?>