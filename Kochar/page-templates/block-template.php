<?php
/**
 * Template Name: Blocks Template Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>


<div id="main-content">

<?php
	// Page thumbnail and title.
	twentyfourteen_post_thumbnail();
	the_title( '<header class="entryHeader mobileMT"><div class="container"><h1 class="entry-title">', '</h1></div></header>' );
?>

<div class="container">

<?php
	// Start the Loop.
	while ( have_posts() ) : the_post();
	the_content();

?>

</div>

<?php endwhile; ?>


<div class="content_blocks">
 
						<?php while( has_sub_field('page_block') ): ?>
					 
							<div class="content_block curved_shadow">

								<div class="container">

									<?php

										$attachment_id = get_sub_field('block_image');
										$size = "full"; // (thumbnail, medium, large, full or custom size)																				 
										$image = wp_get_attachment_image_src( $attachment_id, $size );
										// url = $image[0];
										// width = $image[1];
										// height = $image[2];

									?>

									<?php if(get_sub_field('block_image')){ ?>

									<div class="cb_img<?php if($image[1] < 150){echo " col2";} else { echo " col4";} ?>">

										<img src="<?php echo $image[0]; ?>" alt="<?php the_sub_field('block_title'); ?>" />

									</div>

									<div class="cb_content last<?php if($image[1] < 150){echo " col10";} else {echo " col8";} ?>">
											
											<?php if (get_sub_field('block_logo')){ ?>
												<a target="_blank" href="<?php the_sub_field('block_link'); ?>">
													<img src="<?php the_sub_field('block_logo'); ?>" alt="<?php the_sub_field('block_title'); ?>" height="<?php the_sub_field('block_logo_height'); ?>">
												</a>
											<?php } else { ?>
												<span class="cb_title"><?php the_sub_field('block_title'); ?></span>
											<?php } ?>

											
											<?php if(get_sub_field('block_subtitle')){ ?> 
												<strong class="cb_subTitle"><?php the_sub_field('block_subtitle'); ?></strong>
											<?php } ?>

											<div class="cb_description"><?php the_sub_field('block_content'); ?></div>

											<?php if(get_sub_field('block_link')){ ?> 
												<a target="_blank" href="<?php the_sub_field('block_link'); ?>">View Details</a>
											<?php } ?>

									</div>
																		

									<?php } else { ?>

										<div class="cb_content full">

											<?php if (get_sub_field('block_logo')){ ?>
												<a target="_blank" href="<?php the_sub_field('block_link'); ?>">
													<img src="<?php the_sub_field('block_logo'); ?>" alt="<?php the_sub_field('block_title'); ?>" height="<?php the_sub_field('block_logo_height'); ?>">
												</a>
											<?php } else { ?>
												<span class="cb_title"><?php the_sub_field('block_title'); ?></span>
											<?php } ?>

											<?php if(get_sub_field('block_subtitle')){ ?> 
												<strong class="cb_subTitle"><?php the_sub_field('block_subtitle'); ?></strong>
											<?php } ?>

											<div class="cb_description"><?php the_sub_field('block_content'); ?></div>

											<?php if(get_sub_field('block_link')){ ?> 
												<a target="_blank" href="<?php the_sub_field('block_link'); ?>">View Details</a>
											<?php } ?>

										</div>

									<?php } ?>

									<div class="clearfix"></div>

								</div>								

							</div>
					 
						<?php endwhile; ?>

</div>				


</div>

<?php get_footer();
