<?php
/**
 * Template Name: Privacy Policy
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>
			
<style type="text/css">
	.privacy_policy ol
	{
		font-size: 16px;
		padding-left: 13px;
		line-height: 30px;
	}
</style>
<div class="container-fluid privacy_policy">
	<?php the_content(); ?>
</div>


<?php get_footer(); ?>
