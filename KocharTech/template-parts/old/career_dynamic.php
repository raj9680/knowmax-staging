<?php /*
Template Name: Career Dynamic
*/ get_header();
 ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/owl.carousel.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/owl.theme.default.css">



<div class="container-fluid career_new">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Banner.jpg" class="img-responsive">
</div>



<div class="container-fluid career_new_text">
  <p>Our team is guided by the shared value system of the company. In everything we do, we always ask if it is making anybody’s life better. We don’t shy away from trying out new things and share our failures as much as our successes. We are a team with different roles, united by one goal.</p>
</div>


<div class="container-fluid career_life">
  <h1>Life @ KocharTech</h1>
  <div class="flexible">
    <div class="career_life_single">
      <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Annual Gathering.jpg" class="img-responsive">
    </div>
    <div class="career_life_single">
      <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Outing AND Picnics.jpg" class="img-responsive">
    </div>
    <div class="career_life_single">
      <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Celebration.jpg" class="img-responsive">
    </div>
    <div class="career_life_single">
      <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Events.jpg" class="img-responsive">
    </div>
  </div>
</div>


<div class="container-fluid career_meet_the_team">
<h1>Meet the Team</h1>
<p>Our strength comes from our people, bringing their disruptive ideas and challenging the status quo. From chai-lover to social (media) butterflies, and gamers we are a tight-knit bunch doing more than just our KRA’s.</p>


<div class="owl-carousel owl-theme">

  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Arvind Tiwari.png">
    <h2>Arvind Tiwari</h2>
    <span>Operations</span>
    <hr>
    <h5>A friendly person with a positive outlook towards life. He likes spending time with friends and traveling. Always there for people, Arvind believes in leading by example and lives by the words “Be yourself, believe in yourself”.</h5>
  </div>

  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Anubhav Dhar.png">
    <h2>Anubhav Dhar</h2>
    <span>Sales</span>
    <hr>
    <h5>When he does get his hands free from the mountain of work we throw on top of him, he likes to read a good book or play on the xbox</h5>
  </div>

  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Krishna.png">
    <h2>Krishna Arora</h2>
    <span>Support</span>
    <hr>
    <h5>Always ready to take more responsibilities  way beyond his role, Krishna started working at age of 18 in order to not take any money from his parents. Technology being his forte he loves experimenting with various IoT devices.</h5>
  </div>

 <!--  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Pratik Salia.png">
    <h2>Pratik Salia</h2>
    <span>Sr. Manager, Marketing</span>
    <hr>
    <h5>Pratik’s the guy behind KocharTech’s digital presence. When he is not busy increasing our digital footprint, Pratik likes to actively follow cricket and collect stamps.</h5>
  </div> -->

  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Kamal Pathak.png">
    <h2>Kamal Pathak</h2>
    <span>Project Management</span>
    <hr>
    <h5>Thrilled by challenges and enchanted by nature, he defines what we will be selling 3 years from today. Like many, he can snooze 10 alarms in the morning and still wishes he had 10 more.</h5>
  </div>

  <div class="item">
    <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/Keshav Garg.png">
    <h2>Keshav Garg</h2>
    <span>Pre-Sales</span>
    <hr>
    <h5>Keshav is the guy our sales team can't live without. An over enthusiastic traveler obsessed with PPT's</h5>
  </div>

</div>

</div>




<div class="container-fluid career_benefits">
<h1>BECAUSE IT IS SO MUCH MORE THAN JUST WORK </h1>
  <div class="flexible">
    <div class="career_benefits_single">
        <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/clock.png">
        <p>We provide flexible work schedules and remote working</p>
    </div>

    <div class="career_benefits_single">
        <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/teroscope.png">
        <p>Be your best with our medical benefits</p>
    </div>

    <div class="career_benefits_single">
        <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/education cap.png">
        <p>Continue to learn as your career progresses with a wide range of learning and development programs</p>
    </div>

    <div class="career_benefits_single">
        <img src="<?php echo get_template_directory_uri(); ?>/images/career_new/desktop.png">
        <p>Get the tools that improve your productivity automatically approved</p>
    </div>
  </div>
</div>

<div class="container-fluid career_job">

<h1>Choose your Passion</h1>
<p>Opportunities are everywhere. Lets help you find it</p>


<?php
$args = array( 'post_type' => 'career', 'post_status' => 'publish', 'posts_per_page' => -1);
$myposts = get_posts( $args ); 	
$departments = array();
foreach ( $myposts as $post ) { 					
array_push($departments,get_field('job_department'));
 }
wp_reset_postdata(); 
?>
<div class="flexible">

<?php
$dept_list = array_count_values($departments);
$i=1;
foreach ( $dept_list as $key => $dept ) { ?>
<div class="career_job_single" data-toggle='modal' data-target='#myModal<?php echo $i; ?>'>
<h2><?php echo $dept; ?></h2>
<h3><?php echo $key; ?></h3>
</div>
<?php $i++;
} ?>	
</div>

<?php
$j =1;
foreach ( $dept_list as $key => $dept ) {

	$dep_t = $key;
	?>

<div id="myModal<?php echo $j; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h2><?php echo $dep_t; ?></h2>
      </div>
      <div class="modal-body">
<?php foreach ( $myposts as $post ) : setup_postdata( $post );

$depart = get_field('job_department');

if($depart == $dep_t ) { ?>
      	<div class="col-xs-12 col-sm-12 col-md-12">
	      	<div class="col-xs-8 col-sm-8 col-md-8">
	      		<h3><?php the_field('job_profile'); ?>, <?php the_field('job_location'); ?></h3>
				<h2>Experience <?php the_field('experience'); ?></h2>
			</div>
			<div class="col-xs-4 col-sm-4 col-md-4">
			<a href="<?php the_permalink(); ?>">View & Apply</a>
			</div>
		</div>
		<?php } else{ }  endforeach; 
					wp_reset_postdata(); 

	
?>

	

      </div>
     </div>
   </div>
 </div>
 <?php
$j++;
 }
?>

</div>



<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/owl.carousel.js"></script>
<script>
            jQuery(document).ready(function() {
              var owl = jQuery('.owl-carousel');
              owl.owlCarousel({
                loop: true,
                margin: 10,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsiveClass:true,
                responsive:{
                    0:{
                        items:1,
                        nav:true
                    },
                    600:{
                        items:2,
                        nav:false
                    },
                    1000:{
                        items:3,
                        nav:true,
                        loop:false
                    }
                }
              });
              jQuery('.play').on('click', function() {
                owl.trigger('play.owl.autoplay', [1000])
              })
              jQuery('.stop').on('click', function() {
                owl.trigger('stop.owl.autoplay')
              })
            })
          </script>