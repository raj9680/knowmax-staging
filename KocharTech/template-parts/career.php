<?php

/*

Template Name: Career



*/



get_header();?>





    <main class="contact-main">











<div class="container-fluid career_new_text">

  <p>Our team is guided by the shared value system of the company. In everything we do, we always ask if it is making anybody’s life better. We don’t shy away from trying out new things and share our failures as much as our successes. We are a team with different roles, united by one goal.</p>

</div>





<div class="container-fluid career_life">

  <h1>Life @ KocharTech</h1>

<div class="owl-carousel owl-theme">

 <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-bacelona.png" class="img-responsive">

    </div>

    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/CCW,-Amsterdam.png" class="img-responsive">

    </div>

    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/AfricaCom-Cape-Town.png" class="img-responsive">

    </div>

    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-abhay-foundation.png" class="img-responsive">

    </div>

    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-meetmax.png" class="img-responsive">

    </div>



    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-newprocess.png" class="img-responsive">

    </div>

    <div class="item">

      <img src="<?php echo get_template_directory_uri(); ?>/images/career/img-team-outings.png" class="img-responsive">

    </div>

  </div>

</div>







<div class="container-fluid career_benefits" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/career/img-003.png">

<h1>BECAUSE IT IS SO MUCH MORE THAN JUST WORK </h1>

  <div class="flexible">

    <div class="career_benefits_single">

        <img src="<?php echo get_template_directory_uri(); ?>/images/career/ic-flexible-work.png">

        <p>We provide flexible work schedules and remote working</p>

    </div>



    <div class="career_benefits_single">

        <img src="<?php echo get_template_directory_uri(); ?>/images/career/ic-medical-benefits.png">

        <p>Be your best with our medical benefits</p>

    </div>



    <div class="career_benefits_single">

        <img src="<?php echo get_template_directory_uri(); ?>/images/career/ic-learn.png">

        <p>Continue to learn as your career progresses with a wide range of learning and development programs</p>

    </div>



    <div class="career_benefits_single">

        <img src="<?php echo get_template_directory_uri(); ?>/images/career/ic-tools.png">

        <p>Get the tools that improve your productivity automatically approved</p>

    </div>

  </div>

</div>







<div class="container-fluid career_meet_the_team">

<h1>Meet the Team</h1>

<p>Our strength comes from our people, bringing their disruptive ideas and challenging the status quo. From chai-lover to social (media) butterflies, and gamers we are a tight-knit bunch doing more than just our KRA’s.</p>





<div class="owl-carousel owl-theme">




<div class="item">

<img src="<?php echo get_template_directory_uri(); ?>/images/career/img-kamal-pathak.png">

<h2>Kamal Pathak</h2>

<span>Product Strategy</span>



<h5>Thrilled by challenges and enchanted by nature, he defines what we will be selling 3 years from today. Like many, he can snooze 10 alarms each morning and still wishes he had 10 more.</h5>

</div>






  <div class="item">

    <img src="<?php echo get_template_directory_uri(); ?>/images/career/Arvind-Tiwari.png">

    <h2>Arvind Tiwari</h2>

    <span>Operations</span>



    <h5>A friendly person with a positive outlook towards life. He likes spending time with friends and traveling. Always there for people, Arvind believes in leading by example and lives by the words “Be yourself, believe in yourself”.</h5>

  </div>

   

</div>

<div class="col-md-12" style="padding:0px;"><p style="text-align:center;"><a href="https://www.kochartech.com/wp-content/themes/kochartech/images/Ambarsar.pdf" target="_blank" class="why-should">Here’s Why You Should Work With Us</a></p></div>

</div>







<div class="container-fluid career_benefits" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/career/intern.jpg)">
<h2>INTERNERGIZE </h2>
<p>Internship program for management graduates</p>
<p class="text-center"><a class="apply_now" href="<?php echo get_home_url(); ?>/internergize-career/">Apply Here</a>
</p>
</div>






<div class="container-fluid career_job">



<!-- <h1>Choose your Passion</h1> -->



<?php

$args = array( 'post_type' => 'career', 'post_status' => 'publish', 'posts_per_page' => -1, 'order' => 'ASC');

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

foreach ( $dept_list as $key => $dept ) {



  $image_url = "";

  if($key=="Admin"){

    $image_url ="admin.jpg";

  }

  else if($key=="Human Resource"){

    $image_url ="hr.jpg";

  }

    else if($key=="Operations"){

    $image_url ="operation.png";

  }

  else if($key=="Marketing"){

    $image_url ="marketing.jpg";

  }

  else if($key=="Sales and BD"){

    $image_url ="sales.jpg";

  }

 /* else if($key=="Business Development"){

    $image_url ="bd.jpg";

  }*/

  else if($key=="Quality"){

    $image_url ="quality.jpg";

  }

  else if($key=="Training"){

    $image_url ="training.jpg";

  }

  else if($key=="Finance"){

    $image_url ="finance.jpg";

  }

  else if($key=="Engineering"){

    $image_url ="eng.jpg";

  }



  ?>







<div class="career_job_single" data-toggle='modal' data-target='#myModal<?php echo $i; ?>'>

  <img src="<?php echo get_template_directory_uri(); ?>/images/career/<?php echo $image_url ?>">

<h2><?php echo $key; ?></h2>

<h3><?php echo $dept; ?> Positions</h3>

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

















    </main>



<?php get_footer(); ?>



<script>

            jQuery(document).ready(function() {

              var owl = jQuery('.career_life .owl-carousel');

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

                        items:2,

                        nav:true,

                    }

                }

              });



            })

          </script>



          <script>

            jQuery(document).ready(function() {

              var owl = jQuery('.career_meet_the_team .owl-carousel');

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

                        items:2,

                        nav:true,

                    }

                }

              });



            })

          </script>