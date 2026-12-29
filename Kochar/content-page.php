<?php
/**
 * The template used for displaying page content
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?>


<?php if (is_front_page()){ ?>

	<?php } else { ?>

	<?php
		// Page thumbnail and title.
		twentyfourteen_post_thumbnail();
		the_title( '<header class="entryHeader mobileMT"><div class="container"><h1 class="entry-title">', '</h1></div></header>' );
	?>	

<?php } ?>

<div id="main" class="container"><!-- Container Starts Here -->

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	

	<div class="entry-content">
		<?php
			the_content();
			wp_link_pages( array(
				'before'      => '<div class="page-links"><span class="page-links-title">' . __( 'Pages:', 'twentyfourteen' ) . '</span>',
				'after'       => '</div>',
				'link_before' => '<span>',
				'link_after'  => '</span>',
			) );
		?>
	</div><!-- .entry-content -->
</article><!-- #post-## -->
