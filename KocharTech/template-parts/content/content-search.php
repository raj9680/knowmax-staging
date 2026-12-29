<?php

/**

 * The template part for displaying results in search pages

 *

 * @package WordPress

 * @subpackage KocharTech

 * @since KocharTech 1.0

 */

?>



<article id="post-<?php the_ID(); ?>"  class="blog-block col-md-12">

	<!-- .entry-header -->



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





	<?php /*if ( 'post' === get_post_type() ) : ?>



		<footer class="entry-footer">

			<?php kochartech_entry_meta(); ?>

			<?php

				edit_post_link(

					sprintf(



						__( 'Edit<span class="screen-reader-text"> "%s"</span>', 'kochartech' ),

						get_the_title()

					),

					'<span class="edit-link">',

					'</span>'

				);

			?>

		</footer><!-- .entry-footer -->



	<?php else : ?>



		<?php

			edit_post_link(

				sprintf(



					__( 'Edit<span class="screen-reader-text"> "%s"</span>', 'kochartech' ),

					get_the_title()

				),

				'<footer class="entry-footer"><span class="edit-link">',

				'</span></footer><!-- .entry-footer -->'

			);

		?>



	<?php endif; */?>

</article><!-- #post-## -->



