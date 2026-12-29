<?php

/**

 * The main template file

 *

 * This is the most generic template file in a WordPress theme

 * and one of the two required files for a theme (the other being style.css).

 * It is used to display a page when nothing more specific matches a query.

 * E.g., it puts together the home page when no home.php file exists.

 *

 * @link http://codex.wordpress.org/Template_Hierarchy

 *

 * @package WordPress

 * @subpackage KocharTech

 * @since KocharTech 1.0

 */



get_header(); ?>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_blog.css">
<style>

.blog-img img {

    height: auto;

}

@media only screen and (max-width:800px){

.blog-img img {height: auto;}

}

</style>

	<!-- <div class="banner"> 

    <img src="<?php echo esc_url (get_template_directory_uri());?>/img/banner.jpg"/ class="img-responsive">

<div class="text-center">

<h1>Our Blog</h1>

				

	</div></div> -->



		<div class="homepage_section">

		<div class="container">




					<div class="row">



						

<div class="col-md-8">



				<?php if ( have_posts() ) : ?>



					<?php

					// Start the loop.
					

					while ( have_posts() ) : the_post(); $cid = get_the_id();?>

				



<div class="nopadding col-md-12 blog-block blog-<?php echo $cid;?>">



<?php if (has_post_thumbnail()) { 

    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail_name'); ?>
    <div class="col-md-4 nopadding">

    <div class="blog-img">

	<a href="<?php the_permalink(); ?>"> <img src="<?php echo $thumb[0]; ?>" class='img-responsive'>

    </a></div>
    </div>

     

<?php } ?>



			
				<div class="col-md-8">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><b>Posted On:</b> <span><?php //the_modified_date(); 
					the_date('F j, Y'); ?><!-- <b>, By:</b> <?php the_author_posts_link(); ?></span> --></p>

					<p class="main_category"><b>Categories:&nbsp;</b> <span><?php the_category(); ?></span></p>
					<div class="desc">
					<?php the_excerpt(); ?></div>
					<a class="btn btn-md blue more-link" href="<?php the_permalink(); ?>">Read More</a>

					</div>


				</div>



					<?php
					endwhile; ?>
					<?php if(function_exists('wp_page_numbers')) : wp_page_numbers(); endif; ?>

</div>
<div class="col-md-4">
		<?php get_sidebar(); ?>
		</div>

					<?php // Previous/next page navigation.

					/*the_posts_pagination( array(

						'prev_text'          => __( '<<', 'kochartech' ),

						'next_text'          => __( '>>', 'kochartech' ),

						'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( '', 'kochartech' ) . ' </span>',

					) );*/



				// If no content, include the "No posts found" template.

				else :

					get_template_part( 'content', 'none' );



				endif;

				?>

				</div>

				</div>

			</div>



<?php get_footer(); ?>

