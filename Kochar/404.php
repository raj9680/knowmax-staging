<?php
/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
<style>
.innerPageHeader {
    height: 0;
    margin-top: 85px;
}
.siteFooter {
    margin-top: 0;
}
@media only screen and (max-width:767px){
.innerPageHeader {
    height: 0;
    margin-top: 0px;
}
}
</style>
<main id="main-404-content" class="main-content-static">

   	<div class="content-wrap">

		   <div class="shadow-overlay"></div>

		   <div class="main-content">
		   <div class="container">
		   	<div class="row">
		   		<div class="col-md-12">
			  		
			  			<h1 class="kern-this" aria-label="404 Error." style="font-size: 94px;"><span class="char1" aria-hidden="true">4</span><span class="char2" aria-hidden="true">0</span><span class="char3" aria-hidden="true">4</span><span class="char4" aria-hidden="true"> </span><span class="char5" aria-hidden="true">E</span><span class="char6" aria-hidden="true">r</span><span class="char7" aria-hidden="true">r</span><span class="char8" aria-hidden="true">o</span><span class="char9" aria-hidden="true">r</span><span class="char10" aria-hidden="true">.</span></h1>
			  			<p>
						Oooooops! Looks like nothing was found at this location. Maybe try on of the links above, or Go to Home.
			  			</p>

			  			<div class="search">
							<a class="btn btn-lg black" href="<?php bloginfo('url') ?>"> Home </a>
				      		</div>	   			

			   	</div> <!-- /twelve --> 		   			
		   	</div> <!-- /row -->
			</div> <!-- container -->			
		   </div> <!-- /main-content -->

		</div> <!-- /content-wrap -->
   
   </main>

<?php get_footer();