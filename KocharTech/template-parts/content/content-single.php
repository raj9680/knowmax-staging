<?php

/**

 * Template part for displaying posts

 *

 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/

 *

 * @package WordPress

 * @subpackage Kochar_Tech

 * @since 1.0.0

 */



?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_blog.css">

<div class="homepage_section">

		

				<div class="container">



					<div class="row">



						

<div class="col-sm-12 col-md-12">



<?php

		// Start the loop.

		while ( have_posts() ) : the_post();

		//setPostViews(get_the_ID());

		?>



    <div class="col-sm-12 col-md-8">

    

    	<?php if (has_post_thumbnail()) { 

    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail_name'); ?>

    <div class="blog-img">

  <img src="<?php echo $thumb[0]; ?>" />

    </div>

     

<?php } ?>

     



					<h1 class="text-center"><?php the_title(); ?></h1>



					<p><b>Posted On:</b> <span><?php //the_modified_date(); 

					the_date('F j, Y');  ?><!--<b> , By:</b> <?php the_author_posts_link(); ?></span><span style="display: none;"></span> --></p>

					<!-- <p class="left"><b>Categories:&nbsp;</b> <?php the_category(); ?></p> -->

					<div class="clear"> </div>

					<?php the_content(); ?>



					

					



			<?php /*

			 if ( comments_open() || get_comments_number() ) {

				 comments_template();

			 } */



	

		endwhile;

		?>



<div class="col-sm-12 col-md-12 rel-post">

<?php

		//for use in the loop, list 5 post titles related to first tag on current post

$categories = get_the_category($post->ID);



if ($categories) {

$category_ids = array();

foreach($categories as $individual_category) $category_ids[] = $individual_category->term_id;

echo '<h2>Related Posts</h2>';

$first_tag = $tags[0]->term_id;

$args=array(

'category__in' => $category_ids,

'post__not_in' => array($post->ID),

'posts_per_page'=>3,

'caller_get_posts'=>1

);

$my_query = new WP_Query($args);

if( $my_query->have_posts() ) {

	

while ($my_query->have_posts()) : $my_query->the_post(); 

echo "<div class='col-sm-4 col-md-4'>";

?>

<?php if ( has_post_thumbnail() ) : ?>

    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" class="heightt">

        <?php the_post_thumbnail(); ?>

</a>   

<?php endif; ?>



 <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><p><?php the_title(); ?></p></a>

</div>

<?php

endwhile;

} 



wp_reset_query();

}



?>



			</div>

<div class="col-md-12">

<?php
/*
if ( comments_open() || get_comments_number() ) {

				comments_template();

			} */?>



</div>



		

		</div>

	<div class="col-sm-12 col-md-4">

		<?php get_sidebar(); ?>

		</div>

				</div>

				</div>

			</div>

		</div>	

