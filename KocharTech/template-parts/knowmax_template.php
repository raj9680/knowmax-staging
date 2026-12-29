<?php /*
Template Name: Knowmax Template
*/ get_header();

?>

<style type="text/css">
.knowmax_banner, .all_logos, .knowmax_experience, .knowmax_features
{
    padding:0px 87px;
    max-width: 1600px;
    margin:0px auto;
}
img, .img-responsive
{
	display: inline-block;
}
	.knowmax_banner
	{
    background-repeat: no-repeat;
    background-size: cover;
    background-position: right;
    background-color: #0c0f29;
    position: relative;
    padding-bottom: 40px;
    padding-top: 30px;
	}
	.knowmax_banner_left {
    padding-top: 100px;
    padding-left: 0px;
    padding-right: 0px;
}
.knowmax_banner_right {
    text-align: center;
    float: right;
}
.knowmax_banner h1 {
    font-family: 'Oswald', sans-serif;
    font-size: 44px;
    font-weight: 200;
    letter-spacing: 0.6px;
    text-align: left;
    color: #58cde7;
    text-transform: uppercase;
    margin-top: 5px;
}
.knowmax_banner p {
    font-size: 15px;
    font-weight: 400;
    line-height: 1.5;
    letter-spacing: 0.8px;
    text-align: left;
    color: #fff;
    padding-right: 110px;
}

.knowmax_banner_left_schedule {
    box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
    background: #1ab4d8;
    color: #fff;
    font-size: 14px;
    border: 0px;
    padding: 8px 25px;
    text-transform: uppercase;
    font-family: 'Roboto', sans-serif;
}
.all_logos {
    padding-top: 20px;
    padding-bottom: 40px;
}
.knowmax_banner_logos_single {
    width: 120px;
    margin: 0px 10px;
    text-align: center;
    float: left;
}
.knowmax_experience {
    background-color: #F2F4FF;
    padding-top: 50px;
    padding-bottom: 50px;
}
.knowmax_features {
    background-color: #F2F4FF;
    padding-top: 60px;
    padding-bottom: 60px;
}
.knowmax_experience h1 {
    font-family: 'Titillium Web', sans-serif;
    text-transform: uppercase;
    font-size: 34px;
    color: #0b1540;
    font-weight: 300;
}.knowmax_experience p {
    color: #0b1540;
    font-size: 15px;
}
.knowmax_experience_single {
    width: 28%;
    margin-right: 5%;
    padding-top: 40px;
}
.knowmax_experience_single_image {
    width: 100%;
    height: 175px;
    text-align: left;
}

.knowmax_experience_single_image img
{
  width: 150px;
  padding-top: 20px;
}
.knowmax_experience_single h2
{
  font-size: 20px;
    color: #0b1540;
    text-transform: uppercase;
}
.knowmax_features
{
background-color: #F2F4FF;
padding-top: 60px;
padding-bottom: 60px;

}
.knowmax_features h4
{
    color: #0b1540;
    font-weight: 400;
    letter-spacing:6.2px;
    text-transform: uppercase;
    font-size: 12px;
    line-height:18px; 
    margin-top: 40px;
}
.knowmax_features h1
{
    color: #0b1540;
    font-weight: 300;
    text-transform: uppercase;
    margin-bottom: 20px;
    margin-top: 60px;
}
.knowmax_features p
{
    color: rgba(11, 21, 64, 0.7);
    font-size: 16px;
    font-weight: 600;

}
.knowmax_features button
{
  color: #fff;
  font-size: 14px;
  text-transform: uppercase;
 box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
background: -webkit-linear-gradient(330deg, #1ab4d7, #2584ef 98%);
border:0px;
padding: 8px 15px;
margin-top: 20px;
}
.bpm_inner button
{
  color: #fff;
  font-size: 14px;
  text-transform: uppercase;
 box-shadow: 2.5px 4.3px 13px 0 rgba(0, 0, 0, 0.28);
background: -webkit-linear-gradient(330deg, #1ab4d7, #2584ef 98%);
border:0px;
padding: 8px 15px;
margin-top: 20px;
}
.knowmax_features img
{
  width: 80%;
  display: inline-block!important;
}
.knowmax_customer
{
  background-color: #F2F4FF;
  padding-top: 60px;
  padding-bottom: 60px;
}
@media screen and (max-width:1200px)
{.knowmax_banner, .all_logos, .knowmax_experience, .knowmax_features
{
	padding-left: 15px;
    padding-right: 15px;
}
}
@media screen and (max-width:1200px)
{
	.knowmax_banner_left{
    padding-top: 30px;
}
.knowmax_banner h1
{
    font-size: 30px;
}
.knowmax_banner p {
    padding-right: 0px;
}
}
@media screen and (max-width:767px)
{
.knowmax_customer h1 span
  {
    padding: 0px 20px;
  }
  .knowmax_customer h1
  {
    padding-left: 10px;
    font-weight: 500;
  }
  .knowmax_experience_single
  {
    width: 250px;
    padding-top: 30px;
  }
  .knowmax_features img{
    width: 100%!important;
    padding-top: 40px;
  }
  .knowmax_experience_single h2
  {
    height: auto;
  }
   .knowmax_features h1
  {
    font-size: 24px;
  }
  .knowmax_features h4 br
  {
    display: none;
  }
    .knowmax_features h4
  {
    letter-spacing: 2.2px;
    line-height: 14px;
  }
  .knowmax_support_customers
  {
    padding-top: 20px;
  }
  .knowmax_support_customers .col-md-3:last-child
  {
    font-size: 40px;
    float: unset;
  }
  .knowmax_support_customers
  {
    padding-left: 0px;
  }
  .knowmax_s
  {
        font-weight: 500;
        padding-left: 15px;
  }
  .knowmax_experience
  {
  	padding-bottom: 0px;
  }.knowmax_features h1
  {
  	margin-top: 10px;
  }
}
</style>
<div class="container-fluid knowmax_banner" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/gri.png); ">
	
      <div class="col-sm-7 col-md-7 knowmax_banner_right">
		<img src="<?php echo get_template_directory_uri(); ?>/images/Isometric Knowledge.png" class="img-responsive" style="width: 65%">
	</div>
	<div class="col-sm-5 col-md-5 knowmax_banner_left">
		<h1>in the era of<br>
information overload,<br>
findability is the key</h1>
<p>Smart access to your knowledge base with easy findability & multi-channel content curation</p>
<a href="<?php echo esc_url( home_url( '/' ) ); ?>contact"><button class="knowmax_banner_left_schedule">Schedule</button></a>
	</div>
	
</div>
<div class="container-fluid all_logos">
<div class="knowmax_banner_logos">
          <div class="knowmax_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/AIrtel.png">
          </div>
          <div class="knowmax_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Voda.png">
          </div>
          <div class="knowmax_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Etisalat.png">
          </div>
          <div class="knowmax_banner_logos_single">
              <img src="<?php echo get_template_directory_uri(); ?>/images/clients/Ooredoo.png">
          </div>
      </div>
</div>



<div class="container-fluid knowmax_experience">
<div class="col-md-6">
	<h1>Nurturing Customer Experience</h1>
	<p>Successful customer experience strategies rely on satisfied customer interactions. In practice, this means empowering their digital journey by delivering quick, appropriate, and consistent responses in the precise moments when they need assistance.</p>
</div>
<div class="col-md-12">
	<div class="flexible">
		<div class="knowmax_experience_single">
			<div class="knowmax_experience_single_image">
				<img src="<?php echo get_template_directory_uri(); ?>/images/satisfied.png">
			</div>
			<h2>Satisfied Customers</h2>
			<p>Make your customers feel cared for deliver personalized support through interactive picture guides and decision tree-based tutorials.</p>
		</div>
		<div class="knowmax_experience_single">
		<div class="knowmax_experience_single_image">
			<img src="<?php echo get_template_directory_uri(); ?>/images/faster.png">
		</div>
			<h2>Faster Access to Knowledge</h2>
			<p>Increase the ease of accessing knowledge. A well-structured knowledge base drives self service and enables agents deliver instant resolutions.</p>
		</div>
		<div class="knowmax_experience_single">
		<div class="knowmax_experience_single_image">
			<img src="<?php echo get_template_directory_uri(); ?>/images/minimise.png">
		</div>
			<h2>Minimise Costs</h2>
			<p>Structured knowledge flow helps agents deliver quick resolutions. Easing knowledge access over customer self-help channels reduces tickets and cost-to-serve.</p>
		</div>
	</div>
</div>
</div>

<div class="container-fluid knowmax_features">
	<div class="col-sm-5 col-md-5">
	<!-- 	<h4>Converting Content into<br>
Actionable Knowledge</h4> -->
		<h1>Content Management</h1>
		<p>Efficient management & neat structuring<br>of knowledge base for its effective use.</p>
<!-- 		<a href="<?php echo esc_url( home_url( '/' ) ); ?>content-management/"><button type="button">LEARN MORE</button></a> -->
	</div>
	<div class="col-sm-7 col-md-7 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/cms.png" class="img-responsive">
	</div>
</div>

<div class="container-fluid knowmax_features">
	<div class="col-sm-5 col-md-5">
<!-- 		<h4>Converting Content into<br>
Actionable Knowledge</h4> -->
		<h1>Decision Trees</h1>
		<p>Reducing complex interactions into<br>easy-to-follow, step-by-step guides.</p>
<!-- 		<a href="<?php echo esc_url( home_url( '/' ) ); ?>decision-tree/"><button type="button">LEARN MORE</button></a> -->
	</div>
	<div class="col-sm-7 col-md-7 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/dt.png" class="img-responsive">
	</div>
</div>


<div class="container-fluid knowmax_features">
	<div class="col-sm-5 col-md-5">
	<!-- 	<h4>Converting Content into<br>
Actionable Knowledge</h4> -->
		<h1>Picture Guides</h1>
		<p>Empowering agents & customers with visual<br>navigation towards solutions.</p>
<!-- 		<a href="<?php echo esc_url( home_url( '/' ) ); ?>picture-guides/"><button type="button">LEARN MORE</button></a> -->
	</div>
	<div class="col-sm-7 col-md-7 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/pg.png" class="img-responsive" style="width: 50%">
	</div>
</div>

<div class="container-fluid knowmax_features">
	<div class="col-sm-5 col-md-5">
<!-- 		<h4>Converting Content into<br>
Actionable Knowledge</h4> -->
		<h1>Bot Training</h1>
		<p>Empower your bot with a rich knowledge<br>base. Create intent, dialogues, and entities.</p>
<!-- 		<a href="<?php echo esc_url( home_url( '/' ) ); ?>bot-training/"><button type="button">LEARN MORE</button></a> -->
	</div>
	<div class="col-sm-7 col-md-7 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/bt.png" class="img-responsive" style="width: 55%">
	</div>
</div>

<div class="container-fluid knowmax_features">
	<div class="col-sm-5 col-md-5">
	<!-- 	<h4>Converting Content into<br>
Actionable Knowledge</h4> -->
		<h1>Augmented Reality</h1>
		<p>Bringing life in CX for the Augmented<br>Customer</p>
<!-- 		<a href="<?php echo esc_url( home_url( '/' ) ); ?>augmented-reality/"><button type="button">LEARN MORE</button></a> -->
	</div>
	<div class="col-sm-7 col-md-7 text-center">
		<img src="<?php echo get_template_directory_uri(); ?>/images/ar.png" class="img-responsive" style="width: 55%">
	</div>
</div>


<!-- <div class="container-fluid knowmax_customer">

	<h3>Making Life Easier for</h3>
	<h1>Customers <span>&</span></h1>
	<h1>support team</h1>

</div> -->


<!-- <div class="container-fluid knowmax_support">
	<h3>Making Life Easier for</h3>
	<div class="col-md-12 knowmax_support_customers">
		<div class="col-md-9 know_hide">
		<h1>Customers</h1>
		</div>
		<div class="col-md-3 know_support_hide">
		<h2>Customers</h2>
			<h3>Omni-channel Support</h3>
			<p>Works with all digital channels and bots.</p>
			<ul>
				<li>Supports self-service over website & app</li>
				<li>Helps agents & bots deliver quick resolutions</li>
				<li>Helps the staff close tickets quickly at brick-and-mortar</li>
			</ul>
		</div>
		<div class="col-md-3 know_support_single know_support_hide">
			<h3>NLP-ready</h3>
			<p>Understand and process user intent to direct customers to relevant solutions.</p>
			<ul>
				<li>Capture user sentiment such as anger, joy, disappointment, etc.</li>
  				<li>Identify the product, event, incident, etc. tied to the sentiment</li>
				<li>Understand gist of a particular sentence or phrase</li>
			</ul>
		</div>
		<div class="col-md-3 know_support_single know_support_hide">
			<h3>Predictive Search & Findability</h3>
			<p>Organized knowledge articles facilitate easy information findability for customers.</p>
			<ul>
				<li>Content availability in structured sections & categories</li>
				<li>Customized labels, search, and filters</li>
				<li>Refined view of content</li>
			</ul>
		</div>
		<div class="col-md-3">
			&
		</div>
	</div>
	<div class="col-md-12 knowmax_support_customers">
		<div class="col-md-12 know_hide1">
		<h1>support teams</h1>
		</div>
		<div class="col-md-3 know_support_hide1">
		<h2>Support Teams</h2>
			<h3>Analytics for Better Customer Experience</h3>
			<p>Analyse user activity & use contextual insights to deliver a better customer experience.</p>
			<ul>
				<li>See most searched web pages, posts, and articles</li>
				<li>Avoid providing repeat information to customers</li>
				<li>Drive shorter resolution time</li>
			</ul>
		</div>
		<div class="col-md-3 know_support_single know_support_hide1">
			<h3>Integration with Currently used CRM & 3rd Party Systems</h3>
			<p>Seamless collaboration helps find everything at one place. On a single screen.</p>
			
			<ul>
				<li>Salesforce</li>
				<li>SAP</li>
				<li>Siebel</li>
			</ul>
		</div>
		<div class="col-md-3 know_support_single know_support_hide1">
			<h3>User Management & Content Access</h3>
			<p>Add/remove users, send them updates, and let all teams work together.</p>
			<ul>
				<li>Quickly enroll/expel users</li>
  				<li>Send individual/ group notifications for updates</li>
				<li>Let all teams utilize a unified content resource</li>
			</ul>
		</div>
		<div class="col-md-3" style="background: none">
		</div>
	</div>
</div> -->
<?php get_footer(); ?>