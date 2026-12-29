<?php
/**
 * The Template for displaying all single posts
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since KocharTech 1.0
 */

get_header(); ?>

<div id="main-content">

<?php if( get_post_type() == 'job' ) { ?>
	
	<div class="innerPageHeader">
	
		<div style="background:#ebecf0 url('<?php echo get_site_url(); ?>/wp-content/uploads/2014/02/top_banner2.jpg') no-repeat center right" class="imageDiv"></div>

		<div style="background:#8ca621" class="sloganDIv">
			<div class="bannerContent">Each one of us at Kochar is a <br>  ‘Solution Provider’.</div>
		</div>

		<div class="clearfix"></div>

	</div>

<?php } ?>

<?php
	// Page thumbnail and title.
	twentyfourteen_post_thumbnail();
	the_title( '<header class="entryHeader"><div class="container"><h1 class="entry-title">', '</h1></div></header>' );
?>

<div class="container">
			
			<?php if( get_post_type() == 'job' ) { ?>

				<script type="text/javascript">

					jQuery(document).ready(function(){
						
					  jQuery('#jobApplyFor').val("<?php the_field('position_name'); ?>");
					  jQuery('#jobApplyFor').prop('readonly', true);

					  jQuery('.formRow').click(function(){
					        jQuery('.formRow').removeClass('active');
						jQuery(this).addClass('active');
					  })

					});

				</script>

			<div id="content-wrap" class="clearfix jobDetailsPage">

			<?php if(get_field('position_name')) { ?>					

				<div class="jobDetails">
					
					<div class="jobDescription">Job Description</div>

					<div class="row clearfix">
						<div class="label"><div class="td">Position:</div></div>
						<div class="details"><div class="td"><?php the_field('position_name'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Location:</div></div>
						<div class="details"><div class="td"><?php the_field('location'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Salary:</div></div>
						<div class="details"><div class="td"><?php the_field('salary'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Job Description:</div></div>
						<div class="details"><div class="td"><?php the_field('job_description'); ?></div></div>
					</div> 
					<div class="row clearfix">
						<div class="label"><div class="td">Desired Candidate Profile:</div></div>
						<div class="details"><div class="td"><?php the_field('desired_candidate_profile'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Experience:</div></div>
						<div class="details"><div class="td"><?php the_field('experience'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Contact:</div></div>
						<div class="details"><div class="td"><?php the_field('contact_info'); ?></div></div>
					</div>
					<div class="row clearfix">
						<div class="label"><div class="td">Email:</div></div>
						<div class="details"><div class="td"><?php the_field('email_info'); ?></div></div>
					</div>
				</div>

			<?php } ?>

		<h2 class="jobTitle form"><strong>Online Application Form</strong></h2>

			<div class="jobDetails formDiv">

				<?php echo do_shortcode('[contact-form-7 id="244" title="Apply for Job"]'); ?>
				<div class="clearfix"></div>
			</div>

		</div>

</div>


<?php } else { ?>

		<div class="two_third singlePost">

			<?php
				// Start the Loop.
				while ( have_posts() ) : the_post(); ?>

					<div class="entry-meta">
						<?php
							if ( 'post' == get_post_type() )
								twentyfourteen_posted_on();

							if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) :
						?>
						<span class="comments-link"><?php comments_popup_link( __( 'Leave a comment', 'twentyfourteen' ), __( '1 Comment', 'twentyfourteen' ), __( '% Comments', 'twentyfourteen' ) ); ?></span>
						<?php
							endif;
						?>
					</div><!-- .entry-meta -->

					<?php the_content(); ?>

					
			<?php endwhile; ?>

		</div>
			
		<?php get_sidebar(); ?>


<?php } ?>

		</div><!-- #content -->
	</div><!-- #primary -->

<?php
get_footer();
