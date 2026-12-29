<?php
/**
 * The template for displaying Category pages
 *
 * @link http://codex.wordpress.org/Template_Hierarchy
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
@media only screen and (max-width:767px){
.innerPageHeader {
    height: 0;
    margin-top: 0px;
}
}
</style>
	<div class="category">
		<div class="container">
			<div class="no-posts">
				<h2> Blogs </h2>
				<p> Currently their are no blog post in this category. </p>
			</div>
		</div>
	</div>

<?php
get_footer();
?>
