<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other 'pages' on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<div id="main-content">

	<div id="primary" class="content-area">
		<div id="content" class="site-content" role="main">



			<?php if (is_front_page()){

				echo "<div class='home_slider_big'>";

				/*if (!wp_is_mobile()):*/

				putRevSlider( "kochar-home" );

				/*endif;*/

				?>
				
				</div>

				<?php if( get_field('home_blocks') ): ?>

				<div class="container-fluid nopadding">

					<div class="homeBlocks">

						<?php $i == 0; ?>
 
						<?php while( has_sub_field('home_blocks') ): ?>

							<?php $i++; ?>
					 
							<div class="col-md-12 nopadding fullblock<?php echo $i; if($i == 3){ echo ' last'; } ?>">
								<?php if($i==2)
								{
									?>
									<div class="col-md-6 color<?php echo $i; ?> ">
								<span class="blockTitle"><?php the_sub_field('block_title'); ?></span>

								<p class="blockContent"><?php the_sub_field('block_content'); ?></p>

								<a href="<?php the_sub_field('page_link_to'); ?>" class="blockLink"><?php the_sub_field('page_link_name'); ?></a>
								</div>

								<a href="<?php the_sub_field('page_link_to'); ?>">
								<div class="col-md-6 nopadding imgs<?php echo $i;?>" style="background-image: url(<?php the_sub_field('block_image'); ?>)">
								<!--  -->
								
								</div>
							</a>

									<?php
								}
								else
								{
								?>
							<a href="<?php the_sub_field('page_link_to'); ?>">
								<div class="col-md-6 nopadding imgs<?php echo $i;?>" style="background-image: url(<?php the_sub_field('block_image'); ?>)">
								<!--  -->
								
								</div>
							</a>
								<div class="col-md-6 color<?php echo $i; ?> ">
								<span class="blockTitle"><?php the_sub_field('block_title'); ?></span>

								<p class="blockContent"><?php the_sub_field('block_content'); ?></p>

								<a href="<?php the_sub_field('page_link_to'); ?>" class="blockLink"><?php the_sub_field('page_link_name'); ?></a>
								</div>
								<?php } ?>

								<div class="clearfix"></div>

							</div>
					 
						<?php endwhile; ?>

						<div class="clearfix"></div>

					</div>
				 
				<?php endif; ?>

			
				</div>				


			<?php } else { ?>			

			<?php
				// Start the Loop.
				while ( have_posts() ) : the_post();

					// Include the page content template.
					get_template_part( 'content', 'page' );

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
			?>

			<?php } ?>

		</div><!-- #content -->
	</div><!-- #primary -->
	<?php get_sidebar( 'content' ); ?>
</div><!-- #main-content -->

<?php
get_footer();
