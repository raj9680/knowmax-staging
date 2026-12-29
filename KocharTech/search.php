<?php

/**

 * The template for displaying search results pages

 *

 * @package WordPress

 * @subpackage KocharTech

 * @since KocharTech 1.0

 */



get_header(); ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style_blog.css">

<style type="text/css">

	.page-header

	{

		    background: #f5f4f4;

		    padding: 10px 0px;

		    margin-bottom: 40px;

		    margin-top: 0px;

	}

	.page-header .page-title

	{

		font-size: 22px;

	}

	.blog-block.col-md-12

	{

		padding:0px;

	}

</style>

<div class="container-fluid page-header">

<div class="container">

				<h1 class="page-title"><?php printf( __( 'Search Results for: %s', 'kochartech' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>

</div>

</div>

<div class="container-fluid">

	<section id="primary" class="content-area">

		<main id="main" class="site-main" role="main">

			<div class="container">

		<?php if ( have_posts() ) : ?>

			

			

			

		

			<div class="col-md-8">

			<?php

			// Start the loop.

			while ( have_posts() ) : the_post();



				/**

				 * Run the loop for the search to output the results.

				 * If you want to overload this in a child theme then include a file

				 * called content-search.php and that will be used instead.

				 */

				get_template_part( 'template-parts/content/content', 'search' );



			// End the loop.

			endwhile;



			// Previous/next page navigation.

		 if(function_exists('wp_page_numbers')) : wp_page_numbers(); endif;

			?>

			</div>



			<?php



		// If no content, include the "No posts found" template.

		else :

			get_template_part( 'template-parts/content/content', 'none' );



		endif;

		?>

		

<div class="col-md-4">

<?php get_sidebar(); ?>

</div>

</div>



		</main><!-- .site-main -->

	</section><!-- .content-area -->

</div>

<?php get_footer(); ?>

