<?php
/**
 * Template Name: Business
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

	<div class="container">
 
						<?php $block_count = 0; while( has_sub_field('page_block') ): $block_count++; ?>

							<?php if ($block_count == 1): ?>
								<h2 class="textCenter heading">ITES Business</h2>
							<?php endif ?>
					 
							<div class="<?php if($block_count > 6){echo "col4"; if($block_count == 9){echo " last";} } else { echo "col4"; ?><?php if($block_count % 3 === 0){echo " last";} } ?>">

								<div class="business_block">

									<?php
										$attachment_id = get_sub_field('block_image');
										$size = "full"; // (thumbnail, medium, large, full or custom size)																				 
										$image = wp_get_attachment_image_src( $attachment_id, $size );
										// url = $image[0];
										// width = $image[1];
										// height = $image[2];
									?>	

									<div class="bblock_img">
										<a target="_blank" href="<?php the_sub_field('block_link'); ?>">
											<img src="<?php echo $image[0]; ?>" alt="<?php the_sub_field('block_title'); ?>" />
										</a>
									</div>

									<div class="bblock_content">

																				
											
											<?php if (get_sub_field('block_logo')){ ?>
												<div class="textCenter block_title">
													<a target="_blank" href="<?php the_sub_field('block_link'); ?>">
														<img src="<?php the_sub_field('block_logo'); ?>" alt="<?php the_sub_field('block_title'); ?>" height="<?php the_sub_field('block_logo_height'); ?>">
													</a>
												</div>
											<?php } else { ?>
												<div class="textCenter block_title"><span class="cb_title"><?php the_sub_field('block_title'); ?></span></div>
											<?php } ?>

											
											<?php if(get_sub_field('block_subtitle')){ ?> 
												<div class="textCenter sub_description"><strong class="cb_subTitle"><?php the_sub_field('block_subtitle'); ?></strong></div>
											<?php } ?>
											
											<div class="textCenter button_bar">
												<a class="button blue small" target="_blank" href="<?php the_sub_field('block_link'); ?>">Visit Site</a>
											</div>

									</div>

								</div>

							</div>

							<?php if ($block_count == 3): ?>
								<div class="clearfix"></div>
								<h2 class="textCenter heading heading2">Textile Business</h2>
							<?php endif ?>
					 
						<?php endwhile; ?>

	<div class="clearfix"></div>

	</div>

</div>

<?php get_footer(); ?>
